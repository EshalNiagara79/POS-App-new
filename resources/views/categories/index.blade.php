<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-[#314F05] leading-tight">Manajemen Kategori</h2>
                <p class="text-sm text-gray-600 mt-1">Kelola semua kategori produk Anda di sini</p>
            </div>
            <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] hover:shadow-lg hover:-translate-y-0.5 text-white font-semibold rounded-lg transition duration-150">
                <span>+</span> Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#FFFAF0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($message = Session::get('success'))
                <div class="mb-6 p-4 bg-[#E6F3D6] border-l-4 border-[#6B8E23] text-[#314F05] rounded-lg shadow-sm">
                    <p class="font-medium">✓ {{ $message }}</p>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg sm:rounded-2xl border border-[#F0E7DA]">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($categories->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left">
                                <thead class="text-xs text-white bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] uppercase font-semibold">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">No</th>
                                        <th scope="col" class="px-6 py-4">Nama Kategori</th>
                                        <th scope="col" class="px-6 py-4">Deskripsi</th>
                                        <th scope="col" class="px-6 py-4">Status</th>
                                        <th scope="col" class="px-6 py-4">Urutan</th>
                                        <th scope="col" class="px-6 py-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($categories as $key => $category)
                                        <tr class="bg-white hover:bg-[#FFFAF0] transition duration-150">
                                            <td class="px-6 py-4 font-medium text-gray-900">{{ ($categories->currentPage() - 1) * $categories->perPage() + $key + 1 }}</td>
                                            <td class="px-6 py-4 font-semibold text-[#314F05]">{{ $category->name }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ Str::limit($category->description, 50) }}</td>
                                            <td class="px-6 py-4">
                                                @if ($category->is_active)
                                                    <span class="inline-flex items-center px-3 py-1 bg-[#E6F3D6] text-[#6B8E23] text-xs font-semibold rounded-full">Aktif</span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 bg-gray-200 text-gray-700 text-xs font-semibold rounded-full">Nonaktif</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center text-gray-900 font-medium">{{ $category->sort_order }}</td>
                                            <td class="px-6 py-4">
                                                <div class="flex gap-3 justify-center">
                                                    <a href="{{ route('categories.edit', $category->id) }}" class="inline-flex items-center px-3 py-1.5 bg-[#FFD9DD] hover:bg-[#FFB3D9] text-[#FF5EA7] font-semibold rounded-lg text-sm transition duration-150">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-lg text-sm transition duration-150" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-8 border-t border-gray-200 pt-6">
                            <div class="flex justify-end">
                                {{ $categories->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-16">
                            <p class="text-gray-600 text-lg mb-4">Data kategori kosong</p>
                            <a href="{{ route('categories.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] text-white font-semibold rounded-lg hover:shadow-lg transition duration-150">
                                + Tambah Kategori Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
