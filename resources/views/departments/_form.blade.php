@php $isEdit = isset($department); @endphp

<div class="mb-3">
    <label class="form-label">Department code</label>
    <input type="text" name="department_id" class="form-control @error('department_id') is-invalid @enderror"
           value="{{ old('department_id', $department->department_id ?? '') }}" {{ $isEdit ? 'readonly' : '' }}>
    @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">College</label>
    <input type="text" name="college" class="form-control @error('college') is-invalid @enderror"
           value="{{ old('college', $department->college ?? '') }}">
    @error('college') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $department->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>