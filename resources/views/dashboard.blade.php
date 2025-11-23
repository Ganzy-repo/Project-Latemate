@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Date & Time Card -->
<div class="custom-card text-center">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="text-muted mb-0">Hari Ini</h5>
        <span class="badge bg-primary">
            <i class="fas fa-location-dot me-1"></i>
            {{ $timezoneInfo['name'] ?? 'Bandung' }} • {{ $timezoneInfo['offset'] ?? 'UTC+7' }}
        </span>
    </div>
    
    <h3 class="text-primary mb-2">{{ $currentDate ?? $today->translatedFormat('l, d F Y') }}</h3>
    
    <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
        <i class="fas fa-clock text-primary"></i>
        <h4 class="text-success mb-0" id="liveClock">
            {{ $currentTime ?? now()->format('H:i:s') }}
        </h4>
        @if($isLateTime ?? false)
            <span class="badge bg-danger">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Waktu Keterlambatan
            </span>
        @else
            <span class="badge bg-success">
                <i class="fas fa-check me-1"></i>
                Waktu Normal
            </span>
        @endif
    </div>
    
    <!-- School Schedule Info -->
    <div class="row mt-3 text-start">
        <div class="col-4">
            <small class="text-muted">Jam Masuk:</small>
            <br>
            <strong>{{ $schoolSchedule['start'] ?? '06:30' }}</strong>
        </div>
        <div class="col-4 text-center">
            <small class="text-muted">Batas Telat:</small>
            <br>
            <strong class="text-warning">{{ $schoolSchedule['late_threshold'] ?? '07:00' }}</strong>
        </div>
        <div class="col-4 text-end">
            <small class="text-muted">Jam Pulang:</small>
            <br>
            <strong>{{ $schoolSchedule['end'] ?? '15:00' }}</strong>
        </div>
    </div>

    <!-- Timezone Info -->
    <div class="mt-2">
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Lokasi: {{ $timezoneInfo['name'] ?? 'Bandung' }} • 
            Timezone: {{ $timezoneInfo['timezone'] ?? 'Asia/Jakarta' }} • 
            Wilayah: {{ $timezoneInfo['region'] ?? 'WIB (Western Indonesian Time)' }}
        </small>
    </div>
</div>

<!-- Stats Grid -->
<div class="row">
    <div class="col-md-4 mb-3">
        <div class="custom-card stats-card">
            <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
            <div class="stats-value text-danger">{{ $todayLateCount ?? 0 }}</div>
            <div class="stats-label">Siswa Terlambat</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="custom-card stats-card">
            <i class="fas fa-user-check fa-2x text-success mb-3"></i>
            <div class="stats-value text-success">{{ $totalAttendance ?? 0 }}</div>
            <div class="stats-label">Total Hadir</div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="custom-card stats-card">
            <i class="fas fa-users fa-2x text-primary mb-3"></i>
            <div class="stats-value text-primary">{{ $totalStudents ?? 0 }}</div>
            <div class="stats-label">Total Siswa</div>
        </div>
    </div>
</div>

<!-- Action Button -->
<div class="custom-card text-center">
    <a href="{{ route('late-attendances.create') }}" class="btn btn-primary-custom btn-custom btn-custom-lg w-100">
        <i class="fas fa-plus-circle"></i>
        Input Siswa Terlambat
    </a>
</div>

<!-- Recent Data -->
<div class="custom-card">
    <h5 class="mb-4">
        <i class="fas fa-history me-2 text-primary"></i>
        Data Terbaru Hari Ini
    </h5>
    
    @forelse($recentLateStudents as $late)
    <div class="data-item">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="mb-1 fw-bold">{{ $late->student_name }}</h6>
                <small class="text-muted">{{ $late->class }} • {{ $late->major }}</small>
            </div>
            <span class="badge bg-danger">{{ $late->created_at->format('H:i') }}</span>
        </div>
        <p class="mb-2 small">{{ Str::limit($late->reason, 80) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                <i class="fas fa-user me-1"></i>{{ $late->recordedBy->name }}
            </small>
            <a href="{{ route('late-attendances.show', $late->id) }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-eye"></i> Lihat
            </a>
        </div>
    </div>
    @empty
    <div class="text-center py-4">
        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
        <h6 class="text-muted">Tidak ada keterlambatan hari ini</h6>
        <p class="text-muted small">Semua siswa hadir tepat waktu</p>
    </div>
    @endforelse
</div>
@endsection

@section('scripts')
<script>
// Live Clock Update for Bandung Time
function updateLiveClock() {
    const now = new Date();
    
    // Convert to Bandung time (UTC+7)
    const bandungOffset = 7 * 60; // UTC+7 in minutes
    const localOffset = now.getTimezoneOffset(); // in minutes
    const bandungTime = new Date(now.getTime() + (bandungOffset + localOffset) * 60000);
    
    const hours = bandungTime.getHours().toString().padStart(2, '0');
    const minutes = bandungTime.getMinutes().toString().padStart(2, '0');
    const seconds = bandungTime.getSeconds().toString().padStart(2, '0');
    
    document.getElementById('liveClock').textContent = `${hours}:${minutes}:${seconds}`;
    
    // Update status badge based on time
    const currentTime = `${hours}:${minutes}`;
    
    // Check if it's late time (after 07:00)
    if (currentTime > '07:00') {
        const badge = document.querySelector('.badge.bg-success');
        if (badge) {
            badge.classList.replace('bg-success', 'bg-danger');
            badge.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Waktu Keterlambatan';
        }
    }
}

// Update clock every second
setInterval(updateLiveClock, 1000);
updateLiveClock(); // Initial call
</script>
@endsection