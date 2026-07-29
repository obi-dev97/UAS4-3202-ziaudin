@extends('layouts.app')

@section('title', 'Dashboard Member')

@section('content')
<main class="max-w-6xl mx-auto px-6 py-20">
    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-10">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 mb-10">
            <div>
                <h1 class="text-4xl font-black">Halo, {{ auth()->user()->name }}!</h1>
                <p class="text-slate-500 mt-2">Lihat status tiket dan histori pembelian Anda di sini.</p>
            </div>
            <form action="{{ route('member.logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-6 py-3 bg-rose-600 text-white rounded-2xl font-bold hover:bg-rose-700 transition">Keluar</button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6">
                <h2 class="text-lg font-bold mb-3">Akun Member</h2>
                <p class="text-slate-600"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <p class="text-slate-600 mt-2"><strong>Nomor Telepon:</strong> {{ auth()->user()->phone ?? 'Belum terisi' }}</p>
                <p class="text-slate-600 mt-2"><strong>Peran:</strong> {{ ucfirst(auth()->user()->role) }}</p>
            </div>
            <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6">
                <h2 class="text-lg font-bold mb-3">Pesanan Terakhir</h2>
                <p class="text-slate-600">{{ $transactions->count() }} transaks i ditemukan.</p>
            </div>
            <div class="rounded-3xl border border-slate-100 bg-slate-50 p-6">
                <h2 class="text-lg font-bold mb-3">Tips</h2>
                <p class="text-slate-600">Pastikan email di akun Anda sama dengan email pemesanan tiket untuk riwayat yang konsisten.</p>
            </div>
        </div>

        <section class="space-y-6">
            <h2 class="text-2xl font-black">Riwayat Transaksi</h2>
            @if($transactions->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-200 bg-slate-50 p-12 text-center text-slate-500">
                    Belum ada transaksi ditemukan. Pesan tiket sekarang untuk memulai.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($transactions as $transaction)
                        <div class="rounded-3xl border border-slate-200 p-6 bg-white shadow-sm">
                            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                                <div>
                                    <p class="text-slate-500 text-sm">Order ID: {{ $transaction->order_id }}</p>
                                    <h3 class="text-xl font-bold">{{ $transaction->event->title ?? 'Event Terhapus' }}</h3>
                                    <p class="text-slate-500 mt-1">{{ $transaction->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-slate-400 text-sm">Status</p>
                                    <span class="inline-flex px-4 py-2 rounded-full text-sm font-bold {{ $transaction->status === 'success' || $transaction->status === 'settlement' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ ucfirst($transaction->status) }}</span>
                                </div>
                            </div>
                            <div class="mt-4 flex flex-wrap gap-4 text-slate-600">
                                <p><strong>Total:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                                <p><strong>Email:</strong> {{ $transaction->customer_email }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</main>
@endsection
