@extends('layouts.app')

@section('title', 'Partner AmikomEventHub')

@section('content')
<main class="max-w-6xl mx-auto px-6 py-20">
    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-10">
            <div>
                <h1 class="text-4xl font-black">Partner AmikomEventHub</h1>
                <p class="text-slate-500 mt-3">Temukan partner resmi yang mendukung acara terbaik di platform kami.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('partner.create') }}" class="inline-flex items-center justify-center rounded-3xl bg-indigo-600 px-8 py-4 text-white font-bold hover:bg-indigo-700 transition">Ajukan Kerja Sama</a>
                <a href="{{ route('partner.login') }}" class="inline-flex items-center justify-center rounded-3xl bg-emerald-100 px-8 py-4 text-emerald-800 font-bold hover:bg-emerald-200 transition">Login Partner</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partners as $partner)
                <div class="rounded-[2rem] border border-slate-200 p-6 bg-slate-50 shadow-sm">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-3xl bg-white border border-slate-200 flex items-center justify-center overflow-hidden">
                            <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="max-h-full max-w-full object-contain">
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">{{ $partner->name }}</h2>
                            <p class="text-slate-500 text-sm">Partner terverifikasi</p>
                        </div>
                    </div>
                    <p class="text-slate-600 leading-relaxed">Mendukung penciptaan pengalaman event berkualitas dan membantu menghadirkan lebih banyak penonton untuk setiap kegiatan.</p>
                </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
