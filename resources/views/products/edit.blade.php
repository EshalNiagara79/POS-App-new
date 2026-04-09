<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-[#314F05] leading-tight">Edit Produk</h2>
    </x-slot>

    <div class="py-12 bg-[#FFFAF0] min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl border border-[#F0E7DA]">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Kategori -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Kategori
                            </label>
                            <select name="category_id" id="category_id" 
                                    class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('category_id') border-red-500 @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Produk -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Nama Produk
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('name') border-red-500 @enderror"
                                   value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="block text-sm font-semibold text-[#314F05] mb-2">
                                SKU (Stock Keeping Unit)
                            </label>
                            <input type="text" name="sku" id="sku" 
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('sku') border-red-500 @enderror"
                                   value="{{ old('sku', $product->sku) }}" required>
                            @error('sku')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Deskripsi Produk
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('description') border-red-500 @enderror"
                                      placeholder="Tuliskan deskripsi lengkap produk...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga dan Biaya -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="price" class="block text-sm font-semibold text-[#314F05] mb-2">
                                    Harga Jual
                                </label>
                                <input type="number" name="price" id="price" step="0.01" min="0"
                                       class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('price') border-red-500 @enderror"
                                       value="{{ old('price', $product->price) }}" required>
                                @error('price')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="cost" class="block text-sm font-semibold text-[#314F05] mb-2">
                                    Biaya/Harga Beli
                                </label>
                                <input type="number" name="cost" id="cost" step="0.01" min="0"
                                       class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('cost') border-red-500 @enderror"
                                       value="{{ old('cost', $product->cost) }}">
                                @error('cost')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Stok dan Reorder -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="stock" class="block text-sm font-semibold text-[#314F05] mb-2">
                                    Stok
                                </label>
                                <input type="number" name="stock" id="stock" min="0"
                                       class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('stock') border-red-500 @enderror"
                                       value="{{ old('stock', $product->stock) }}" required>
                                @error('stock')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="reorder_level" class="block text-sm font-semibold text-[#314F05] mb-2">
                                    Level Pemesanan Ulang
                                </label>
                                <input type="number" name="reorder_level" id="reorder_level" min="0"
                                       class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('reorder_level') border-red-500 @enderror"
                                       value="{{ old('reorder_level', $product->reorder_level) }}" required>
                                @error('reorder_level')
                                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Gambar -->
                        <div>
                            <label for="image" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Gambar Produk
                            </label>
                            @if ($product->image)
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <p class="text-xs text-gray-600 mb-2 font-medium">Gambar Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-32 w-32 object-cover rounded-lg border-2 border-[#6B8E23]">
                                </div>
                            @endif
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('image') border-red-500 @enderror">
                            @error('image')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Aktif -->
                        <div class="flex items-center gap-3 p-4 bg-[#EFF8E5] rounded-lg border border-[#D3E8B8]">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="rounded border-gray-300 text-[#6B8E23] shadow-sm focus:ring-[#6B8E23]" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="text-sm font-medium text-[#314F05]">
                                Produk Aktif
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] text-white font-semibold rounded-lg hover:shadow-lg hover:-translate-y-0.5 transition duration-150">
                                Update Produk
                            </button>
                            <a href="{{ route('products.index') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 border-2 border-[#6B8E23] text-[#6B8E23] font-semibold rounded-lg hover:bg-[#FFFAF0] transition duration-150">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
