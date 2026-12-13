<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePage($request);
        $this->normalize($request, $data);

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم إضافة الصفحة بنجاح');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validatePage($request, $page->id);
        $this->normalize($request, $data);

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم تحديث الصفحة');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم حذف الصفحة');
    }

    private function validatePage(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'slug' => ['required', 'string', 'max:190', 'regex:/^[a-z0-9\-_]+$/', Rule::unique('pages', 'slug')->ignore($ignoreId)],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'content_ar' => ['nullable', 'string', 'max:20000'],
            'content_en' => ['nullable', 'string', 'max:20000'],
            'meta_title_ar' => ['nullable', 'string', 'max:255'],
            'meta_title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_ar' => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
            'show_in_footer' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function normalize(Request $request, array &$data): void
    {
        $data['slug'] = Str::slug($data['slug']);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;
        $data['show_in_footer'] = $request->has('show_in_footer') ? 1 : 0;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
    }
}
