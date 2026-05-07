@extends('layouts.main')

@section('title', 'Detail Keberangkatan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        
        @if($detailKapal)
            <div class="p-5" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.6);">
                <div class="text-center mb-5 pb-4" style="border-bottom: 1px solid rgba(212, 175, 55, 0.3);">
                    <h2 style="color: #d4af37; font-weight: 200; letter-spacing: 3px;">KONFIRMASI ARMADA</h2>
                    <h1 class="text-white mt-2" style="font-weight: 600;">{{ $detailKapal['nama_kapal'] }}</h1>
                    <p style="color: #cccccc;">Rute Pelayaran: <strong>{{ $detailKapal['rute'] }}</strong></p>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="p-4" style="background: rgba(0,0,0,0.2); border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.2);">
                            <p class="mb-1" style="color: #e0e0e0; font-size: 0.95rem; letter-spacing: 1px;">Status Bahan Bakar</p>
                            <h4 style="color: {{ $detailKapal['bensin'] == 'Full' ? '#4dd46c' : '#ff6b7a' }}; font-weight: 600;">{{ $detailKapal['bensin'] }}</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4" style="background: rgba(0,0,0,0.2); border-radius: 20px; border: 1px solid rgba(212, 175, 55, 0.2);">
                            <p class="mb-1" style="color: #e0e0e0; font-size: 0.95rem; letter-spacing: 1px;">Logistik Keselamatan</p>
                            <h4 style="color: {{ $detailKapal['pelampung'] == 'Tersedia' ? '#4dd46c' : '#ff6b7a' }}; font-weight: 600;">{{ $detailKapal['pelampung'] }}</h4>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button class="btn btn-gold w-100 py-3 mb-3" onclick="alert('Kapal telah diverifikasi untuk berlayar!')" style="font-weight: bold; letter-spacing: 1px;">KONFIRMASI KEBERANGKATAN</button>
                    <a href="{{ url('/keberangkatan') }}" class="btn w-100 py-3" style="border: 1px solid rgba(255,255,255,0.3); color: #ffffff; border-radius: 50px; font-weight: 500; transition: 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">KEMBALI KE RADAR</a>
                </div>
            </div>
        @else
            <div class="text-center p-5" style="background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.3); border-radius: 30px; backdrop-filter: blur(10px);">
                <h1 style="font-size: 5rem;">⚓</h1>
                <h2 class="text-white mb-3">Produk Tidak Tersedia</h2>
                <p style="color: #cccccc;" class="mb-5">Maaf, armada laut yang Anda cari tidak terdeteksi oleh radar SeaGuard.</p>
                <a href="{{ url('/keberangkatan') }}" class="btn btn-gold px-5 py-3" style="font-weight: bold;">KEMBALI KE DAFTAR</a>
            </div>
        @endif

    </div>
</div>
@endsection