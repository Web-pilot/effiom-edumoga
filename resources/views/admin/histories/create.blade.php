
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Add Village History</h2>
        <p>Register historical information about Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.histories.index') }}" class="btn btn-secondary">
        Back to History
    </a>
</div>

<div class="content-card">

    <form action="{{ route('admin.histories.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
                @error('title') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" required>
                    <option value="">Select Category</option>

                    @foreach(['Origin', 'Culture', 'Traditions', 'Leadership', 'Historical Events', 'Landmarks', 'Other'] as $category)
                        <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group full-width">
                <label>Short Description</label>
                <textarea name="excerpt" rows="3">{{ old('excerpt') }}</textarea>
                @error('excerpt') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group full-width">
                <label>Full Historical Information</label>
                <textarea name="content" rows="10" required>{{ old('content') }}</textarea>
                @error('content') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Featured Image</label>
                <input type="file" name="featured_image" accept="image/*">
                @error('featured_image') <small class="error-text">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Publication Status</label>
                <select name="status" required>
                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>
                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>
                @error('status') <small class="error-text">{{ $message }}</small> @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Save History
            </button>

            <a href="{{ route('admin.histories.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
