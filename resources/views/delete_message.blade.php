    <!-- Delete Research Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <!-- Styled Header -->
            <div class="modal-header">
                <div class="d-flex align-items-center text-danger">
                    <div class="flex-shrink-0 me-3 ms-3">
                        <i class="fas fa-exclamation-triangle fa-3x"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-2">Are you sure to delete this Permenetly?</h5>
                    </div>
                </div>
            </div>


            <!-- Footer with Delete Form -->
            <div class="modal-footer justify-content-center">
                <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Yes, Delete
                </button>
                </form>
            </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        document.addEventListener('click', function (e) {

            const button = e.target.closest('.open-delete-modal');

            if (!button) return; // که دا button نه وي، nothing

            e.preventDefault();

            const url = button.getAttribute('data-url');

            const deleteForm = document.getElementById('deleteForm');
            deleteForm.setAttribute('action', url);

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();

        });
    </script>
