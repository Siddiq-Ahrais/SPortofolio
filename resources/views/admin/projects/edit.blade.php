@extends('admin.layouts.app')

@section('title', 'Edit Proyek')
@section('subtitle', 'Perbarui detail proyek')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Edit: {{ $project->title }}</h3>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.projects._form', ['project' => $project])
                <div style="display:flex;gap:12px;margin-top:32px;">
                    <button type="submit" class="btn btn-primary">Perbarui Proyek</button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
