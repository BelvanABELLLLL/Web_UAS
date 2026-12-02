@php
    $cartCount = (int) ($book->carts_count ?? $book->carts()->count());
    $deletionReasons = [];

    if ($book->stok > 0) {
        $deletionReasons[] = sprintf('Stok masih tersedia (%d eksemplar).', $book->stok);
    }

    if ($cartCount > 0) {
        $deletionReasons[] = 'Buku masih ada di keranjang pelanggan.';
    }
@endphp

<div class="{{ $containerClass ?? 'd-flex gap-2 mt-2 pt-1' }}">
    <a href="{{ route('books.edit', $book) }}"
        class="btn btn-sm {{ $editBtnClass ?? 'flex-grow-1' }}"
        style="background-color: #e8eddf; color: #586b48; border: 1px solid #d5ddc9;">
        <i class="bi bi-pencil-square"></i> Edit Buku
    </a>

    @if($deletionReasons)
        <button type="button"
            class="btn btn-sm px-2 book-delete-blocked-action"
            style="background-color: #eeeeeb; color: #77776f; border: 1px solid #deded8;"
            aria-label="Hapus buku dinonaktifkan"
            aria-disabled="true"
            data-delete-blocked-reason="{{ implode(' ', $deletionReasons) }}">
            <i class="bi bi-trash3"></i>
        </button>
    @else
        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#bookDeleteConfirmationModal"
                data-book-title="{{ $book->judul }}"
                class="btn btn-sm px-2 book-delete-confirm-trigger"
                style="background-color: #f5e5e2; color: #a34f46; border: 1px solid #ebd0cb;"
                title="Hapus Buku">
                <i class="bi bi-trash3"></i>
            </button>
        </form>
    @endif
</div>
