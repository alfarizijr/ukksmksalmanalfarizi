<?php

namespace App\DataTables;

use App\Models\Pengaduan;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class PengaduanDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return \Yajra\DataTables\EloquentDataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('tgl_pengaduan', function($data) { 
                return $data->tgl_pengaduan->format('d-m-Y H:i'); 
            })
            ->editColumn('isi_laporan', function($data) {
                return substr($data->isi_laporan, 0, 50).'...';
            })
            ->addColumn('action', function($pengaduan) {
                return view('pengaduan.actions', [
                    'model' => $pengaduan,
                    'detail_url' => route('pengaduan.show', $pengaduan->id)
                ]);
            })
            ->setRowId('id');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Pengaduan $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Pengaduan $model): QueryBuilder
    {
        if (Auth::user()->level == 'masyarakat') {
            return $model->newQuery()->with('user')
                         ->withCount('tanggapan')
                         ->where('user_id',Auth::id());
        } else {
            return $model->newQuery()->with('user')
                         ->withCount('tanggapan');
        }    
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('pengaduan-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    //->dom('Bfrtip')
                    ->orderBy(1)
                    // ->selectStyleSingle()
                    ->buttons([
                        
                    ]);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('tgl_pengaduan'),
            Column::make('user.name')
                ->title('Nama Pelapor'),
            Column::make('isi_laporan')
                ->title('Ringkasan Laporan'),
            Column::make('status'),
            Column::make('tanggapan_count')
                ->title('Jml. Tanggapan'),
            // Column::make('created_at'),
            // Column::make('updated_at'),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-nowrap')
                ->title('Aksi'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Pengaduan_' . date('YmdHis');
    }
}
