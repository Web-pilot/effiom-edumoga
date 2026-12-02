
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Village History</h2>
        <p>Update this historical information.</p>
    </div>

    <a href="{{ route('admin.histories.index') }}" class="btn btn-secondary">
        Back to History
    </a>
</div>

<div class="content-card">

    <form action="{{ route('admin.histories.update', $history) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $history->title) }}" required>
                @error('title') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>

                    @foreach(['Origin', 'Culture', 'Traditions', 'Leadership', 'Historical Events', 'Landmarks', 'Other'] as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $history->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group full-width">
                <label>Short Description</label>
                <textarea name="excerpt" rows="3">{{ old('excerpt', $history->excerpt) }}</textarea>
                @error('excerpt') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group full-width">
                <label>Full Historical Information</label>
                <textarea name="content" rows="10" required>{{ old('content', $history->content) }}</textarea>
                @error('content') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Current Featured Image</label>

                @if($history->featured_image)
                    <img src="{{ asset('storage/' . $history->featured_image) }}"
                         alt="{{ $history->title }}"
                         style="width: 150px; height: 100px; object-fit: cover; display: block; margin-bottom: 10px;">
                @else
                    <p>No featured image uploaded.</p>
                @endif

                <label>Replace Image (Optional)</label>
                <input type="file" name="featured_image" accept="image/*">
                @error('featured_image') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Publication Status</label>
                <select name="status" required>
                    <option value="draft"
                        {{ old('status', $history->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published"
                        {{ old('status', $history->status) == 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>
                @error('status') <small class="error-text">{{ $message }}</small> @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Update History
            </button>

            <a href="{{ route('admin.histories.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
