<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Services\Images\ImageProcessingService;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * One-off menu synchronization from the KhobarTech source menu dataset
 * (database/seeders/menu-sync-data.json). Updates ONLY name, description
 * and image for matched products (guarded by slug + expected current
 * name/image), inserts genuinely new products, and creates the new
 * drinks category. All other product fields are left untouched.
 */
class MenuSyncCommand extends Command
{
    protected $signature = 'menu:sync-source {--dry-run : معاينة المطابقات دون أي كتابة}';

    protected $description = 'مزامنة المنيو من مصدر خارجي: تحديث الاسم والوصف والصورة للمنتجات المطابقة وإضافة الجديدة';

    public function handle(ImageProcessingService $images): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $path = database_path('seeders/menu-sync-data.json');

        if (! File::exists($path)) {
            $this->error("ملف بيانات المزامنة غير موجود: {$path}");

            return self::FAILURE;
        }

        $data = json_decode(File::get($path), true);

        if (! is_array($data)) {
            $this->error('ملف بيانات المزامنة غير صالح.');

            return self::FAILURE;
        }

        $counts = [
            'updated' => 0,
            'update_skipped' => 0,
            'update_failed' => 0,
            'inserted' => 0,
            'insert_skipped' => 0,
            'insert_failed' => 0,
            'categories_created' => 0,
        ];

        // Resolve / create categories referenced by inserts.
        $catByName = [];

        foreach (Category::query()->get() as $category) {
            $catByName[$category->name] = $category;
        }

        $neededCategories = array_values(array_unique(array_filter(array_merge(
            $data['newCategories'] ?? [],
            collect($data['inserts'] ?? [])->pluck('categoryName')->all()
        ))));

        foreach ($neededCategories as $categoryName) {
            if (isset($catByName[$categoryName])) {
                continue;
            }

            if ($dryRun) {
                $this->warn("[dry-run] سيتم إنشاء قسم جديد: {$categoryName}");
                continue;
            }

            $created = Category::create([
                'name' => $categoryName,
                'slug' => $this->uniqueSlug($categoryName, Category::class),
                'is_active' => true,
                'sort_order' => ((int) (Category::query()->max('sort_order') ?? 0)) + 1,
            ]);
            $catByName[$categoryName] = $created;
            $counts['categories_created']++;
            $this->info("تم إنشاء قسم جديد: {$categoryName}");
        }

        // ---- Updates (name + description + image only) ----
        foreach ($data['updates'] ?? [] as $update) {
            $product = Product::query()->where('slug', $update['slug'] ?? '')->first();

            if (! $product) {
                $counts['update_skipped']++;
                $this->warn("تخطي (غير موجود): slug={$update['slug']}");
                continue;
            }

            $expectNameOk = empty($update['expectName']) || $product->name === $update['expectName'];
            $expectImgOk = empty($update['expectImg']) || $product->image_path === $update['expectImg'];
            $alreadySynced = $product->name === ($update['name'] ?? null);

            if (! $expectNameOk || ! $expectImgOk) {
                $counts['update_skipped']++;
                $this->warn($alreadySynced
                    ? "تخطي (مُزامن سابقًا): {$product->slug}"
                    : "تخطي (عدم تطابق الحارس): {$product->slug} name={$product->name} img={$product->image_path}");
                continue;
            }

            if ($dryRun) {
                $counts['updated']++;
                $this->line("[dry-run] سيتم تحديث: {$product->slug} {$product->name} -> {$update['name']}");
                continue;
            }

            try {
                $newPath = null;

                if (! empty($update['imgUrl'])) {
                    $newPath = $this->storeRemoteImage($images, $update['imgUrl']);

                    if (! $newPath) {
                        throw new RuntimeException('تعذر تنزيل/معالجة الصورة: '.$update['imgUrl']);
                    }
                }

                $payload = ['name' => $update['name']];

                if (! empty($update['description'])) {
                    $payload['description'] = $update['description'];
                }

                $oldPath = $product->image_path;

                if ($newPath) {
                    $payload['image_path'] = $newPath;
                }

                $product->update($payload);

                if ($newPath && filled($oldPath) && $oldPath !== $newPath && ! $this->imagePathShared($oldPath, $product->id)) {
                    $images->delete($oldPath);
                }

                $counts['updated']++;
                $this->info("تم تحديث: {$product->slug} -> {$update['name']}");
            } catch (Throwable $throwable) {
                $counts['update_failed']++;
                $this->error("فشل تحديث {$product->slug}: ".$throwable->getMessage());
            }
        }

        // ---- Inserts (new products only) ----
        $sortCounters = [];

        foreach ($data['inserts'] ?? [] as $insert) {
            $category = $catByName[$insert['categoryName'] ?? ''] ?? null;

            if (! $category && ! $dryRun) {
                $counts['insert_failed']++;
                $this->error("فشل إدخال (القسم غير موجود): {$insert['name']}");
                continue;
            }

            $exists = false;

            if (! empty($insert['slugHint']) && Product::query()->where('slug', $insert['slugHint'])->exists()) {
                $exists = true;
            }

            if (! $exists && $category && Product::query()->where('category_id', $category->id)->where('name', $insert['name'])->exists()) {
                $exists = true;
            }

            if ($exists) {
                $counts['insert_skipped']++;
                $this->warn("تخطي إضافة (موجود مسبقًا): {$insert['name']}");
                continue;
            }

            if ($dryRun) {
                $counts['inserted']++;
                $this->line("[dry-run] سيتم إضافة: {$insert['name']} [{$insert['categoryName']}] price=".($insert['price'] ?? 0));
                continue;
            }

            try {
                $newPath = null;

                if (! empty($insert['imgUrl'])) {
                    $newPath = $this->storeRemoteImage($images, $insert['imgUrl']);

                    if (! $newPath) {
                        $this->warn("تنبيه: تعذر جلب صورة المنتج الجديد {$insert['name']}، سيتم إنشاؤه بدون صورة.");
                    }
                }

                $categoryId = $category->id;
                $nextSort = ($sortCounters[$categoryId] ?? ((int) (Product::query()->where('category_id', $categoryId)->max('sort_order') ?? 0))) + 1;
                $sortCounters[$categoryId] = $nextSort;

                Product::create([
                    'category_id' => $categoryId,
                    'name' => $insert['name'],
                    'description' => $insert['description'] ?: null,
                    'price' => $insert['price'] ?? 0,
                    'slug' => $this->uniqueSlug($insert['slugHint'] ?: $insert['name'], Product::class),
                    'is_active' => true,
                    'sort_order' => $nextSort,
                    'image_path' => $newPath,
                ]);

                $counts['inserted']++;
                $this->info("تمت إضافة: {$insert['name']} [{$insert['categoryName']}]");
            } catch (Throwable $throwable) {
                $counts['insert_failed']++;
                $this->error("فشل إضافة {$insert['name']}: ".$throwable->getMessage());
            }
        }

        $this->newLine();
        $this->info('ملخص المزامنة: '.json_encode($counts, JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }

    private function storeRemoteImage(ImageProcessingService $images, string $url): ?string
    {
        try {
            $response = Http::timeout(30)->get($url);

            if (! $response->successful() || $response->body() === '') {
                return null;
            }

            $tmp = tempnam(sys_get_temp_dir(), 'menu-sync-');

            if ($tmp === false) {
                return null;
            }

            File::put($tmp, $response->body());

            if (File::size($tmp) === 0) {
                @unlink($tmp);

                return null;
            }

            $filename = basename((string) (parse_url($url, PHP_URL_PATH) ?: 'image.webp'));
            $file = new UploadedFile($tmp, $filename, 'image/webp', null, true);

            try {
                return $images->store($file, 'images/products');
            } finally {
                @unlink($tmp);
            }
        } catch (Throwable) {
            return null;
        }
    }

    private function imagePathShared(string $path, int $exceptProductId): bool
    {
        return Product::query()
            ->where('image_path', $path)
            ->where('id', '!=', $exceptProductId)
            ->exists()
            || Category::query()->where('image_path', $path)->exists();
    }

    private function uniqueSlug(string $base, string $modelClass): string
    {
        $baseSlug = trim((string) Str::slug($base));

        if ($baseSlug === '' || $baseSlug === '-') {
            $baseSlug = trim((string) $base) !== '' && preg_match('/^[A-Za-z0-9\-_]+$/', trim((string) $base))
                ? trim((string) $base)
                : 'p';
        }

        $candidate = $baseSlug;
        $counter = 1;

        while ($modelClass::query()->where('slug', $candidate)->exists()) {
            $candidate = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }
}
