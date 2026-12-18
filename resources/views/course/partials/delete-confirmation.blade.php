<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p>Are you sure you want to delete this course?</p>

    <p class="mt-3 font-semibold text-gray-900">{{ $course->name }}</p>

    <p class="mt-3 text-gray-500">This action cannot be undone.</p>

    <div class="mt-6 flex justify-end gap-3">
        <button type="button" class="rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300" data-modal-close>Cancel</button>

        <button
            id="delete-button"
            data-id="{{ $course->id }}"
            type="button"
            class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 disabled:opacity-50"
            onclick="confirmDelete(this)"
        >Yes, Delete</button>
    </div>
</form>