<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(): View
    {
        $jobs = Job::with(['creator', 'applications'])
            ->where('status', 'active')
            ->latest()
            ->paginate(10);

        $availableWorkers = Employee::with('user')
            ->where('is_available', true)
            ->get();

        return view('jobs.index', compact('jobs', 'availableWorkers'));
    }

    public function apply(Request $request, Job $job): RedirectResponse
    {
        abort_unless($job->status === 'active', 404);

        $employee = auth()->user()->isEmployee() ? auth()->user()->employee : null;

        if (!$employee) {
            return auth()->user()->isEmployee()
                ? redirect()->route('employee.profile')->with('error', 'Complétez votre profil avant de postuler.')
                : back()->with('error', 'Vous devez être un travailleur pour postuler.');
        }

        $existing = JobApplication::where('job_listing_id', $job->id)
            ->where('employee_id', $employee->id)
            ->exists();

        if ($existing) {
            return back()->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ]);

        JobApplication::create([
            'job_listing_id' => $job->id,
            'employee_id' => $employee->id,
            'cover_letter' => $request->cover_letter,
        ]);

        return back()->with('success', 'Candidature envoyée avec succès.');
    }
}
