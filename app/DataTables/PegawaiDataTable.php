<?php

namespace App\DataTables;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PegawaiDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Pegawai> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('DT_RowIndex', '')
            ->addColumn('users_name', function ($item) {
                return $item->user ? $item->user->name : '-';
            })
            ->editColumn('nama_staff', function ($item) {
                $foto = $item->user?->profile?->foto;
                $defaultAvatar = asset('assets/images/user.png');
                $avatarUrl = $foto ? asset('storage/' . $foto) : $defaultAvatar;
                $nama = e($item->nama_staff ?: ($item->user->name ?? '-'));

                return '<div class="d-flex align-items-center" style="gap: 10px;">'
                    . '<img src="' . $avatarUrl . '" onerror="this.onerror=null;this.src=\'' . $defaultAvatar . '\';" '
                    . 'alt="Avatar" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 1.5px solid #e2e8f0; flex-shrink: 0;">'
                    . '<span class="font-weight-medium text-dark">' . $nama . '</span>'
                    . '</div>';
            })
            ->editColumn('kategori', function ($item) {
                $kat = $item->kategori ?: 'Tendik';
                $cls = strtolower($kat) === 'dosen' ? 'badge-success' : 'badge-info';
                return '<span class="badge ' . $cls . ' px-2 py-1 rounded-pill">' . e($kat) . '</span>';
            })
            ->editColumn('nidn', fn ($item) => $item->nidn ?: '-')
            ->editColumn('nip', fn ($item) => $item->nip ?: '-')
            ->editColumn('nup', fn ($item) => $item->nup ?: '-')
            ->editColumn('nuptk', fn ($item) => $item->nuptk ?: '-')
            ->editColumn('homebase', fn ($item) => $item->homebase ?: '-')
            ->editColumn('file', function ($item) {
                if ($item->file) {
                    return '<img src="' . asset($item->file) . '" alt="TTD" width="100" class="img-thumbnail">';
                }
                return '-';
            })
            ->addColumn('action', function ($item) {
                $btn = '<div class="d-flex justify-content-center align-items-center" style="gap: 5px;">';
                if (Gate::check('pegawai_view')) {
                    $btn .= '<a href="' . route('pegawai.show', $item->id) . '" class="btn btn-sm btn-info text-white rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" title="Detail"><i class="fa-solid fa-eye" style="font-size: 11px;"></i></a>';
                }
                if (Gate::check('pegawai_edit')) {
                    $btn .= '<a href="' . route('pegawai.edit', $item->id) . '" class="btn btn-sm btn-warning text-white rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" title="Edit"><i class="fa-solid fa-pen-to-square" style="font-size: 11px;"></i></a>';
                }
                if (Gate::check('pegawai_delete')) {
                    $btn .= '<form action="' . route('pegawai.destroy', $item->id) . '" method="POST" class="m-0">' . csrf_field() . method_field('delete') . '<button type="submit" class="btn btn-danger btn-sm rounded shadow-sm d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" title="Hapus" onclick="return confirm(\'Hapus data ini?\')"><i class="fa-solid fa-trash-can" style="font-size: 11px;"></i></button></form>';
                }
                $btn .= '</div>';
                
                if (Gate::check('pegawai_view') || Gate::check('pegawai_edit') || Gate::check('pegawai_delete')) {
                    return $btn;
                }
                return '<span class="text-muted small">-</span>';
            })
            ->rawColumns(['action', 'file', 'kategori', 'nama_staff'])
            ->setRowId('id')
            ->filterColumn('users_name', function ($query, $keyword) {
                $query->whereHas('user', function ($query) use ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%');
                });
            })
            ->orderColumn('users_name', function ($query, $order) {
                $query->join('users', 'pegawais.users_id', '=', 'users.id')
                    ->orderBy('users.name', $order);
            });
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Pegawai>
     */
    public function query(Pegawai $model): QueryBuilder
    {
        $otkOrderSql = "
            CASE
                WHEN UPPER(TRIM(jabatan)) = 'REKTOR' THEN 1
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR I' THEN 2
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR II' THEN 3
                WHEN UPPER(TRIM(jabatan)) = 'WAKIL REKTOR III' THEN 4
                WHEN UPPER(jabatan) LIKE '%BIRO ADMINISTRASI AKADEMIK%' OR UPPER(jabatan) LIKE '%BAAK%' THEN 10
                WHEN UPPER(jabatan) LIKE '%BIRO ADMINISTRASI UMUM%' OR UPPER(jabatan) LIKE '%BAUK%' THEN 11
                WHEN UPPER(jabatan) LIKE 'KA. BIRO%' OR UPPER(jabatan) LIKE 'KEPALA BIRO%' THEN 12
                WHEN UPPER(jabatan) LIKE 'KA. LPPM%' OR UPPER(jabatan) LIKE 'KEPALA LPPM%' THEN 15
                WHEN UPPER(jabatan) LIKE 'KA. LPMI%' OR UPPER(jabatan) LIKE 'KEPALA LPMI%' THEN 16
                WHEN UPPER(jabatan) LIKE 'KEPALA ICT%' OR UPPER(TRIM(jabatan)) = 'KEPALA' OR UPPER(jabatan) LIKE 'KEPALA PERPUSTAKAAN%' THEN 17
                WHEN UPPER(TRIM(jabatan)) = 'DEKAN' OR (UPPER(jabatan) LIKE 'DEKAN%' AND UPPER(jabatan) NOT LIKE '%WAKIL%') THEN 20
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN I (%' OR UPPER(TRIM(jabatan)) = 'WAKIL DEKAN I' THEN 21
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN II%' THEN 22
                WHEN UPPER(jabatan) LIKE 'WAKIL DEKAN III%' THEN 23
                WHEN UPPER(jabatan) LIKE '%KETUA PROGRAM STUDI%' OR UPPER(jabatan) LIKE '%KA. PRODI%' OR UPPER(jabatan) LIKE '%KAPRODI%' THEN 30
                WHEN UPPER(jabatan) LIKE '%SEKRETARIS PRODI%' OR UPPER(jabatan) LIKE '%SEKRETARIS PROGRAM STUDI%' THEN 35
                WHEN UPPER(jabatan) LIKE '%KABID%' THEN 40
                WHEN UPPER(jabatan) LIKE '%KA. UPPM%' OR UPPER(jabatan) LIKE '%KA. LAB%' OR UPPER(jabatan) LIKE '%KA. HUMAS%' THEN 43
                WHEN UPPER(TRIM(jabatan)) IN ('UPMI', 'UPPM', 'GKM') THEN 45
                WHEN UPPER(jabatan) LIKE '%DIVISI%' OR UPPER(jabatan) LIKE '%PROGRAMMER%' OR UPPER(jabatan) LIKE '%OPERATOR%' OR UPPER(jabatan) LIKE '%ADMIN%' OR UPPER(jabatan) LIKE '%KASIR%' THEN 50
                WHEN UPPER(jabatan) LIKE '%TATA USAHA%' THEN 55
                WHEN UPPER(jabatan) LIKE '%PUSTAKAWAN%' OR UPPER(jabatan) LIKE '%LABORAN%' OR UPPER(jabatan) LIKE '%HUMAS%' THEN 60
                WHEN UPPER(jabatan) LIKE '%STAFF%' THEN 70
                ELSE 99
            END ASC, nama_staff ASC
        ";

        return $model->newQuery()
            ->with('user.profile')
            ->select('pegawais.*')
            ->orderByRaw($otkOrderSql);
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('pegawai-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->parameters(['order' => []])
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('No')
                ->width('5%')
                ->addClass('text-center'),
            Column::make('nama_staff')
                ->title('NAMA PEGAWAI')
                ->addClass('text-start'),
            Column::make('kategori')
                ->title('KATEGORI')
                ->addClass('text-center'),
            Column::make('nidn')
                ->title('NIDN')
                ->addClass('text-center'),
            Column::make('nip')
                ->title('NIP')
                ->addClass('text-center'),
            Column::make('nup')
                ->title('NUP')
                ->addClass('text-center'),
            Column::make('nuptk')
                ->title('NUPTK')
                ->addClass('text-center'),
            Column::make('jabatan')
                ->title('JABATAN')
                ->addClass('text-start'),
            Column::make('homebase')
                ->title('HOMEBASE')
                ->addClass('text-start'),
            Column::make('file')
                ->title('TTD')
                ->addClass('text-center'),
            Column::computed('action')
                ->title('AKSI')
                ->exportable(false)
                ->printable(false)
                ->width('15%')
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Pegawai_' . date('YmdHis');
    }
}
