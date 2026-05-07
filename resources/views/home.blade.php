@extends('layouts.main')

@section('title', 'Otoritas Navigasi')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-6 text-center">
        <h1 class="mb-4 display-5" style="color: #d4af37; font-weight: 200; letter-spacing: 4px; text-shadow: 0 0 20px rgba(212, 175, 55, 0.4);">SEAGUARD BATAM</h1>
        <p class="lead mb-5" style="color: #e0e0e0; font-weight: 300;">Status Laut: <strong>{{ $cuaca['status'] }}</strong> | Gelombang: <strong>{{ $cuaca['gelombang'] }}</strong></p>
        
        <div class="p-5" style="background: rgba(255, 255, 255, 0.07); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.5);">
            <form action="{{ url('/keberangkatan') }}" method="GET">
                <div class="mb-4 text-start">
                    <label class="form-label mb-2" style="color: #d4af37; font-weight: 300; letter-spacing: 1px;">NAMA KAPAL</label>
                    <input type="text" class="form-control form-control-lg bg-transparent text-white" placeholder="Masukkan nama armada..." style="border: 1px solid rgba(212, 175, 55, 0.4); border-radius: 12px;">
                </div>
                <div class="mb-5 text-start">
                    <label class="form-label mb-2" style="color: #d4af37; font-weight: 300; letter-spacing: 1px;">ID NELAYAN</label>
                    <input type="password" class="form-control form-control-lg bg-transparent text-white" placeholder="Masukkan kode registrasi..." style="border: 1px solid rgba(212, 175, 55, 0.4); border-radius: 12px;">
                </div>
                <button type="submit" class="btn btn-gold w-100 py-3 mt-2" style="font-size: 1.1rem; letter-spacing: 2px;">MULAI PELAYARAN</button>
            </form>
        </div>
    </div>
</div>
@endsection