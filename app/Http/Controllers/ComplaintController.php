<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $complaints = Complaint::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('complaints.index', compact('complaints'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'order_id' => ['nullable', Rule::exists('orders', 'id')->where('user_id', auth()->id())],
        ]);

        Complaint::create([
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Réclamation soumise avec succès.');
    }
}
