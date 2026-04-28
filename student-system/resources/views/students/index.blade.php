@extends('layouts.app')

@section('content')

<!-- Page header with title, live time, and export actions -->
<div class="page-header">
    <div class="page-heading">
        <div class="page-title-row">
            <h1 class="page-title">Students</h1>
        </div>
        <p class="page-subtitle">Manage and view all enrolled students</p>
    </div>
</div>

<div class="page-toolbar">
    <div class="page-header-meta">
        <div class="time-inline" aria-live="polite">
            <span class="time-inline-label">Philippine Time</span>
            <span class="time-inline-value" id="philippineTimeValue">--:--:--</span>
            <span class="time-inline-date" id="philippineTimeDate">Loading Manila time...</span>
        </div>
        <div class="export-row">
            <a href="/students?modal=create" class="btn-export btn-export-add">
                <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Add Student
            </a>
            <a href="/students/export/csv{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" class="btn-export btn-export-csv">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8 13h8v1.5H8V13zm0 3h5v1.5H8V16zm0-6h2v1.5H8V10z"/></svg>
                Export CSV
            </a>
            <a href="/students/export/pdf{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" class="btn-export btn-export-pdf">
                <svg viewBox="0 0 24 24"><path d="M20 2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8.5 7.5c0 .83-.67 1.5-1.5 1.5H9v2H7.5V9H10c.83 0 1.5.67 1.5 1.5v1zm5 2c0 .83-.67 1.5-1.5 1.5h-2.5V9H15c.83 0 1.5.67 1.5 1.5v3zm4-3H19v1h1.5V11H19v2h-1.5V9h3v1.5zM9 10.5h1v-1H9v1zM4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm10 5.5h1v-3h-1v3z"/></svg>
                Export PDF
            </a>
        </div>
    </div>
</div>

<!-- Summary cards for quick student overview -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Students</div>
        <div class="stat-value">{{ $totalStudents }}<span class="stat-accent">.</span></div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Registered</div>
        <div class="stat-value" style="color:#166534;">{{ $registeredAccounts }}<span style="color:var(--success);">.</span></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-label">Pending Signup</div>
        <div class="stat-value" style="color:#92400e;">{{ $pendingSignupCount }}<span style="color:var(--warning);">.</span></div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Courses</div>
        <div class="stat-value" style="color:#166534;">{{ $totalCourses }}<span style="color:var(--success);">.</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Recently Added Today</div>
        <div class="stat-value">{{ $recentlyAddedToday }}<span class="stat-accent">.</span></div>
    </div>
</div>

<!-- Search and course filter controls -->
<form method="GET" action="/students" id="studentFiltersForm" class="student-filter-strip">
    <div class="student-filter-grid">
        <div class="search-input-wrap student-search-field">
            <label for="studentSearchInput" class="field-label">Search Student</label>
            <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            <input type="text" name="search" id="studentSearchInput" class="search-input" placeholder="Search by student name or ID..." value="{{ request('search') }}" autocomplete="off">
        </div>
        <div class="filter-field student-course-field">
            <label for="studentCourseFilter" class="field-label">Course Filter</label>
            <select name="course" id="studentCourseFilter" class="filter-select">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                @endforeach
            </select>
        </div>
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        @if(request('added'))
            <input type="hidden" name="added" value="{{ request('added') }}">
        @endif
    </div>
</form>

<!-- Main students table and paginated list -->
<div class="card">
    <div class="table-wrap">
        @if($students->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>Full Name</th>
                    <th>Age</th>
                    <th>Course</th>
                    <th>Account</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                <tr>
                    <td style="color:var(--gray-400);font-size:13px;">{{ ($students->currentPage()-1) * $students->perPage() + $index + 1 }}</td>
                    <td><span class="td-id" style="font-family:'Sora',sans-serif;font-weight:600;color:var(--blue-500);font-size:12px;">{{ $student->student_id ?? '—' }}</span></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="student-avatar-sm">
                                @if($student->user && $student->user->profile_photo_path)
                                    <img src="{{ asset($student->user->profile_photo_path) }}" alt="{{ $student->first_name }}">
                                @else
                                    {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="td-name">{{ $student->first_name }} {{ $student->last_name }}</div>
                        </div>
                    </td>
                    <td>{{ $student->age }}</td>
                    <td><span class="badge">{{ $student->course }}</span></td>
                    <td>
                        @if($student->user_exists)
                            <span class="badge" style="background:#dcfce7;color:#166534;">Registered</span>
                        @else
                            <span class="badge" style="background:#fef3c7;color:#92400e;">Pending Signup</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <button
                                type="button"
                                class="btn-edit"
                                data-edit-trigger
                                data-edit-id="{{ $student->id }}"
                                data-edit-first-name="{{ $student->first_name }}"
                                data-edit-last-name="{{ $student->last_name }}"
                                data-edit-age="{{ $student->age }}"
                                data-edit-course="{{ $student->course }}">
                                <svg viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 000-1.41l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                Edit
                            </button>
                            <form method="POST" action="/students/{{ $student->id }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="button"
                                    class="btn-delete"
                                    data-delete-trigger
                                    data-student-name="{{ $student->first_name }} {{ $student->last_name }}">
                                    <svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zm3.46-7.12l1.41-1.41L12 11.59l1.12-1.12 1.41 1.41L13.41 13l1.12 1.12-1.41 1.41L12 14.41l-1.12 1.12-1.41-1.41L10.59 13l-1.13-1.12zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination controls -->
        <div class="pagination-wrap">
            <span>Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} students</span>
            <div class="pagination">
                @if($students->onFirstPage())
                    <span class="disabled">‹</span>
                @else
                    <a href="{{ $students->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}">‹</a>
                @endif

                @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                    @if($page == $students->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}">›</a>
                @else
                    <span class="disabled">›</span>
                @endif
            </div>
        </div>
        @else
        <div class="empty">
            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 2v2H9V6h6zm-9 2H4V6h2v2zm14 10H4V10h16v8z"/></svg>
            <p>No students found. <a href="/students" style="color:var(--blue-500);font-weight:600;">Clear filters →</a></p>
        </div>
        @endif
    </div>
</div>

<!-- Create student modal -->
<div class="confirm-overlay{{ request('modal') === 'create' || $errors->any() ? ' open' : '' }}" id="createStudentModal" aria-hidden="{{ request('modal') === 'create' || $errors->any() ? 'false' : 'true' }}">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="createStudentTitle">
        <div class="modal-header">
            <div>
                <p class="modal-kicker">New Record</p>
                <h2 class="page-title" id="createStudentTitle">Add Student</h2>
                <p class="page-subtitle">Fill in the details to enroll a new student.</p>
            </div>
            <button type="button" class="modal-close" id="closeCreateStudentModal" aria-label="Close add student form">
                <svg viewBox="0 0 24 24"><path d="M18.3 5.71L12 12l6.3 6.29-1.41 1.41L10.59 13.41 4.29 19.7 2.88 18.29 9.17 12 2.88 5.71 4.29 4.29l6.3 6.3 6.29-6.3z"/></svg>
            </button>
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
                    <button type="button" class="btn-secondary" id="cancelCreateStudentModal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit student modal -->
<div class="confirm-overlay{{ request('modal') === 'edit' ? ' open' : '' }}" id="editStudentModal" aria-hidden="{{ request('modal') === 'edit' ? 'false' : 'true' }}">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="editStudentTitle">
        <div class="modal-header">
            <div>
                <p class="modal-kicker">Update Record</p>
                <h2 class="page-title" id="editStudentTitle">Edit Student</h2>
                <p class="page-subtitle" id="editStudentSubtitle">
                    @if($editStudent)
                        Updating info for {{ $editStudent->first_name }} {{ $editStudent->last_name }}.
                    @else
                        Update the student information.
                    @endif
                </p>
            </div>
            <button type="button" class="modal-close" id="closeEditStudentModal" aria-label="Close edit student form">
                <svg viewBox="0 0 24 24"><path d="M18.3 5.71L12 12l6.3 6.29-1.41 1.41L10.59 13.41 4.29 19.7 2.88 18.29 9.17 12 2.88 5.71 4.29 4.29l6.3 6.3 6.29-6.3z"/></svg>
            </button>
        </div>
        <div class="modal-body">
            @if(request('modal') === 'edit' && $errors->any())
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

            <form method="POST" action="{{ $editStudent ? '/students/'.$editStudent->id : '/students' }}" id="editStudentForm">
                @csrf
                @method('PUT')

                <p style="font-size:12px;font-weight:600;color:var(--gray-400);text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px;">Personal Details</p>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="edit_first_name">First Name <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="edit_first_name" name="first_name"
                            placeholder="e.g. Juan"
                            value="{{ old('first_name', $editStudent?->first_name) }}"
                            class="{{ request('modal') === 'edit' && $errors->has('first_name') ? 'is-invalid' : '' }}" required>
                        @if(request('modal') === 'edit')
                            @error('first_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="edit_last_name">Last Name <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="edit_last_name" name="last_name"
                            placeholder="e.g. dela Cruz"
                            value="{{ old('last_name', $editStudent?->last_name) }}"
                            class="{{ request('modal') === 'edit' && $errors->has('last_name') ? 'is-invalid' : '' }}" required>
                        @if(request('modal') === 'edit')
                            @error('last_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="edit_age">Age <span style="color:var(--danger);">*</span></label>
                        <input type="number" id="edit_age" name="age"
                            placeholder="e.g. 19" min="1" max="99"
                            value="{{ old('age', $editStudent?->age) }}"
                            class="{{ request('modal') === 'edit' && $errors->has('age') ? 'is-invalid' : '' }}" required>
                        @if(request('modal') === 'edit')
                            @error('age') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="edit_course">Course <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="edit_course" name="course"
                            placeholder="e.g. BSIT"
                            value="{{ old('course', $editStudent?->course) }}"
                            class="{{ request('modal') === 'edit' && $errors->has('course') ? 'is-invalid' : '' }}" required>
                        @if(request('modal') === 'edit')
                            @error('course') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>
                </div>

                <div class="section-divider"></div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Student</button>
                    <button type="button" class="btn-secondary" id="cancelEditStudentModal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Keeps the Philippine time widget updated in real time.
(() => {
    const timeValue = document.getElementById('philippineTimeValue');
    const timeDate = document.getElementById('philippineTimeDate');

    if (!timeValue || !timeDate) {
        return;
    }

    const timeFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: 'numeric',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    });

    const dateFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });

    const updatePhilippineTime = () => {
        const now = new Date();
        timeValue.textContent = timeFormatter.format(now);
        timeDate.textContent = `${dateFormatter.format(now)} (GMT+8)`;
    };

    updatePhilippineTime();
    window.setInterval(updatePhilippineTime, 1000);
})();

// Auto-submits search and filter inputs with a short debounce.
(() => {
    const filtersForm = document.getElementById('studentFiltersForm');
    const searchInput = document.getElementById('studentSearchInput');
    const courseFilter = document.getElementById('studentCourseFilter');

    if (filtersForm && searchInput && courseFilter) {
        let searchDebounceTimer = null;

        const submitFilters = () => {
            filtersForm.submit();
        };

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                submitFilters();
            }
        });

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();

            if (searchDebounceTimer) {
                clearTimeout(searchDebounceTimer);
            }

            if (query.length >= 2) {
                searchDebounceTimer = setTimeout(() => {
                    submitFilters();
                }, 450);
            }

            if (searchInput.value === '' && courseFilter.value === '') {
                window.location.href = '/students';
            }
        });

        searchInput.addEventListener('keyup', (event) => {
            if (event.key === 'Backspace' && searchInput.value === '' && courseFilter.value === '') {
                window.location.href = '/students';
            }
        });

        courseFilter.addEventListener('change', () => {
            if (searchInput.value === '' && courseFilter.value === '') {
                window.location.href = '/students';
                return;
            }

            submitFilters();
        });
    }
})();

// Handles opening and closing the create-student modal.
(() => {
    const createModal = document.getElementById('createStudentModal');
    const openCreateButton = document.getElementById('openCreateStudentModal');
    const closeCreateButton = document.getElementById('closeCreateStudentModal');
    const cancelCreateButton = document.getElementById('cancelCreateStudentModal');

    if (!createModal || !closeCreateButton || !cancelCreateButton) {
        return;
    }

    const createForm = createModal.querySelector('form');
    const firstField = createForm?.querySelector('input, select, textarea');

    const openCreateModal = () => {
        createModal.classList.add('open');
        createModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const url = new URL(window.location.href);
        url.searchParams.set('modal', 'create');
        window.history.replaceState({}, '', `${url.pathname}${url.search}`);
        if (firstField) {
            setTimeout(() => firstField.focus(), 50);
        }
    };

    const closeCreateModal = () => {
        createModal.classList.remove('open');
        createModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        const url = new URL(window.location.href);
        url.searchParams.delete('modal');
        window.history.replaceState({}, '', `${url.pathname}${url.search}`);
    };

    if (openCreateButton) {
        openCreateButton.addEventListener('click', (event) => {
            event.preventDefault();
            openCreateModal();
        });
    }
    closeCreateButton.addEventListener('click', closeCreateModal);
    cancelCreateButton.addEventListener('click', closeCreateModal);

    createModal.addEventListener('click', (event) => {
        if (event.target === createModal) {
            closeCreateModal();
        }
    });

    if (createModal.classList.contains('open')) {
        document.body.style.overflow = 'hidden';
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && createModal.classList.contains('open')) {
            closeCreateModal();
        }
    });
})();

// Populates and manages the edit-student modal.
(() => {
    const editModal = document.getElementById('editStudentModal');
    const closeEditButton = document.getElementById('closeEditStudentModal');
    const cancelEditButton = document.getElementById('cancelEditStudentModal');
    const editForm = document.getElementById('editStudentForm');
    const subtitle = document.getElementById('editStudentSubtitle');
    const firstNameInput = document.getElementById('edit_first_name');
    const lastNameInput = document.getElementById('edit_last_name');
    const ageInput = document.getElementById('edit_age');
    const courseInput = document.getElementById('edit_course');

    if (!editModal || !closeEditButton || !cancelEditButton || !editForm || !subtitle) {
        return;
    }

    const openEditModal = ({ id, firstName, lastName, age, course }) => {
        editForm.action = `/students/${id}`;
        firstNameInput.value = firstName || '';
        lastNameInput.value = lastName || '';
        ageInput.value = age || '';
        courseInput.value = course || '';
        subtitle.textContent = `Updating info for ${firstName} ${lastName}.`;
        editModal.classList.add('open');
        editModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const url = new URL(window.location.href);
        url.searchParams.set('modal', 'edit');
        url.searchParams.set('edit', id);
        window.history.replaceState({}, '', `${url.pathname}${url.search}`);
        setTimeout(() => firstNameInput.focus(), 50);
    };

    const closeEditModal = () => {
        editModal.classList.remove('open');
        editModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        const url = new URL(window.location.href);
        url.searchParams.delete('modal');
        url.searchParams.delete('edit');
        window.history.replaceState({}, '', `${url.pathname}${url.search}`);
    };

    document.querySelectorAll('[data-edit-trigger]').forEach((button) => {
        button.addEventListener('click', () => {
            openEditModal({
                id: button.getAttribute('data-edit-id'),
                firstName: button.getAttribute('data-edit-first-name'),
                lastName: button.getAttribute('data-edit-last-name'),
                age: button.getAttribute('data-edit-age'),
                course: button.getAttribute('data-edit-course'),
            });
        });
    });

    closeEditButton.addEventListener('click', closeEditModal);
    cancelEditButton.addEventListener('click', closeEditModal);

    editModal.addEventListener('click', (event) => {
        if (event.target === editModal) {
            closeEditModal();
        }
    });

    if (editModal.classList.contains('open')) {
        document.body.style.overflow = 'hidden';
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && editModal.classList.contains('open')) {
            closeEditModal();
        }
    });
})();
</script>

@endsection
