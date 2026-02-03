<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        // 2. Verifikasi ke Google API
        // Gunakan Secret Key Test Google (Pasangan dari Site Key yang Anda gunakan di Blade)
        $secretKey = "6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe";
        
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $secretKey,
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        // 3. Jika Verifikasi Gagal
        if (!isset($result['success']) || !$result['success']) {
            return redirect()->back()
                ->withErrors(['captcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.'])
                ->withInput();
        }

        // 4. Simpan ke Database jika sukses
        try {
            DB::table('contacts')->insert([
                'name'       => $request->name,
                'email'      => $request->email,
                'message'    => $request->message,
                'is_read'    => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Pesan berhasil dikirim! Saya akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['db' => 'Gagal menyimpan pesan: ' . $e->getMessage()])->withInput();
        }
    }

    public function index()
    {
        $messages = DB::table('contacts')->orderBy('created_at', 'desc')->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function markAsRead($id)
    {
        DB::table('contacts')->where('id', $id)->update([
            'is_read' => true,
            'updated_at' => now()
        ]);
        return redirect()->back();
    }

    public function destroy($id)
    {
        DB::table('contacts')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
}