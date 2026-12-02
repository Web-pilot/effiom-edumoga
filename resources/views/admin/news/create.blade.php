
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Add Village News</h2>
        <p>Create a new announcement or community update.</p>
    </div>

    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to News
    </a>
</div>

<div class="content-card">

    <form action="{{ route('admin.news.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>News Title</label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Enter news title"
                       required>

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" required>
                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                        Save as Draft
                    </option>

                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                        Publish Now
                    </option>
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label>Short Description</label>

                <textarea name="excerpt"
                          rows="3"
                          placeholder="Write a short summary of this news">{{ old('excerpt') }}</textarea>

                @error('excerpt')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label>News Content</label>

                <textarea name="content"
                          rows="10"
                          placeholder="Write the full news article here..."
                          required>{{ old('content') }}</textarea>

                @error('content')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label>Featured Image (Optional)</label>

                <input type="file"
                       name="featured_image"
                       accept="image/jpeg,image/png,image/webp">

                <small>Maximum image size: 2MB.</small>

                @error('featured_image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save News
            </button>

            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
