<form method="POST" action="{{ route('client.complaints.store') }}" class="bg-white rounded-lg shadow-md p-6 space-y-3">
    @csrf
    <h2 class="font-bold">Faire une réclamation</h2>
    @isset($orderId)<input type="hidden" name="order_id" value="{{ $orderId }}">@endisset
    <input name="subject" value="{{ old('subject') }}" placeholder="Sujet" required class="w-full border rounded-lg px-3 py-2">
    <textarea name="message" rows="3" placeholder="Votre message" required class="w-full border rounded-lg px-3 py-2">{{ old('message') }}</textarea>
    <button class="btn-primary">Envoyer</button>
</form>
