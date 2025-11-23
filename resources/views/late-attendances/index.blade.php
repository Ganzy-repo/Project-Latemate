@extends('layouts.app')

@section('title', 'Data Keterlambatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="fas fa-list me-2 text-primary"></i>
        Data Keterlambatan
    </h4>
    <a href="{{ route('late-attendances.create') }}" class="btn btn-primary-custom btn-custom">
        <i class="fas fa-plus"></i>
        <span class="d-none d-md-inline">Tambah Data</span>
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success custom-card">{{ session('success') }}</div>
@endif

<!-- Desktop Table -->
<div class="d-none d-lg-block">
    <div class="custom-card">
        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Dicatat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lateAttendances as $late)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <strong>{{ $late->student_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $late->major }}</small>
                        </td>
                        <td>{{ $late->class }}</td>
                        <td>{{ $late->date->format('d/m/Y') }}</td>
                        <td>{{ Str::limit($late->reason, 50) }}</td>
                        <td>{{ $late->recordedBy->name }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('late-attendances.show', $late->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('late-attendances.edit', $late->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('late-attendances.destroy', $late->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada data keterlambatan</h6>
                            <a href="{{ route('late-attendances.create') }}" class="btn btn-primary-custom btn-custom mt-3">
                                <i class="fas fa-plus-circle"></i>
                                Input Data Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lateAttendances->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $lateAttendances->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Mobile List -->
<div class="d-lg-none">
    @forelse($lateAttendances as $late)
    <div class="data-item">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="mb-1 fw-bold">{{ $late->student_name }}</h6>
                <small class="text-muted">{{ $late->class }} • {{ $late->major }}</small>
            </div>
            <span class="badge bg-danger">{{ $late->date->format('d/m') }}</span>
        </div>
        
        <p class="mb-2 small">{{ Str::limit($late->reason, 80) }}</p>
        
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                <i class="fas fa-user me-1"></i>{{ $late->recordedBy->name }}
            </small>
            <div class="btn-group">
                <a href="{{ route('late-attendances.show', $late->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('late-attendances.edit', $late->id) }}" class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('late-attendances.destroy', $late->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="custom-card text-center py-5">
        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
        <h6 class="text-muted">Belum ada data keterlambatan</h6>
        <a href="{{ route('late-attendances.create') }}" class="btn btn-primary-custom btn-custom mt-3">
            <i class="fas fa-plus-circle"></i>
            Input Data Pertama
        </a>
    </div>
    @endforelse

    @if($lateAttendances->hasPages())
    <div class="custom-card">
        <div class="d-flex justify-content-center">
            {{ $lateAttendances->links() }}
        </div>
    </div>
    @endif
</div>
@endsection