<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['creator', 'applications'])->latest()->paginate(10);
        $availableWorkers = collect();

        return view('jobs.index', compact('jobs', 'availableWorkers'));
    }

    public function apply(Request $request, $id)
    {
        //
    }
}
