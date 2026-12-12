<?php

namespace App\DataTables;

use App\Models\Akreditasi;
use App\Models\DocumentTag;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AkreditasiDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('users_id', fn ($item) => '<div>' . e($item->users?->name ?? '-') . DocumentTag::renderBadges($item) . '</div>')
            ->filterColumn('users_id', function ($query, $keyword) {
                $query->whereHas('users', fn ($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->editColumn('file', function ($item) {
                return '<a href="' . e($item->file) . '" target="_blank" rel="noopener"
                            class="btn btn-sm btn-success text-white px-3 rounded">
                            <i class="fa-solid fa-eye"></i> Lihat Dokumen
                        </a>';
            })
            ->addColumn('action', function ($item) {
                $btn = '';
                if (Gate::check('akreditasi_edit')) {
                    $btn .= '
                        <a href="' . route('akreditasi.edit', $item->id) . '" class="btn btn-warning btn-sm px-3 rounded mx-1" title="Edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    ';
                }
                if (Gate::check('akreditasi_delete')) {
                    $btn .= '
                        <form action="' . route('akreditasi.destroy', $item->id) . '" method="POST" class="d-inline">
                            ' . csrf_field() . '
                            ' . method_field('delete') . '
                            <button type="submit" class="btn btn-danger btn-sm px-3 rounded mx-1" title="Hapus" onclick="return confirm(\'Hapus data ini?\')"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    ';
                }

                return $btn ?: '<span class="text-muted small">-</span>';
            })
            ->rawColumns(['action', 'file', 'users_id']);
    }

    /**
     * @return QueryBuilder<Akreditasi>
     */
    public function query(Akreditasi $model): QueryBuilder
    {
        return $model->newQuery()->with(['users', 'documentTags.user', 'documentTags.tagger']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('akreditasi-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc')
            ->selectStyleSingle();
    }

    public function getColumns(): array
    {
        $columns = [
            Column::computed('DT_RowIndex')
                ->title('No')
                ->width('5%')
                ->addClass('text-center'),
            Column::make('nama_dokumen')
                ->title('NAMA DOKUMEN'),
            Column::computed('file')
                ->title('DOKUMEN')
                ->addClass('text-center'),
        ];

        if (Auth::check() && Auth::user()->can_see_staff_name) {
            $columns[] = Column::make('users_id')
                ->title('DIAJUKAN OLEH');
        }

        $columns[] = Column::computed('action')
            ->title('AKSI')
            ->exportable(false)
            ->printable(false)
            ->width('15%')
            ->addClass('text-center');

        return $columns;
    }

    protected function filename(): string
    {
        return 'Akreditasi_' . date('YmdHis');
    }
}
