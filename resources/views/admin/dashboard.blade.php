@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan portofolio Anda')

@section('content')
    {{-- Stats --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Proyek</div>
            <div class="stat-value">{{ $stats['total_projects'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Proyek Unggulan</div>
            <div class="stat-value">{{ $stats['featured_projects'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pengalaman Kerja</div>
            <div class="stat-value">{{ $stats['total_experiences'] }}</div>
        </div>
    </div>

    {{-- Recent Projects --}}
    <div class="card">
        <div class="card-header">
            <h3>Proyek Terbaru</h3>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">+ Tambah Proyek</a>
        </div>
        <div class="table-wrapper">
            @if($recentProjects->isEmpty())
                <div class="empty-state">
                    <h4>Belum ada proyek</h4>
                    <p>Mulai tambahkan proyek pertama Anda.</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tech Stack</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProjects as $project)
                            <tr>
                                <td><strong>{{ $project->title }}</strong></td>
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
                                <td style="color:var(--text-muted);font-size:13px;">{{ $project->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection
