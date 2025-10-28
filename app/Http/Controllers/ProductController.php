<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'seller') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only authenticated sellers can create products.'
            ], 403);
        }
        // Validate the incoming request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'image' => 'nullable|string',
            'status' => 'nullable|in:available,sold',
        ]);

        // Create a new product associated with the authenticated seller
        $product = Product::updateOrCreate(
            ['id' => $request->id, 'seller_id' => $user->seller->id ?? null],
            $validated + ['seller_id' => $user->seller->id]
        );
            

        return response()->json([
            'status' => 'success',
            'product' => $product,
            'message' => 'Product added successfully!'
        ], 201);
    }

    // Get a seller's products
    public function sellerProducts()
    {
        $user = Auth::user();

        if ($user->role !== 'seller') {
            return response()->json(['error' => 'Only sellers can view their products.'], 403);
        }

        $products = $user->seller->products()->get();

        return response()->json(['products' => $products]);
    }

    // Get all products (admin or public)
    public function index()
    {
        $products = Product::with('seller.user')->get();
        return response()->json(['products' => $products]);
    }

    // Delete a product
    public function destroy($id)
    {
        $user = Auth::user();

        $product = Product::findOrFail($id);

        if ($user->role !== 'seller' || $product->seller_id !== $user->seller->id) {
            return response()->json(['error' => 'You are not authorized to delete this product.'], 403);
        }

        $product->delete();

        return response()->json(['status' => 'success', 'message' => 'Product deleted successfully.']);
    }

}
