<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // Simulated successful handling & storage
        return response()->json([
            'status' => 'success',
            'message' => 'Terima kasih, ' . htmlspecialchars($validated['name']) . '! Pesan Anda telah terkirim. Saya akan merespons secepatnya.'
        ]);
    }
}
