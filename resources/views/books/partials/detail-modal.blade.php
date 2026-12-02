{{-- Modal Pop-Up Detail Buku Florid Read --}}
<div class="modal fade" id="bookDetailModal-{{ $book->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom px-4 py-3" style="background: #f7f8f2;">
                <div>
                    <span class="badge mb-1" style="background: #e7ecdf; color: #596b49; border: 1px solid #d3dcc8;">
                        {{ $book->category ? ($book->category->kode_ddc ? "[{$book->category->kode_ddc}] " : '') . $book->category->nama : 'Kategori Umum' }}
                    </span>
                    <h5 class="modal-title fw-bold mb-0" style="color: #344331;">
                        {{ $book->judul }}
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4" style="background: #fffef9;">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="book-cover-wrapper rounded-3 shadow-sm">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}"
                                     class="book-cover-img"
                                     alt="Cover {{ $book->judul }}">
                            @else
                                <div class="cover-placeholder {{ $gradientClass }}">
                                    <i class="bi bi-book-half fs-3 opacity-75"></i>
                                    <div class="fw-bold my-auto">{{ $book->judul }}</div>
                                    <div class="small opacity-75">{{ $book->penulis }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="mt-3 p-3 rounded-3 text-center"
                             style="background: #f0f3e9; border: 1px solid #dce4d2;">
                            <div class="small" style="color: #69745f;">Harga Satuan</div>
                            <div class="fs-4 fw-bold" style="color: #596b49;">
                                {{ $book->formatted_harga }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8 d-flex flex-column">
                        <div class="row g-3 small mb-3 p-3 rounded-4"
                             style="background: #f7f8f2; border: 1px solid #e3e8dc;">
                            <div class="col-sm-6">
                                <div class="mb-1" style="color: #788071;">Penulis / Pengarang</div>
                                <div class="fw-bold" style="color: #344331;">{{ $book->penulis }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-1" style="color: #788071;">Penerbit &amp; Tahun</div>
                                <div class="fw-semibold" style="color: #344331;">
                                    {{ $book->penerbit ?? '-' }} ({{ $book->tahun_terbit ?? '-' }})
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-1" style="color: #788071;">Nomor ISBN</div>
                                <div class="fw-semibold font-monospace" style="color: #344331;">
                                    {{ $book->isbn ?? 'Belum tercatat' }}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-1" style="color: #788071;">Kode Rak Toko</div>
                                <div>
                                    <span class="rack-badge">
                                        <i class="bi bi-geo-alt-fill" style="color: #71845d;"></i>
                                        {{ $book->call_number ?? 'Rak Umum' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-1" style="color: #344331;">
                            Sinopsis &amp; Deskripsi Buku
                        </h6>
                        <p class="small lh-lg mb-3" style="color: #626b5c;">
                            {{ $book->sinopsis ?: 'Buku berkualitas pilihan dari koleksi Florid Read.' }}
                        </p>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="small fw-semibold" style="color: #596453;">Status Stok:</span>

                                <div class="d-flex flex-wrap gap-2">
                                    @if($book->stok > 0)
                                        <span class="badge px-3 py-2"
                                              style="background: #e8f0e3; color: #55734c; border: 1px solid #cbdcc3;">
                                            Tersedia: {{ $book->stok }} Eksemplar
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">
                                            Stok Habis
                                        </span>
                                    @endif

                                    <span class="badge px-3 py-2"
                                          style="background: #eeefe9; color: #687060; border: 1px solid #dfe2d8;">
                                        Terjual: {{ $soldCount ?? 0 }} Eksemplar
                                    </span>
                                </div>
                            </div>

                            @auth
                                @if(auth()->user()->role === 'user')
                                    @if($book->stok > 0)
                                        <form action="{{ route('cart.store', $book) }}"
                                              method="POST"
                                              class="p-3 rounded-4 js-cart-add-form"
                                              data-book-id="{{ $book->id }}"
                                              style="background: #f3f5ed; border: 1px solid #dce4d2;">
                                            @csrf

                                            <label class="form-label small fw-bold mb-2"
                                                   style="color: #344331;">
                                                <i class="bi bi-cart-plus me-1" style="color: #71845d;"></i>
                                                Pilih Jumlah Pembelian (Maksimal {{ $book->stok }} eks)
                                            </label>

                                            <div class="d-flex flex-wrap gap-2">
                                                <input type="number"
                                                       name="jumlah"
                                                       class="form-control"
                                                       style="max-width: 110px;"
                                                       min="1"
                                                       max="{{ $book->stok }}"
                                                       value="1"
                                                       required>

                                                <button type="submit"
                                                        name="redirect_cart"
                                                        value="0"
                                                        class="btn px-3 text-nowrap"
                                                        style="background: #e6ebdf; color: #526546; border: 1px solid #d2dcc8;">
                                                    <i class="bi bi-cart-plus"></i> + Keranjang
                                                </button>

                                                <button type="submit"
                                                        name="redirect_cart"
                                                        value="1"
                                                        class="btn px-4 text-nowrap flex-grow-1"
                                                        style="background: #687c55; color: white; border: 1px solid #687c55;">
                                                    <i class="bi bi-bag-check-fill"></i> Beli Sekarang
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <div class="alert alert-secondary mb-0 small text-center">
                                            Maaf, stok buku ini sedang habis dan belum dapat dibeli.
                                        </div>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="btn w-100 py-2"
                                   style="background: #687c55; color: white;">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Masuk Akun untuk Membeli Buku Ini
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
