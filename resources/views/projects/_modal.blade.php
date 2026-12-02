@php($usesOldInput = old('_form_id') === $formId)
@php($modalId = $formId.'-modal')
@php($publishedAt = $usesOldInput ? old('published_at') : $portfolio->published_at?->format('Y-m-d'))
@php($selectedDate = is_string($publishedAt) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $publishedAt) ? $publishedAt : null)
@php($selectedDateDisplay = $selectedDate ? sprintf('%s/%s/%s', substr($selectedDate, 5, 2), substr($selectedDate, 8, 2), substr($selectedDate, 0, 4)) : 'Choose a date...')
@php($selectedTechnologyIds = (array) ($usesOldInput ? old('technology_ids', []) : ($portfolio->exists ? $portfolio->technologies->modelKeys() : [])))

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
            <input form="{{ $formId }}" id="{{ $formId }}-title" name="title" value="{{ $usesOldInput ? old('title') : $portfolio->title }}" class="form-control @error('title') is-invalid @enderror" required maxlength="255">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="{{ $formId }}-description" class="form-label">Description</label>
            <textarea form="{{ $formId }}" id="{{ $formId }}-description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ $usesOldInput ? old('description') : $portfolio->description }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <fieldset class="mb-3">
            <legend class="form-label">Technologies</legend>
            <div class="row g-2">
                @foreach ($technologies as $technology)
                    @php($technologyInputId = $formId.'-technology-'.$technology->id)
                    <div class="sm:col-6 lg:col-4">
                        <div class="form-field">
                            <input form="{{ $formId }}" id="{{ $technologyInputId }}" class="check @error('technology_ids') is-invalid @enderror" type="checkbox" name="technology_ids[]" value="{{ $technology->id }}" @checked(in_array($technology->id, $selectedTechnologyIds))>
                            <label for="{{ $technologyInputId }}">{{ $technology->name }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('technology_ids')
                <div class="fg-danger small mt-1">{{ $message }}</div>
            @enderror
        </fieldset>

        <div class="mb-3">
            <label for="{{ $formId }}-cover-image" class="form-label">Cover image (optional, max 5 MB)</label>
            <input form="{{ $formId }}" id="{{ $formId }}-cover-image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control @error('cover_image') is-invalid @enderror">
            @error('cover_image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($portfolio->cover_image_path)
                <img src="{{ asset('storage/'.$portfolio->cover_image_path) }}" alt="Current project cover" class="img-thumbnail mt-3" style="max-height: 180px;">
                <p class="form-text">Leave this blank to keep the current image.</p>
            @endif
        </div>

        <div>
            <span id="{{ $formId }}-published-at-label" class="form-label">Publish date</span>
            <button type="button" class="btn-solid theme-primary justify-content-start @error('published_at') is-invalid @enderror" id="{{ $formId }}-published-at-picker" aria-labelledby="{{ $formId }}-published-at-label {{ $formId }}-published-at-display" data-bs-locale="en-US" data-bs-date-format='{"month":"2-digit","day":"2-digit","year":"numeric"}' data-bs-toggle="datepicker" data-bs-selected-dates='@json($selectedDate ? [$selectedDate] : [])' data-datepicker-input="{{ $formId }}-published-at">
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
            @if ($portfolio->exists)
                <form action="{{ route('projects.destroy', $portfolio) }}" method="POST" onsubmit="return confirm('Delete this project?')">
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
