@extends('layouts.app')
@section('title', 'Pengaduan')
@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header">Data Laporan Pengaduan</div>
            <div class="card-body">
                {{ $dataTable->table() }}
            </div>
        </div>
    </div>
@endsection
 
@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush