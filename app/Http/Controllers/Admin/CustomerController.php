<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::query()
            ->withCount('orders')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim((string) $request->query('q'));
                $query->where(function ($nested) use ($q) {
                    $nested->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        $user->load(['addresses', 'orders' => fn ($q) => $q->latest('id')->limit(10), 'favoriteProducts']);

        return view('admin.customers.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $user->update($data);

        return back()->with('success', 'تم تحديث بيانات العميل');
    }

    public function destroy(User $user)
    {
        \App\Models\Order::query()->where('user_id', $user->id)->update(['user_id' => null]);
        $user->addresses()->delete();
        $user->favorites()->delete();
        $user->delete();

        return back()->with('success', 'تم حذف حساب العميل نهائيًّا.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !($user->is_active ?? true)]);

        return back()->with('success', $user->is_active ? 'تم تفعيل الحساب.' : 'تم إيقاف الحساب.');
    }
}
