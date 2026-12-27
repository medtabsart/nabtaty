<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function dashboard(): View
    {
        $employee = auth()->user()->employee;

        $stats = [
            'total_applications' => JobApplication::where('employee_id', $employee?->id)->count(),
            'pending_applications' => JobApplication::where('employee_id', $employee?->id)->where('status', 'pending')->count(),
        ];

        return view('employee.dashboard', compact('stats'));
    }

    public function profile(): View
    {
        $employee = auth()->user()->employee;
        return view('employee.profile', compact('employee'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'profession' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'string', 'max:2000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $user = auth()->user();
        $user->update(['name' => $request->name]);

        $user->employee()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'profession' => $request->profession,
                'salary' => $request->salary,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'skills' => $request->skills,
                'is_available' => $request->boolean('is_available'),
            ]
        );

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function applications(): View
    {
        $employee = auth()->user()->employee;

        $applications = JobApplication::where('employee_id', $employee?->id ?? 0)
                ->with('jobListing.creator')
                ->latest()
                ->paginate(10);

        return view('employee.applications', compact('applications'));
    }
}
