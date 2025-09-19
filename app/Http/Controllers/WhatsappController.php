<?php

namespace App\Http\Controllers;

use App\Services\WablasService;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    protected $wablas;

    public function __construct(WablasService $wablas)
    {
        $this->wablas = $wablas;
    }

    /**
     * Kirim pesan WhatsApp uji coba
     */
    public function testKirim()
    {
        // nomor WA tujuan (format internasional tanpa +)
        $nomor = '6281234567890';
        $pesan = 'Halo ini pesan percobaan dari Laravel 🚀';

        $result = $this->wablas->sendMessage($nomor, $pesan);

        return response()->json($result);
    }

    /**
     * Kirim pesan lewat request
     */
    public function kirim(Request $request)
    {
        $request->validate([
            'phone'   => 'required',
            'message' => 'required',
        ]);

        $result = $this->wablas->sendMessage($request->phone, $request->message);

        return response()->json($result);
    }
}