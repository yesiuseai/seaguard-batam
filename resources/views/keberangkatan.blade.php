@extends('layouts.main')

@section('title', 'Dashboard Navigasi')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <div class="p-4 d-flex justify-content-between align-items-center" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);">
            <div>
                <h4 class="mb-1" style="color: #d4af37; font-weight: 300; letter-spacing: 1px;">Status Radar Kelautan</h4>
                <p class="mb-0" style="color: #cccccc; font-size: 0.95rem;">Memantau lalu lintas perairan Batam</p>
            </div>
            <button class="btn btn-danger" style="border-radius: 50%; font-weight: bold; width: 90px; height: 90px; border: 3px solid rgba(255,255,255,0.8); box-shadow: 0 0 25px rgba(220, 53, 69, 0.8); position: relative; overflow: hidden; animation: sosPulse 2s infinite;">
                <span style="position: relative; z-index: 1; font-size: 1.2rem; letter-spacing: 1px;">SOS</span>
            </button>
        </div>
    </div>
</div>

<h3 class="mb-4 d-inline-block pb-2" style="border-bottom: 2px solid #d4af37; color: #ffffff; font-weight: 300; letter-spacing: 2px;">Daftar Kapal Aktif</h3>

<div class="row">
    @foreach($nelayan as $n)
    <div class="col-lg-4 col-md-6 mb-5">
        <div class="card h-100 border-0 text-start" style="background: rgba(255, 255, 255, 0.06); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3); transition: transform 0.3s, box-shadow 0.3s;">
            <div class="card-body p-4">
                <h5 class="card-title mb-2" style="color: #d4af37; font-weight: 400; font-size: 1.3rem;">{{ $n['nama_kapal'] }}</h5>
                <p class="card-text mb-3" style="color: #e0e0e0; font-size: 0.95rem; font-weight: 300;">Rute: {{ $n['rute'] }}</p>
                <p class="card-text">
                    <span class="badge px-3 py-2" style="background: {{ $n['status'] == 'Aman' ? 'rgba(40, 167, 69, 0.2)' : ($n['status'] == 'Bahaya' ? 'rgba(220, 53, 69, 0.2)' : 'rgba(255, 193, 7, 0.15)') }}; border: 1px solid {{ $n['status'] == 'Aman' ? '#28a745' : ($n['status'] == 'Bahaya' ? '#dc3545' : '#ffc107') }}; color: {{ $n['status'] == 'Aman' ? '#4dd46c' : ($n['status'] == 'Bahaya' ? '#ff6b7a' : '#ffd045') }}; border-radius: 50px; font-weight: 500; letter-spacing: 0.5px;">
                        {{ $n['status'] }}
                    </span>
                </p>
            </div>
            <div class="card-footer border-top-0 p-4 bg-transparent" style="padding-top: 0 !important;">
                <a href="{{ url('/keberangkatan/'.$n['id']) }}" class="btn w-100 py-2" style="background: transparent; border: 1px solid rgba(212, 175, 55, 0.8); color: #d4af37; border-radius: 12px; font-weight: 500; transition: all 0.3s;" onmouseover="this.style.background='rgba(212, 175, 55, 0.1)'" onmouseout="this.style.background='transparent'">
                    Detail Keberangkatan
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<style>
@keyframes sosPulse {
    0% { box-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
    50% { box-shadow: 0 0 35px rgba(220, 53, 69, 0.9); }
    100% { box-shadow: 0 0 10px rgba(220, 53, 69, 0.5); }
}
/* Efek hover untuk kartu agar lebih interaktif */
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(212, 175, 55, 0.4) !important;
}
</style>
@endsection