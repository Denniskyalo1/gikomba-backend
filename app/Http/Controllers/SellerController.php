<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\seller;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
   // Create or update seller profile
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'seller') {
            return response()->json(['error' => 'Only sellers can create a profile.'], 403);
        }

        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'region' => 'nullable|string|max:255',
            'profile_image' => 'nullable|string',
        ]);

        $seller = seller::updateOrCreate(
            ['user_id' => $user->id],
            $validated

        );

        return response()->json([
            'status' => 'success',
            'seller' => $seller,
            'message' => 'Seller profile saved successfully.'
        ]);
    }

    // Get logged-in seller profile
    public function show()
    {
        $user = Auth::user();

        if ($user->role !== 'seller') {
            return response()->json(['error' => 'Only sellers can view this.'], 403);
        }

        $seller = seller::where('user_id', $user->id)->first();

        return response()->json(['seller' => $seller]);
    }

    // Get all sellers (for admin)
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json(['error' => 'You do not have the necessary permissions to view this page'], 403);
        }

        $sellers = seller::with('user')->get();

        return response()->json(['sellers' => $sellers]);
    }
}
