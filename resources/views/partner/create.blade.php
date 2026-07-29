@extends('layouts.app')

@section('title', 'Ajukan Kerja Sama Partner')

@section('content')
<main class="max-w-3xl mx-auto px-6 py-20">
    <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm p-10">
        <div class="mb-10 text-center">
            <span class="inline-flex px-4 py-1 rounded-full bg-violet-100 text-violet-700 uppercase tracking-[0.3em] text-xs font-bold">Pendaftaran Pengelola Event</span>
            <h1 class="mt-6 text-4xl font-black">Daftar Pengelola Event</h1>
            <p class="text-slate-500 mt-4">Masukkan Nama Organisasi, Email, dan Password yang akan digunakan untuk login ke Dashboard Admin.</p>
        </div>

        <form action="{{ route('partner.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Organisasi / Kepanitiaan *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: BEM Universitas Amikom, HIMIKA" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 outline-none focus:ring-4 focus:ring-violet-200 transition" required>
                @error('name')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email (Login Admin) *</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email.admin@domain.com" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 outline-none focus:ring-4 focus:ring-violet-200 transition" required>
                @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Logo URL Partner *</label>
                <input type="url" name="logo_url" value="{{ old('logo_url') }}" placeholder="https://..." class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 outline-none focus:ring-4 focus:ring-violet-200 transition" required>
                @error('logo_url')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Password *</label>
                    <input type="password" name="password" placeholder="Masukkan password (min 6 karakter)" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 outline-none focus:ring-4 focus:ring-violet-200 transition" required>
                    @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-slate-900 outline-none focus:ring-4 focus:ring-violet-200 transition" required>
                </div>
            </div>
            <div class="rounded-3xl bg-amber-50 border border-amber-200 p-5 text-sm text-amber-900">
                <p class="font-semibold">Persetujuan (ACC) Superadmin:</p>
                <p>Setelah submit, pendaftaran harus di-ACC oleh Superadmin sebelum Anda dapat mengelola event di Dashboard Admin.</p>
            </div>
            <button type="submit" class="w-full rounded-3xl bg-violet-900 text-white py-4 text-lg font-black shadow-lg shadow-violet-200 hover:bg-violet-800 transition">Daftar Pengelola Event →</button>
        </form>
    </div>
</main>
@endsection
