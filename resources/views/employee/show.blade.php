@extends('layouts.app')

@section('content')
    <div class="container-sm my-5">
        <div class="row justify-content-center">
            <div class="p-5 bg-white rounded-3 col-xl-4 border shadow-sm">
                <div class="mb-3 text-center">
                    <i class="bi-person-circle fs-1"></i>
                    <h4>{{ $pageTitle }}</h4>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="firstname" class="form-label fw-bold">First Name</label>
                        <div class="form-control-plaintext">{{ $employee->firstname }}</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="lastname" class="form-label fw-bold">Last Name</label>
                        <div class="form-control-plaintext">{{ $employee->lastname ?? '-' }}</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <div class="form-control-plaintext">{{ $employee->email }}</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="age" class="form-label fw-bold">Age</label>
                        <div class="form-control-plaintext">{{ $employee->age }}</div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="position" class="form-label fw-bold">Position</label>
                        <h5>{{ $employee->position->name }}</h5>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="cv" class="form-label">Curriculum Vitae (CV)</label>
                        @if ($employee->original_filename)
                            <h5>{{ $employee->original_filename }}</h5>
                            <a href="{{ route('employees.downloadFile', ['employeeId' => $employee->id]) }}" class="btn btn-dark btn-sm mt-2">
                                <i class="bi-download me-1"></i> Download CV
                            </a>
                        @else
                            <h5>Tidak ada</h5>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12 d-grid">
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-dark btn-lg mt-2">
                            <i class="bi-arrow-left-circle me-2"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
