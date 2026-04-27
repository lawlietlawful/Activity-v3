@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Student</h1>
        <p class="page-subtitle">Updating info for {{ $student->first_name }} {{ $student->last_name }}</p>
    </div>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-header">
        <span class="card-title">Student Information</span>
    </div>
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-error" style="align-items:flex-start;">
                <svg viewBox="0 0 24 24" style="margin-top:2px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin:6px 0 0 16px;">
                        @foreach($errors->all() as $error)
                            <li style="font-size:13px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="/students/{{ $student->id }}">
            @csrf
            @method('PUT')

            <p style="font-size:12px;font-weight:600;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px;">Personal Details</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="first_name">First Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="first_name" name="first_name"
                        placeholder="e.g. Juan"
                        value="{{ old('first_name', $student->first_name) }}"
                        class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" required>
                    @error('first_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="last_name" name="last_name"
                        placeholder="e.g. dela Cruz"
                        value="{{ old('last_name', $student->last_name) }}"
                        class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}" required>
                    @error('last_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="age">Age <span style="color:var(--danger);">*</span></label>
                    <input type="number" id="age" name="age"
                        placeholder="e.g. 19" min="1" max="99"
                        value="{{ old('age', $student->age) }}"
                        class="{{ $errors->has('age') ? 'is-invalid' : '' }}" required>
                    @error('age') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="course">Course <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="course" name="course"
                        placeholder="e.g. BSIT"
                        value="{{ old('course', $student->course) }}"
                        class="{{ $errors->has('course') ? 'is-invalid' : '' }}" required>
                    @error('course') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="section-divider"></div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Update Student</button>
                <a href="/students" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
