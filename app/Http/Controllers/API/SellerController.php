<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SellerController extends Controller
{
    public function index()
    {
        try {
            $sellers = Seller::paginate(10);
            return response()->json($sellers);
        } catch (\Throwable $th) {
            Log::error($th);
            return response()->json([
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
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
        } catch (\Throwable $th) {
            Log::error($th);
            return response()->json([
                'message' => 'Something went wrong'
            ], 500);
        }
    }
}
