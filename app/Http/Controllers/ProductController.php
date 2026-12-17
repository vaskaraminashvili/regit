<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $slides = Slide::visible()->get();
        $brands = Brand::visible()->get();

        return view('product.index', compact('products', 'slides', 'brands'));
    }

    public function facebookFeed(): Response
    {
        // Facebook rejects items without a price or an image.
        $products = Product::query()
            ->where('status', true)
            ->where('price', '>', 0)
            ->whereHas('media', fn ($query) => $query->where('collection_name', 'products'))
            ->with('media')
            ->get();

        return response()
            ->view('feeds.facebook', compact('products'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function show(Product $product): View
    {
        abort_unless($product->status, 404);

        return view('product.show', compact('product'));
    }
}
