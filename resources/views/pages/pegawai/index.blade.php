@extends('layouts.dashboard.template')

@section('title', 'Pegawai')
@section('content')
    <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden; border-top: 5px solid #046B26 !important;">
        <div class="card-header bg-white border-bottom py-2 px-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    @can('pegawai_create')
                    <div class="d-inline-flex shadow-sm overflow-hidden" style="border: 1px solid #e3e6f0; border-radius: 30px;">
                        <a href="{{ route('pegawai.create') }}" class="btn btn-success btn-xs font-weight-bold px-3 py-1 border-0" style="background-color: #046B26; color: white; font-size: 10px; height: 32px; line-height: 24px; border-top-left-radius: 30px; border-bottom-left-radius: 30px;">
                            <i class="fa-solid fa-plus mr-1"></i> TAMBAH
                        </a>
                        <button type="button" class="btn btn-white btn-xs px-3 py-1 border-0 border-left rounded-0 text-primary" data-toggle="modal" data-target="#importPegawaiModal" style="font-size: 10px; height: 32px; line-height: 24px;">
                            <i class="fa-solid fa-file-import mr-1"></i> IMPOR EXCEL
                        </button>
                        <a href="{{ route('pegawai.export-template') }}" class="btn btn-white btn-xs px-3 py-1 border-0 border-left font-weight-bold" style="font-size: 10px; height: 32px; line-height: 24px; border-top-right-radius: 30px; border-bottom-right-radius: 30px; color: #28a745;">
                            <i class="fa-solid fa-file-download mr-1"></i> DOWNLOAD FORMAT
                        </a>
                    </div>
                    @endcan
                </div>
                <div class="col-md-4 text-right">
                    <h5 class="m-0 font-weight-bold text-dark" style="font-size: 1rem;">Data Pegawai</h5>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div class="modal fade" id="importPegawaiModal" tabindex="-1" role="dialog" aria-labelledby="importPegawaiModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="importPegawaiModalLabel">Impor Data Pegawai</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('pegawai.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="alert alert-info border-0 shadow-none mb-4">
                                <i class="fa-solid fa-circle-info mr-2"></i>
                                Pastikan format kolom sesuai dengan template yang tersedia.
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Pilih Berkas Excel (.xlsx / .csv)</label>
                                <div class="custom-file">
                                    <input type="file" name="file" class="custom-file-input" id="importPegawaiFile" accept=".xlsx,.xls,.csv" required>
                                    <label class="custom-file-label" for="importPegawaiFile">Pilih file...</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-0">
                            <button type="button" class="btn btn-secondary btn-round btn-sm px-4" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success btn-round btn-sm px-4 shadow-sm">
                                <i class="fa-solid fa-cloud-upload mr-1"></i> Mulai Impor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-block table-border-style">
            <div class="table-responsive">
               {{ $dataTable->table([
                'class' => 'table table-striped table-bordered',
                'style' => 'width:100%; overflow-x: auto',
               ]) }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .custom-file-label::after {
            content: "Browse" !important;
        }
        .custom-file.drag-over .custom-file-label {
            border: 2px dashed #046B26 !important;
            background-color: rgba(4, 107, 38, 0.05) !important;
        }
        #pegawai-table thead th {
            background-color: #f8f9fc;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            color: #5a5c69;
            border-bottom: 2px solid #e3e6f0;
            padding: 15px 10px;
            vertical-align: middle;
        }
        #pegawai-table tbody td {
            vertical-align: middle;
            padding: 12px 10px;
            color: #5a5c69;
            font-size: 13px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            let dropZone = $('.custom-file');

            dropZone.on('dragover', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).addClass('drag-over');
            });

            dropZone.on('dragleave', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-over');
            });

            dropZone.on('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).removeClass('drag-over');

                let files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    let fileInput = $(this).find('input[type="file"]')[0];
                    fileInput.files = files;
                    $(fileInput).trigger('change');
                }
            });
        });
    </script>
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
