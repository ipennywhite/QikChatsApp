<div class="mb-3">
    <label for="name" class="form-label">Category Name</label>
    <input
        type="text"
        name="name"
        id="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $category->name ?? '') }}"
        placeholder="e.g., General, Tech, Announcements"
        maxlength="100"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-between align-items-center">
    <button type="submit" class="btn btn-primary px-4">{{ $buttonText ?? 'Save Category' }}</button>
    <a href="{{ route('categories.index') }}" class="text-decoration-none text-secondary">Cancel</a>
</div>