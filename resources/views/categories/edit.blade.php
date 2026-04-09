<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-[#314F05] leading-tight">Edit Kategori</h2>
    </x-slot>

    <div class="py-12 bg-[#FFFAF0] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl border border-[#F0E7DA]">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Kategori -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Nama Kategori
                            </label>
                            <input type="text" name="name" id="name" 
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('name') border-red-500 @enderror"
                                   value="{{ old('name', $category->name) }}" placeholder="Contoh: Elektronik" required>
                            @error('name')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Deskripsi
                            </label>
                            <textarea name="description" id="description" rows="4"
                                      class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('description') border-red-500 @enderror"
                                      placeholder="Tuliskan deskripsi kategori...">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Gambar -->
                        <div>
                            <label for="image" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Gambar Kategori
                            </label>
                            @if ($category->image)
                                <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <p class="text-xs text-gray-600 mb-2 font-medium">Gambar Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-32 w-32 object-cover rounded-lg border-2 border-[#6B8E23]">
                                </div>
                            @endif
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('image') border-red-500 @enderror">
                            @error('image')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Urutan -->
                        <div>
                            <label for="sort_order" class="block text-sm font-semibold text-[#314F05] mb-2">
                                Urutan Tampil
                            </label>
                            <input type="number" name="sort_order" id="sort_order" min="0"
                                   class="w-full px-4 py-3 border border-[#E0E0E0] rounded-lg focus:border-[#6B8E23] focus:ring-[#6B8E23] dark:bg-gray-700 dark:text-white transition @error('sort_order') border-red-500 @enderror"
                                   value="{{ old('sort_order', $category->sort_order) }}">
                            @error('sort_order')
                                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Aktif -->
                        <div class="flex items-center gap-3 p-4 bg-[#EFF8E5] rounded-lg border border-[#D3E8B8]">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="rounded border-gray-300 text-[#6B8E23] shadow-sm focus:ring-[#6B8E23]" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="text-sm font-medium text-[#314F05]">
                                Kategori Aktif
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] text-white font-semibold rounded-lg hover:shadow-lg hover:-translate-y-0.5 transition duration-150">
                                Update Kategori
                            </button>
                            <a href="{{ route('categories.index') }}" class="flex-1 inline-flex items-center justify-center px-6 py-3 border-2 border-[#6B8E23] text-[#6B8E23] font-semibold rounded-lg hover:bg-[#FFFAF0] transition duration-150">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
