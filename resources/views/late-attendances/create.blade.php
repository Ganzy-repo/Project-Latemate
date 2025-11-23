@extends('layouts.app')

@section('title', 'Input Keterlambatan')

@section('content')
<div class="custom-card">
    <h4 class="mb-4">
        <i class="fas fa-user-clock me-2 text-primary"></i>
        Input Data Siswa Terlambat
    </h4>

    <form action="{{ route('late-attendances.store') }}" method="POST" class="form-custom">
        @csrf
        
        <!-- Student Name Input -->
        <div class="mb-3">
            <label for="student_name" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                   id="student_name" name="student_name" 
                   value="{{ old('student_name') }}" 
                   placeholder="Masukkan nama lengkap siswa" required>
            @error('student_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Class Selection -->
        <div class="mb-3">
            <label for="class" class="form-label">Kelas</label>
            <select class="form-control @error('class') is-invalid @enderror" id="class" name="class" required>
                <option value="">Pilih Kelas</option>
                <option value="X" {{ old('class') == 'X' ? 'selected' : '' }}>X</option>
                <option value="XI" {{ old('class') == 'XI' ? 'selected' : '' }}>XI</option>
                <option value="XII" {{ old('class') == 'XII' ? 'selected' : '' }}>XII</option>
            </select>
            @error('class')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Major Selection -->
        <div class="mb-3">
            <label for="major" class="form-label">Jurusan</label>
            <select class="form-control @error('major') is-invalid @enderror" id="major" name="major" required>
                <option value="">Pilih Jurusan</option>
                <option value="PPLG" {{ old('major') == 'PPLG' ? 'selected' : '' }}>PPLG (Pengembangan Perangkat Lunak dan Gim)</option>
                <option value="HR" {{ old('major') == 'HR' ? 'selected' : '' }}>HR (Hotel School)</option>
                <option value="Mesin" {{ old('major') == 'Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                <option value="TBSM" {{ old('major') == 'TBSM' ? 'selected' : '' }}>TBSM (Teknik Bisnis Sepeda Motor)</option>
                <option value="TKRO" {{ old('major') == 'TKRO' ? 'selected' : '' }}>TKRO (Teknik Kendaraan Ringan Otomotif)</option>
                <option value="TJKT" {{ old('major') == 'TJKT' ? 'selected' : '' }}>TJKT (Teknik Jaringan Komputer dan Telekomunikasi)</option>
                <option value="MPLB" {{ old('major') == 'MPLB' ? 'selected' : '' }}>MPLB (Manajemen Perkantoran dan Layanan Bisnis)</option>
                <option value="DKV" {{ old('major') == 'DKV' ? 'selected' : '' }}>DKV (Desain Komunikasi Visual)</option>
            </select>
            @error('major')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Homeroom Teacher -->
        <div class="mb-3">
            <label for="homeroom_teacher" class="form-label">Wali Kelas</label>
            <select class="form-control @error('homeroom_teacher') is-invalid @enderror" id="homeroom_teacher" name="homeroom_teacher" required>
                <option value="">Pilih Wali Kelas</option>
                <option value="Bu Sari" {{ old('homeroom_teacher') == 'Bu Sari' ? 'selected' : '' }}>Bu Sari</option>
                <option value="Pak Budi" {{ old('homeroom_teacher') == 'Pak Budi' ? 'selected' : '' }}>Pak Budi</option>
                <option value="Bu Dewi" {{ old('homeroom_teacher') == 'Bu Dewi' ? 'selected' : '' }}>Bu Dewi</option>
                <option value="Pak Andi" {{ old('homeroom_teacher') == 'Pak Andi' ? 'selected' : '' }}>Pak Andi</option>
                <option value="Bu Rina" {{ old('homeroom_teacher') == 'Bu Rina' ? 'selected' : '' }}>Bu Rina</option>
                <option value="Pak Joko" {{ old('homeroom_teacher') == 'Pak Joko' ? 'selected' : '' }}>Pak Joko</option>
                <option value="Bu Maya" {{ old('homeroom_teacher') == 'Bu Maya' ? 'selected' : '' }}>Bu Maya</option>
                <option value="Pak Rudi" {{ old('homeroom_teacher') == 'Pak Rudi' ? 'selected' : '' }}>Pak Rudi</option>
            </select>
            @error('homeroom_teacher')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Date & Time -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="date" class="form-label">Tanggal</label>
                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                       id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                @error('date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="time" class="form-label">Waktu Keterlambatan</label>
                <input type="time" class="form-control @error('time') is-invalid @enderror" 
                       id="time" name="time" value="{{ old('time', date('H:i')) }}" required>
                <small class="text-muted">Waktu saat siswa datang</small>
                @error('time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Reason -->
        <div class="mb-4">
            <label for="reason" class="form-label">Alasan Keterlambatan</label>
            <textarea class="form-control @error('reason') is-invalid @enderror" 
                      id="reason" name="reason" rows="4" 
                      placeholder="Jelaskan alasan keterlambatan siswa..." required>{{ old('reason') }}</textarea>
            @error('reason')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Buttons -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary me-md-2">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <button type="submit" class="btn btn-primary-custom btn-custom">
                <i class="fas fa-save me-1"></i>Simpan Data
            </button>
        </div>
    </form>
</div>

@section('scripts')
<script>
// Auto-fill time to current time if empty
document.addEventListener('DOMContentLoaded', function() {
    const timeField = document.getElementById('time');
    if (timeField && !timeField.value) {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        timeField.value = `${hours}:${minutes}`;
    }

    // Auto-capitalize student name
    const nameField = document.getElementById('student_name');
    if (nameField) {
        nameField.addEventListener('blur', function() {
            this.value = this.value.split(' ').map(word => 
                word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
            ).join(' ');
        });
    }
});
</script>
@endsection
@endsection