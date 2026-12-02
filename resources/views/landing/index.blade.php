@extends('layouts.app')

@section('title', 'Kost Putra Jaya')

@section('content')
<div id="main-content">

    <section id="home" class="hero-section">
        <div class="container">
            <h1 class="hero-title">Hunian Nyaman & Berkualitas</h1>
            <p class="hero-subtitle">
                Temukan kamar impian Anda dengan fasilitas terbaik dan lingkungan yang kondusif.
            </p>

            <form class="hero-search" onsubmit="handleHeroSearch(event)">
                <div class="row g-2 align-items-end">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Nama / Tipe Kamar</label>
                        <input type="text" id="heroSearchInput" class="form-control" placeholder="Contoh: Melati atau AC">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-dark mb-1">Harga Maksimal</label>
                        <input type="number" id="heroPriceInput" class="form-control" min="0" step="50000" placeholder="Contoh: 900000">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <section id="about" class="py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h5 class="text-primary-custom fw-bold text-uppercase ls-1 mb-2">Tentang Kami</h5>
                    <h2 class="fw-bold mb-4 text-dark">Hunian Nyaman, Aman, dan Strategis</h2>
                    <p class="text-muted mb-5 leading-relaxed">
                        Griya Sejahtera Residence hadir sebagai solusi hunian kost modern yang mengutamakan kenyamanan dan keamanan penghuni.
                        Berlokasi strategis di pusat kota, kami menyediakan fasilitas lengkap untuk mendukung produktivitas mahasiswa dan karyawan profesional.
                    </p>

                    <div class="row g-5">
                        <div class="col-md-6">
                            <div class="benefit-card">
                                <div class="benefit-icon-box"><i class="bi bi-shield-check"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Keamanan 24 Jam</h6>
                                    <p class="text-muted small mb-0">CCTV & Penjaga</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="benefit-card">
                                <div class="benefit-icon-box"><i class="bi bi-wifi"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">High Speed WiFi</h6>
                                    <p class="text-muted small mb-0">Internet Kencang</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="benefit-card">
                                <div class="benefit-icon-box"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Lokasi Strategis</h6>
                                    <p class="text-muted small mb-0">Pusat Kota</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="benefit-card">
                                <div class="benefit-icon-box"><i class="bi bi-house-heart"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-1">Fasilitas Lengkap</h6>
                                    <p class="text-muted small mb-0">Siap Huni</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" id="kontak">
                    <div class="contact-card-side h-100">
                        <h4 class="fw-bold mb-4 text-dark">Hubungi Kami</h4>

                        <div class="mb-4">
                            <div class="contact-item-row">
                                <div class="contact-icon-sm"><i class="bi bi-whatsapp"></i></div>
                                <div>
                                    <small class="text-muted d-block fw-bold">WhatsApp Admin</small>
                                    <span>0822-8896-6726</span>
                                </div>
                            </div>
                            <div class="contact-item-row">
                                <div class="contact-icon-sm"><i class="bi bi-envelope"></i></div>
                                <div>
                                    <small class="text-muted d-block fw-bold">Email</small>
                                    <span>mhdirrsl23@gmail.com</span>
                                </div>
                            </div>
                            <div class="contact-item-row">
                                <div class="contact-icon-sm"><i class="bi bi-geo-alt"></i></div>
                                <div>
                                    <small class="text-muted d-block fw-bold">Lokasi</small>
                                    <span>Pekanbaru, Riau, Indonesia</span>
                                </div>
                            </div>
                        </div>

                        <a href="https://maps.google.com/?q=0.482899,101.400780" target="_blank" class="text-decoration-none">
                            <div style="height: 180px; background-color: #e9ecef; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #adb5bd; border: 2px dashed #dee2e6; position: relative; overflow: hidden; margin-bottom: 20px;">
                                <div style="position: absolute; top:0; left:0; width:100%; height:100%; background-image: url('https://upload.wikimedia.org/wikipedia/commons/e/ec/World_map_blank_without_borders.svg'); opacity: 0.15; background-size: cover;"></div>
                                <div class="text-center position-relative">
                                    <i class="bi bi-map-fill fs-3 mb-1 text-primary-custom"></i>
                                    <div class="fw-bold text-dark small">Buka Google Maps</div>
                                </div>
                            </div>
                        </a>

                        <div class="d-grid gap-2">
                            <a href="https://wa.me/6282288966726" target="_blank" class="btn btn-contact-sm btn-wa">
                                <i class="bi bi-whatsapp me-2"></i> Chat Sekarang
                            </a>
                            <a href="tel:+6282288966726" class="btn btn-contact-sm btn-telp">
                                <i class="bi bi-telephone me-2"></i> Telepon
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kamar" class="py-5 bg-light">
        <div class="container">
            <div class="page-banner">
                <h1 class="banner-title">Pilihan Kamar Kami</h1>
            </div>

            <div class="text-center mb-5">
                <div class="d-inline-flex border border-2 border-primary-custom rounded-pill overflow-hidden bg-white shadow-sm" id="filter-buttons">
                    <button class="btn btn-white text-primary-custom fw-bold px-4 py-2 rounded-0 active bg-primary-custom text-white" onclick="setFilter('all', this)">Semua</button>
                    <button class="btn btn-white text-primary-custom fw-bold px-4 py-2 rounded-0 border-start border-primary-custom" onclick="setFilter('AC', this)">AC</button>
                    <button class="btn btn-white text-primary-custom fw-bold px-4 py-2 rounded-0 border-start border-primary-custom" onclick="setFilter('Non AC', this)">Non-AC</button>
                </div>
            </div>

            <div id="rooms-container" class="row g-4">
                @foreach ($kamars as $kamar)
                    @php
                        $items = daftar_inventaris($kamar);
                        $statusText = $kamar->status === 'kosong' ? 'Tersedia' : 'Terisi';
                    @endphp
                    <div class="col-md-6 col-lg-4 room-card-col"
                        data-name="{{ $kamar->nama_kamar }}"
                        data-type="{{ $kamar->tipe }}"
                        data-price="{{ (int) $kamar->harga }}"
                        data-status="{{ $kamar->status }}">
                        <div class="room-card d-flex flex-column">
                            <div class="position-relative" style="height: 200px;">
                                <img src="{{ room_image($kamar->foto_kamar) }}" class="room-img" alt="{{ $kamar->nama_kamar }}" onerror="this.src='https://placehold.co/600x400?text=No+Image'">
                                <div class="position-absolute top-0 end-0 p-3">
                                    <span class="badge-status {{ $kamar->status === 'kosong' ? 'badge-tersedia' : 'badge-terisi' }} shadow-sm">{{ $statusText }}</span>
                                </div>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold mb-1">{{ $kamar->nama_kamar }}</h5>
                                <div class="d-flex align-items-baseline mb-3">
                                    <h5 class="text-primary-custom fw-bold mb-0 me-1">{{ rupiah($kamar->harga) }}</h5>
                                    <small class="text-muted">/ bulan</small>
                                </div>
                                <div class="mb-3">
                                    <span class="badge bg-accent-light text-primary-custom border border-primary-custom me-1">{{ $kamar->tipe }}</span>
                                    <span class="badge bg-light text-dark border">{{ $kamar->lantai }}</span>
                                </div>
                                <div class="mb-4">
                                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Fasilitas:</h6>
                                    <ul class="inventory-list-card">
                                        @foreach ($items as $item)
                                            <li class="inventory-item-card">
                                                <i class="bi bi-check-circle-fill"></i> {{ $item['name'] }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button onclick="openModal('{{ $kamar->id_kamar }}')" class="btn btn-outline-custom w-100 mt-auto rounded-3">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="no-rooms-msg" class="text-center text-muted d-none-custom py-5">Kamar tidak ditemukan dengan filter tersebut.</div>
        </div>
    </section>

    <section id="pengumuman" class="py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-5 text-dark">Informasi & Ketentuan</h2>

            <div class="d-flex justify-content-center gap-3 mb-5 flex-wrap">
                <button class="btn btn-terms-active" onclick="switchInfoTab('announcement', this)">Papan Pengumuman</button>
                <button class="btn btn-terms-inactive" onclick="switchInfoTab('terms', this)">Syarat & Ketentuan</button>
            </div>

            <div id="info-announcement">
                <div id="announcement-container" class="row g-4 justify-content-center">
                    @forelse ($pengumuman as $ann)
                        <div class="col-md-4">
                            <div class="announcement-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ tanggal_id($ann->tanggal) }}</small>
                                    <span class="badge bg-light text-dark border">{{ $ann->penulis }}</span>
                                </div>
                                <h5 class="fw-bold mb-2 text-dark">{{ $ann->judul }}</h5>
                                <p class="text-muted small mb-0">{{ $ann->isi }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-6">
                            <div class="announcement-card text-center">
                                <h5 class="fw-bold mb-2 text-dark">Belum ada pengumuman</h5>
                                <p class="text-muted small mb-0">Pengumuman dari pengelola akan tampil di sini.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div id="info-terms" class="d-none">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-sm p-4 rounded-4 bg-light">
                            <h5 class="fw-bold text-primary-custom mb-3"><i class="bi bi-file-text me-2"></i>Tata Tertib & Ketentuan Kost</h5>
                            <ol class="terms-list text-muted">
                                <li>Pembayaran sewa dilakukan paling lambat tanggal 5 setiap bulannya.</li>
                                <li>Penghuni wajib menjaga kebersihan kamar dan fasilitas umum (dapur, kamar mandi luar).</li>
                                <li>Dilarang membawa hewan peliharaan (anjing, kucing, dll) ke dalam lingkungan kost.</li>
                                <li>Tamu lawan jenis dilarang masuk ke dalam kamar. Batas bertamu di ruang tamu maksimal pukul 22.00 WIB.</li>
                                <li>Penggunaan listrik token menjadi tanggung jawab masing-masing penghuni (kecuali air).</li>
                                <li>Wajib mematikan lampu dan alat elektronik saat meninggalkan kamar.</li>
                                <li>Dilarang membuat kegaduhan yang mengganggu kenyamanan penghuni lain (musik keras, teriak).</li>
                                <li>Kehilangan barang pribadi di area umum bukan menjadi tanggung jawab pengelola kost.</li>
                                <li>Deposit kunci akan dikembalikan saat penghuni checkout tanpa kerusakan fasilitas kamar.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    window.roomsData = @json($roomsJson);
    window.bookingPrefill = @json($prefill);
</script>
@endpush
