@extends('admin.layouts.app')

@section('title', 'Pengalaman')
@section('subtitle', 'Kelola riwayat pengalaman kerja')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>Daftar Pengalaman</h3>
            <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengalaman</a>
        </div>
        <div class="table-wrapper">
            @if($experiences->isEmpty())
                <div class="empty-state">
                    <h4>Belum ada pengalaman</h4>
                    <p>Tambahkan riwayat kerja Anda.</p>
                    <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary">+ Tambah Pengalaman</a>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Perusahaan</th>
                            <th>Posisi</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($experiences as $exp)
                            <tr>
                                <td style="color:var(--text-muted);">{{ $loop->iteration }}</td>
                                <td><strong>{{ $exp->company }}</strong></td>
                                <td>{{ $exp->role }}</td>
                                <td style="font-size:13px;color:var(--text-muted);">
                                    {{ $exp->start_date->format('M Y') }} —
                                    {{ $exp->end_date ? $exp->end_date->format('M Y') : 'Sekarang' }}
                                </td>
                                <td>
                                    @if($exp->isCurrent())
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-warning">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.experiences.edit', $exp) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST" onsubmit="return confirm('Hapus pengalaman ini?')">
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
