<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Product;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'pending_products' => Product::where('status', 'pending')->count(),
            'total_complaints' => Complaint::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users(): View
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'string', 'in:client,seller,employee,admin'],
        ]);

        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function deleteUser($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->isAdmin()) {
            return back()->with('error', 'Impossible de supprimer un administrateur.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function pendingProducts(): View
    {
        $products = Product::with(['seller', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.products', compact('products'));
    }

    public function approveProduct($id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'active']);

        return back()->with('success', 'Produit approuvé avec succès.');
    }

    public function rejectProduct($id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'rejected']);

        return back()->with('success', 'Produit rejeté.');
    }

    public function trainings(): View
    {
        $trainings = Training::with('creator')->latest()->paginate(20);
        return view('admin.trainings', compact('trainings'));
    }

    public function createTraining(): View
    {
        return view('admin.trainings-create');
    }

    public function storeTraining(Request $request): RedirectResponse
    {
        $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'string', 'url'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
        ]);

        Training::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'video_url' => $request->video_url,
            'thumbnail' => $request->thumbnail,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.trainings')->with('success', 'Formation créée avec succès.');
    }

    public function deleteTraining($id): RedirectResponse
    {
        Training::findOrFail($id)->delete();

        return back()->with('success', 'Formation supprimée avec succès.');
    }

    public function complaints(): View
    {
        $complaints = Complaint::with('user')->latest()->paginate(20);
        return view('admin.complaints', compact('complaints'));
    }

    public function resolveComplaint($id): RedirectResponse
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => 'resolved']);

        return back()->with('success', 'Réclamation résolue.');
    }
}
