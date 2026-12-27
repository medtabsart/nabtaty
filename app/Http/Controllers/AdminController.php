<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Order;
use App\Models\Product;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role' => ['required', 'string', 'in:client,seller,employee,admin'],
        ]);

        if ($user->is(auth()->user())) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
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

    public function approveProduct(Product $product): RedirectResponse
    {
        $product->update(['status' => 'active']);

        return back()->with('success', 'Produit approuvé avec succès.');
    }

    public function rejectProduct(Product $product): RedirectResponse
    {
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
            'video_url' => ['nullable', 'string', 'url', function ($attribute, $value, $fail) {
                if (!getYoutubeId($value)) {
                    $fail('Le lien doit être une vidéo YouTube valide.');
                }
            }],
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

    public function deleteTraining(Training $training): RedirectResponse
    {
        $training->delete();

        return back()->with('success', 'Formation supprimée avec succès.');
    }

    public function complaints(): View
    {
        $complaints = Complaint::with('user')->latest()->paginate(20);
        return view('admin.complaints', compact('complaints'));
    }

    public function resolveComplaint(Complaint $complaint): RedirectResponse
    {
        $complaint->update(['status' => 'resolved']);

        return back()->with('success', 'Réclamation résolue.');
    }

    public function categories(): View
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Category::create($data + ['slug' => Str::slug($data['name']) ?: null]);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }

    public function jobs(): View
    {
        $jobs = Job::with('applications.employee.user')->latest()->paginate(10);
        return view('admin.jobs', compact('jobs'));
    }

    public function storeJob(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
        ]);

        Job::create($data + ['created_by' => auth()->id(), 'status' => 'active']);

        return back()->with('success', 'Offre publiée.');
    }

    public function toggleJob(Job $job): RedirectResponse
    {
        $job->update(['status' => $job->status === 'active' ? 'closed' : 'active']);

        return back()->with('success', 'Statut de l\'offre mis à jour.');
    }

    public function deleteJob(Job $job): RedirectResponse
    {
        $job->delete();

        return back()->with('success', 'Offre supprimée.');
    }

    public function updateApplication(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:accepted,rejected']]);

        $application->update($data);

        return back()->with('success', 'Candidature mise à jour.');
    }

    public function orders(): View
    {
        $orders = Order::with(['user', 'details.product'])->latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Une commande annulée ne peut plus être modifiée.');
        }

        $data['status'] === 'cancelled' ? $order->cancel() : $order->update($data);

        return back()->with('success', 'Commande mise à jour.');
    }
}
