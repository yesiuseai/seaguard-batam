<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeaguardController extends Controller
{
    public function index()
    {
        // Data statis cuaca perairan
        $cuaca = [
            'status' => 'Berawan',
            'suhu' => '28°C',
            'gelombang' => 'Aman (0.5 - 1 meter)'
        ];

        return view('home', compact('cuaca'));
    }

    public function keberangkatan()
    {
        // Data statis 5 kapal nelayan Batam
        $nelayan = [
            ['id' => 1, 'nama_kapal' => 'KM Bintang Laut', 'rute' => 'Batam - Pulau Abang', 'status' => 'Aman'],
            ['id' => 2, 'nama_kapal' => 'KM Nusantara', 'rute' => 'Batam - Belakang Padang', 'status' => 'Aman'],
            ['id' => 3, 'nama_kapal' => 'KM Jaya Abadi', 'rute' => 'Batam - Nongsa', 'status' => 'Waspada'],
            ['id' => 4, 'nama_kapal' => 'KM Cahaya Kepri', 'rute' => 'Batam - Tanjung Piayu', 'status' => 'Aman'],
            ['id' => 5, 'nama_kapal' => 'KM Samudra', 'rute' => 'Batam - Sekupang', 'status' => 'Bahaya'],
        ];

        return view('keberangkatan', compact('nelayan'));
    }

    public function detail($id)
    {
        $nelayan = [
            ['id' => 1, 'nama_kapal' => 'KM Bintang Laut', 'rute' => 'Batam - Pulau Abang', 'status' => 'Aman', 'bensin' => 'Full', 'pelampung' => 'Tersedia'],
            ['id' => 2, 'nama_kapal' => 'KM Nusantara', 'rute' => 'Batam - Belakang Padang', 'status' => 'Aman', 'bensin' => 'Full', 'pelampung' => 'Tersedia'],
            ['id' => 3, 'nama_kapal' => 'KM Jaya Abadi', 'rute' => 'Batam - Nongsa', 'status' => 'Waspada', 'bensin' => 'Setengah', 'pelampung' => 'Tersedia'],
            ['id' => 4, 'nama_kapal' => 'KM Cahaya Kepri', 'rute' => 'Batam - Tanjung Piayu', 'status' => 'Aman', 'bensin' => 'Full', 'pelampung' => 'Tersedia'],
            ['id' => 5, 'nama_kapal' => 'KM Samudra', 'rute' => 'Batam - Sekupang', 'status' => 'Bahaya', 'bensin' => 'Kritis', 'pelampung' => 'Tidak Ada'],
        ];

        $detailKapal = null;
        foreach ($nelayan as $n) {
            if ($n['id'] == $id) {
                $detailKapal = $n;
                break;
            }
        }

        return view('detail', compact('detailKapal'));
    }
}