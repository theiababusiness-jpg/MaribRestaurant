<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderBydesc('id')->get();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validateCoupon($request);
        $data['code'] = strtoupper($data['code']);
        $this->normalize($request, $data);

        Coupon::create($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم إضافة الكوبون بنجاح');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', $this->formData() + ['coupon' => $coupon]);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $data = $this->validateCoupon($request, $coupon->id);
        $data['code'] = strtoupper($data['code']);
        $this->normalize($request, $data);

        $coupon->update($data);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم تحديث الكوبون');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'تم حذف الكوبون');
    }

    private function formData(): array
    {
        return [
            'products' => Product::select('id', 'name')->orderBy('name')->get(),
            'categories' => Category::select('id', 'name')->orderBy('sort_order')->orderBy('id')->get(),
            'branches' => Branch::select('id', 'name')->orderBy('sort_order')->orderBy('id')->get(),
        ];
    }

    private function validateCoupon(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($ignoreId)],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'per_customer_limit' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'first_order_only' => ['nullable', 'boolean'],
            'applicable_product_ids' => ['nullable', 'array'],
            'applicable_product_ids.*' => ['integer', 'exists:products,id'],
            'applicable_category_ids' => ['nullable', 'array'],
            'applicable_category_ids.*' => ['integer', 'exists:categories,id'],
            'applicable_branch_ids' => ['nullable', 'array'],
            'applicable_branch_ids.*' => ['integer', 'exists:branches,id'],
        ]);
    }

    private function normalize(Request $request, array &$data): void
    {
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['first_order_only'] = $request->has('first_order_only') ? 1 : 0;
        $data['applicable_product_ids'] = $data['applicable_product_ids'] ?? null;
        $data['applicable_category_ids'] = $data['applicable_category_ids'] ?? null;
        $data['applicable_branch_ids'] = $data['applicable_branch_ids'] ?? null;
    }
}
