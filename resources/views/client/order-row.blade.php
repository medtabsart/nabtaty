<a href="{{ route('client.order.show', $order) }}" class="flex justify-between gap-3 bg-white rounded-lg shadow p-4 mb-2 hover:shadow-md">
    <span>Commande #{{ $order->id }} · {{ $order->created_at->format('d/m/Y') }}</span>
    <span>{{ number_format((float) $order->total, 2) }} MAD @include('partials.status', ['status' => $order->status])</span>
</a>
