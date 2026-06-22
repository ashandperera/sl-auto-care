<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('staff-portal.reviews.index', [
            'noindex' => true,
            'metaTitle' => 'Reviews',
            'reviews' => Review::orderByDesc('created_at')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $validated['created_by'] = $request->user()->id;
        $validated['status'] = 'approved';      // staff-entered → publish immediately
        $validated['approved_at'] = now();
        Review::create($validated);

        return back()->with('status', 'Review added.');
    }

    public function setStatus(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $review->update([
            'status' => $validated['status'],
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return back()->with('status', 'Review '.$validated['status'].'.');
    }

    public function toggleFeatured(Review $review): RedirectResponse
    {
        $review->update(['is_featured' => ! $review->is_featured]);

        return back()->with('status', 'Featured updated.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', 'Review deleted.');
    }
}
