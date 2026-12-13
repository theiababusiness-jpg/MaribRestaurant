<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Support\FrontLang;
use Illuminate\Http\Request;

class AccountController extends Controller
{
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

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
            'map_address' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'is_default' => ['nullable', 'boolean'],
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
