<div>
    <label for="title">{{ __('conferences.title') }}</label>
    <input
        id="title"
        name="title"
        type="text"
        value="{{ old('title', $conference->title) }}"
        maxlength="255"
        required
    >
    @error('title')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description">{{ __('conferences.description') }}</label>
    <textarea
        id="description"
        name="description"
        rows="5"
        maxlength="10000"
        required
    >{{ old('description', $conference->description) }}</textarea>
    @error('description')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="conference_date">{{ __('conferences.date') }}</label>
    <input
        id="conference_date"
        name="conference_date"
        type="date"
        value="{{ old('conference_date', $conference->conference_date?->format('Y-m-d')) }}"
        required
    >
    @error('conference_date')
    <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="address">{{ __('conferences.address') }}</label>
    <input
        id="address"
        name="address"
        type="text"
        value="{{ old('address', $conference->address) }}"
        maxlength="255"
        required
    >
    @error('address')
    <p>{{ $message }}</p>
    @enderror
</div>
