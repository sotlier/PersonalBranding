@php($usesOldInput = old('_form_id') === $formId)
@php($modalId = $formId.'-modal')
@php($publishedAt = $usesOldInput ? old('published_at') : $blog->published_at?->format('Y-m-d\TH:i'))
@php($selectedDate = is_string($publishedAt) && preg_match('/^\d{4}-\d{2}-\d{2}(?:T\d{2}:\d{2})?$/', $publishedAt) ? substr($publishedAt, 0, 10) : null)
@php($selectedDateDisplay = $selectedDate ? sprintf('%s/%s/%s', substr($selectedDate, 5, 2), substr($selectedDate, 8, 2), substr($selectedDate, 0, 4)) : 'Choose a date...')

<dialog class="dialog dialog-lg" id="{{ $modalId }}" aria-labelledby="{{ $modalId }}-title" @if ($errors->any() && $usesOldInput) data-bs-show-on-load="true" @endif>
    <form id="{{ $formId }}" action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($httpMethod !== 'POST')
            @method($httpMethod)
        @endif
        <input type="hidden" name="_form_id" value="{{ $formId }}">
        <input type="hidden" name="published_at" id="{{ $formId }}-published-at" value="{{ $selectedDate }}">
    </form>

    <div class="dialog-header">
        <h2 class="dialog-title fs-lg" id="{{ $modalId }}-title">{{ $modalTitle }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <div class="mb-3">
            <label for="{{ $formId }}-title" class="form-label">Title</label>
            <input form="{{ $formId }}" id="{{ $formId }}-title" name="title" value="{{ $usesOldInput ? old('title') : $blog->title }}" class="form-control @error('title') is-invalid @enderror" required maxlength="255">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="{{ $formId }}-category" class="form-label">Category</label>
            <select form="{{ $formId }}" id="{{ $formId }}-category" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($usesOldInput ? old('category_id') : $blog->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="{{ $formId }}-content" class="form-label">Article content</label>
            <textarea form="{{ $formId }}" id="{{ $formId }}-content" name="content" rows="8" class="form-control @error('content') is-invalid @enderror" required>{{ $usesOldInput ? old('content') : $blog->content }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="{{ $formId }}-cover-image" class="form-label">Cover image (optional, max 5 MB)</label>
            <input form="{{ $formId }}" id="{{ $formId }}-cover-image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control @error('cover_image') is-invalid @enderror">
            @error('cover_image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($blog->cover_image_path)
                <img src="{{ asset('storage/'.$blog->cover_image_path) }}" alt="Current article cover" class="img-thumbnail mt-3" style="max-height: 180px;">
                <p class="form-text">Leave this blank to keep the current image.</p>
            @endif
        </div>

        <div>
            <span id="{{ $formId }}-published-at-label" class="form-label">Publish date</span>
            <button type="button" class="btn-solid theme-primary justify-content-start @error('published_at') is-invalid @enderror" id="{{ $formId }}-published-at-picker" aria-labelledby="{{ $formId }}-published-at-label {{ $formId }}-published-at-display" data-bs-locale="en-US" data-bs-date-format='{"month":"2-digit","day":"2-digit","year":"numeric"}' data-bs-toggle="datepicker" data-bs-selected-dates='@json($selectedDate ? [$selectedDate] : [])' data-datepicker-input="{{ $formId }}-published-at" data-datepicker-include-time>
                <i class="bi bi-calendar-week me-2" aria-hidden="true"></i>
                <span id="{{ $formId }}-published-at-display" data-bs-datepicker-display>{{ $selectedDateDisplay }}</span>
            </button>
            @error('published_at')
                <div class="fg-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="dialog-footer justify-content-between">
        <div>
            @if ($blog->exists)
                <form action="{{ route('blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Delete this article?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-outline theme-danger">Delete</button>
                </form>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-outline theme-secondary" data-bs-dismiss="dialog">Cancel</button>
            <button type="submit" form="{{ $formId }}" class="btn-solid theme-primary">{{ $submitLabel }}</button>
        </div>
    </div>
</dialog>
