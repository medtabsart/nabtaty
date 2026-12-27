<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @foreach($items as $label => $value)
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-3xl font-bold text-[#2e7d32]">{{ $value }}</div>
            <p class="text-gray-600 text-sm">{{ $label }}</p>
        </div>
    @endforeach
</div>
