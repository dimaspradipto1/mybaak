@extends('layouts.dashboard.template')

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <!-- Basic Form Inputs card start -->
            <div class="card">
                <div class="card-header">
                    <h5>Form Edit Pegawai</h5>
                </div>
                <div class="card-block">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <h4 class="sub-title">Form Inputs</h4>
                    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Akun Pengguna (Login)</label>
                            <div class="col-sm-10">
                                <select name="users_id" id="users_id"
                                    class="form-control rounded @error('users_id') is-invalid @enderror"
                                    data-live-search="true">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" data-name="{{ $user->name }}"
                                            {{ old('users_id', $pegawai->users_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Menghubungkan data pegawai ini dengan akun login sistem.</small>
                                @error('users_id')
                                    <span class="text-danger small d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Nama Lengkap & Gelar</label>
                            <div class="col-sm-10">
                                <input type="text" name="nama_staff" id="nama_staff"
                                    value="{{ old('nama_staff', $pegawai->nama_staff) }}"
                                    placeholder="Nama beserta gelar akademik untuk surat resmi"
                                    class="form-control rounded @error('nama_staff') is-invalid @enderror">
                                <small class="text-muted">Nama beserta gelar akademik yang akan tercetak pada surat resmi.</small>
                                @error('nama_staff')
                                    <span class="text-danger small d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Kategori</label>
                            <div class="col-sm-10">
                                <select name="kategori" id="kategori" class="form-control rounded @error('kategori') is-invalid @enderror">
                                    <option value="Tendik" {{ old('kategori', $pegawai->kategori ?? 'Tendik') == 'Tendik' ? 'selected' : '' }}>Tendik / Staff</option>
                                    <option value="Dosen" {{ old('kategori', $pegawai->kategori ?? 'Tendik') == 'Dosen' ? 'selected' : '' }}>Dosen (Otomatis Sinkron ke Data Dosen)</option>
                                </select>
                                <small class="text-muted">Jika dipilih <strong>Dosen</strong>, data otomatis disinkronkan ke menu Data Dosen.</small>
                                @error('kategori')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row" id="prodi-sync-group" style="{{ old('kategori', $pegawai->kategori ?? 'Tendik') == 'Dosen' ? '' : 'display:none;' }}">
                            <label class="col-sm-2 col-form-label">Program Studi (Dosen)</label>
                            <div class="col-sm-10">
                                <select name="program_studi_id" id="program_studi_id" class="form-control rounded">
                                    <option value="">-- Pilih Program Studi (Opsional) --</option>
                                    @foreach ($programStudis ?? [] as $prodi)
                                        <option value="{{ $prodi->id }}" {{ old('program_studi_id', $pegawai->program_studi_id) == $prodi->id ? 'selected' : '' }}>
                                            {{ $prodi->program_studi }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('program_studi_id')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Jabatan</label>
                            <div class="col-sm-10">
                                <input type="text" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}"
                                    class="form-control rounded @error('jabatan') is-invalid @enderror">
                                @error('jabatan')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NIDN <small class="text-muted">(Opsional)</small></label>
                            <div class="col-sm-10">
                                <input type="text" name="nidn" value="{{ old('nidn', $pegawai->nidn) }}" placeholder="Opsional"
                                    class="form-control rounded @error('nidn') is-invalid @enderror">
                                @error('nidn')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NIP <small class="text-muted">(Opsional)</small></label>
                            <div class="col-sm-10">
                                <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" placeholder="Opsional"
                                    class="form-control rounded @error('nip') is-invalid @enderror">
                                @error('nip')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NUP <small class="text-muted">(Opsional)</small></label>
                            <div class="col-sm-10">
                                <input type="text" name="nup" value="{{ old('nup', $pegawai->nup) }}" placeholder="Opsional"
                                    class="form-control rounded @error('nup') is-invalid @enderror">
                                @error('nup')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NUPTK <small class="text-muted">(Opsional)</small></label>
                            <div class="col-sm-10">
                                <input type="text" name="nuptk" value="{{ old('nuptk', $pegawai->nuptk) }}" placeholder="Opsional"
                                    class="form-control rounded @error('nuptk') is-invalid @enderror">
                                @error('nuptk')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">HOMEBASE</label>
                            <div class="col-sm-10">
                                <select name="homebase" id="homebase" class="form-control rounded">
                                    <option value="">-- Pilih Homebase / Unit --</option>
                                    <option value='Rektorat'
                                        {{ old('homebase', $pegawai->homebase) == 'Rektorat' ? 'selected' : '' }}>
                                        Rektorat</option>
                                    <option value='Fakultas Ekonomi dan Bisnis (FEB)'
                                         {{ old('homebase', $pegawai->homebase) == 'Fakultas Ekonomi dan Bisnis (FEB)' ? 'selected' : '' }}>
                                         Fakultas Ekonomi dan Bisnis (FEB)</option>
                                    <option value='Fakultas Sains dan Teknologi (FST)'
                                        {{ old('homebase', $pegawai->homebase) == 'Fakultas Sains dan Teknologi (FST)' ? 'selected' : '' }}>
                                        Fakultas Sains dan Teknologi (FST)</option>
                                    <option value="Fakultas Ilmu Kesehatan (FIKES)"
                                        {{ old('homebase', $pegawai->homebase) == 'Fakultas Ilmu Kesehatan (FIKES)' ? 'selected' : '' }}>
                                        Fakultas Ilmu Kesehatan (FIKES)</option>
                                </select>
                                @error('homebase')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">URL TTD</label>
                            <div class="col-sm-10">
                                @if ($pegawai->url)
                                    <div class="mb-2">
                                        <img src="{{ asset($pegawai->url) }}" alt="TTD" width="150"
                                            class="img-thumbnail">
                                    </div>
                                @endif
                                <input type="file" name="url"
                                    class="form-control rounded @error('url') is-invalid @enderror" accept="image/*">
                                @error('url')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah tanda tangan.</small>
                            </div>
                        </div>

                        <!-- Submit buttons -->
                        <button type="submit" class="btn btn-primary rounded text-uppercase btn-sm">
                            <i class="fa-solid fa-save"></i> Update
                        </button>
                        <a href="{{ route('pegawai.index') }}" class="btn btn-danger rounded text-uppercase btn-sm">
                            <i class="fa-solid fa-arrow-left"></i> Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Basic Form Inputs card end -->
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#users_id').select2();

            // Auto-fill nama_staff saat akun pengguna dipilih
            $('#users_id').on('change', function() {
                var selectedName = $(this).find('option:selected').data('name') || '';
                if (selectedName) {
                    $('#nama_staff').val(selectedName);
                }
            });

            function toggleProdiSync() {
                if ($('#kategori').val() === 'Dosen') {
                    $('#prodi-sync-group').show();
                } else {
                    $('#prodi-sync-group').hide();
                }
            }
            $('#kategori').on('change', toggleProdiSync);
            toggleProdiSync();
        });
    </script>
@endpush
