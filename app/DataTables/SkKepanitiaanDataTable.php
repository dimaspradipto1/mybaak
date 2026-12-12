<?php

namespace App\DataTables;

use App\Models\SkKepanitiaan;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class SkKepanitiaanDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<SkKepanitiaan> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('DT_RowIndex', '')
            // ->editColumn('tahun_akademik_id', function ($item) {
            //     return $item->tahunAkademik->tahun_akademik;
            // })
            ->editColumn('tahun_akademik_id', function ($item) {
                $ta  = optional($item->tahunAkademik)->tahun_akademik;
                $smt = $item->semester;

                return trim($ta . ' - ' . $smt, ' -');
            })
            ->filterColumn('tahun_akademik_id', function ($query, $keyword) {
                $query->whereHas('tahunAkademik', function ($q) use ($keyword) {
                    $q->where('tahun_akademik', 'like', "%{$keyword}%");
                });
            })

            ->editColumn('users_id', function ($item) {
                $owner = e($item->users ? $item->users->name : '-');
                return '<div>' . $owner . \App\Models\DocumentTag::renderBadges($item) . '</div>';
            })
            ->filterColumn('users_id', function ($query, $keyword) {
                $query->whereHas('users', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->editColumn('jenissk_id', function ($item) {
                return $item->jenissk ? $item->jenissk->jenis_sk : '-';
            })
            ->filterColumn('jenissk_id', function ($query, $keyword) {
                $query->whereHas('jenissk', function ($q) use ($keyword) {
                    $q->where('jenis_sk', 'like', "%{$keyword}%");
                });
            })
            ->addColumn('file', function ($item) {
                return '<a href="' . asset($item->file) . '" target="_blank"
                            class="btn btn-sm btn-success text-white px-3 rounded">
                            <i class="fa-solid fa-eye"></i> Lihat Dokumen
                        </a>';
            })
            ->addColumn('status', function ($item) {
                if ($item->is_active) {
                    return '
                        <button type="button" class="btn btn-sm btn-primary badge-pill shadow-sm px-3 py-1 btn-toggle-status" data-id="' . $item->id . '" data-status="0" style="font-size: 10px; min-width: 80px; border: none;">
                            <i class="fas fa-toggle-on mr-1"></i> AKTIF
                        </button>
                    ';
                } else {
                    return '
                        <button type="button" class="btn btn-sm btn-secondary badge-pill shadow-sm px-3 py-1 btn-toggle-status" data-id="' . $item->id . '" data-status="1" style="font-size: 10px; min-width: 80px; border: none; background: #e0e0e0; color: #777;">
                            <i class="fas fa-toggle-off mr-1"></i> INAKTIF
                        </button>
                    ';
                }
            })
            ->addColumn('action', function ($item) {
                $btn = '';
                if (Gate::check('sk_kepanitiaan_view')) {
                    $btn .= '
                        <a href="' . route('skkepanitiaan.show', $item->id) . '" class="btn btn-dark btn-sm px-3 rounded mx-1" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    ';
                }
                if (Gate::check('sk_kepanitiaan_edit')) {
                    $btn .= '
                        <a href="' . route('skkepanitiaan.edit', $item->id) . '" class="btn btn-warning btn-sm px-3 rounded mx-1" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    ';
                }
                if (Gate::check('sk_kepanitiaan_delete')) {
                    $btn .= '
                        <form action="' . route('skkepanitiaan.destroy', $item->id) . '" method="POST" class="d-inline">
                            ' . csrf_field() . '
                            ' . method_field('delete') . '
                            <button type="submit" class="btn btn-danger btn-sm px-3 rounded mx-1" title="Hapus" onclick="return confirm(\'Hapus data ini?\')"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    ';
                }
                if (empty(trim($btn))) {
                    $btn = '<span class="text-muted small">-</span>';
                }
                return $btn;
            })
            ->setRowId('DT_RowIndex')
            ->rawColumns(['action', 'file', 'status', 'users_id', 'tahun_akademik_id', 'jenissk_id']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<SkKepanitiaan>
     */
    public function query(SkKepanitiaan $model): QueryBuilder
    {
        $query = $model->newQuery()->with(['tahunAkademik', 'users', 'jenissk', 'documentTags.user', 'documentTags.tagger']);

        // Jika bukan superadmin atau admin, hanya tampilkan data milik sendiri atau yang ditag (kecuali memiliki akses view)
        if (Auth::check() && !Auth::user()->is_superadmin && !Auth::user()->is_admin && !Gate::allows('sk_kepanitiaan_view')) {
            $query->where(function ($q) {
                $q->where('users_id', Auth::id())
                    ->orWhereHas('documentTags', fn ($t) => $t->where('user_id', Auth::id()));
            });
        }

        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('skkepanitiaan-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->parameters([
                'scrollX' => true,
            ])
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
        $columns = [
            Column::make('DT_RowIndex')
                ->title('NO')
                ->width('5%')
                ->addClass('text-center'),
            Column::make('tahun_akademik_id')
                ->title('TAHUN AKADEMIK'),
            Column::make('jenissk_id')
                ->title('JENIS SK'),
        ];

        if (Auth::check() && Auth::user()->can_see_staff_name) {
            $columns[] = Column::make('users_id')
                ->title('NAMA STAFF');
        }

        $columns[] = Column::make('fakultas')
            ->title('FAKULTAS');
        $columns[] = Column::make('file')
            ->title('DOKUMEN');
        $columns[] = Column::computed('status')
            ->title('STATUS')
            ->width('10%')
            ->addClass('text-center');
        $columns[] = Column::computed('action')
            ->title('AKSI')
            ->width('15%')
            ->addClass('text-center');

        return $columns;
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'SkKepanitiaan_' . date('YmdHis');
    }
}
