<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::all(); 
        
        return view('admin.partners.index', compact('partners'));
    }
    public function store(Request $request)
    {
        // Validasi sederhana (opsional tapi disarankan)
        $request->validate([
            'name' => 'required',
            'logo_url' => 'required'
        ]);

        // Menyimpan data ke database menggunakan Eloquent
        Partner::create([
            'name' => $request->name,
            'logo_url' => $request->logo_url
        ]);

        // Redirect kembali dan refresh halaman daftar utama
        return redirect('/admin/partners')->with('success', 'Partner berhasil ditambahkan!');
    }   
}
