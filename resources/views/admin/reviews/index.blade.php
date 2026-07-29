@extends('layouts.admin')

@section('title', 'Kelola Ulasan - Admin')
@section('page_title', 'Kelola Ulasan Event')
@section('page_subtitle', 'Review event dapat dikelola, dikonfirmasi, atau dihapus dari panel ini.')

@section('content')
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 mb-8">
    <div class="flex items-center justify-between mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-black">Ulasan Masuk</h2>
            <p class="text-slate-500">Semua ulasan event terbaru dari peserta yang telah hadir.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.18em] text-xs font-bold">
                <tr>
                    <th class="px-6 py-4 text-left">Event</th>
                    <th class="px-6 py-4 text-left">Reviewer</th>
                    <th class="px-6 py-4 text-left">Rating</th>
                    <th class="px-6 py-4 text-left">Komentar</th>
                    <th class="px-6 py-4 text-left">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($reviews as $review)
                <tr class="bg-white hover:bg-slate-50 transition">
                    <td class="px-6 py-5 max-w-xs">
                        <p class="font-bold text-slate-800">{{ $review->event->title ?? '-' }}</p>
                        <p class="text-slate-400 text-xs">{{ $review->event->category->name ?? 'Tanpa Kategori' }}</p>
                    </td>
                    <td class="px-6 py-5">
                        <p class="font-semibold text-slate-700">{{ $review->user->name ?? $review->customer_name }}</p>
                        <p class="text-slate-400 text-xs">{{ $review->user->email ?? 'Guest' }}</p>
                    </td>
                    <td class="px-6 py-5">
                        <span class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-amber-100 text-amber-700 font-semibold">
                            {{ $review->rating }} / 5
                        </span>
                    </td>
                    <td class="px-6 py-5 text-slate-600">{{ \Illuminate\Support\Str::limit($review->comment, 120, '...') ?: '-' }}</td>
                    <td class="px-6 py-5">
                        <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                                <option value="published" {{ $review->status === 'published' ? 'selected' : '' }}>Published</option>
                                <option value="draft" {{ $review->status === 'draft' ? 'selected' : '' }}>Draft</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-2xl text-xs font-bold hover:bg-indigo-700 transition">Simpan</button>
                        </form>
                    </td>
                    <td class="px-6 py-5 text-right space-y-2">
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-rose-100 text-rose-700 rounded-2xl text-xs font-bold hover:bg-rose-200 transition">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-500">Belum ada ulasan yang tersimpan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
