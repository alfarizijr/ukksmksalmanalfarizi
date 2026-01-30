<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Http\Requests\StorePengaduanRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\DataTables\PengaduanDataTable;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use PDF;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function exportPdf($id)
    {
        
        $pengaduan = Pengaduan::find($id);
        $tanggapan = Tanggapan::where('pengaduan_id',$id)->get();

        if (!$tanggapan) {
            return redirect()->back()->withErrors(['message' => 'Belum bisa generate laporan dikarenakan proses belum selesai']);
        }

   
        $html = '<h1 align="center">Laporan Pengaduan</h1>';
        $html .= '<p>Id Pengaduan: ' . $pengaduan->id . '</p>';
        $html .= '<p>Nama Pelapor: ' . $pengaduan->user->name . '</p>';
        $html .= '<p>Isi Laporan: ' . $pengaduan->isi_laporan . '</p>';
        // $html .= '<p>Foto : <img src= "' . storage_path($pengaduan->foto) . '</p>';
        foreach ($tanggapan as $item) {
        $html .= '<p>Tanggapan: ' . $item->tanggapan  . '</p>';
        }
        $html .= '<p>Tanggal Pengaduan: ' . $pengaduan->tgl_pengaduan . '</p>';
        $html .= '<p>Status: ' . $pengaduan->status . '</p>';
        $html .= '<p>Tanggal Cetak: ' . Carbon::now() . '</p>';
    
     

        $pdf = new Dompdf();
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return $pdf->stream('pengaduan.pdf');
        
    }



    public function index(PengaduanDataTable $dataTable)
    {
        return $dataTable->render('pengaduan.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePengaduanRequest $request)
    {
        $fileFoto = $request->file('foto');
        $namafile = time().$fileFoto->getClientOriginalName();

        Storage::disk('local')->putFileAs(
            'public/',
            $fileFoto,
            $namafile
        );

        $pengaduan = new Pengaduan;
        $pengaduan->tgl_pengaduan = Carbon::now();
        $pengaduan->user_id = Auth::id();
        $pengaduan->isi_laporan = $request->isi_laporan;
        $pengaduan->foto = $namafile;
        $pengaduan->status = '0';

        $pengaduan->save();

        return redirect(route('pengaduan.index'))->with(['success' => 'Laporan berhasil disimpan']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $tanggapan = Tanggapan::where('pengaduan_id',$id)->get();
        $data = compact('pengaduan','tanggapan');
        if (Auth::user()->level != 'masyarakat' && $pengaduan->status != 'selesai') {
            $pengaduan->update(['status'=>'proses']);
        }    
        return view('pengaduan.detail', $data); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\Response
     */
    public function edit(Pengaduan $pengaduan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pengaduan  $pengaduan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pengaduan $pengaduan)
    {
        //
    }
}
