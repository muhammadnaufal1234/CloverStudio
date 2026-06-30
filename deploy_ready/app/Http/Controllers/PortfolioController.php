<?php

/**
 * ============================================================
 * CONTROLLER — PortfolioController
 * ============================================================
 * CRUD Controller untuk portofolio.
 *
 * Routes (RESTful):
 * - GET    /portfolio        → index (list)
 * - GET    /portfolio/create → create (form)
 * - POST   /portfolio        → store (save)
 * - GET    /portfolio/{id}  → show (detail)
 * - GET    /portfolio/{id}/edit → edit (form)
 * - PUT    /portfolio/{id}   → update (save)
 * - DELETE /portfolio/{id}   → destroy (delete)
 * ============================================================
 */

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    /**
     * Display a listing of portfolio items.
     */
    public function index(Request $request): View
    {
        $query = Portfolio::query();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $portfolios = $query->ordered()->paginate(12);

        // Get categories for filter
        $categories = Portfolio::distinct()->pluck('category')->filter()->sort()->values();

        return view('portfolio.index', compact('portfolios', 'categories'));
    }

    /**
     * Show the form for creating a new portfolio item.
     */
    public function create(): View
    {
        return view('portfolio.create');
    }

    /**
     * Store a newly created portfolio in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'content'     => 'nullable|string',
            'image'       => 'nullable|image|max:5120', // Max 5MB
            'category'    => 'nullable|string|max:100',
            'tags'        => 'nullable|string|max:255',
            'client'      => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:500',
            'sort_order'  => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'is_active'   => 'nullable|boolean',
            'status'      => 'nullable|in:draft,published,archived',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('portfolio', 'public');
            $validated['image'] = $imagePath;
        }

        // Generate slug
        $validated['slug'] = Portfolio::generateSlug($request->title);

        // Set defaults
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['status'] = $request->status ?? 'draft';

        Portfolio::create($validated);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio item created successfully!');
    }

    /**
     * Display the specified portfolio.
     */
    public function show(Portfolio $portfolio): View
    {
        return view('portfolio.show', compact('portfolio'));
    }

    /**
     * Show the form for editing the specified portfolio.
     */
    public function edit(Portfolio $portfolio): View
    {
        return view('portfolio.edit', compact('portfolio'));
    }

    /**
     * Update the specified portfolio in storage.
     */
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'content'     => 'nullable|string',
            'image'       => 'nullable|image|max:5120',
            'category'    => 'nullable|string|max:100',
            'tags'        => 'nullable|string|max:255',
            'client'      => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:500',
            'sort_order'  => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'is_active'   => 'nullable|boolean',
            'status'      => 'nullable|in:draft,published,archived',
        ]);

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $imagePath = $request->file('image')->store('portfolio', 'public');
            $validated['image'] = $imagePath;
        }

        // Update slug if title changed
        if ($portfolio->title !== $request->title) {
            $validated['slug'] = Portfolio::generateSlug($request->title);
        }

        // Set defaults
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['status'] = $request->status ?? 'draft';

        $portfolio->update($validated);

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio item updated successfully!');
    }

    /**
     * Remove the specified portfolio from storage.
     */
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        // Delete image if exists
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Portfolio item deleted successfully!');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update(['is_featured' => !$portfolio->is_featured]);

        return back()->with('success', 'Featured status toggled!');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update(['is_active' => !$portfolio->is_active]);

        return back()->with('success', 'Active status toggled!');
    }
}
