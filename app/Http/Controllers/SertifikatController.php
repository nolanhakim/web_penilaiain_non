<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SertifikatController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nama_sertifikat' => 'required',
        'tanggal' => 'required',
        'kategori' => 'required',
        'file' => 'required|file|mimes:pdf,jpg,png'
    ]);

    $path = $request->file('file')->store('sertif', 'public');

    Sertifikat::create([
        'user_id' => auth()->id(),
        'nama_sertifikat' => $request->nama_sertifikat,
        'tanggal' => $request->tanggal,
        'kategori' => $request->kategori,
        'file' => $path,
    ]);

    return back()->with('success', 'Sertifikat berhasil dikirim');
}
public function approve($id)
{
    Sertifikat::findOrFail($id)->update([
        'status' => 'approved',
        'approved_by' => auth()->id()
    ]);

    return back();
}

public function reject(Request $request, $id)
{
    Sertifikat::findOrFail($id)->update([
        'status' => 'rejected',
        'catatan' => $request->catatan,
        'approved_by' => auth()->id()
    ]);

    return back();
}

}
