<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="font-semibold text-2xl text-[#314F05] leading-tight">Dashboard</h2>
            <p class="text-sm text-[#6B8E23]">Ringkasan cepat untuk {{ $roleLabel }}.</p>
        </div>
    </x-slot>

    <div class="py-12 bg-[#FFFAF0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="rounded-[2rem] border border-[#F0E7DA] bg-white/95 shadow-[0_30px_60px_rgba(107,142,35,0.08)] p-8">
                <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-[#6B8E23] font-semibold">Selamat datang</p>
                        <h1 class="mt-4 text-3xl font-semibold text-[#314F05] sm:text-4xl">Halo, {{ $user->name }}</h1>
                
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-[#6B8E23] to-[#8FBC8F] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5">Kelola Kategori</a>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-[#FFB3D9] bg-[#FFB3D9] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:-translate-y-0.5">Kelola Produk</a>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-[1.75rem] border border-[#E9F3DA] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6B8E23]">Kategori</p>
                    <p class="mt-4 text-4xl font-semibold text-[#314F05]">{{ $stats['categories'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">Total kategori aktif dan nonaktif.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#F9DEE8] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#FF5EA7]">Produk</p>
                    <p class="mt-4 text-4xl font-semibold text-[#314F05]">{{ $stats['products'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">Jumlah produk yang tersedia di sistem Anda.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#E9F3DA] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6B8E23]">Pelanggan</p>
                    <p class="mt-4 text-4xl font-semibold text-[#314F05]">{{ $stats['customers'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">Total profil pelanggan yang tersimpan.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#F9DEE8] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#FF5EA7]">Transaksi</p>
                    <p class="mt-4 text-4xl font-semibold text-[#314F05]">{{ $stats['transactions'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">Semua transaksi penjualan tercatat di sistem.</p>
                </div>
                <div class="rounded-[1.75rem] border border-[#E9F3DA] bg-white p-6 shadow-sm lg:col-span-2">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#6B8E23]">Stok Rendah</p>
                    <p class="mt-4 text-4xl font-semibold text-[#314F05]">{{ $stats['lowStock'] }}</p>
                    <p class="mt-2 text-sm text-gray-500">Produk yang perlu dicek ulang karena stok sudah mendekati ambang reorder.</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
                <div class="rounded-[2rem] border border-[#F0E7DA] bg-white p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-[#6B8E23] font-semibold">Ringkasan Cepat</p>
                            <h2 class="mt-3 text-2xl font-semibold text-[#314F05]">Statistik mingguan Anda</h2>
                        </div>
                    </div>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-[#FFFAF0] p-5">
                            <p class="text-sm text-[#6B8E23] font-semibold">Target Pertumbuhan</p>
                            <p class="mt-4 text-3xl font-semibold text-[#314F05]">+12%</p>
                            <p class="mt-2 text-sm text-gray-500">Perbandingan dengan minggu lalu.</p>
                        </div>
                        <div class="rounded-3xl bg-[#FFF0F7] p-5">
                            <p class="text-sm text-[#FF5EA7] font-semibold">Customer Baru</p>
                            <p class="mt-4 text-3xl font-semibold text-[#314F05]">8</p>
                            <p class="mt-2 text-sm text-gray-500">Pelanggan baru yang ditambahkan.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-[#F3F0E8] bg-white p-6 shadow-xl">
                    <p class="text-sm uppercase tracking-[0.2em] text-[#FF5EA7] font-semibold">Produk Favorit</p>
                    <h2 class="mt-3 text-2xl font-semibold text-[#314F05]">Rangkuman fitur utama</h2>
                    <ul class="mt-6 space-y-4 text-gray-600">
                        <li class="rounded-3xl bg-[#FFF0F7] p-4">• Manajemen kategori dan produk dari satu dashboard</li>
                        <li class="rounded-3xl bg-[#FFFAF0] p-4">• Pantau transaksi terbaru dan status pembayaran</li>
                        <li class="rounded-3xl bg-[#EFF8E5] p-4">• Deteksi produk stok rendah untuk reorder lebih cepat</li>
                    </ul>
                </div>
            </div>

            <div class="rounded-[2rem] border border-[#F0E7DA] bg-white p-6 shadow-xl">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold text-[#314F05]">Transaksi Terbaru</h2>
                        <p class="mt-2 text-sm text-gray-500">Lima transaksi terakhir yang tercatat dalam sistem.</p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-[#E6F3D6] px-4 py-2 text-sm font-semibold text-[#6B8E23]">{{ $recentTransactions->count() }} transaksi</span>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-[#FFFAF0] text-gray-700">
                            <tr>
                                <th class="px-4 py-3 font-semibold">No.</th>
                                <th class="px-4 py-3 font-semibold">Transaksi</th>
                                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                                <th class="px-4 py-3 font-semibold">Total</th>
                                <th class="px-4 py-3 font-semibold">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($recentTransactions as $transaction)
                                <tr>
                                    <td class="px-4 py-4 text-gray-700">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-4 font-medium text-[#314F05]">{{ $transaction->transaction_number }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $transaction->customer?->name ?? 'Umum' }}</td>
                                    <td class="px-4 py-4 text-[#6B8E23] font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 text-gray-500">{{ $transaction->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-6 text-center text-gray-500" colspan="5">Belum ada transaksi terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
