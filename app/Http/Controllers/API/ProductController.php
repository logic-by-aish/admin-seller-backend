<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index()
    {
        $products = Auth::user()->products()->with('brands')->paginate(10);
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'brands' => 'required|array',
            'brands.*.name' => 'required|string|max:255',
            'brands.*.detail' => 'required|string',
            'brands.*.image' => 'required|string',
            'brands.*.price' => 'required|numeric',
        ]);

        $product = Auth::user()->products()->create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        foreach ($request->brands as $brandData) {
            $product->brands()->create($brandData);
        }

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load('brands'),
        ]);
    }

    public function destroy(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function downloadPdf(Product $product)
    {
        if ($product->seller_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $totalPrice = $product->brands->sum('price');
        $pdf = Pdf::loadView('pdf.product', compact('product', 'totalPrice'));
        return $pdf->download('product.pdf');
    }
}
