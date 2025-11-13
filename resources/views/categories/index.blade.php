{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Category List')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Category List</h3>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            Add Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Category Name</th>
                            <th class="text-center">Materials</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            @php
                                $isTrashed = $cat->trashed();
                            @endphp
                            <tr class="{{ $isTrashed ? 'table-secondary' : '' }}">
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    @if($isTrashed)
                                        <del class="text-muted">{{ $cat->name }}</del>
                                    @else
                                        {{ $cat->name }}
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $cat->materials_count }}</span>
                                    @if($cat->trashed_materials_count ?? 0)
                                        <span class="badge bg-secondary ms-1">
                                            {{ $cat->trashed_materials_count }} in trash
                                        </span>
                                    @endif
                                </td>
                                <td class="xc text-center">
                                    <!-- Edit (only if not trashed) -->
                                    @if(!$isTrashed)
                                        <a href="{{ route('categories.edit', $cat->id) }}"
                                           class="btn btn-sm btn-warning" title="Edit">
                                            Edit
                                        </a>
                                    @endif

                                    <!-- ONE BUTTON: Delete or Restore -->
                                    <form action="{{ route('categories.delete', $cat->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('{{ $isTrashed ? 'Restore' : 'Delete' }} {{ addslashes($cat->name) }}?{{ $isTrashed ? '' : '\nAll materials will be soft-deleted.' }}');">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm {{ $isTrashed ? 'btn-success' : 'btn-danger' }}"
                                                title="{{ $isTrashed ? 'Restore' : 'Delete' }}">
                                            {{ $isTrashed ? 'Restore' : 'Delete' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No categories found. <a href="{{ route('categories.create') }}">Add one?</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection