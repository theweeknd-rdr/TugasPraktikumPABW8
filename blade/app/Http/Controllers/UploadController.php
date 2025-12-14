<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;



class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required| mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Simpan file ke storage
        $path = $request->file('file')->store('uploads', 'public');

        // Simpan ke database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'File berhasil diupload');
    }

    public function destroy(Upload $upload)
    {
        // Cek otorisasi: Hanya pemilik atau admin yang boleh hapus
        if ($upload->user_id != auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus');
    }
}
