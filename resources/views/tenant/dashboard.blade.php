@extends('layouts.app')

@section('title', 'Area Penghuni - Kost Putra Jaya')

@section('content')
@php
    $namaPenghuni = $penghuni?->nama_lengkap ?? auth()->user()->username;
    $namaKamar = $latestSewa?->kamar ? $latestSewa->kamar->nama_kamar.' ('.$latestSewa->id_kamar.')' : 'Tidak Ada Kamar';
    $statusSewa = $latestSewa?->status_sewa ?? 'Tidak Aktif';
    $statusClass = $statusSewa === 'Aktif' ? 'bg-success' : ($statusSewa === 'Pending' ? 'bg-warning text-dark' : 'bg-danger');
@endphp

<div class="container py-5 dashboard-page" id="tenant-dashboard-page">
    <h2 class="fw-bold mb-4 text-primary-custom">Area Penghuni</h2>
    <div class="row">
        <div class="col-md-3">
            <div class="dashboard-sidebar">
                <div class="text-center mb-4">
                    <div class="bg-primary-custom rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-2" style="width: 60px; height: 60px; font-size: 24px;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h6 class="fw-bold m-0" id="tenantNameDisplay">{{ $namaPenghuni }}</h6>
                    <small class="text-muted" id="tenantRoomDisplay">{{ $namaKamar }}</small>
                </div>
                <div class="border-top my-2"></div>
                <button class="dashboard-menu-item {{ $activeTab === 'profil' ? 'active' : '' }}" onclick="switchDashboardTab('tenant', 'profil', this)">
                    <i class="bi bi-house-door me-2"></i> Info Kamar
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'pembayaran' ? 'active' : '' }}" onclick="switchDashboardTab('tenant', 'pembayaran', this)">
                    <i class="bi bi-credit-card me-2"></i> Tagihan & Bayar
                </button>
                <button class="dashboard-menu-item {{ $activeTab === 'keluhan' ? 'active' : '' }}" onclick="switchDashboardTab('tenant', 'keluhan', this)">
                    <i class="bi bi-chat-left-text me-2"></i> Keluhan
                </button>
                <div class="border-top my-2"></div>
                <button class="dashboard-menu-item text-danger" onclick="handleLogout()">
                    <i class="bi bi-box-arrow-right me-2"></i> Keluar
                </button>
            </div>
        </div>

        <div class="col-md-9">
            <div class="dashboard-content">

                <!-- TAB 1: PROFIL & INFO KAMAR -->
                <div id="tab-tenant-profil" class="dashboard-tab-pane {{ $activeTab === 'profil' ? 'active' : '' }}">
                    <h4 class="fw-bold mb-4 text-primary-custom">Informasi Sewa</h4>
                    <div class="card border-0 shadow-sm bg-light mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Nama Lengkap</small>
                                    <strong id="profileName">{{ $namaPenghuni }}</strong>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Nomor Kamar</small>
                                    <strong id="profileRoom">{{ $namaKamar }}</strong>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Tanggal Masuk</small>
                                    <strong id="profileJoinDate">{{ tanggal_id($latestSewa?->tanggal_masuk) }}</strong>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="badge {{ $statusClass }}" id="profileStatus">{{ $statusSewa }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: PEMBAYARAN -->
                <div id="tab-tenant-pembayaran" class="dashboard-tab-pane {{ $activeTab === 'pembayaran' ? 'active' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary-custom">Tagihan Saya</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Bulan</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tenant-bills-table">
                                @forelse ($bills as $bill)
                                    @php
                                        $badge = match ($bill->status) {
                                            'Belum Lunas' => 'badge-belum',
                                            'Sedang Diproses' => 'badge-proses',
                                            'Lunas' => 'badge-lunas',
                                            default => 'bg-danger',
                                        };
                                    @endphp
                                    <tr>
                                        <td>{{ $bill->bulan_tagihan }}</td>
                                        <td>{{ tanggal_id($bill->jatuh_tempo) }}</td>
                                        <td class="fw-bold">{{ rupiah($bill->nominal) }}</td>
                                        <td><span class="badge {{ $badge }}">{{ $bill->status }}</span></td>
                                        <td class="text-end">
                                            @if ($bill->status === 'Belum Lunas')
                                                <button class="btn btn-primary-custom btn-sm"
                                                    data-bill-month="{{ $bill->bulan_tagihan }}"
                                                    data-bill-amount="{{ rupiah($bill->nominal) }}"
                                                    data-pay-url="{{ route('penghuni.tagihan.pay', $bill) }}"
                                                    onclick="openPayBillModal(this)">Bayar</button>
                                            @elseif ($bill->status === 'Sedang Diproses')
                                                <small class="text-muted fst-italic">Menunggu Konfirmasi</small>
                                            @elseif ($bill->status === 'Lunas')
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                            @else
                                                <i class="bi bi-x-circle text-danger"></i>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            {{ $activeSewa ? 'Tidak ada tagihan.' : 'Anda belum memiliki sewa aktif.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: KELUHAN -->
                <div id="tab-tenant-keluhan" class="dashboard-tab-pane {{ $activeTab === 'keluhan' ? 'active' : '' }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-primary-custom">Keluhan & Laporan</h4>
                        <button class="btn btn-primary-custom btn-sm" onclick="openComplaintModal()">
                            <i class="bi bi-pencil-square me-1"></i> Buat Laporan
                        </button>
                    </div>
                    <div class="alert alert-info small">
                        Laporan akan masuk ke sistem admin dan diproses secepatnya.
                    </div>
                    <div class="list-group" id="tenant-complaints-list">
                        @forelse ($complaints as $complaint)
                            @php
                                $badge = match ($complaint->status) {
                                    'Pending' => 'badge-pending',
                                    'Proses' => 'badge-proses',
                                    default => 'badge-selesai',
                                };
                            @endphp
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between align-items-center gap-2">
                                    <h6 class="mb-1 fw-bold">{{ $complaint->judul }}</h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge {{ $badge }}">{{ $complaint->status }}</span>
                                        <small class="text-muted">{{ tanggal_id($complaint->tanggal_lapor) }}</small>
                                    </div>
                                </div>
                                <p class="mb-1 small">{{ $complaint->deskripsi }}</p>
                                @if ($complaint->foto_bukti)
                                    <button class="btn btn-sm btn-outline-primary mt-2"
                                        data-proof-type="complaint"
                                        data-title="Foto Keluhan: {{ $complaint->judul }}"
                                        data-image="{{ asset('storage/'.$complaint->foto_bukti) }}"
                                        data-view-only="1"
                                        onclick="openProofModal(this)">
                                        <i class="bi bi-image"></i> Lihat Foto
                                    </button>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted py-4">Belum ada riwayat keluhan.</div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
