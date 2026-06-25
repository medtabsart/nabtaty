<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function dashboard(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'total_orders' => Order::where('user_id', auth()->id())->count(),
            'pending_orders' => Order::where('user_id', auth()->id())->where('status', 'pending')->count(),
        ];

        return view('client.dashboard', compact('orders', 'stats'));
    }

    public function profile(): View
    {
        $client = auth()->user()->client;
        return view('client.profile', compact('client'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $user = auth()->user();
        $user->update(['name' => $request->name]);

        $user->client()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
            ]
        );

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function orders(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('details.product')
            ->latest()
            ->paginate(10);

        return view('client.orders', compact('orders'));
    }

    public function viewOrder($id): View
    {
        $order = Order::where('user_id', auth()->id())
            ->with('details.product')
            ->findOrFail($id);

        return view('client.order-show', compact('order'));
    }

    public function cancelOrder($id): RedirectResponse
    {
        $order = Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Commande annulée avec succès.');
    }
}
