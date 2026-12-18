@props(['id'])

<div id="{{ $id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-md rounded-xl bg-white shadow-xl">
        <div class="modal-header flex items-center justify-between border-b border-gray-200 px-5 py-4">
            <h2 class="text-lg font-semibold text-gray-900"></h2>
            <button type="button" class="modal-close rounded-md bg-transparent px-2 py-1 text-2xl leading-none text-gray-500 hover:bg-gray-100 hover:text-gray-700" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body p-5 text-sm text-gray-700"></div>
    </div>
</div>