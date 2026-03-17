<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        Message::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim! Terima kasih telah menghubungi saya.',
        ]);
    }
}
