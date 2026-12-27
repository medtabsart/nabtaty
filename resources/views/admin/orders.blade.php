@extends('partials.page')
@section('heading', 'Commandes')
@section('nav') @include('partials.admin-nav') @endsection
@section('body')
@forelse($orders as $order)
    <div class="bg-white rounded-lg shadow-md p-4 mb-4">
        <div class="flex flex-wrap justify-between gap-3">
            <div>
                <p class="font-bold">Commande #{{ $order->id }} — {{ $order->user->name ?? '—' }} @include('partials.status', ['status' => $order->status])</p>
                <p class="text-sm text-gray-500">{{ $order->shipping_address }}, {{ $order->shipping_city }} · {{ $order->shipping_phone }}</p>
                <p class="text-sm text-gray-600">{{ $order->details->map(fn($d) => ($d->product->name ?? '?') . ' × ' . $d->quantity)->join(', ') }}</p>
                <p class="font-semibold text-[#2e7d32]">{{ number_format((float) $order->total, 2) }} MAD</p>
            </div>
            @if($order->status !== 'cancelled')
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex gap-2 items-start">
                    @csrf @method('PUT')
                    <select name="status" class="border rounded px-2 py-2">
                        @foreach(\App\Models\Order::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn-primary">Enregistrer</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <p class="bg-white rounded-lg shadow-md p-12 text-center text-gray-500">Aucune commande.</p>
@endforelse
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
