@extends('layouts.app')
@section('title', 'Home')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <div class="card mb-2">
                <div class="card-header">{{ __('Info') }}</div>
                <div class="card-body">
                 Selamat {{ Auth::user()->name }} telah login sebagai {{ Auth::user()->level }}
                </div>
            </div>


            <div class="card">
                <div class="card-header">{{ __('Pengaduan') }}</div>


                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    
  
  
                

  <div class="px-6 py-7 my-6 text-center">
    <img class="d-block mx-auto mb-4" src="{{ asset('logo/menu.jpg') }}"alt="" width="200" height="160">
    <h1 class="display-5 fw-bold">Pengaduan Masyarakat</h1>
    <div class="col-lg-6 mx-auto">
      <p class="lead mb-4">Ingin langsung mulai mengadu? silahkan klik mulai mengadu untuk mengadu masalah yang sedang anda hadapi!</p>
      <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
         @if (Auth::user()->level == 'masyarakat')
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalPengaduan" class="btn btn-primary btn-lg px-4 gap-3">Mulai Mengadu</button>
        @endif
        <a class="btn btn-primary btn-lg px-4 gap-3" href="/pengaduan">Daftar Pengaduan</a>
      </div>
    </div>
  </div>
                    


                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalPengaduan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Pengaduan</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        <div class="modal-body">
          <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="isi_laporan" class="">Isi Laporan</label>
                    <textarea id="isi_laporan" class="form-control mb-2" name="isi_laporan" required="" autocomplete="isi_laporan" autofocus>            
                    </textarea>    
            
            </div>

            <div class="form-group">
                <label for="foto" class="">Foto Pendukung</label>
                    <input id="foto" type="file" class="form-control mb-2 " name="foto" value="" required="" autocomplete="foto" autofocus="">       
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
          </form>

        </div>
      </div>
    </div>
  </div>
  

@endsection

@push('scripts')

@endpush
