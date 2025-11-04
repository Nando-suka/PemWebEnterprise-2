<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    //
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                'min:3'
            ],
            'email' => [
                'required',
                'email',
                'max:255'
            ],
            'perusahaan' => [
                'nullable',
                'string',
                'max:255'
            ],
            'telepon' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/' // hanya angka, +, -, spasi, ()
            ],
            'pesan' => [
                'required',
                'string',
                'min:10',
                'max:1000'
            ],
            'g-recaptcha-response' => [
                'required',
                new ReCaptcha() // Menggunakan custom rule
            ]
        ], [
            // Custom error messages
            'nama.required' => 'Nama wajib diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'pesan.required' => 'Pesan wajib diisi',
            'pesan.min' => 'Pesan minimal 10 karakter',
            'pesan.max' => 'Pesan maksimal 1000 karakter',
            'telepon.regex' => 'Format nomor telepon tidak valid',
            'g-recaptcha-response.required' => 'Mohon centang verifikasi reCAPTCHA'
        ]);

        // ========================================
        // PROSES DATA DI SINI
        // ========================================
        
        // Option 1: Simpan ke database
        /*
        \App\Models\Contact::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'perusahaan' => $validated['perusahaan'],
            'telepon' => $validated['telepon'],
            'pesan' => $validated['pesan'],
        ]);
        */

        // Option 2: Kirim email
        /*
        \Mail::to('admin@klug.com')->send(
            new \App\Mail\ContactMail($validated)
        );
        */

        // Option 3: Log saja (untuk testing)
        Log::info('Contact Form Submitted', $validated);

        // ========================================
        // REDIRECT DENGAN PESAN SUCCESS
        // ========================================
        
        return redirect()->back()->with('success', 'Pesan berhasil dikirim! Terima kasih telah menghubungi kami.');
    } 
}
