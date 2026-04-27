@extends('layouts.app')

@section('content')

<div class="modal-page">
    <div class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <p class="modal-kicker">New Record</p>
                    <h1 class="page-title">Add Student</h1>
                    <p class="page-subtitle">Fill in the details to enroll a new student.</p>
                </div>
                <a href="/students" class="modal-close" aria-label="Close add student form">
                    <svg viewBox="0 0 24 24"><path d="M18.3 5.71L12 12l6.3 6.29-1.41 1.41L10.59 13.41 4.29 19.7 2.88 18.29 9.17 12 2.88 5.71 4.29 4.29l6.3 6.3 6.29-6.3z"/></svg>
                </a>
            </div>

            <div class="modal-body">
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

                <form method="POST" action="/students">
                    @csrf

                    <p style="font-size:12px;font-weight:600;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px;">Personal Details</p>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">First Name <span style="color:var(--danger);">*</span></label>
                            <input type="text" id="first_name" name="first_name"
                                placeholder="e.g. Juan"
                                value="{{ old('first_name') }}"
                                class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" required>
                            @error('first_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name <span style="color:var(--danger);">*</span></label>
                            <input type="text" id="last_name" name="last_name"
                                placeholder="e.g. dela Cruz"
                                value="{{ old('last_name') }}"
                                class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}" required>
                            @error('last_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="age">Age <span style="color:var(--danger);">*</span></label>
                            <input type="number" id="age" name="age"
                                placeholder="e.g. 19" min="1" max="99"
                                value="{{ old('age') }}"
                                class="{{ $errors->has('age') ? 'is-invalid' : '' }}" required>
                            @error('age') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="course">Course <span style="color:var(--danger);">*</span></label>
                            <input type="text" id="course" name="course"
                                placeholder="e.g. BSIT"
                                value="{{ old('course') }}"
                                class="{{ $errors->has('course') ? 'is-invalid' : '' }}" required>
                            @error('course') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="section-divider"></div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Save Student</button>
                        <a href="/students" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
