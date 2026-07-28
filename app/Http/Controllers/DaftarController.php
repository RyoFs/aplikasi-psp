<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PermohonanMail;
use App\Models\Daftar;
use App\Models\User;
use PDF;
use Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class DaftarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $data = [
            'user' => User::find(auth()->user()->id),
        ];
        return view('dashboard.permohonan.daftar.daftar', $data);
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|max:255',
            'email' => 'required|email',
            'nohp' => 'required|numeric',
            'alamat' => 'required|string',
            'pekerjaan' => 'required|string|max:255',
            'agama' => 'required|string|max:255',
            'pendidikan' => 'required|string|max:255',
        ]);

        try {

            $data = Daftar::create([
                'nama' => $request->nama,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'email' => $request->email,
                'nohp' => $request->nohp,
                'alamat' => $request->alamat,
                'pekerjaan' => $request->pekerjaan,
                'agama' => $request->agama,
                'pendidikan' => $request->pendidikan,
            ]);

            //untuk mengirim email ke tujuan...
            //Mail::to('fahreziryo@gmail.com')->send(new PermohonanMail($data));

            Alert::success('Berhasil!', 'Data Berhasil Ditambahkan mohon tunggu status permohonan dirubah oleh admin');
        } catch (QueryException $e) {

            if ($e->getCode() == 23000) {
                Alert::error('Gagal!', 'Nomor perkara sudah terdaftar');
            } else {
                Alert::error('Gagal!', 'Terjadi kesalahan saat menyimpan data');
            }
        }


        return redirect()->route('home');
    }
}
