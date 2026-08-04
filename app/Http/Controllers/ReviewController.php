<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $product->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $data,
        );

        return back()->with('status', '¡Gracias por tu reseña!');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $product->reviews()->where('user_id', $request->user()->id)->delete();

        return back()->with('status', 'Tu reseña fue eliminada.');
    }
}
