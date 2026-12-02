{{-- Modal Manajemen Kategori Buku - Florid Read --}}
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-bottom px-4 py-3" style="background: #f7f8f2;">
                <div>
                    <h5 class="modal-title fw-bold mb-0" style="color: #344331;">
                        <i class="bi bi-tags-fill me-1" style="color: #71845d;"></i>
                        Kelola Kategori Buku
                    </h5>
                    <div class="small mt-1" style="color: #788071;">
                        Kategori yang masih memiliki buku tidak dapat dihapus.
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4" style="background: #fffef9;">

                {{-- Form Tambah Kategori --}}
                <form action="{{ route('categories.store') }}" method="POST"
                    class="row g-2 mb-4 p-3 rounded-4"
                    style="background: #f3f5ed; border: 1px solid #dce4d2;">
                    @csrf

                    <div class="col-12 mb-1">
                        <span class="fw-bold small" style="color: #526546;">
                            <i class="bi bi-plus-circle-fill me-1"></i>
                            Tambah Kategori Baru
                        </span>
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="nama"
                            class="form-control form-control-sm"
                            placeholder="Nama Kategori *"
                            maxlength="25" required>
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="kode_ddc"
                            class="form-control form-control-sm"
                            placeholder="Kode Rak"
                            maxlength="15">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="deskripsi"
                            class="form-control form-control-sm"
                            placeholder="Keterangan"
                            maxlength="100">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm w-100"
                            style="background: #687c55; color: white;">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </button>
                    </div>
                </form>

                {{-- Tabel Kategori --}}
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr style="background: #f7f8f2;">
                                <th style="width: 34%;">Nama Kategori</th>
                                <th style="width: 18%;">Kode Rak</th>
                                <th style="width: 24%;">Keterangan</th>
                                <th style="width: 10%;">Buku</th>
                                <th class="text-end" style="width: 14%;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categories as $cat)
                                @php
                                    $bookCount = $cat->books_count ?? $cat->books()->count();
                                    $catHasBooks = $bookCount > 0;
                                    $catHasCart = $cat->hasBooksInCart();
                                @endphp

                                <tr>
                                    <td colspan="5" class="p-0 border-0">
                                        <form action="{{ route('categories.update', $cat) }}"
                                            method="POST"
                                            class="row g-2 align-items-center py-2 px-2 border-bottom m-0">
                                            @csrf
                                            @method('PUT')

                                            <div class="col-md-4">
                                                <input type="text" name="nama"
                                                    value="{{ $cat->nama }}"
                                                    maxlength="25"
                                                    class="form-control form-control-sm fw-bold"
                                                    required>
                                            </div>

                                            <div class="col-md-2">
                                                <input type="text" name="kode_ddc"
                                                    value="{{ $cat->kode_ddc }}"
                                                    maxlength="15"
                                                    class="form-control form-control-sm font-monospace"
                                                    placeholder="Kode">
                                            </div>

                                            <div class="col-md-3">
                                                <input type="text" name="deskripsi"
                                                    value="{{ $cat->deskripsi }}"
                                                    maxlength="100"
                                                    class="form-control form-control-sm"
                                                    placeholder="Keterangan">
                                            </div>

                                            <div class="col-md-1 text-center">
                                                <span class="badge"
                                                    style="background: #e8eddf; color: #586b48;">
                                                    {{ $bookCount }}
                                                </span>
                                            </div>

                                            <div class="col-md-2 text-end d-flex justify-content-end gap-1">
                                                <button type="submit"
                                                    class="btn btn-sm"
                                                    style="background: #e8eddf; color: #586b48;"
                                                    title="Simpan Perubahan">
                                                    <i class="bi bi-check2"></i> Simpan
                                                </button>

                                                @if($catHasBooks)
                                                    <button type="button"
                                                        class="btn btn-sm"
                                                        disabled
                                                        title="Tidak bisa dihapus: masih ada {{ $bookCount }} buku yang terhubung"
                                                        aria-label="Hapus kategori dinonaktifkan"
                                                        style="background: #eeeeeb; color: #888;">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                @elseif($catHasCart)
                                                    <button type="button"
                                                        class="btn btn-sm"
                                                        disabled
                                                        title="Tidak bisa dihapus: buku di kategori ini sedang ada di keranjang user"
                                                        aria-label="Hapus kategori dinonaktifkan"
                                                        style="background: #eeeeeb; color: #888;">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                @else
                                                    <button type="button"
                                                        class="btn btn-sm"
                                                        title="Hapus Kategori"
                                                        style="background: #f5e5e2; color: #a34f46;"
                                                        onclick="if(confirm('Hapus kategori {{ addslashes($cat->nama) }}?')) document.getElementById('del-cat-{{ $cat->id }}').submit();">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </form>

                                        <form id="del-cat-{{ $cat->id }}"
                                            action="{{ route('categories.destroy', $cat) }}"
                                            method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="text-center py-4"
                                        style="color: #788071;">
                                        Belum ada kategori terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
