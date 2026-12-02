<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'body' => 'required|string|max:1000',
        ], [
            'name.required' => 'Nama wajib diisi',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi',
            'body.required' => 'Pesan wajib diisi',
        ]);

        Message::create($validated);

        return redirect()->route('contact')
            ->with('success', 'Pesan Anda berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}
