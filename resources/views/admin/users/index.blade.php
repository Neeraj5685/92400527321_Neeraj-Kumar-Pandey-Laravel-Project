@extends('layouts.admin')

@section('title', 'User Management - Admin Panel')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-navy mb-1"><i class="bi bi-people-fill text-primary me-2"></i> User & Applicant Management</h3>
        <p class="text-muted small mb-0">Inspect registered user accounts, administrative profiles, and commuter records.</p>
    </div>
</div>

<!-- Search & Role Filter -->
<div class="card card-custom p-3 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone number..." value="{{ $search }}">
            </div>
        </div>

        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">-- All Roles --</option>
                <option value="applicant" {{ $role === 'applicant' ? 'selected' : '' }}>Applicants Only</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrators Only</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            @if($search || $role)
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="card card-custom">
    <div class="card-body p-0">
        @if($users->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi bi-people fs-1 d-block mb-2"></i>
                <h5>No users found</h5>
                <p class="small mb-0">Try clearing filters or search queries.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Applications</th>
                            <th>Registered Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td>{{ $u->id }}</td>
                                <td class="fw-bold text-navy">
                                    <a href="{{ route('admin.users.show', $u->id) }}" class="text-decoration-none">
                                        {{ $u->name }}
                                    </a>
                                </td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->phone ?? 'N/A' }}</td>
                                <td>
                                    @if($u->isAdmin())
                                        <span class="badge bg-danger">Administrator</span>
                                    @else
                                        <span class="badge bg-primary">Applicant</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $u->applications_count }} applications</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $u->created_at ? $u->created_at->format('d M Y') : 'N/A' }}</small>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-outline-secondary" title="View Profile & Passes">
                                            <i class="bi bi-eye"></i> Details
                                        </a>
                                        @if($u->id !== Auth::id())
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete user \'{{ $u->name }}\' and all associated records?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete User">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
