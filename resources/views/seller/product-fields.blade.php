<input name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Nom du produit" required class="w-full border rounded-lg px-3 py-2">
<textarea name="description" rows="4" placeholder="Description" class="w-full border rounded-lg px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
<div class="grid grid-cols-2 gap-3">
    <label class="text-sm">Prix (MAD)<input name="price" type="number" step="0.01" min="0" required value="{{ old('price', $product->price ?? '') }}" class="w-full border rounded-lg px-3 py-2"></label>
    <label class="text-sm">Stock<input name="stock" type="number" min="0" required value="{{ old('stock', $product->stock ?? '') }}" class="w-full border rounded-lg px-3 py-2"></label>
</div>
<select name="category_id" class="w-full border rounded-lg px-3 py-2">
    <option value="">Sans catégorie</option>
    @foreach($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? null) == $category->id)>{{ $category->name }}</option>
    @endforeach
</select>
<label class="block text-sm">Images (2 Mo max chacune)<input type="file" name="images[]" multiple accept="image/*" class="w-full border rounded-lg p-2"></label>
