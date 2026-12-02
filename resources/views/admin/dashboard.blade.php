@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Kost Putra Jaya')

@section('content')
<div class="container py-5 dashboard-page" id="admin-dashboard-page">
    <h2 class="fw-bold mb-4 text-primary-custom">Dashboard Pengelola</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-sidebar">
                <button class="dashboard-menu-item {{ $activeTab === 'kamar' ? 'active' : '' }}" onclick="switchDashboardTab('admin', 'kamar', this)">
                    <i class="bi bi-door-open me-2"></i> Data Kamar
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'penghuni' ? 'active' : '' }}" onclick="switchDashboardTab('admin', 'penghuni', this)">
                    <i class="bi bi-people me-2"></i> Data Penghuni & Validasi
                    <span id="pendingBadge" class="badge bg-danger ms-2 {{ $pendingCount > 0 ? '' : 'd-none-custom' }}">{{ $pendingCount }}</span>
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'keuangan' ? 'active' : '' }}" onclick="switchDashboardTab('admin', 'keuangan', this)">
                    <i class="bi bi-wallet2 me-2"></i> Laporan Keuangan
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'laporan' ? 'active' : '' }}" onclick="switchDashboardTab('admin', 'laporan', this)">
                    <i class="bi bi-inbox me-2"></i> Laporan Masuk
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'pengumuman' ? 'active' : '' }}" onclick="switchDashboardTab('admin', 'pengumuman', this)">
                    <i class="bi bi-megaphone me-2"></i> Kelola Pengumuman
                </button>
                <div class="border-top my-2"></div>
                <button class="dashboard-menu-item text-danger" onclick="handleLogout()">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
            </div>
        </div>

        <div class="col-md-9">
            <div class="dashboard-content">

                <!-- TAB 1: DATA KAMAR -->
                <div id="tab-admin-kamar" class="dashboard-tab-pane {{ $activeTab === 'kamar' ? 'active' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary-custom">Manajemen Kamar</h4>
                        <button class="btn btn-primary-custom btn-sm" onclick="openAddRoomModal()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Info Kamar</th>
                                    <th>Status</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-rooms-table">
                                @forelse ($rooms as $room)
                                    <tr>
                                        <td>{{ $room->id_kamar }}</td>
                                        <td><strong>{{ $room->nama_kamar }}</strong><br><small class="text-muted">{{ $room->tipe }} - {{ $room->lantai }}</small></td>
                                        <td><span class="badge {{ $room->status === 'kosong' ? 'bg-success' : 'bg-danger' }}">{{ $room->status }}</span></td>
                                        <td>{{ rupiah($room->harga) }}</td>
                                        <td class="btn-table-action">
                                            <button class="btn btn-sm btn-outline-primary" onclick="openEditRoomModal('{{ $room->id_kamar }}')"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteRoom('{{ $room->id_kamar }}')"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada kamar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: DATA PENGHUNI & VALIDASI -->
                <div id="tab-admin-penghuni" class="dashboard-tab-pane {{ $activeTab === 'penghuni' ? 'active' : '' }}">
                    <h4 class="fw-bold mb-4 text-primary-custom">Data Penghuni & Validasi</h4>

                    <h6 class="fw-bold mt-4 mb-2 border-bottom pb-2">Penghuni Baru (Booking)</h6>
                    <div class="table-responsive mb-5">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tgl Masuk</th>
                                    <th>Nama Penyewa</th>
                                    <th>Kamar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-tenants-table">
                                @forelse ($tenants as $tenant)
                                    @php
                                        $statusBadge = 'badge-aktif';
                                        if ($tenant->status_sewa === 'Pending') $statusBadge = 'badge-pending';
                                        if (in_array($tenant->status_sewa, ['Sanksi', 'Selesai', 'Dibatalkan'], true)) $statusBadge = 'bg-danger';
                                    @endphp
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">{{ tanggal_id($tenant->tanggal_masuk) }}</span></td>
                                        <td class="fw-bold">{{ $tenant->penghuni?->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $tenant->kamar?->nama_kamar ?? '-' }} ({{ $tenant->id_kamar }})</td>
                                        <td><span class="badge {{ $statusBadge }}">{{ $tenant->status_sewa }}</span></td>
                                        <td class="btn-table-action">
                                            @if ($tenant->status_sewa === 'Pending')
                                                <button class="btn btn-primary btn-sm"
                                                    data-proof-type="booking"
                                                    data-title="Validasi Booking: {{ $tenant->penghuni?->nama_lengkap }}"
                                                    data-image="{{ $tenant->bukti_booking ? asset('storage/'.$tenant->bukti_booking) : 'https://placehold.co/400x600?text=Bukti+Booking' }}"
                                                    data-approve-url="{{ route('admin.penyewaan.approve', $tenant) }}"
                                                    data-approve-method="POST"
                                                    data-reject-url="{{ route('admin.penyewaan.destroy', $tenant) }}"
                                                    data-reject-method="DELETE"
                                                    data-reject-message="Apakah Anda yakin ingin menolak booking ini?"
                                                    onclick="openProofModal(this)">
                                                    <i class="bi bi-search me-1"></i>Cek Bukti
                                                </button>
                                            @else
                                                <span class="text-muted small"><i class="bi bi-check-circle-fill text-success"></i> Valid</span>
                                                @if ($tenant->status_sewa === 'Sanksi')
                                                    <button class="btn btn-sm btn-outline-success ms-2"
                                                        onclick="confirmPost('{{ route('admin.penyewaan.reactivate', $tenant) }}', 'Aktifkan kembali penyewaan ini?')"
                                                        title="Aktifkan kembali">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                @endif
                                                <button class="btn btn-sm btn-outline-danger ms-2"
                                                    data-reject-url="{{ route('admin.penyewaan.destroy', $tenant) }}"
                                                    data-reject-method="DELETE"
                                                    data-reject-message="{{ $tenant->status_sewa === 'Aktif' ? 'Apakah Anda yakin ingin menghapus penghuni ini? (Checkout)' : 'Apakah Anda yakin ingin menghapus data penyewaan ini?' }}"
                                                    onclick="rejectItem(this)"
                                                    title="Hapus Data"><i class="bi bi-trash"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada data penghuni.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom pb-2 mb-2">
                        <h6 class="fw-bold mb-0 text-primary-custom">Validasi Pembayaran Bulanan</h6>
                        <form method="POST" action="{{ route('admin.tagihan.generate') }}" class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="month" name="bulan" class="form-control form-control-sm" style="width: 170px;" value="{{ now()->format('Y-m') }}">
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-calendar-plus me-1"></i>Generate Tagihan
                            </button>
                        </form>
                    </div>
                    <p class="text-muted small mb-3">Tagihan dibuat untuk semua sewa Aktif, jatuh tempo tanggal 5, dan tidak akan duplikat untuk bulan yang sama.</p>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tagihan</th>
                                    <th>Nama Penghuni</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-bill-validation-table">
                                @forelse ($pendingBills as $bill)
                                    <tr>
                                        <td><strong>{{ $bill->bulan_tagihan }}</strong><br><small class="text-muted">{{ $bill->id_tagihan }}</small></td>
                                        <td class="fw-bold">{{ $bill->penyewaan?->penghuni?->nama_lengkap ?? '-' }}</td>
                                        <td>{{ rupiah($bill->nominal) }}</td>
                                        <td><span class="badge badge-proses">Perlu Validasi</span></td>
                                        <td>
                                            <button class="btn btn-primary btn-sm"
                                                data-proof-type="bill"
                                                data-title="Validasi Tagihan: {{ $bill->penyewaan?->penghuni?->nama_lengkap }} ({{ $bill->bulan_tagihan }})"
                                                data-image="{{ $bill->bukti_bayar ? asset('storage/'.$bill->bukti_bayar) : 'https://placehold.co/400x600?text=Bukti+Tagihan' }}"
                                                data-approve-url="{{ route('admin.tagihan.approve', $bill) }}"
                                                data-approve-method="POST"
                                                data-reject-url="{{ route('admin.tagihan.reject', $bill) }}"
                                                data-reject-method="POST"
                                                data-reject-message="Apakah Anda yakin ingin menolak bukti pembayaran ini? Status akan kembali 'Belum Lunas'."
                                                onclick="openProofModal(this)">
                                                <i class="bi bi-search me-1"></i>Cek Pembayaran
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Tidak ada pembayaran menunggu validasi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: LAPORAN KEUANGAN -->
                <div id="tab-admin-keuangan" class="dashboard-tab-pane {{ $activeTab === 'keuangan' ? 'active' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary-custom">Laporan Keuangan</h4>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-xl-3">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <small class="text-muted text-uppercase fw-bold">Total Pendapatan</small>
                                <h5 class="fw-bold text-success mb-0">{{ rupiah($totalPemasukan) }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <small class="text-muted text-uppercase fw-bold">Total Pengeluaran</small>
                                <h5 class="fw-bold text-danger mb-0">{{ rupiah($totalPengeluaran) }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <small class="text-muted text-uppercase fw-bold">Saldo</small>
                                <h5 class="fw-bold text-primary-custom mb-0">{{ rupiah($saldo) }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <small class="text-muted text-uppercase fw-bold">Jumlah Transaksi</small>
                                <h5 class="fw-bold text-primary-custom mb-0">{{ $totalTransaksi }} Transaksi</h5>
                            </div>
                        </div>
                    </div>

                    <div class="card border rounded-3 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Tambah Pengeluaran Manual</h6>
                            <form method="POST" action="{{ route('admin.transaksi.pengeluaran') }}" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold mb-1">Tanggal Bayar</label>
                                    <input type="date" name="tanggal_bayar" class="form-control form-control-sm" value="{{ now()->toDateString() }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold mb-1">Keterangan</label>
                                    <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Perbaikan lampu" required maxlength="255">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold mb-1">Nominal (Rp)</label>
                                    <input type="number" name="nominal" class="form-control form-control-sm" min="1" step="1000" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold mb-1">Metode</label>
                                    <select name="metode" class="form-select form-select-sm">
                                        <option value="Tunai">Tunai</option>
                                        <option value="Transfer">Transfer</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button type="submit" class="btn btn-primary-custom btn-sm w-100">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3">Riwayat Transaksi (Terverifikasi)</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="bg-primary-custom text-white">
                                <tr>
                                    <th>Tgl Bayar</th>
                                    <th>Penyewa</th>
                                    <th>Keterangan</th>
                                    <th>Tipe</th>
                                    <th>Nominal</th>
                                    <th>Metode</th>
                                </tr>
                            </thead>
                            <tbody id="admin-finance-table">
                                @forelse ($finance as $trx)
                                    <tr>
                                        <td>{{ tanggal_id($trx->tanggal_bayar) }}</td>
                                        <td>{{ $trx->penyewaan?->penghuni?->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $trx->keterangan }}</td>
                                        <td>
                                            <span class="badge {{ $trx->tipe === 'Pemasukan' ? 'bg-success' : 'bg-danger' }}">{{ $trx->tipe }}</span>
                                        </td>
                                        <td class="text-end fw-bold">{{ rupiah($trx->nominal) }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $trx->metode }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 4: LAPORAN MASUK -->
                <div id="tab-admin-laporan" class="dashboard-tab-pane {{ $activeTab === 'laporan' ? 'active' : '' }}">
                    <h4 class="fw-bold mb-4 text-primary-custom">Laporan / Keluhan Penghuni</h4>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pengirim</th>
                                    <th>Judul Keluhan</th>
                                    <th>Deskripsi</th>
                                    <th>Bukti</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-complaints-table">
                                @forelse ($complaints as $complaint)
                                    @php
                                        $statusClass = $complaint->status === 'Pending' ? 'badge-pending' : ($complaint->status === 'Proses' ? 'badge-proses' : 'badge-selesai');
                                    @endphp
                                    <tr>
                                        <td>{{ tanggal_id($complaint->tanggal_lapor) }}</td>
                                        <td class="fw-bold">{{ $complaint->penyewaan?->penghuni?->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $complaint->judul }}</td>
                                        <td class="small text-muted" style="max-width: 200px;">{{ $complaint->deskripsi }}</td>
                                        <td>
                                            @if ($complaint->foto_bukti)
                                                <button class="btn btn-sm btn-outline-primary"
                                                    data-proof-type="complaint"
                                                    data-title="Foto Keluhan: {{ $complaint->judul }}"
                                                    data-image="{{ asset('storage/'.$complaint->foto_bukti) }}"
                                                    data-view-only="1"
                                                    onclick="openProofModal(this)">
                                                    <i class="bi bi-image"></i> Lihat Foto
                                                </button>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td><span class="badge {{ $statusClass }}">{{ $complaint->status }}</span></td>
                                        <td>
                                            <form method="POST" action="{{ route('admin.keluhan.update', $complaint) }}" class="d-flex gap-1 status-form">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="form-select form-select-sm">
                                                    @foreach (['Pending', 'Proses', 'Selesai'] as $status)
                                                        <option value="{{ $status }}" {{ $complaint->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted">Tidak ada laporan masuk.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 5: KELOLA PENGUMUMAN -->
                <div id="tab-admin-pengumuman" class="dashboard-tab-pane {{ $activeTab === 'pengumuman' ? 'active' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary-custom">Manajemen Pengumuman</h4>
                        <button class="btn btn-primary-custom btn-sm" onclick="openAddAnnouncementModal()">
                            <i class="bi bi-plus-lg me-1"></i> Buat Pengumuman
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Judul</th>
                                    <th>Isi Pengumuman</th>
                                    <th>Oleh</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-announcements-table">
                                @forelse ($announcements as $ann)
                                    <tr>
                                        <td>{{ tanggal_id($ann->tanggal) }}</td>
                                        <td class="fw-bold">{{ $ann->judul }}</td>
                                        <td class="small text-muted" style="max-width: 250px;">{{ $ann->isi }}</td>
                                        <td>{{ $ann->penulis }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete('{{ route('admin.pengumuman.destroy', $ann) }}', 'Hapus pengumuman ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada pengumuman.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.adminRooms = @json($roomsJson);
    window.kamarDestroyUrl = "{{ route('admin.kamar.destroy', ['kamar' => '__ID__']) }}";
</script>
@endpush
