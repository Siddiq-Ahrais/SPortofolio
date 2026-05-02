@extends('admin.layouts.app')

@section('title', 'Tambah Proyek')
@section('subtitle', 'Buat proyek baru untuk portofolio')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Form Proyek Baru</h3>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.projects._form')
                <div style="display:flex;gap:12px;margin-top:32px;">
                    <button type="submit" class="btn btn-primary">Simpan Proyek</button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
