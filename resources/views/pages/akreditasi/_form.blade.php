<div class="form-group row">
    <label class="col-sm-2 col-form-label" for="nama_dokumen">Nama Dokumen</label>
    <div class="col-sm-10">
        <input type="text" name="nama_dokumen" id="nama_dokumen" maxlength="255" required
            value="{{ old('nama_dokumen', $akreditasi->nama_dokumen ?? '') }}"
            class="form-control rounded" placeholder="Masukkan nama dokumen">
        @error('nama_dokumen')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

@include('components.tag-users-input', [
    'selectedTagIds' => isset($akreditasi) ? $akreditasi->documentTags()->pluck('user_id')->all() : [],
])

<div class="form-group row">
    <label class="col-sm-2 col-form-label" for="file-input">Upload Dokumen</label>
    <div class="col-sm-10">
        <input type="file" name="file" id="file-input" class="form-control rounded" accept=".pdf,application/pdf"
            @required(!isset($akreditasi))>
        <small class="form-text text-muted">
            Format PDF, maksimal 50MB.
            @isset($akreditasi)
                Kosongkan jika tidak ingin mengganti
                <a href="{{ $akreditasi->file }}" target="_blank" rel="noopener">dokumen saat ini</a>.
            @endisset
        </small>
        @error('file')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group row d-none" id="preview-row">
    <label class="col-sm-2 col-form-label">Preview Dokumen</label>
    <div class="col-sm-10">
        <iframe id="preview-frame" title="Preview dokumen" style="width: 100%; height: 500px; border: 1px solid #e3e6f0;"></iframe>
    </div>
</div>

<button type="submit" class="btn btn-primary rounded text-uppercase btn-sm">
    <i class="fa-solid fa-save"></i> Submit
</button>
<a href="{{ route('akreditasi.index') }}" class="btn btn-danger rounded text-uppercase btn-sm">
    <i class="fa-solid fa-arrow-left"></i> Back
</a>

@push('script')
    <script>
        document.getElementById('file-input').addEventListener('change', function() {
            const file = this.files[0];
            const isPdf = file && file.type === 'application/pdf';

            document.getElementById('preview-row').classList.toggle('d-none', !isPdf);
            document.getElementById('preview-frame').src = isPdf ? URL.createObjectURL(file) : 'about:blank';
        });

        document.getElementById('form-akreditasi').addEventListener('submit', function() {
            Swal.fire({
                title: 'Sedang Memproses...',
                text: 'Mohon tunggu sebentar, dokumen sedang disimpan.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                didOpen: () => Swal.showLoading()
            });
        });
    </script>
@endpush
