<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Every (re-)submitted review goes back to pending — an admin/super
        // admin has to approve it before it's visible to other buyers.
        $data['is_approved'] = false;

        Review::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => auth()->id()],
            $data
        );

        return back()->with('success', 'Thanks for your review! It will appear once an admin approves it.');
    }
}
