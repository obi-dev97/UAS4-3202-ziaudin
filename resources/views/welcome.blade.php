@extends('layouts.app')

@section('content')

@php
    $heroEvent = $events->first();
@endphp

<!-- Hero Section -->
<section id="explore" class="max-w-7xl mx-auto px-6 py-20 flex flex-col lg:flex-row items-center gap-12">
    <div class="flex-1 space-y-8">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-[0.3em]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            HIGHLIGHT & RATING TERTINGGI
        </span>
        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black leading-tight">
            Lomba Poster
        </h1>
        <p class="text-xl text-slate-600 max-w-2xl leading-relaxed">
            Lomba Poster Hadiah Menarik Untuk 2 Poster Terbaik. Dapatkan kesempatan terbaik untuk menunjukkan kreativitas dan memenangkan penghargaan.
        </p>
        <div class="flex flex-wrap gap-4 items-center">
            <a href="#events" class="px-8 py-4 bg-indigo-600 text-white rounded-full font-bold text-lg shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition">
                Lihat Event Lain →
            </a>
            <span class="text-sm text-slate-500">Temukan event rekomendasi terbaru dan tiket paling favorit.</span>
        </div>
    </div>

    <div class="flex-1">
        <div class="relative rounded-[2rem] bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <div class="relative overflow-hidden">
                <img src="{{ $heroEvent && $heroEvent->poster_path && Storage::disk('public')->exists($heroEvent->poster_path) ? asset('storage/' . $heroEvent->poster_path) : 'https://placehold.co/600x400' }}"
                    alt="{{ $heroEvent->title ?? 'Event Highlight' }}" class="w-full h-96 object-cover">
                <div class="absolute top-5 left-5 bg-white/90 text-slate-700 px-4 py-2 rounded-full text-sm font-semibold uppercase tracking-[0.18em]">
                    Competition</div>
                <div class="absolute top-5 right-5 bg-slate-900 text-white px-3 py-2 rounded-full text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.945a1 1 0 00.95.69h4.15c.969 0 1.371 1.24.588 1.81l-3.36 2.44a1 1 0 00-.364 1.118l1.286 3.945c.3.921-.755 1.688-1.54 1.118l-3.36-2.44a1 1 0 00-1.175 0l-3.36 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.945a1 1 0 00-.364-1.118L2.363 9.372c-.783-.57-.38-1.81.588-1.81h4.15a1 1 0 00.95-.69l1.286-3.945z"/></svg>
                    5.0
                </div>
            </div>
            <div class="p-8 space-y-5">
                <div class="flex items-center gap-3 text-slate-500 text-sm">
                    <div class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 19.364A9 9 0 1119.364 5.12M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <span class="font-semibold">AmikomEventHub Official</span>
                </div>
                <div class="space-y-3">
                    <h2 class="text-3xl font-extrabold">{{ $heroEvent->title ?? 'Lomba Poster' }}</h2>
                    <p class="text-slate-500">{{ $heroEvent->description ? Str::limit($heroEvent->description, 110) : 'Ikuti acara terbaik dengan konsep desain poster yang menarik dan hadiah menggiurkan.' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm text-slate-600">
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="uppercase tracking-[0.18em] text-[10px] font-bold text-slate-400">Harga Tiket</p>
                        <p class="mt-2 text-lg font-bold text-indigo-600">Rp {{ number_format($heroEvent->price ?? 25000, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-4">
                        <p class="uppercase tracking-[0.18em] text-[10px] font-bold text-slate-400">Tanggal</p>
                        <p class="mt-2 text-lg font-bold">{{ $heroEvent ? \Carbon\Carbon::parse($heroEvent->date)->format('d M Y, H:i').' WIB' : '27 Jul 2026, 09:00 WIB' }}</p>
                    </div>
                </div>
                <a href="{{ $heroEvent ? route('events.show', $heroEvent->id) : '#events' }}" class="inline-flex items-center justify-center w-full px-6 py-4 bg-indigo-600 text-white rounded-full font-bold hover:bg-indigo-700 transition">
                    Pesan Tiket Ini →
                </a>
            </div>
        </div>
    </div>
</section>


    <!-- Events Grid -->
    <section id="events" class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>
                <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
            </div>
            <div class="flex gap-2">
                <button class="p-3 border rounded-xl hover:bg-white hover:shadow-md transition">Semua Kategori</button>
            </div>
        </div>
        <!-- Zona Menampilkan Grid List Event -->
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($events as $event)
        <div
            class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-300 overflow-hidden">
            <div class="relative overflow-hidden aspect-[3/4]">
                <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                             ? asset('storage/' . $event->poster_path)
                             : 'https://placehold.co/200x600' }}" alt="{{ $event->title }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div
                    class="absolute top-4 left-4 px-3 py-1 bg-white/90 backdrop-blur rounded-lg text-xs font-bold uppercase text-indigo-600">
                    {{ $event->category->name ?? '-' }}</div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2 group-hover:text-indigo-600 transition">{{ $event->title }}</h3>
                <div class="flex items-center gap-2 text-slate-500 text-sm mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->date)->format('d-m-Y H:i') }}</span>
                </div>
                <div class="flex justify-between items-center pt-4 border-t">
                    <span class="text-2xl font-black text-indigo-600">Rp {{ number_format($event->price, 0, ',', '.') }}</span>
                    <a href="{{ route('events.show', $event->id) }}"
                        class="px-5 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition">Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach


        

        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="max-w-7xl mx-auto px-6 py-20 bg-slate-50 rounded-[2rem] shadow-sm">
        <div class="flex flex-col lg:flex-row items-start justify-between gap-6 mb-10">
            <div>
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-xs font-bold uppercase tracking-[0.3em]">
                    ARSIP & PENILAIAN PESERTA
                </span>
                <h2 class="text-3xl font-extrabold mt-4 mb-2">Arsip & Ulasan Event Selesai</h2>
                <p class="text-slate-500 max-w-2xl">Penilaian dan skor rating dari para peserta yang telah mengikuti event sebelumnya.</p>
            </div>
            <a href="#" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-full font-semibold hover:bg-indigo-700 transition">Lihat Semua Ulasan →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($reviews as $review)
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-xl transition">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-slate-100 text-xs font-semibold uppercase tracking-[0.25em] text-slate-700">{{ $review->event->category->name ?? 'Event' }}</span>
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">{{ number_format($review->rating, 1) }} / 5.0</span>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ Str::limit($review->event->title ?? 'Event', 45) }}</h3>
                    <p class="text-sm text-slate-500 mb-4">{{ $review->event->title ? Str::limit($review->event->description ?? 'Belum ada deskripsi event.', 100) : 'Ulasan event yang menarik dan informatif untuk peserta.' }}</p>
                    <div class="flex items-center gap-2 text-slate-500 text-sm mb-4">
                        <span class="font-semibold">{{ $review->event->category->name ?? 'AmikomEventHub Official' }}</span>
                        <span>•</span>
                        <span>{{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}</span>
                    </div>
                    <div class="rounded-3xl bg-slate-50 p-4 mb-4">
                        <p class="text-slate-700 text-sm leading-6">“{{ $review->comment ?: 'Belum ada ulasan tertulis.' }}”</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-[0.2em] text-slate-400 font-semibold">{{ $review->comment ? $review->comment !== '' ? '1 Ulasan Masuk' : '0 Ulasan Masuk' : '0 Ulasan Masuk' }}</span>
                        <a href="{{ $review->event ? route('events.show', $review->event->id) : '#events' }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-2xl text-sm font-semibold hover:bg-indigo-700 transition">Lihat Semua Ulasan</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-10 text-center text-slate-500">
                    Belum ada ulasan event untuk ditampilkan saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Partners Grid -->
    <section class="max-w-7xl mx-auto px-6 py-20">
        <div class="flex flex-col lg:flex-row items-start justify-between gap-6 mb-10">
            <div>
                <h2 class="text-3xl font-extrabold mb-2">Partner Resmi AmikomEventHub</h2>
                <p class="text-slate-500">Partner yang mendukung platform kami untuk menghadirkan event berkualitas.</p>
            </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($partners as $partner)
                <div class="bg-white border border-slate-200 rounded-3xl p-6 flex flex-col items-center gap-4 text-center shadow-sm hover:shadow-lg transition">
                    <div class="w-24 h-24 rounded-3xl overflow-hidden bg-slate-100 flex items-center justify-center">
                        <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="max-h-full max-w-full object-contain">
                    </div>
                    <p class="font-bold text-slate-900">{{ $partner->name }}</p>
                </div>
            @endforeach
        </div>
    </section>

@endsection