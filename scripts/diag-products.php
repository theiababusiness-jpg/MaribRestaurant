<?php

use App\Models\Product;

try {
    $products = Product::query()
        ->where('is_active', 1)
        ->with(['category', 'optionGroups.options'])
        ->orderBy('sort_order')
        ->orderByDesc('id')
        ->get();

    echo "PRODUCTS_COUNT:".$products->count()."\n";

    foreach ($products as $p) {
        echo "PRODUCT {$p->id}";
        try {
            $html = view('front.partials.product-row', ['p' => $p])->render();
            echo " OK len=".strlen($html)."\n";
        } catch (Throwable $e) {
            echo " FAIL: ".get_class($e).": ".$e->getMessage()."\n";
            echo $e->getTraceAsString()."\n";
        }
    }

    echo "ALL_DONE\n";
} catch (Throwable $e) {
    echo "TOP_FAIL: ".get_class($e).": ".$e->getMessage()."\n";
    echo $e->getTraceAsString()."\n";
}

try {
    $request = \Illuminate\Http\Request::create('/');
    $response = app(\App\Http\Controllers\Front\HomeController::class)->index($request);
    $html = method_exists($response, 'render') ? $response->render() : (string) $response;
    echo "HOME_RENDER_OK len=".strlen($html)."\n";
} catch (Throwable $e) {
    echo "HOME_FAIL: ".get_class($e).": ".$e->getMessage()."\n";
    echo $e->getTraceAsString()."\n";
}
