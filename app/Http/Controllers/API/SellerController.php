<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::paginate(10);
        return response()->json($sellers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:sellers',
            'mobile_no' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'skills' => 'required|array',
            'password' => 'required|string|min:8',
        ]);

        $seller = Seller::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile_no,
            'country' => $request->country,
            'state' => $request->state,
            'skills' => json_encode($request->skills),
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Seller created successfully',
            'seller' => $seller,
        ]);
    }
}
