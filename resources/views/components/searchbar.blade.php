@props(['id' => 'search', 'placeholder' => 'Search...'])

<div class="searchbar">
    <input type="search" id="{{ $id }}" placeholder="{{ $placeholder }}" autocomplete="off">
</div>

<style>
    .searchbar { margin-top: 16px; }
</style>