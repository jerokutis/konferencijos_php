<div class = "mb-3">
    <label class="form-label" for="title">{{ __('conferences.title') }}</label>
    <input
        id="title"
        name="title"
        type="text"
        class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $conference->title) }}"
        maxlength="255"
        required
    >
    @error('title')
        <p class="invalid-feedback"> {{ $message }}</p>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="description">{{ __('conferences.description') }}</label>
    <textarea
        id="description"
        name="description"
        class="form-control @error('description') is-invalid @enderror"
        rows="5"
        maxlength="10000"
        required
    >{{ old('description', $conference->description) }}</textarea>
    @error('description')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="conference_date">{{ __('conferences.date') }}</label>
    <input
        id="conference_date"
        name="conference_date"
        type="date"
        class="form-control @error('conference_date') is-invalid @enderror"
        value="{{ old('conference_date', $conference->conference_date?->format('Y-m-d')) }}"
        required
    >
    @error('conference_date')
    <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="address">{{ __('conferences.address') }}</label>
    <input
        id="address"
        name="address"
        type="text"
        class="form-control @error('address') is-invalid @enderror"
        value="{{ old('address', $conference->address) }}"
        maxlength="255"
        required
    >
    @error('address')
    <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="capacity">
        {{ __('conferences.capacity') }}
    </label>
    <input
        id="capacity"
        name="capacity"
        type="number"
        class="form-control @error('capacity') is-invalid @enderror"
        value="{{ old('capacity', $conference->capacity) }}"
        min="1"
        max="100000"
        step="1"
        required
    >
    @error('capacity')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
