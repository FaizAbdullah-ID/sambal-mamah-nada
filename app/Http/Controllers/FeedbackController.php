<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function index()
    {
        $riwayat = Auth::check()
            ? Auth::user()->feedbacks()->latest()->get()
            : collect();

        return view('feedback.index', compact('riwayat'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'     => $user ? ['nullable', 'string', 'max:100'] : ['required', 'string', 'max:100'],
            'email'    => $user ? ['nullable', 'email', 'max:255'] : ['required', 'email:rfc', 'max:255'],
            'kategori' => ['required', 'in:Saran,Kritik,Pujian,Lainnya'],
            'pesan'    => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'nama.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'kategori.required' => 'Pilih kategori masukan.',
            'pesan.required'    => 'Pesan kritik atau saran wajib diisi.',
            'pesan.min'         => 'Pesan minimal 5 karakter.',
        ]);

        Feedback::create([
            'user_id'  => $user?->id,
            'nama'     => $user ? $user->name : $validated['nama'],
            'email'    => $user ? $user->email : $validated['email'],
            'kategori' => $validated['kategori'],
            'pesan'    => $validated['pesan'],
            'is_read'  => false,
        ]);

        return redirect()->route('feedback.index')
            ->with('success', 'Terima kasih! Kritik dan saran Anda sudah terkirim ke tim Sambal Mamah Nada.');
    }
}
