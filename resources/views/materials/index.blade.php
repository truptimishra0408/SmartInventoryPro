{{-- resources/views/materials/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Material Dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Material Dashboard</h3>
        <div>
            <a href="{{ route('materials.create') }}" class="btn btn-primary me-2">
                Add Material
            </a>
            @if(\App\Models\Material::onlyTrashed()->exists())
                <span class="badge bg-danger fs-6 align-middle">
                    {{ \App\Models\Material::onlyTrashed()->count() }} in Trash
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search -->
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" 
                   placeholder="Search material or category..." 
                   value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
    </form>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Material</th>
                        <th class="text-end">Opening</th>
                        <th class="text-end">Current Balance</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $mat)
                        @php
                            $isTrashed = $mat->trashed();
                            $rowNum = $loop->iteration + ($materials->currentPage() - 1) * $materials->perPage();
                        @endphp
                        <tr class="{{ $isTrashed ? 'table-danger' : '' }}">
                            <td>{{ $rowNum }}</td>
                            <td>{{ $mat->category->name ?? '—' }}</td>
                            <td>
                                <strong>{{ $mat->name }}</strong>
                                @if($isTrashed)
                                    <small class="text-muted ms-1">(Deleted)</small>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($mat->opening_balance, 2) }}</td>
                            <td class="text-end fw-bold {{ $mat->current_balance < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($mat->current_balance, 2) }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $isTrashed ? 'bg-danger' : 'bg-success' }}">
                                    {{ $isTrashed ? 'Deleted' : 'Active' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <!-- Edit (only if active) -->
                                @if(!$isTrashed)
                                    <a href="{{ route('materials.edit', $mat->id) }}" 
                                       class="btn btn-sm btn-warning me-1" title="Edit">
                                        Edit
                                    </a>
                                @endif

                                <!-- ONE SMART BUTTON -->
                                <form action="{{ route('materials.delete', $mat->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-sm {{ $isTrashed ? 'btn-success' : 'btn-danger' }}"
                                            onclick="return confirm('{{ $isTrashed ? 'Restore' : 'Delete' }} {{ addslashes($mat->name) }}?')">
                                        {{ $isTrashed ? 'Restore' : 'Delete' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No materials found. 
                                <a href="{{ route('materials.create') }}">Add one?</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $materials->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection