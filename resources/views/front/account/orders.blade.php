@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')
<div style="max-width:900px; margin:0 auto; display:grid; gap:14px;">
    <div class="card dark-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <h2 class="page-title dark-text" style="margin:0;">{{ FrontLang::t('طلباتي', 'My Orders') }}</h2>
            <a class="btn btn--ghost dark-btn-ghost" href="{{ route('customer.account') }}">{{ FrontLang::t('حسابي', 'Account') }}</a>
        </div>
    </div>

    @forelse($orders as $order)
        <div class="card dark-card">
            <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:center;">
                <div>
                    <strong class="dark-text" dir="ltr">{{ $order->code }}</strong>
                    <span class="dark-text" style="opacity:.75;"> — {{ optional($order->created_at)->format('Y-m-d H:i') }}</span>
                    <div class="dark-text" style="margin-top:4px;">{{ $order->status }} — {{ number_format((float) $order->total, 2) }} {{ $currencyLabel }}</div>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a class="btn btn--small dark-btn" href="{{ route('customer.orders.show', $order) }}">{{ FrontLang::t('التفاصيل', 'Details') }}</a>
                    <form method="POST" action="{{ route('customer.reorder', $order) }}">@csrf<button class="btn btn--small dark-btn-ghost" type="submit">{{ FrontLang::t('إعادة الطلب', 'Reorder') }}</button></form>
                </div>
            </div>
        </div>
    @empty
        <div class="card dark-card">
            <p class="page-subtitle dark-text">{{ FrontLang::t('لا توجد طلبات بعد.', 'No orders yet.') }}</p>
            <a class="btn dark-btn" href="{{ route('menu.index') }}">{{ FrontLang::t('تصفح المنيو', 'Browse menu') }}</a>
        </div>
    @endforelse

    <div>{{ $orders->links() }}</div>
</div>
@endsection
