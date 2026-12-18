@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="mt-6">
    <label for="{{ $id }}" class="sr-only">Search</label>
    <input
        type="search"
        id="{{ $id }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >
</div>