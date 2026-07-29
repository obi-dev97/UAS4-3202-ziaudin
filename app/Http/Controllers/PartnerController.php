<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::where('status', 'approved')->latest()->get();
        return view('partner.dashboard', compact('partners'));
    }

    public function create()
    {
        return view('partner.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:partners,email',
            'password' => 'required|string|min:6|confirmed',
            'logo_url' => 'required|url|max:1024',
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['status'] = 'pending';

        Partner::create($data);

        return redirect()->route('partner.home')->with('success', 'Pengajuan kerja sama berhasil dikirim. Tunggu persetujuan admin.');
    }
}
