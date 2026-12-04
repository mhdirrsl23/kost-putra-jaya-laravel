<!-- MODAL: LOGIN -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="custom-modal-title mb-0">Login</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="loginForm" method="POST" action="{{ route('login.store') }}" onsubmit="handleLoginSubmit(event)">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small">Username</label>
                    <input type="text" id="loginUsername" name="username" value="{{ old('username') }}" class="form-control" required placeholder="admin / kode kamar">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2">Masuk</button>
                <div class="text-center mt-3">
                    <a href="#" class="text-decoration-none small text-primary-custom" onclick="openRegisterModal(); return false;">Penghuni Baru? Buat Password</a>
                </div>
            </form>
            <div class="text-center mt-3 small text-muted border-top pt-2">
                <div class="fw-bold">Info Akun Demo:</div>
                <div>Petugas: <b>admin</b> / <b>admin123</b></div>
                <div>Penghuni: <b>K003</b> / <b>penghuni123</b></div>
                <div class="text-danger mt-1">Segera ganti password setelah login.</div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: REGISTER (SET PASSWORD) -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="custom-modal-title mb-0">Buat Akun Penghuni</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="alert alert-info small">
                <i class="bi bi-info-circle me-1"></i> Khusus penghuni yang sudah terdaftar & aktif.
            </div>
            <form id="registerForm" method="POST" action="{{ route('register.store') }}" onsubmit="handleRegisterSubmit(event)">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small">Kode Kamar (sebagai Username)</label>
                    <input type="text" id="regKodeKamar" name="kode_kamar" class="form-control" required placeholder="Contoh: K001">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">No. HP Terdaftar</label>
                    <input type="tel" id="regNoHP" name="no_hp" class="form-control" required placeholder="Untuk verifikasi data">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Buat Password Baru</label>
                    <input type="password" id="regPassword" name="password" class="form-control" required minlength="6" placeholder="Minimal 6 karakter">
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2">Buat Akun</button>
                <div class="text-center mt-3">
                    <a href="#" class="text-decoration-none small text-muted" onclick="switchToLoginModal(); return false;">Sudah punya akun? Login</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CUSTOM ALERT MODAL -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content custom-modal-content p-4 text-center">
            <div id="alertIcon" class="alert-modal-icon"></div>
            <h5 id="alertTitle" class="fw-bold mb-2">Pemberitahuan</h5>
            <p id="alertMessage" class="text-muted small mb-4"></p>
            <button type="button" class="btn btn-primary-custom w-100" data-bs-dismiss="modal">Oke</button>
        </div>
    </div>
</div>

<!-- CUSTOM CONFIRM MODAL -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content custom-modal-content p-4 text-center">
            <i class="bi bi-question-circle-fill text-warning alert-modal-icon"></i>
            <h5 class="fw-bold mb-2">Konfirmasi</h5>
            <p id="confirmMessage" class="text-muted small mb-4"></p>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-light w-50 border" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom w-50" id="btnConfirmYes">Ya</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: KELUHAN (TENANT) -->
<div class="modal fade" id="complaintModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="custom-modal-title mb-0">Ajukan Keluhan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="complaintForm" method="POST" action="{{ route('penghuni.keluhan.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Keluhan</label>
                    <select id="complaintSubject" name="judul" class="form-select">
                        <option>Kerusakan Fasilitas Kamar</option>
                        <option>Kerusakan Fasilitas Umum</option>
                        <option>Kebersihan</option>
                        <option>Keamanan</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Deskripsi Masalah</label>
                    <textarea id="complaintDesc" name="deskripsi" class="form-control" rows="4" required placeholder="Jelaskan detail masalah..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Upload Foto (Opsional)</label>
                    <input type="file" id="complaintProof" name="foto_bukti" class="form-control" accept="image/*">
                    <div class="form-text small">Format JPG/PNG, maks 2MB.</div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Kirim Laporan</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: ADD ANNOUNCEMENT -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="custom-modal-title mb-0">Buat Pengumuman Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.pengumuman.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Pengumuman</label>
                    <input type="text" id="annTitle" name="judul" class="form-control" required maxlength="150" placeholder="Contoh: Pemadaman Listrik">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Isi Pengumuman</label>
                    <textarea id="annContent" name="isi" class="form-control" rows="4" required placeholder="Detail pengumuman..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Penulis</label>
                    <select id="annAuthor" name="penulis" class="form-select">
                        <option value="Admin">Admin</option>
                        <option value="Manajemen">Manajemen</option>
                        <option value="Keamanan">Keamanan</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Terbitkan</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: BAYAR TAGIHAN (TENANT) -->
<div class="modal fade" id="payBillModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="custom-modal-title mb-0">Bayar Tagihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="payBillForm" method="POST" action="#" enctype="multipart/form-data">
                @csrf
                <div class="alert alert-warning small">
                    Silahkan transfer ke <b>BCA 1234567890</b> a.n Kost Putra Jaya
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Bulan Tagihan</label>
                    <input type="text" id="payBillMonth" class="form-control" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nominal Transfer</label>
                    <input type="text" class="form-control" id="payBillAmount" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Upload Bukti Transfer</label>
                    <input type="file" id="tenantPayProof" name="bukti" class="form-control" accept="image/*" required>
                    <div class="form-text small">Format JPG/PNG, maks 2MB. Pastikan foto bukti transfer terlihat jelas.</div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Konfirmasi Pembayaran</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: ROOM DETAIL -->
<div class="modal fade" id="roomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal-content">
            <div class="row g-0">
                <div class="col-md-6 bg-light position-relative" style="min-height: 300px;">
                    <img id="modalImg" src="{{ asset('images/default_room.jpg') }}" class="w-100 h-100 object-fit-cover position-absolute" alt="Foto Kamar">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                        <span id="modalStatusBadge" class="badge rounded-pill"></span>
                    </div>
                </div>
                <div class="col-md-6 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 id="modalRoomName" class="custom-modal-title mb-0">Nama Kamar</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="mb-3">
                        <span class="text-primary-custom fw-bold fs-4" id="modalRoomPrice"></span>
                        <span class="text-muted small">/ bulan</span>
                    </div>
                    <div class="d-flex gap-2 mb-4">
                        <span class="badge bg-accent-light text-primary-custom px-3 py-2 rounded-pill" id="modalRoomType"></span>
                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill" id="modalRoomFloor"></span>
                    </div>
                    <div class="flex-grow-1 mb-4 bg-light p-3 rounded-3 border">
                        <h6 class="fw-bold small text-muted text-uppercase mb-3"><i class="bi bi-box-seam me-1"></i> Inventaris Kamar</h6>
                        <div id="modalInventory" class="small text-dark" style="max-height: 150px; overflow-y: auto;"></div>
                    </div>
                    <button id="btnOpenBooking" class="btn btn-primary-custom w-100 mt-auto py-2" onclick="openBookingForm()">
                        Ajukan Sewa Kamar Ini
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: FORM BOOKING -->
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="custom-modal-title mb-0">Formulir Penyewaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data" onsubmit="handleBookingSubmit(event)">
                @csrf
                <input type="hidden" id="bookingRoomId" name="id_kamar">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" id="bookingName" name="nama" value="{{ $prefill['nama'] ?? '' }}" class="form-control" required placeholder="Nama sesuai KTP">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">No. WhatsApp</label>
                        <input type="tel" id="bookingPhone" name="hp" value="{{ $prefill['hp'] ?? '' }}" class="form-control" required placeholder="08xxx">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Asal Daerah</label>
                        <input type="text" id="bookingOrigin" name="asal" value="{{ $prefill['asal'] ?? '' }}" class="form-control" required placeholder="Kota Asal">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Metode Pembayaran</label>
                    <select id="bookingPaymentMethod" name="metode" class="form-select" onchange="updatePaymentProofLabel()">
                        <option value="Transfer">Non-Tunai (Transfer)</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label id="paymentProofLabel" class="form-label small fw-bold text-primary-custom">Upload Bukti Transfer</label>
                    <input type="file" id="bookingProof" name="bukti" class="form-control" accept="image/*" required>
                    <div class="form-text small">Format: JPG, PNG. Max 2MB.</div>
                </div>
                <div class="alert alert-info small py-2 mb-3">
                    <i class="bi bi-info-circle me-1"></i> Data akan diverifikasi admin sebelum sewa aktif.
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Kirim Bukti & Booking</button>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: BUKTI & VALIDASI (ADMIN) -->
<div class="modal fade" id="proofModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-0 overflow-hidden">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fs-6 fw-bold text-dark" id="proofModalTitle">Validasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="proofImage" src="" class="img-fluid proof-image" alt="Bukti Bayar">
            </div>
            <div class="modal-footer justify-content-between px-4 py-3 bg-white">
                <button type="button" class="btn btn-outline-danger btn-sm" id="btnReject">Tolak</button>
                <button type="button" class="btn btn-primary-custom" id="btnApprove">
                    <i class="bi bi-check-circle me-2"></i>Validasi / Terima
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: ADD/EDIT ROOM (ADMIN) -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal-content p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="custom-modal-title mb-0" id="roomFormTitle">Tambah Kamar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="roomForm" method="POST" action="{{ route('admin.kamar.store') }}" enctype="multipart/form-data"
                data-store-url="{{ route('admin.kamar.store') }}"
                data-update-url="{{ route('admin.kamar.update', ['kamar' => '__ID__']) }}">
                @csrf
                <input type="hidden" name="_method" id="roomMethod" value="POST">
                <input type="hidden" id="editRoomId">
                <div class="mb-3">
                    <label class="form-label small fw-bold">ID Kamar</label>
                    <input type="text" id="inputRoomId" name="id_kamar" class="form-control" required maxlength="10">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Kamar</label>
                    <input type="text" id="inputRoomName" name="nama_kamar" class="form-control" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Gambar Kamar</label>
                    <input type="file" id="inputRoomImage" name="foto_kamar" class="form-control" accept="image/*">
                    <div class="form-text small">Format JPG/PNG maks 2MB. Biarkan kosong jika tidak ingin mengubah gambar (saat edit).</div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tipe</label>
                        <select id="inputRoomType" name="tipe" class="form-select">
                            <option value="AC">AC</option>
                            <option value="Non AC">Non AC</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Lantai</label>
                        <select id="inputRoomFloor" name="lantai" class="form-select">
                            <option value="Lantai 1">Lantai 1</option>
                            <option value="Lantai 2">Lantai 2</option>
                            <option value="Lantai 3">Lantai 3</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Harga (Rp)</label>
                    <input type="number" id="inputRoomPrice" name="harga" class="form-control" required min="0" step="1000">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select id="inputRoomStatus" name="status" class="form-select">
                        <option value="kosong">Kosong</option>
                        <option value="terisi">Terisi</option>
                    </select>
                </div>

                <div id="inventorySection" class="mb-3 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold mb-0">Inventaris Kamar</label>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addInventoryRow()">+ Tambah</button>
                    </div>
                    <div id="inventoryInputs" class="bg-light p-3 rounded border" style="max-height: 200px; overflow-y: auto;"></div>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">Simpan Data</button>
            </form>
        </div>
    </div>
</div>
