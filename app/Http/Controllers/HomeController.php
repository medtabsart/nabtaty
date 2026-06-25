<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Job;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     */
    public function index()
    {
        // Featured products (active with images)
        $featuredProducts = Product::with(['seller', 'category', 'images'])
            ->where('status', 'active')
            ->latest()
            ->limit(8)
            ->get();

        // Top categories (with product count)
        $categories = Category::withCount('products')
            ->take(8)
            ->get();

        // Recent jobs
        $recentJobs = Job::with('creator')
            ->latest()
            ->limit(5)
            ->get();

        // Recent trainings
        $recentTrainings = Training::with('creator')
            ->latest()
            ->limit(4)
            ->get();

        // Statistics
        $stats = [
            'total_products'  => Product::where('status', 'active')->count(),
            'total_jobs'      => Job::count(),
            'total_trainings' => Training::count(),
            'total_sellers'   => User::where('role', 'seller')->count(),
        ];

        return view('home', compact(
            'featuredProducts',
            'categories',
            'recentJobs',
            'recentTrainings',
            'stats'
        ));
    }
}