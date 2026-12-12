@php
    $groupedUsers = $groupedUsers ?? \App\Models\DocumentTag::getGroupedTaggableUsers();
    $selectedTagIds = old('tagged_users', $selectedTagIds ?? []);
    if (!is_array($selectedTagIds)) {
        $selectedTagIds = [];
    }
    $selectedTagIds = array_map('intval', $selectedTagIds);
@endphp

<div class="form-group row">
    <label class="col-sm-2 col-form-label">Tag Pengguna Lain</label>
    <div class="col-sm-10">
        <select name="tagged_users[]" id="tagged_users" class="form-control" multiple="multiple" style="width: 100%;">
            @foreach ($groupedUsers as $groupLabel => $users)
                <optgroup label="{{ $groupLabel }}">
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ in_array((int) $u->id, $selectedTagIds, true) ? 'selected' : '' }}>
                            {{ $u->name }}{{ $u->role ? ' — ' . $u->role->nama_role : '' }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <small class="text-muted d-block mt-1">
            Opsional. Bisa memilih lebih dari satu pengguna. Pengguna yang di-tag otomatis mendapatkan akses lihat (Read-Only) dan notifikasi dokumen ini.
        </small>
        @error('tagged_users')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function () {
            if ($.fn.select2 && $('#tagged_users').length && !$('#tagged_users').hasClass('select2-hidden-accessible')) {
                $('#tagged_users').select2({
                    placeholder: "Cari & pilih pengguna yang ingin di-tag (bisa lebih dari satu)...",
                    allowClear: true,
                    width: '100%'
                });
            }
        });
    </script>
@endpush
