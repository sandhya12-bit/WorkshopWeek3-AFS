@props(['id'])

<div id="{{ $id }}" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h2></h2>
            <button type="button" class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body"></div>
    </div>
</div>

<style>
    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .45);
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 16px;
    }
    .modal.open { display: flex; }
    .modal-dialog {
        background: #fff;
        border-radius: 14px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .25);
    }
    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
    }
    .modal-header h2 { margin: 0; font-size: 18px; }
    .modal .modal-close {
        background: none;
        color: #6b7280 !important;
        font-size: 24px;
        line-height: 1;
        padding: 0 6px;
    }
    .modal-body { padding: 20px; }
    .modal .actions { display: flex; gap: 10px; margin-top: 16px; }
    .modal .btn-danger { background: var(--red); }
    .modal .btn-danger:hover { background: #b84d4d; }
    .modal .btn-secondary { background: #e5e7eb; color: #374151 !important; }
    .modal .btn-secondary:hover { background: #d1d5db; }
</style>