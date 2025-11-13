@extends('layouts.app')

@section('title', 'Inward / Outward Transaction')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-arrow-down-up"></i> Record Transaction
                    </h5>
                    <a href="{{ route('materials.list') }}" class="text-white">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('transactions.store') }}" id="transactionForm">
                        @csrf

                        <div class="row g-3">
                            <!-- Category -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                                <select id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Material -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Material <span class="text-danger">*</span></label>
                                <select name="material_id" id="material_id" class="form-select @error('material_id') is-invalid @enderror" required>
                                    <option value="">Select Category First</option>
                                </select>
                                @error('material_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="transaction_date" 
                                       class="form-control @error('transaction_date') is-invalid @enderror" 
                                       value="{{ old('transaction_date', today()->format('Y-m-d')) }}"
                                       required>
                                @error('transaction_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">
                                    Quantity <span class="text-danger">*</span>
                                    <small class="text-muted">(+ve = Inward, -ve = Outward)</small>
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       name="quantity" 
                                       id="quantity"
                                       class="form-control @error('quantity') is-invalid @enderror" 
                                       placeholder="e.g., 50 or -20"
                                       value="{{ old('quantity') }}"
                                       required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Live Balance Preview -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Current Balance</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="bi bi-calculator"></i>
                                    </span>
                                    <input type="text" 
                                           id="current_balance_display" 
                                           class="form-control bg-white" 
                                           readonly 
                                           value="Select material to view">
                                </div>
                                <small class="text-muted">After this transaction: <span id="new_balance">-</span></small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Save Transaction
                            </button>
                            <a href="{{ route('materials.list') }}" class="btn btn-secondary btn-lg">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const materialSelect = document.getElementById('material_id');
    const quantityInput = document.getElementById('quantity');
    const currentBalanceDisplay = document.getElementById('current_balance_display');
    const newBalanceSpan = document.getElementById('new_balance');

    let currentBalance = 0;

    // Load materials on category change
    categorySelect.addEventListener('change', async function () {
        const categoryId = this.value;
        materialSelect.innerHTML = '<option value="">Loading...</option>';

        if (!categoryId) {
            materialSelect.innerHTML = '<option value="">Select Category First</option>';
            resetBalance();
            return;
        }

        try {
            const res = await fetch(`/api/materials/by-category/${categoryId}`);
            const materials = await res.json();

            materialSelect.innerHTML = '<option value="">Select Material</option>';
            materials.forEach(mat => {
                const opt = new Option(mat.name, mat.id);
                materialSelect.add(opt);
            });

            // Auto-select if old input
            @if(old('material_id'))
                materialSelect.value = '{{ old('material_id') }}';
                loadMaterialBalance();
            @endif

        } catch (err) {
            materialSelect.innerHTML = '<option value="">Error loading</option>';
        }
    });

    // Load balance when material selected
    materialSelect.addEventListener('change', loadMaterialBalance);

    // Update live balance on quantity change
    quantityInput.addEventListener('input', updateLiveBalance);

    // Initial load if old data exists
    @if(old('category_id'))
        categorySelect.value = '{{ old('category_id') }}';
        categorySelect.dispatchEvent(new Event('change'));
    @endif

    // Functions
    async function loadMaterialBalance() {
        const materialId = materialSelect.value;
        if (!materialId) {
            resetBalance();
            return;
        }

        try {
            const res = await fetch(`/materials/${materialId}/balance`);
            const data = await res.json();
            currentBalance = parseFloat(data.current_balance) || 0;
            currentBalanceDisplay.value = currentBalance.toFixed(2);
            updateLiveBalance();
        } catch {
            currentBalanceDisplay.value = 'Error';
        }
    }

    function updateLiveBalance() {
        const qty = parseFloat(quantityInput.value) || 0;
        const newBal = currentBalance + qty;
        newBalanceSpan.textContent = newBal.toFixed(2);
        newBalanceSpan.className = newBal < 0 ? 'text-danger fw-bold' : 'text-success fw-bold';
    }

    function resetBalance() {
        currentBalance = 0;
        currentBalanceDisplay.value = 'Select material';
        newBalanceSpan.textContent = '-';
    }

    // Trigger initial load
    if (categorySelect.value) {
        categorySelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush