@extends('admin.layouts.app')

@section('title', 'Tambah Pengalaman')
@section('subtitle', 'Tambahkan riwayat kerja baru')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Form Pengalaman Baru</h3>
            <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.experiences.store') }}">
                @csrf
                @include('admin.experiences._form')
                <div style="display:flex;gap:12px;margin-top:32px;">
                    <button type="submit" class="btn btn-primary">Simpan Pengalaman</button>
                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
