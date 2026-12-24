<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductReview::with('product:id,name,slug')->latest('id');
        if ($request->filled('status') && in_array($request->status, ['0', '1'], true)) {
            $query->where('status', (int) $request->status);
        }
        $reviews = $query->paginate(20)->withQueryString();
        $products = Product::where('is_service', 0)->orderBy('name')->get(['id', 'name']);
        $pendingCount = ProductReview::where('status', 0)->count();

        return view('backend.pages.review.index', compact('reviews', 'products', 'pendingCount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
            'is_verified' => 'nullable|boolean',
            'status' => 'nullable|in:0,1',
        ]);

        ProductReview::create([
            'product_id' => $data['product_id'],
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'is_verified' => $request->boolean('is_verified', true),
            'status' => (int) ($data['status'] ?? 1),
        ]);

        return back()->with('success', __('Review added successfully!'));
    }

    public function toggleStatus($id)
    {
        $review = ProductReview::findOrFail($id);
        $review->status = $review->status == 1 ? 0 : 1;
        $review->save();

        return back()->with('success', $review->status == 1 ? __('Review approved and published.') : __('Review moved to pending.'));
    }

    public function destroy($id)
    {
        ProductReview::findOrFail($id)->delete();
        return back()->with('success', __('Review deleted successfully!'));
    }
}
