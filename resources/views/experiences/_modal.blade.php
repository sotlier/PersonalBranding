@php($usesOldInput = old('_form_id') === $formId)
@php($modalId = $formId.'-modal')
@php($startDate = $usesOldInput ? old('start_date') : $experience->start_date?->format('Y-m-d'))
@php($selectedStartDate = is_string($startDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ? $startDate : null)
@php($selectedStartDateDisplay = $selectedStartDate ? sprintf('%s/%s/%s', substr($selectedStartDate, 5, 2), substr($selectedStartDate, 8, 2), substr($selectedStartDate, 0, 4)) : 'Choose a date...')
@php($endDate = $usesOldInput ? old('end_date') : $experience->end_date?->format('Y-m-d'))
@php($selectedEndDate = is_string($endDate) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ? $endDate : null)
@php($selectedEndDateDisplay = $selectedEndDate ? sprintf('%s/%s/%s', substr($selectedEndDate, 5, 2), substr($selectedEndDate, 8, 2), substr($selectedEndDate, 0, 4)) : 'Choose a date...')
<dialog class="dialog dialog-lg" id="{{ $modalId }}" aria-labelledby="{{ $modalId }}-title" @if ($errors->any() && $usesOldInput) data-bs-show-on-load="true" @endif>
    <form id="{{ $formId }}" action="{{ $action }}" method="POST">
        @csrf
        @if ($httpMethod !== 'POST')
            @method($httpMethod)
        @endif
        <input type="hidden" name="_form_id" value="{{ $formId }}">
    </form>

    <div class="dialog-header">
        <h2 class="dialog-title fs-lg" id="{{ $modalId }}-title">{{ $modalTitle }}</h2>
        <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
    </div>
    <div class="dialog-body">
        <div class="row g-3">
                    <div class="md:col-6">
                        <label for="{{ $formId }}-role" class="form-label">Role</label>
                        <input form="{{ $formId }}" id="{{ $formId }}-role" name="role" value="{{ $usesOldInput ? old('role') : $experience->role }}" class="form-control @error('role') is-invalid @enderror" required maxlength="255">
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md:col-6">
                        <label for="{{ $formId }}-company" class="form-label">Company</label>
                        <input form="{{ $formId }}" id="{{ $formId }}-company" name="company" value="{{ $usesOldInput ? old('company') : $experience->company }}" class="form-control @error('company') is-invalid @enderror" required maxlength="255">
                        @error('company')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md:col-6">
                        <span id="{{ $formId }}-start-date-label" class="form-label">Start date</span>
                        <input form="{{ $formId }}" id="{{ $formId }}-start-date" name="start_date" type="hidden" value="{{ $selectedStartDate }}">
                        <button type="button" class="btn-solid theme-primary justify-content-start @error('start_date') is-invalid @enderror" id="{{ $formId }}-start-date-picker" aria-labelledby="{{ $formId }}-start-date-label {{ $formId }}-start-date-display" data-bs-locale="en-US" data-bs-date-format='{"month":"2-digit","day":"2-digit","year":"numeric"}' data-bs-toggle="datepicker" data-bs-selected-dates='@json($selectedStartDate ? [$selectedStartDate] : [])' data-datepicker-input="{{ $formId }}-start-date">
                            <i class="bi bi-calendar-week me-2" aria-hidden="true"></i>
                            <span id="{{ $formId }}-start-date-display" data-bs-datepicker-display>{{ $selectedStartDateDisplay }}</span>
                        </button>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md:col-6">
                        <span id="{{ $formId }}-end-date-label" class="form-label">End date <span class="fg-secondary">(leave blank if current)</span></span>
                        <input form="{{ $formId }}" id="{{ $formId }}-end-date" name="end_date" type="hidden" value="{{ $selectedEndDate }}">
                        <button type="button" class="btn-solid theme-primary justify-content-start @error('end_date') is-invalid @enderror" id="{{ $formId }}-end-date-picker" aria-labelledby="{{ $formId }}-end-date-label {{ $formId }}-end-date-display" data-bs-locale="en-US" data-bs-date-format='{"month":"2-digit","day":"2-digit","year":"numeric"}' data-bs-toggle="datepicker" data-bs-selected-dates='@json($selectedEndDate ? [$selectedEndDate] : [])' data-datepicker-input="{{ $formId }}-end-date">
                            <i class="bi bi-calendar-week me-2" aria-hidden="true"></i>
                            <span id="{{ $formId }}-end-date-display" data-bs-datepicker-display>{{ $selectedEndDateDisplay }}</span>
                        </button>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="{{ $formId }}-description" class="form-label">Description</label>
                        <textarea form="{{ $formId }}" id="{{ $formId }}-description" name="description" rows="4" maxlength="5000" class="form-control @error('description') is-invalid @enderror" required>{{ $usesOldInput ? old('description') : $experience->description }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
        </div>
    </div>
    <div class="dialog-footer justify-content-between">
        <div>
            @if ($experience->exists)
                <form action="{{ route('experiences.destroy', $experience) }}" method="POST" onsubmit="return confirm('Delete this experience?')">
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
