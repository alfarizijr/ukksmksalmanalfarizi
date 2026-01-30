@extends('layouts.app')
@section('title', 'Detail Pengaduan')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Detail Laporan Pengaduan</div>
                    <div class="card-body">
                          <table class="table table-striped">
                                  
                              
                            <tr>
                                <td>ID</td>
                                <td>{{ $pengaduan->id }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Laporan</td>
                                <td>{{ $pengaduan->tgl_pengaduan->format('d-m-Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td>Nama Pelapor</td>
                                <td>{{ $pengaduan->user->name }}</td>
                            </tr>
                            <tr>
                                <td>Isi Laporan</td>
                                <td>{{ $pengaduan->isi_laporan }}</td>
                            </tr>
                            <tr>
                                <td>Foto</td>
                                <td><img src="{{ asset('storage/'.$pengaduan->foto) }}" width="480"></td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>{{ $pengaduan->status }}</td>
                            </tr>

                            <tr>
                                <td>Tanggapan</td>
                                <td>
                                    @if($tanggapan->isNotEmpty())
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Isi Tanggapan</th>
                                            <th>Nama Petugas</th>
                                        </tr>    
                                        @foreach ($tanggapan as $item)
                                        <tr>
                                            <td>{{ $item->tgl_tanggapan->format('d-m-Y H:i') }}</td>
                                            <td>{!! nl2br($item->tanggapan) !!}</td>
                                            <td>{{ $item->petugas->name }}</td>
                                        </tr>
                                        @endforeach
                                    </table>   
                                    @else 
                                        Belum ada tanggapan pada pengaduan ini.
                                    @endif 
                                </td>
                            </tr>
                          </table>
                    </div> <!-- /.card-body -->
                </div> <!-- /.card -->          
                @if (Auth::user()->level != 'masyarakat') 
                <br>
                <div class="card"> 
                    <div class="card-header">Tanggapi Pengaduan</div>      
                    {{ Form::open(['url'=>route('tanggapan.store')]) }}
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-dismissible alert-success fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        {{ Form::hidden('pengaduan_id', $pengaduan->id) }}
                        
                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">Tanggapan</label>
                            <div class="col-md-6">
                                <textarea id="tanggapan" class="form-control @error('tanggapan') is-invalid @enderror" 
                                    name="tanggapan" required autocomplete="tanggapan" autofocus>{{ old('tanggapan') }}</textarea>    
                        
                                @error('tanggapan')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
          
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary" dusk="create-tanggapan" id="save">Simpan</button> 
                        @if (Auth::user()->level == 'administrator') 
                        <a href="{{ route('pengaduan.pdf', ['id' => $pengaduan->id]) }}" class="btn btn-primary" target="_blank">Unduh Laporan</a>
                        <div class="card-footer">
                        @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error )
                                <p>{{ $error }}</p>
                                
                            @endforeach
                        </div>
                        </div>
                        @endif
                        @endif

                    </div> <!-- /.card-footer -->
                    {{ Form::close() }}
                </div> <!-- /.card -->
                @endif                
            </div> <!-- /.col-md-8 -->
        </div>
    </div>
@endsection
@push('scripts')
    
@endpush