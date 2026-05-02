@extends('admin.layouts.app')

@section('title', 'Edit Pengalaman')
@section('subtitle', 'Perbarui riwayat kerja')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Edit: {{ $experience->company }}</h3>
            <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.experiences.update', $experience) }}">
                @csrf
                @method('PUT')
                @include('admin.experiences._form', ['experience' => $experience])
                <div style="display:flex;gap:12px;margin-top:32px;">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
