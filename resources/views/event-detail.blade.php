@extends('layouts.app')

@section('title', 'Detail Event - ' . $event->title)

@section('content')
<main class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
    <!-- Left: Poster -->
    <div class="lg:col-span-1">
        <div class="sticky top-20 space-y-6">
            <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path)) ? asset('storage/' . $event->poster_path) : 'https://placehold.co/200x600' }}" alt="{{ $event->title }}" class="w-full rounded-[2.5rem] shadow-2xl border-8 border-white object-cover aspect-[3/4]">
            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <h4 class="font-bold mb-4">Penyelenggara</h4>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">AH</div>
                    <div>
                        <p class="font-bold text-slate-800">AmikomEventHub</p>
                        <p class="text-xs text-slate-500">Verified Organizer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Details -->
    <div class="lg:col-span-2 space-y-10">
        <div class="space-y-4">
            <span class="px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">{{ $event->category->name ?? '-' }}</span>
            <h1 class="text-4xl md:text-5xl font-black leading-tight">{{ $event->title }}</h1>
            <div class="flex flex-wrap gap-6 text-slate-500 font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>{{ $event->location }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ number_format($averageRating, 1) }} / 5 • {{ $reviewCount }} ulasan</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="rounded-[2rem] bg-white border border-slate-200 p-8 shadow-sm">
                <p class="text-slate-500 uppercase tracking-[0.2em] text-xs font-bold mb-4">Harga Tiket</p>
                <h2 class="text-4xl font-black text-indigo-600">Rp {{ number_format($event->price, 0, ',', '.') }}</h2>
                <p class="text-slate-500 mt-4">Sisa stok: <span class="font-bold text-slate-900">{{ $event->stock }} tiket</span></p>
            </div>
            <div class="rounded-[2rem] bg-white border border-slate-200 p-8 shadow-sm">
                <p class="text-slate-500 uppercase tracking-[0.2em] text-xs font-bold mb-4">Partisipan</p>
                <h2 class="text-3xl font-black">{{ $reviewCount > 0 ? $reviewCount * 10 : 0 }}+</h2>
                <p class="text-slate-500 mt-4">Direspon oleh peserta yang sudah menghadiri event ini.</p>
            </div>
            <div class="rounded-[2rem] bg-white border border-slate-200 p-8 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-slate-500 uppercase tracking-[0.2em] text-xs font-bold mb-4">Partner</p>
                    <p class="text-3xl font-black">AmikomEventHub</p>
                </div>
                <a href="{{ route('checkout.create', $event->id) }}" class="mt-6 inline-flex items-center justify-center rounded-3xl bg-indigo-600 px-8 py-4 text-white font-black hover:bg-indigo-700 transition">Pesan Sekarang</a>
            </div>
        </div>

        <div class="rounded-[2rem] bg-white border border-slate-200 p-10 shadow-sm">
            <h3 class="text-2xl font-black mb-6">Deskripsi Event</h3>
            <p class="text-slate-600 leading-relaxed">{{ $event->description }}</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-[2rem] bg-white border border-slate-200 p-8 shadow-sm">
                <h4 class="font-bold mb-4">Kebijakan Tiket</h4>
                <ul class="space-y-3 text-slate-600">
                    <li class="flex gap-3 items-start"><span class="mt-1 text-indigo-600">•</span> E-Ticket akan dikirim setelah pembayaran berhasil.</li>
                    <li class="flex gap-3 items-start"><span class="mt-1 text-indigo-600">•</span> Pastikan membawa identitas pada hari acara.</li>
                    <li class="flex gap-3 items-start"><span class="mt-1 text-indigo-600">•</span> Refund tidak tersedia kecuali ada kebijakan penyelenggara.</li>
                </ul>
            </div>
            <div class="xl:col-span-2 rounded-[2rem] bg-white border border-slate-200 p-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="text-xl font-black">Ulasan Peserta</h4>
                        <p class="text-slate-500">{{ $reviewCount }} ulasan terbaru untuk acara ini.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-100 text-amber-700 text-sm font-semibold">{{ number_format($averageRating, 1) }} / 5</div>
                </div>
                <div class="space-y-4">
                    @forelse($reviews as $review)
                        <div class="rounded-3xl bg-slate-50 p-6">
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $review->user->name ?? $review->customer_name }}</p>
                                    <p class="text-slate-500 text-sm">{{ $review->created_at->format('d M Y') }}</p>
                                </div>
                                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-amber-100 text-amber-700 font-bold">{{ $review->rating }} / 5</span>
                            </div>
                            <p class="text-slate-600 leading-relaxed">{{ $review->comment ?: 'Tidak ada komentar tambahan.' }}</p>
                        </div>
                    @empty
                        <div class="rounded-3xl bg-slate-50 p-8 text-center text-slate-500">Belum ada ulasan untuk event ini.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rounded-[2rem] bg-white border border-slate-200 p-10 shadow-sm">
            <h3 class="text-2xl font-black mb-4">Tinggalkan Ulasan</h3>
            <p class="text-slate-500 mb-6">Berikan penilaian dan komentar Anda setelah mengikuti acara.</p>
            <form action="{{ route('events.reviews.store', $event->id) }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Rating</label>
                    <select name="rating" class="w-full rounded-3xl border border-slate-200 px-5 py-4 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} Stars</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Komentar</label>
                    <textarea name="comment" rows="4" class="w-full rounded-3xl border border-slate-200 px-5 py-4 bg-slate-50 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" placeholder="Kesan Anda tentang acara ini..."></textarea>
                </div>
                @guest
                    <div class="space-y-4 p-6 rounded-3xl bg-amber-50 border border-amber-100">
                        <p class="font-semibold text-amber-800">Masuk untuk menyimpan nama Anda</p>
                        <p class="text-slate-600">Jika tidak masuk, nama Anda akan tercantum sebagai 'Guest'.</p>
                    </div>
                @else
                    <input type="hidden" name="customer_name" value="{{ auth()->user()->name }}">
                @endguest
                <button type="submit" class="w-full py-4 rounded-3xl bg-indigo-600 text-white font-black hover:bg-indigo-700 transition">Kirim Ulasan</button>
            </form>
        </div>
    </div>
</main>
@endsection
