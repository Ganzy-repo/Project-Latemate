@extends('layouts.app')

@section('title', 'Detail Keterlambatan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="custom-card">
                <div class="card-header">
                    <h5 class="card-title">Detail Data Keterlambatan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 fw-bold">Nama Siswa:</div>
                        <div class="col-md-8">{{ $lateAttendance->student_name }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Kelas:</div>
                        <div class="col-md-8">{{ $lateAttendance->class }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Jurusan:</div>
                        <div class="col-md-8">{{ $lateAttendance->major }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Wali Kelas:</div>
                        <div class="col-md-8">{{ $lateAttendance->homeroom_teacher }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Tanggal:</div>
                        <div class="col-md-8">{{ $lateAttendance->date->format('d/m/Y') }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Waktu:</div>
                        <div class="col-md-8">{{ $lateAttendance->time }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Alasan:</div>
                        <div class="col-md-8">{{ $lateAttendance->reason }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Dicatat Oleh:</div>
                        <div class="col-md-8">{{ $lateAttendance->recordedBy->name }}</div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-bold">Waktu Input:</div>
                        <div class="col-md-8">{{ $lateAttendance->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('late-attendances.index') }}" class="btn btn-secondary">Kembali</a>
                        <a href="{{ route('late-attendances.edit', $lateAttendance->id) }}" class="btn btn-warning">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection