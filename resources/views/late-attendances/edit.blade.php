@extends('layouts.app')

@section('title', 'Edit Data Keterlambatan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="custom-card">
                <div class="card-header">
                    <h5 class="card-title">Edit Data Siswa Terlambat</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('late-attendances.update', $lateAttendance->id) }}" method="POST" class="form-custom">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="student_name" class="form-label">Nama Siswa</label>
                            <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                                   id="student_name" name="student_name" 
                                   value="{{ old('student_name', $lateAttendance->student_name) }}" 
                                   placeholder="Masukkan nama lengkap siswa" required>
                            @error('student_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="class" class="form-label">Kelas</label>
                            <select class="form-control @error('class') is-invalid @enderror" id="class" name="class" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X IPA 1" {{ old('class', $lateAttendance->class) == 'X IPA 1' ? 'selected' : '' }}>X IPA 1</option>
                                <option value="X IPA 2" {{ old('class', $lateAttendance->class) == 'X IPA 2' ? 'selected' : '' }}>X IPA 2</option>
                                <option value="X IPA 3" {{ old('class', $lateAttendance->class) == 'X IPA 3' ? 'selected' : '' }}>X IPA 3</option>
                                <option value="X IPS 1" {{ old('class', $lateAttendance->class) == 'X IPS 1' ? 'selected' : '' }}>X IPS 1</option>
                                <option value="X IPS 2" {{ old('class', $lateAttendance->class) == 'X IPS 2' ? 'selected' : '' }}>X IPS 2</option>
                                <option value="XI IPA 1" {{ old('class', $lateAttendance->class) == 'XI IPA 1' ? 'selected' : '' }}>XI IPA 1</option>
                                <option value="XI IPA 2" {{ old('class', $lateAttendance->class) == 'XI IPA 2' ? 'selected' : '' }}>XI IPA 2</option>
                                <option value="XI IPS 1" {{ old('class', $lateAttendance->class) == 'XI IPS 1' ? 'selected' : '' }}>XI IPS 1</option>
                                <option value="XI IPS 2" {{ old('class', $lateAttendance->class) == 'XI IPS 2' ? 'selected' : '' }}>XI IPS 2</option>
                                <option value="XII IPA 1" {{ old('class', $lateAttendance->class) == 'XII IPA 1' ? 'selected' : '' }}>XII IPA 1</option>
                                <option value="XII IPA 2" {{ old('class', $lateAttendance->class) == 'XII IPA 2' ? 'selected' : '' }}>XII IPA 2</option>
                                <option value="XII IPS 1" {{ old('class', $lateAttendance->class) == 'XII IPS 1' ? 'selected' : '' }}>XII IPS 1</option>
                                <option value="XII IPS 2" {{ old('class', $lateAttendance->class) == 'XII IPS 2' ? 'selected' : '' }}>XII IPS 2</option>
                                <option value="XII Bahasa" {{ old('class', $lateAttendance->class) == 'XII Bahasa' ? 'selected' : '' }}>XII Bahasa</option>
                            </select>
                            @error('class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="major" class="form-label">Jurusan</label>
                            <select class="form-control @error('major') is-invalid @enderror" id="major" name="major" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="IPA" {{ old('major', $lateAttendance->major) == 'IPA' ? 'selected' : '' }}>IPA (Ilmu Pengetahuan Alam)</option>
                                <option value="IPS" {{ old('major', $lateAttendance->major) == 'IPS' ? 'selected' : '' }}>IPS (Ilmu Pengetahuan Sosial)</option>
                                <option value="Bahasa" {{ old('major', $lateAttendance->major) == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                                <option value="Agama" {{ old('major', $lateAttendance->major) == 'Agama' ? 'selected' : '' }}>Agama</option>
                                <option value="Umum" {{ old('major', $lateAttendance->major) == 'Umum' ? 'selected' : '' }}>Umum</option>
                            </select>
                            @error('major')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="homeroom_teacher" class="form-label">Wali Kelas</label>
                            <select class="form-control @error('homeroom_teacher') is-invalid @enderror" id="homeroom_teacher" name="homeroom_teacher" required>
                                <option value="">Pilih Wali Kelas</option>
                                <option value="Bu Sari" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Bu Sari' ? 'selected' : '' }}>Bu Sari</option>
                                <option value="Pak Budi" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Pak Budi' ? 'selected' : '' }}>Pak Budi</option>
                                <option value="Bu Dewi" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Bu Dewi' ? 'selected' : '' }}>Bu Dewi</option>
                                <option value="Pak Andi" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Pak Andi' ? 'selected' : '' }}>Pak Andi</option>
                                <option value="Bu Rina" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Bu Rina' ? 'selected' : '' }}>Bu Rina</option>
                                <option value="Pak Joko" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Pak Joko' ? 'selected' : '' }}>Pak Joko</option>
                                <option value="Bu Maya" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Bu Maya' ? 'selected' : '' }}>Bu Maya</option>
                                <option value="Pak Rudi" {{ old('homeroom_teacher', $lateAttendance->homeroom_teacher) == 'Pak Rudi' ? 'selected' : '' }}>Pak Rudi</option>
                            </select>
                            @error('homeroom_teacher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Tanggal</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       id="date" name="date" value="{{ old('date', $lateAttendance->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="time" class="form-label">Waktu Keterlambatan</label>
                                <input type="time" class="form-control @error('time') is-invalid @enderror" 
                                       id="time" name="time" value="{{ old('time', $lateAttendance->time) }}" required>
                                @error('time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="reason" class="form-label">Alasan Keterlambatan</label>
                            <textarea class="form-control @error('reason') is-invalid @enderror" 
                                      id="reason" name="reason" rows="4" required>{{ old('reason', $lateAttendance->reason) }}</textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('late-attendances.index') }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary-custom btn-custom">
                                <i class="fas fa-save me-1"></i>Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-capitalize student name
document.addEventListener('DOMContentLoaded', function() {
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