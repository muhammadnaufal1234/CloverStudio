<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\TeamMember;

class PublicController extends Controller
{
    /**
     * Home page
     */
    public function home()
    {
        $featuredPortfolios = Portfolio::featured()->take(6)->get();
        $teamMembers = TeamMember::active()->take(4)->get();

        return view('public.home', compact('featuredPortfolios', 'teamMembers'));
    }

    /**
     * Team page
     */
    public function team()
    {
        $teamMembers = TeamMember::active()->orderBy('sort_order')->get();
        return view('public.team', compact('teamMembers'));
    }

    /**
     * Portfolio index page
     */
    public function portfolio()
    {
        $portfolios = Portfolio::active()->ordered()->paginate(9);
        $categories = Portfolio::whereNotNull('category')
            ->where('is_active', true)
            ->distinct()
            ->pluck('category')
            ->sort();

        return view('public.portfolio', compact('portfolios', 'categories'));
    }

    /**
     * Portfolio detail page
     */
    public function portfolioShow($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.portfolio-show', compact('portfolio'));
    }
}
