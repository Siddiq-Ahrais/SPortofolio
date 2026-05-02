@extends('admin.layouts.app')

@section('title', 'Proyek')
@section('subtitle', 'Kelola semua proyek portofolio')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Daftar Proyek</h3>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">+ Tambah Proyek</a>
        </div>
        <div class="table-wrapper">
            @if($projects->isEmpty())
                <div class="empty-state">
                    <h4>Belum ada proyek</h4>
                    <p>Mulai tambahkan proyek pertama Anda.</p>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ Tambah Proyek</a>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Tech Stack</th>
                            <th>Status</th>
                            <th>Urutan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td style="color:var(--text-muted);">{{ $loop->iteration }}</td>
                                <td>
                                    @if($project->image_path)
                                        <img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="img-preview">
                                    @else
                                        <div class="img-preview" style="display:flex;align-items:center;justify-content:center;background:var(--bg-primary);color:var(--text-muted);font-size:11px;">No img</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $project->title }}</strong>
                                    <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ Str::limit($project->description, 60) }}</div>
                                </td>
                                <td>
                                    <div class="tech-tags">
                                        @foreach($project->tech_stack ?? [] as $tech)
                                            <span class="tech-tag">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    @if($project->is_featured)
                                        <span class="badge badge-success">Unggulan</span>
                                    @else
                                        <span class="badge badge-warning">Biasa</span>
                                    @endif
                                </td>
                                <td style="color:var(--text-muted);">{{ $project->sort_order }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
