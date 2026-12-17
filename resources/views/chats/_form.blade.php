<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>
    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">-- Choose Category --</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $chat->category_id ?? '') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">Content</label>
    <textarea name="content" id="content" rows="4" maxlength="280" class="form-control @error('content') is-invalid @enderror" placeholder="Share your thoughts..." required>{{ old('content', $chat->content ?? '') }}</textarea>
    @error('content')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex justify-content-between align-items-center">
    <button type="submit" class="btn btn-primary px-4">{{ $buttonText ?? 'Save Chat' }}</button>
    <a href="{{ route('chats.index') }}" class="text-decoration-none text-secondary">Cancel</a>
</div>