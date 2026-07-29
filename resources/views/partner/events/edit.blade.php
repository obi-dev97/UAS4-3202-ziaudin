@extends('layouts.app')

@section('title', 'Edit Event Partner')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-20">
    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-10">
        <h1 class="text-3xl font-black mb-4">Edit Event Partner</h1>
        <form action="{{ route('partner.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Event</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
                @error('title')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                <select name="category_id" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition">{{ old('description', $event->description) }}</textarea>
                @error('description')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal & Waktu</label>
                    <input type="datetime-local" name="date" value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
                    @error('date')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
                    @error('location')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $event->price) }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" min="0" required>
                    @error('price')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kapasitas (Stok)</label>
                    <input type="number" name="stock" value="{{ old('stock', $event->stock) }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" min="1" required>
                    @error('stock')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Poster Event</label>
                <input type="file" name="poster" accept="image/*" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition">
                @error('poster')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex justify-end gap-4 pt-4 border-t border-slate-100">
                <a href="{{ route('partner.events.index') }}" class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="px-8 py-4 bg-indigo-600 text-white rounded-3xl font-bold hover:bg-indigo-700 transition">Perbarui Event</button>
            </div>
        </form>
    </div>
</main>
@endsection
