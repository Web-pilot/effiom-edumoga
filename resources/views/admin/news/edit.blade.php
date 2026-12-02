
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit News</h2>
        <p>Update this village news article.</p>
    </div>

    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to News
    </a>
</div>

<div class="content-card">

    <form action="{{ route('admin.news.update', $news) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>News Title</label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $news->title) }}"
                       required>

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="status" required>
                    <option value="draft"
                        {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>
                        Draft
                    </option>

                    <option value="published"
                        {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>
                        Published
                    </option>
                </select>

                @error('status')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label>Short Description</label>

                <textarea name="excerpt" rows="3">{{ old('excerpt', $news->excerpt) }}</textarea>

                @error('excerpt')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">
                <label>News Content</label>

                <textarea name="content" rows="10" required>{{ old('content', $news->content) }}</textarea>

                @error('content')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group full-width">

                <label>Current Featured Image</label>

                @if($news->featured_image)
                    <div style="margin-bottom: 15px;">
                        <img src="{{ asset('storage/' . $news->featured_image) }}"
                             alt="{{ $news->title }}"
                             style="width: 200px; max-height: 150px; object-fit: cover; border-radius: 8px;">
                    </div>
                @else
                    <p>No featured image uploaded.</p>
                @endif

                <label>Upload New Image (Optional)</label>

                <input type="file"
                       name="featured_image"
                       accept="image/jpeg,image/png,image/webp">

                <small>Maximum image size: 2MB. Leave empty to keep the current image.</small>

                @error('featured_image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update News
            </button>

            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
