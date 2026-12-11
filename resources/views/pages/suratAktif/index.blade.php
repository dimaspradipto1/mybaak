@extends('layouts.dashboard.template')

@push('styles')
<style>
    #surataktif-table th.col-checkbox,
    #surataktif-table td.col-checkbox {
        width: 38px !important;
        min-width: 38px !important;
        max-width: 45px !important;
        padding: 8px 4px !important;
        text-align: center !important;
        white-space: nowrap !important;
    }
    #surataktif-table th.col-no,
    #surataktif-table td.col-no {
        width: 45px !important;
        min-width: 45px !important;
        max-width: 55px !important;
        padding-left: 6px !important;
        padding-right: 6px !important;
        text-align: center !important;
        white-space: nowrap !important;
    }

    /* Bulk Buttons: Never blurry / faded on hover or disabled */
    #btn-bulk-status {
        background-color: #f39c12 !important;
        border: none !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
    }
    #btn-bulk-status:hover,
    #btn-bulk-status:focus,
    #btn-bulk-status:active {
        background-color: #d68910 !important;
        border-color: #d68910 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
        box-shadow: none !important;
    }
    #btn-bulk-status:disabled {
        background-color: #f39c12 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
        cursor: not-allowed !important;
    }

    #btn-bulk-delete {
        background-color: #dc3545 !important;
        border: none !important;
        border-left: 1px solid rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
    }
    #btn-bulk-delete:hover,
    #btn-bulk-delete:focus,
    #btn-bulk-delete:active {
        background-color: #bd2130 !important;
        border-color: #bd2130 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
        box-shadow: none !important;
    }
    #btn-bulk-delete:disabled {
        background-color: #dc3545 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
        cursor: not-allowed !important;
    }
    #btn-bulk-status .badge,
    #btn-bulk-delete .badge {
        background-color: #ffffff !important;
        opacity: 1 !important;
    }

    /* Status Filter Buttons */
    .btn-filter-status {
        background-color: #ffffff !important;
        color: #5a5c69 !important;
        font-weight: 600;
        cursor: pointer;
        opacity: 1 !important;
        filter: none !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-filter-status:hover {
        background-color: #f1f3f9 !important;
        color: #2e384d !important;
        opacity: 1 !important;
        filter: none !important;
    }
    .btn-filter-status.active {
        color: #ffffff !important;
        opacity: 1 !important;
        filter: none !important;
    }
    .btn-filter-status.active i {
        color: #ffffff !important;
    }
    .btn-filter-status.active[data-status=""] {
        background-color: #34495e !important;
    }
    .btn-filter-status.active[data-status="pending"] {
        background-color: #f39c12 !important;
    }
    .btn-filter-status.active[data-status="diterima"] {
        background-color: #28a745 !important;
    }
    .btn-filter-status.active[data-status="ditolak"] {
        background-color: #dc3545 !important;
    }
</style>
@endpush

@section('content')
<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; border-top: 5px solid #046B26 !important;">
    <div class="card-header bg-white border-bottom py-2 px-3">
        <div class="row align-items-center">
            <div class="col-lg-9 col-md-8 d-flex align-items-center flex-wrap" style="gap: 8px;">
                @can('surat_aktif_create')
                <div class="d-inline-flex shadow-sm overflow-hidden" style="border: 1px solid #e3e6f0; border-radius: 30px;">
                    <a href="{{ route('suratAktif.create') }}" class="btn btn-success btn-xs font-weight-bold px-3 py-1 border-0" style="background-color: #046B26; color: white; font-size: 10px; height: 32px; line-height: 24px; border-top-left-radius: 30px; border-bottom-left-radius: 30px;">
                        <i class="fa-solid fa-plus mr-1"></i> TAMBAH
                    </a>
                    <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 border-left rounded-0 text-primary" data-toggle="modal" data-target="#importModal" style="font-size: 10px; height: 32px; line-height: 24px;">
                        <i class="fa-solid fa-file-import mr-1"></i> IMPOR EXCEL
                    </button>
                    <a href="{{ route('suratAktif.export-template') }}" class="btn btn-white btn-xs px-3 py-1 border-0 border-left font-weight-bold" style="font-size: 10px; height: 32px; line-height: 24px; border-top-right-radius: 30px; border-bottom-right-radius: 30px; color: #28a745;">
                        <i class="fa-solid fa-file-download mr-1"></i> DOWNLOAD FORMAT
                    </a>
                </div>
                @endcan

                @if(auth()->user()->is_admin || auth()->user()->is_superadmin || auth()->user()->is_staffbaak || auth()->user()->can('surat_aktif_edit') || auth()->user()->can('surat_aktif_delete'))
                <div class="d-inline-flex shadow-sm overflow-hidden" style="border: 1px solid #e3e6f0; border-radius: 30px;">
                    <button type="button" class="btn btn-warning btn-xs font-weight-bold px-3 py-1 border-0 text-white d-inline-flex align-items-center" id="btn-bulk-status" data-toggle="modal" data-target="#modalBulkStatusAktif" disabled style="font-size: 10px; height: 32px; line-height: 24px; border-top-left-radius: 30px; border-bottom-left-radius: 30px;">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> UPDATE STATUS
                        <span class="badge badge-light text-dark font-weight-bold ml-1 selected-count" style="font-size: 10px; padding: 2px 6px; border-radius: 10px;">0</span>
                    </button>
                    <button type="button" class="btn btn-danger btn-xs font-weight-bold px-3 py-1 border-0 border-left text-white d-inline-flex align-items-center" id="btn-bulk-delete" disabled style="font-size: 10px; height: 32px; line-height: 24px; border-top-right-radius: 30px; border-bottom-right-radius: 30px;">
                        <i class="fa-solid fa-trash-can mr-1"></i> HAPUS TERPILIH
                        <span class="badge badge-light text-danger font-weight-bold ml-1 selected-count" style="font-size: 10px; padding: 2px 6px; border-radius: 10px;">0</span>
                    </button>
                </div>
                @endif

                @if(auth()->user()->is_mahasiswa)
                    @php
                        $hasPendingSuratAktif = \App\Models\SuratAktif::where('users_id', auth()->id())->where('status', 'pending')->exists();
                    @endphp
                    <div class="d-inline-flex">
                        @if($hasPendingSuratAktif)
                            <button type="button" class="btn btn-warning btn-xs font-weight-bold px-3 py-1 shadow-sm border-0 text-white" disabled style="border-radius: 30px; font-size: 10px; height: 32px; line-height: 24px;" title="Pengajuan sedang diproses">
                                <i class="fa-solid fa-clock mr-1"></i> PENGAJUAN SEDANG DIPROSES
                            </button>
                        @else
                            <form action="{{ route('suratAktif.pengajuan') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-xs font-weight-bold px-3 py-1 shadow-sm border-0" style="background-color: #046B26; border-radius: 30px; font-size: 10px; height: 32px; line-height: 24px;">
                                    <i class="fa-solid fa-plus mr-1"></i> PENGAJUAN
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <!-- Filter Status Pill Group -->
                <div class="d-inline-flex shadow-sm overflow-hidden" style="border: 1px solid #e3e6f0; border-radius: 30px;">
                    <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 btn-filter-status active" data-status="" style="font-size: 10px; height: 32px; line-height: 24px; border-top-left-radius: 30px; border-bottom-left-radius: 30px;" title="Tampilkan Semua Status">
                        <i class="fa-solid fa-list mr-1"></i> SEMUA
                    </button>
                    <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 border-left btn-filter-status" data-status="pending" style="font-size: 10px; height: 32px; line-height: 24px;" title="Filter Status Pending">
                        <i class="fa-solid fa-clock mr-1 text-warning"></i> PENDING
                    </button>
                    <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 border-left btn-filter-status" data-status="diterima" style="font-size: 10px; height: 32px; line-height: 24px;" title="Filter Status Diterima">
                        <i class="fa-solid fa-circle-check mr-1 text-success"></i> DITERIMA
                    </button>
                    <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 border-left btn-filter-status" data-status="ditolak" style="font-size: 10px; height: 32px; line-height: 24px; border-top-right-radius: 30px; border-bottom-right-radius: 30px;" title="Filter Status Ditolak">
                        <i class="fa-solid fa-circle-xmark mr-1 text-danger"></i> DITOLAK
                    </button>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 text-right">
                <h5 class="m-0 font-weight-bold text-dark" style="font-size: 1rem;">Data Surat Aktif</h5>
            </div>
        </div>
    </div>
      

    <div class="card-block table-border-style">
        <div class="table-responsive">
            {{ $dataTable->table([
                'class' => 'table table-striped table-bordered',
                'style' => 'width: 100%;',
            ]) }}
        </div>
    </div>
</div>

<!-- Modal Import -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('suratAktif.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Data Surat Aktif</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="font-weight-bold">Download Template</label><br>
                        <a href="{{ route('suratAktif.export-template') }}" class="btn btn-link p-0 text-primary">
                            <i class="fa-solid fa-download"></i> Klik untuk download template Excel
                        </a>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Pilih File Excel</label>
                        <input type="file" name="file" class="form-control" required accept=".xlsx, .xls">
                        <small class="text-muted">Format kolom: nama_mahasiswa, program_studi, no_surat, tempat_lahir, tanggal_lahir, npm, semester, tahun_akademik.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Upload & Import</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bulk Update Status -->
<div class="modal fade" id="modalBulkStatusAktif" tabindex="-1" role="dialog" aria-labelledby="modalBulkStatusAktifLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="form-bulk-status" action="{{ route('suratAktif.bulkUpdateStatus') }}" method="POST">
            @csrf
            <div id="bulk-status-inputs"></div>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="modalBulkStatusAktifLabel">
                        <i class="fa-solid fa-pen-to-square text-warning mr-1"></i> Update Status Surat Aktif Terpilih
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2">
                        <i class="fa-solid fa-info-circle mr-1"></i> Jumlah data terpilih: <strong><span class="selected-count">0</span> data</strong>
                    </div>
                    <div class="form-group">
                        <label for="bulk_status" class="font-weight-bold">Pilih Status Baru <span class="text-danger">*</span></label>
                        <select name="status" id="bulk_status" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="pending">Pending</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-check mr-1"></i> Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Kelola Arsip Google Drive -->
<div class="modal fade" id="modalKelolaArsip" tabindex="-1" role="dialog" aria-labelledby="modalKelolaArsipLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #00A551 0%, #008240 100%); border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h5 class="modal-title font-weight-bold" id="modalKelolaArsipLabel">
                    <i class="fa-brands fa-google-drive mr-2"></i> Arsip Surat Aktif Google Drive
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="card bg-light border-0 mb-3" style="border-radius: 8px;">
                    <div class="card-body p-3">
                        <table class="table table-borderless table-sm mb-0" style="font-size: 13px;">
                            <tr>
                                <td style="width: 120px;" class="text-muted">Nomor Surat:</td>
                                <td><strong id="modal-arsip-nomor">-</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Mahasiswa:</td>
                                <td><strong id="modal-arsip-name">-</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status Berkas:</td>
                                <td><div id="modal-arsip-status"></div></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Pilihan 1: Generate PDF Otomatis -->
                <div class="p-3 border rounded mb-3 bg-white">
                    <h6 class="font-weight-bold text-success mb-1" style="font-size: 13px;">
                        <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Opsi 1: Otomatis Buat & Arsipkan PDF
                    </h6>
                    <p class="text-muted small mb-2" style="font-size: 11px;">
                        Sistem akan meng-generate PDF resmi sesuai data surat dan menyimpannya langsung ke folder Google Drive arsip.
                    </p>
                    <form id="form-generate-arsip" method="POST" action="">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success btn-block py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                            <i class="fa-solid fa-file-pdf mr-1"></i> Generate PDF & Simpan ke Arsip Drive
                        </button>
                    </form>
                </div>

                <!-- Pilihan 2: Upload File Manual / Scan -->
                <div class="p-3 border rounded bg-white">
                    <h6 class="font-weight-bold text-primary mb-1" style="font-size: 13px;">
                        <i class="fa-solid fa-cloud-arrow-up mr-1"></i> Opsi 2: Upload Berkas Scan Manual
                    </h6>
                    <p class="text-muted small mb-2" style="font-size: 11px;">
                        Unggah scan surat bertanda tangan / cap (.pdf, .jpg, .png, .docx). Nama file otomatis disesuaikan nomor urut & nomor surat.
                    </p>
                    <form id="form-upload-arsip" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <input type="file" name="file" class="form-control-file border p-1 rounded" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="font-size: 12px; width: 100%;">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary btn-block py-2 font-weight-bold shadow-sm" style="border-radius: 6px;">
                            <i class="fa-solid fa-upload mr-1"></i> Unggah ke Google Drive
                        </button>
                    </form>
                </div>
            </div>
            <div class="modal-footer bg-light py-2" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Form Bulk Delete (Hidden) -->
<form id="form-bulk-delete" action="{{ route('suratAktif.bulkDelete') }}" method="POST" style="display: none;">
    @csrf
    <div id="bulk-delete-inputs"></div>
</form>
<!-- Modal Quick Update Status (1-Klik per Baris) -->
<div class="modal fade" id="modalQuickStatus" tabindex="-1" role="dialog" aria-labelledby="modalQuickStatusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 430px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #00A551 0%, #046B26 100%);">
                <div>
                    <h6 class="modal-title font-weight-bold text-white mb-0" id="modalQuickStatusLabel">
                        <i class="fa-solid fa-sliders mr-1"></i> Ubah Status Surat Aktif
                    </h6>
                    <small style="color: rgba(255,255,255,0.88); font-size: 11.5px;">
                        No. <span id="qs-nomor" class="font-weight-bold">-</span> &mdash; <span id="qs-name">-</span>
                    </small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-muted mb-3">Pilih status terbaru untuk pengajuan surat ini:</p>
                <div class="d-flex flex-column" style="gap: 10px;">
                    <button type="button" class="btn text-left p-3 d-flex align-items-center justify-content-between btn-choose-quick-status"
                        data-value="pending"
                        style="border-radius: 12px; border: 1.5px solid #fde68a; background: #fffbeb; color: #92400e;">
                        <span class="d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center mr-3" style="width: 34px; height: 34px; border-radius: 10px; background: #f59e0b; color: #fff;">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                            <span>
                                <strong class="d-block" style="font-size: 13.5px;">Pending</strong>
                                <small class="text-muted">Menunggu verifikasi BAAK</small>
                            </span>
                        </span>
                        <span class="qs-active-badge badge badge-warning text-white px-2 py-1" style="display: none; font-size: 10px;">Aktif</span>
                    </button>

                    <button type="button" class="btn text-left p-3 d-flex align-items-center justify-content-between btn-choose-quick-status"
                        data-value="diterima"
                        style="border-radius: 12px; border: 1.5px solid #bbf7d0; background: #f0fdf4; color: #166534;">
                        <span class="d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center mr-3" style="width: 34px; height: 34px; border-radius: 10px; background: #16a34a; color: #fff;">
                                <i class="fa-solid fa-check-circle"></i>
                            </span>
                            <span>
                                <strong class="d-block" style="font-size: 13.5px;">Diterima</strong>
                                <small class="text-muted">Setujui pengajuan &amp; siap dicetak</small>
                            </span>
                        </span>
                        <span class="qs-active-badge badge badge-success text-white px-2 py-1" style="display: none; font-size: 10px;">Aktif</span>
                    </button>

                    <button type="button" class="btn text-left p-3 d-flex align-items-center justify-content-between btn-choose-quick-status"
                        data-value="ditolak"
                        style="border-radius: 12px; border: 1.5px solid #fecaca; background: #fef2f2; color: #991b1b;">
                        <span class="d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center mr-3" style="width: 34px; height: 34px; border-radius: 10px; background: #dc2626; color: #fff;">
                                <i class="fa-solid fa-times-circle"></i>
                            </span>
                            <span>
                                <strong class="d-block" style="font-size: 13.5px;">Ditolak</strong>
                                <small class="text-muted">Tolak pengajuan surat</small>
                            </span>
                        </span>
                        <span class="qs-active-badge badge badge-danger text-white px-2 py-1" style="display: none; font-size: 10px;">Aktif</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        window.selectedStatusFilter = '';
    </script>
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif

    <script>
        $(document).ready(function() {
            var selectedIds = new Set();

            // Status filter button click handler
            $('.btn-filter-status').on('click', function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                if (window.selectedStatusFilter === status) {
                    return;
                }
                window.selectedStatusFilter = status;

                $('.btn-filter-status').removeClass('active');
                $(this).addClass('active');

                // Reset seleksi checkbox saat filter berganti
                selectedIds.clear();
                updateBulkButtons();
                syncSelectAllCheckbox();

                // Reload data di tabel otomatis sesuai status yang dipilih
                if (window.LaravelDataTables && window.LaravelDataTables['surataktif-table']) {
                    window.LaravelDataTables['surataktif-table'].draw();
                } else {
                    $('#surataktif-table').DataTable().draw();
                }
            });

            function updateBulkButtons() {
                var count = selectedIds.size;
                $('.selected-count').text(count);
                if (count > 0) {
                    $('#btn-bulk-status').prop('disabled', false);
                    $('#btn-bulk-delete').prop('disabled', false);
                } else {
                    $('#btn-bulk-status').prop('disabled', true);
                    $('#btn-bulk-delete').prop('disabled', true);
                }

                // Sync hidden inputs
                var deleteInputs = '';
                var statusInputs = '';
                selectedIds.forEach(function(id) {
                    deleteInputs += '<input type="hidden" name="ids[]" value="' + id + '">';
                    statusInputs += '<input type="hidden" name="ids[]" value="' + id + '">';
                });
                $('#bulk-delete-inputs').html(deleteInputs);
                $('#bulk-status-inputs').html(statusInputs);
            }

            function syncSelectAllCheckbox() {
                var totalRows = $('.row-checkbox').length;
                var checkedRows = $('.row-checkbox:checked').length;
                if (totalRows > 0 && totalRows === checkedRows) {
                    $('#select-all').prop('checked', true);
                } else {
                    $('#select-all').prop('checked', false);
                }
            }

            // Sync checkboxes when DataTable renders or redraws (pagination, search, sort)
            $(document).on('draw.dt', function() {
                $('.row-checkbox').each(function() {
                    var val = $(this).val();
                    if (selectedIds.has(val)) {
                        $(this).prop('checked', true);
                    } else {
                        $(this).prop('checked', false);
                    }
                });
                syncSelectAllCheckbox();
                updateBulkButtons();
            });

            // Select All Header Checkbox
            $(document).on('change', '#select-all', function() {
                var isChecked = $(this).is(':checked');
                $('.row-checkbox').each(function() {
                    $(this).prop('checked', isChecked);
                    var val = $(this).val();
                    if (isChecked) {
                        selectedIds.add(val);
                    } else {
                        selectedIds.delete(val);
                    }
                });
                updateBulkButtons();
            });

            // Individual Row Checkbox
            $(document).on('change', '.row-checkbox', function() {
                var val = $(this).val();
                if ($(this).is(':checked')) {
                    selectedIds.add(val);
                } else {
                    selectedIds.delete(val);
                }
                syncSelectAllCheckbox();
                updateBulkButtons();
            });

            // Bulk Delete Click Handler
            $('#btn-bulk-delete').on('click', function(e) {
                e.preventDefault();
                var count = selectedIds.size;
                if (count === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih data yang ingin dihapus terlebih dahulu.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Konfirmasi Hapus Massal',
                    text: 'Apakah Anda yakin ingin menghapus ' + count + ' data surat aktif terpilih?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus Semua!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#form-bulk-delete').submit();
                    }
                });
            });

            // Bulk Status Button Click Handler
            $('#btn-bulk-status').on('click', function(e) {
                var count = selectedIds.size;
                if (count === 0) {
                    e.preventDefault();
                    e.stopPropagation();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih data yang ingin diubah statusnya terlebih dahulu.'
                    });
                    return false;
                }
            });

            // Handler Modal Kelola Arsip Google Drive
            $(document).on('click', '.btn-arsip-modal', function() {
                var nomor = $(this).data('nomor');
                var name = $(this).data('name');
                var file = $(this).data('file');
                var actionUpload = $(this).data('action-upload');
                var actionGenerate = $(this).data('action-generate');

                $('#modal-arsip-nomor').text(nomor);
                $('#modal-arsip-name').text(name);
                $('#form-upload-arsip').attr('action', actionUpload);
                $('#form-generate-arsip').attr('action', actionGenerate);

                if (file) {
                    $('#modal-arsip-status').html('<a href="' + file + '" target="_blank" class="btn btn-sm btn-success text-white py-1 px-3 shadow-sm font-weight-bold" style="border-radius:20px; font-size:12px;"><i class="fa-brands fa-google-drive mr-1"></i> Buka Berkas Tersimpan</a>');
                } else {
                    $('#modal-arsip-status').html('<span class="badge badge-warning text-dark px-3 py-2" style="border-radius:20px; font-size:11px;"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Belum ada berkas diarsipkan</span>');
                }

                $('#modalKelolaArsip').modal('show');
            });

            // Quick Status Update per Baris (AJAX tanpa reload halaman)
            var quickStatusUrl = '';
            $(document).on('click', '.btn-quick-status', function() {
                quickStatusUrl = $(this).data('url');
                var currentStatus = $(this).data('status');
                $('#qs-nomor').text($(this).data('nomor'));
                $('#qs-name').text($(this).data('name'));

                $('.btn-choose-quick-status').prop('disabled', false);
                $('.btn-choose-quick-status .qs-active-badge').hide();
                $('.btn-choose-quick-status[data-value="' + currentStatus + '"] .qs-active-badge').show();

                $('#modalQuickStatus').modal('show');
            });

            $(document).on('click', '.btn-choose-quick-status', function() {
                if (!quickStatusUrl) return;
                var newStatus = $(this).data('value');
                $('.btn-choose-quick-status').prop('disabled', true);

                $.ajax({
                    url: quickStatusUrl,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PATCH',
                        status: newStatus
                    },
                    success: function(res) {
                        $('#modalQuickStatus').modal('hide');
                        if (window.LaravelDataTables && window.LaravelDataTables['surataktif-table']) {
                            window.LaravelDataTables['surataktif-table'].ajax.reload(null, false);
                        }
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: res.message || 'Status berhasil diperbarui',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true
                        });
                    },
                    error: function(xhr) {
                        $('.btn-choose-quick-status').prop('disabled', false);
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal mengubah status.';
                        Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
                    }
                });
            });
        });
    </script>
@endpush
