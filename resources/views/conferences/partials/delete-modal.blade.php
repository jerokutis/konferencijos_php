<div
    class="modal fade"
    id="delete-modal-{{ $conference->id }}"
    tabindex="-1"
    aria-labelledby="delete-title-{{ $conference->id }}"
    aria-describedby="delete-message-{{ $conference->id }}"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2
                    class="modal-title fs-5"
                    id="delete-title-{{ $conference->id }}"
                >
                    {{ __('conferences.delete_title') }}
                </h2>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="{{ __('conferences.close') }}"
                ></button>
            </div>

            <div class="modal-body">
                <p id="delete-message-{{ $conference->id }}">
                    {{ __('conferences.delete_message', ['title' => $conference->title]) }}
                </p>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    {{ __('conferences.cancel') }}
                </button>

                <form
                    action="{{ route('conferences.destroy', $conference) }}"
                    method="POST"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        {{ __('conferences.delete_confirm') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
