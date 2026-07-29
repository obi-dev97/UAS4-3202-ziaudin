@extends('layouts.app')

@section('title', 'Checkout - ' . $event->title)

@section('content')
<main class="max-w-6xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1 bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) ? asset('storage/' . $event->poster_path) : 'https://placehold.co/600x400' }}" alt="{{ $event->title }}" class="w-full h-72 object-cover">
            <div class="p-8 space-y-4">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-[0.3em]">Rincian Event</span>
                <h1 class="text-3xl font-black">{{ $event->title }}</h1>
                <p class="text-slate-500 leading-relaxed">{{ $event->description }}</p>

                <div class="grid gap-4 mt-6">
                    <div class="rounded-3xl bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400 mb-2">Tanggal & Waktu</p>
                        <p class="font-bold text-slate-800">{{ $event->date->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400 mb-2">Lokasi</p>
                        <p class="font-bold text-slate-800">{{ $event->location }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400 mb-2">Sisa Tiket</p>
                        <p class="font-bold text-slate-800">{{ $event->stock }} tiket</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-10">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        <p class="text-slate-400 uppercase tracking-[0.25em] text-xs font-bold">Checkout Pembelian</p>
                        <h2 class="text-3xl font-black">Lengkapi data Anda</h2>
                    </div>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-50 text-slate-600 text-sm font-semibold">
                        {{ $event->price === 0 ? 'Event Gratis' : 'Biaya tiket berlaku' }}
                    </span>
                </div>

                @if(session('error'))
                    <div class="mb-6 rounded-3xl bg-rose-50 border border-rose-100 p-4 text-rose-700">{{ session('error') }}</div>
                @endif

                <form action="{{ route('checkout.store', $event->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Lengkap</label>
                            <input name="customer_name" type="text" value="{{ old('customer_name', $user->name ?? '') }}" class="w-full px-5 py-4 rounded-3xl border border-slate-200 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email Aktif</label>
                            <input name="customer_email" type="email" value="{{ old('customer_email', $user->email ?? '') }}" class="w-full px-5 py-4 rounded-3xl border border-slate-200 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                        </div>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nomor Telepon</label>
                            <input name="customer_phone" type="text" value="{{ old('customer_phone', $user->phone ?? '') }}" class="w-full px-5 py-4 rounded-3xl border border-slate-200 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Kode Kupon (opsional)</label>
                            <input name="coupon_code" type="text" value="{{ old('coupon_code') }}" placeholder="Masukkan kode kupon" class="w-full px-5 py-4 rounded-3xl border border-slate-200 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-500">Harga tiket</span>
                            <span class="font-black text-slate-900">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-500">Biaya layanan</span>
                            <span class="font-bold text-slate-900">Rp {{ $event->price === 0 ? 0 : 5000 }}</span>
                        </div>
                        <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                            <span class="text-slate-500 uppercase tracking-[0.2em] text-xs font-bold">Total Bayar</span>
                            <span class="text-3xl font-black text-indigo-600">Rp {{ number_format($event->price === 0 ? 0 : $event->price + 5000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-5 rounded-3xl bg-indigo-600 text-white text-xl font-black hover:bg-indigo-700 transition">{{ $event->price === 0 ? 'Konfirmasi Tiket Gratis' : 'Lanjut ke Pembayaran' }}</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-[2rem] bg-white border border-slate-200 shadow-sm p-8">
                    <h3 class="text-xl font-bold mb-4">Info Tambahan</h3>
                    <ul class="space-y-4 text-slate-600">
                        <li class="flex gap-3 items-start">
                            <span class="mt-1 text-indigo-600">•</span>
                            <p>Pastikan data pemesanan sesuai dengan identitas Anda.</p>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="mt-1 text-indigo-600">•</span>
                            <p>E-Ticket akan dikirim ke email yang Anda masukkan.</p>
                        </li>
                        <li class="flex gap-3 items-start">
                            <span class="mt-1 text-indigo-600">•</span>
                            <p>Jika event gratis, tiket langsung dikonfirmasi tanpa pembayaran.</p>
                        </li>
                    </ul>
                </div>
                <div class="rounded-[2rem] bg-white border border-slate-200 shadow-sm p-8">
                    <h3 class="text-xl font-bold mb-4">Pertanyaan Umum</h3>
                    <div class="space-y-4 text-slate-600">
                        <p class="font-semibold">Apa yang terjadi jika tiket habis?</p>
                        <p class="text-sm">Sistem akan menolak checkout jika event sudah penuh.</p>
                        <p class="font-semibold">Bagaimana cara menggunakan kupon?</p>
                        <p class="text-sm">Masukkan kode kupon yang valid pada kolom di atas sebelum check-out.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
