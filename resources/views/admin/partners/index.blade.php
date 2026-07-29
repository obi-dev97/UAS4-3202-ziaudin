@extends('layouts.admin')
@section('title', 'Kelola Partner - Admin')
@section('page_title', 'Kelola Partner')
@section('page_subtitle', 'Tambahkan, lihat, ubah, dan hapus partner di sini.')

@section('content')
<div class="mb-4 grid gap-4 md:grid-cols-[1fr_auto] items-center">
    <form method="GET" action="{{ route('admin.partners.index') }}" class="flex items-center gap-3">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari partner..." class="w-full md:w-80 px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" />
        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-slate-900 text-white rounded-2xl font-bold hover:bg-slate-800 transition">Cari</button>
    </form>
    <a href="{{ route('admin.partners.create') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">
        + Tambah Partner Baru
    </a>
</div>

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4 w-16">ID</th>
                    <th class="px-8 py-4">Partner</th>
                    <th class="px-8 py-4">Logo</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Dibuat</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($partners as $partner)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-8 py-6 font-bold text-slate-400">{{ $partner->id }}</td>
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-800">{{ $partner->name }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <img src="{{ $partner->logo_url }}" alt="Logo {{ $partner->name }}" class="w-20 h-12 object-contain rounded-xl border border-slate-200">
                        </td>
                        <td class="px-8 py-6">
                            @if($partner->status === 'approved')
                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-emerald-700 text-xs font-semibold">Disetujui</span>
                            @elseif($partner->status === 'pending')
                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-amber-700 text-xs font-semibold">Menunggu</span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-slate-600 text-xs font-semibold">{{ ucfirst($partner->status) }}</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-slate-500">{{ $partner->created_at->format('d M Y H:i') }}</td>
                        <td class="px-8 py-6">
                            <div class="flex flex-wrap gap-2">
                                @if($partner->status === 'pending')
                                    <form action="{{ route('admin.partners.approve', $partner->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">Setujui</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition" title="Ubah partner">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus partner ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition" title="Hapus partner">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-10 text-center text-slate-500">Belum ada partner yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-6 bg-slate-50/50 border-t items-center">
        {{ $partners->links() }}
    </div>
</div>
@endsection
