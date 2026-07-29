@extends('layouts.app')

@section('title', 'Partner Login')

@section('content')
<main class="min-h-screen flex items-center justify-center py-20 px-6">
    <div class="max-w-md w-full bg-white rounded-[2rem] p-8 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black">Masuk Partner</h1>
            <p class="text-slate-500 mt-2">Gunakan akun partner Anda untuk mengakses dashboard penyelenggara.</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-100 text-rose-700 p-4 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('partner.login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 outline-none focus:ring-4 focus:ring-indigo-200 transition" required>
            </div>
            <button type="submit" class="w-full rounded-3xl bg-emerald-700 text-white py-4 font-bold hover:bg-emerald-800 transition">Masuk sebagai Partner</button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-500">
            <a href="{{ route('partner.create') }}" class="text-indigo-600 font-semibold hover:underline">Ajukan kerja sama sebagai partner</a>
        </div>
    </div>
</main>
@endsection
