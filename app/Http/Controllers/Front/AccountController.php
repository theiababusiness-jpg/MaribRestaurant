<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Support\FrontLang;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function updateProfile(Request $request)
    {
        $settings = SiteSettings::current();
        $phoneRequired = (bool) ($settings?->customer_phone_required ?? false);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore(auth()->id())],
            'phone' => [$phoneRequired ? 'required' : 'nullable', 'string', 'regex:/^\+?[0-9\s\-]{9,18}$/', 'max:30'],
        ], [
            'name.required' => 'الاسم الكامل مطلوب.',
            'name.min' => 'الاسم قصير جدًّا.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقًا بحساب آخر.',
            'phone.required' => 'رقم الجوال مطلوب.',
            'phone.regex' => 'صيغة رقم الجوال غير صحيحة.',
        ]);

        $data['name'] = trim($data['name']);
        $data['email'] = strtolower(trim($data['email']));
        $data['phone'] = filled($data['phone'] ?? null) ? preg_replace('/\s+/', '', trim($data['phone'])) : null;

        $request->user()->update($data);

        return back()->with('success', FrontLang::t('تم تحديث بياناتك.', 'Your details were updated.'));
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/', 'confirmed'],
        ], [
            'current_password.required' => 'كلمة المرور الحالية مطلوبة.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required' => 'كلمة المرور الجديدة مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.regex' => 'كلمة المرور يجب أن تحتوي أحرفًا وأرقامًا.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', FrontLang::t('تم تغيير كلمة المرور.', 'Password changed.'));
    }

    public function destroyAccount(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'current_password'],
        ], [
            'password.required' => 'أدخل كلمة المرور للتأكيد.',
            'password.current_password' => 'كلمة المرور غير صحيحة.',
        ]);

        $user = $request->user();

        \App\Models\Order::query()->where('user_id', $user->id)->update(['user_id' => null]);
        $user->addresses()->delete();
        $user->favorites()->delete();

        auth()->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', FrontLang::t('تم حذف حسابك نهائيًّا.', 'Your account has been permanently deleted.'));
    }

    public function index()
    {
        $user = auth()->user();

        return view('front.account.index', [
            'addresses' => $user->addresses,
            'latestOrders' => $user->orders()->with(['items', 'branch'])->latest('id')->limit(5)->get(),
            'favorites' => $user->favoriteProducts()->where('is_active', 1)->with('category')->get(),
        ]);
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with(['items', 'branch'])->latest('id')->paginate(15);

        return view('front.account.orders', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);

        $order->load(['items.product', 'branch', 'payments']);

        return view('front.account.order-show', compact('order'));
    }

    public function updateAddress(Request $request, Address $address)
    {
        abort_unless((int) $address->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:60'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'map_address' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'address.required' => 'العنوان مطلوب.',
            'address.min' => 'العنوان قصير جدًّا.',
            'lat.between' => 'خط العرض غير صحيح.',
            'lng.between' => 'خط الطول غير صحيح.',
        ]);

        $isDefault = $request->has('is_default');

        if ($isDefault) {
            $request->user()->addresses()->update(['is_default' => false]);
        }

        $address->update([
            'label' => $data['label'] ?? null,
            'address' => trim($data['address']),
            'map_address' => $data['map_address'] ?? $data['address'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', FrontLang::t('تم تحديث العنوان.', 'Address updated.'));
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:60'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'map_address' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'address.required' => 'العنوان مطلوب.',
            'address.min' => 'العنوان قصير جدًّا.',
            'lat.between' => 'خط العرض غير صحيح.',
            'lng.between' => 'خط الطول غير صحيح.',
        ]);

        $user = $request->user();
        $isDefault = $request->has('is_default') || ! $user->addresses()->exists();

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            'label' => $data['label'] ?? null,
            'address' => $data['address'],
            'map_address' => $data['map_address'] ?? $data['address'],
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', FrontLang::t('تمت إضافة العنوان.', 'Address added.'));
    }

    public function defaultAddress(Address $address)
    {
        abort_unless((int) $address->user_id === (int) auth()->id(), 404);

        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', FrontLang::t('تم تعيين العنوان كافتراضي.', 'Address set as default.'));
    }

    public function destroyAddress(Address $address)
    {
        abort_unless((int) $address->user_id === (int) auth()->id(), 404);
        $address->delete();

        return back()->with('success', FrontLang::t('تم حذف العنوان.', 'Address deleted.'));
    }

    public function toggleFavorite(Product $product)
    {
        $favorite = Favorite::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $message = FrontLang::t('أُزيل من المفضلة.', 'Removed from favorites.');
        } else {
            Favorite::create(['user_id' => auth()->id(), 'product_id' => $product->id]);
            $message = FrontLang::t('أُضيف للمفضلة.', 'Added to favorites.');
        }

        return back()->with('success', $message);
    }

    public function reorder(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 404);

        $cart = session()->get('cart', []);
        $added = 0;

        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Product::query()
                ->where('is_active', 1)
                ->with(['optionGroups.options'])
                ->find($item->product_id);

            if (! $product) {
                continue;
            }

            $options = collect(json_decode((string) ($item->options_json ?? '[]'), true) ?: []);
            $validOptionIds = $product->optionGroups->pluck('options')->flatten()->pluck('id');
            $selected = $options
                ->filter(fn ($option) => isset($option['id']) && $validOptionIds->contains((int) $option['id']))
                ->values();

            $unitPrice = (float) $product->price + (float) $selected->sum('price');

            $cart[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'name_en' => $product->name_en,
                'base_price' => (float) $product->price,
                'unit_price' => $unitPrice,
                'final_price' => $unitPrice * (int) $item->qty,
                'qty' => (int) $item->qty,
                'options' => $selected->all(),
            ];
            $added++;
        }

        if ($added === 0) {
            return back()->withErrors(['order' => FrontLang::t('لا توجد منتجات متاحة من هذا الطلب حاليًا.', 'No items from this order are available right now.')]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', FrontLang::t('أُعيدت منتجات الطلب إلى السلة.', 'Items from this order were added back to your cart.'));
    }
}
