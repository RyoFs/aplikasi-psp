<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Daftar;
use App\Models\Proses;
use App\Models\User;
use App\Models\Salinan;
use Alert;
class PenetapanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function penetapantambah(Request $request)
    {
        $user = User::find(auth()->user()->id);

        $search = $request->input('search');

        $penetapan = Daftar::select('daftar.nopkr', 'daftar.nama')
            ->join('proses', 'daftar.nopkr', '=', 'proses.nopkr') // Gabungkan tabel 'proses'
            ->where('proses.status', 'approved') // Filter berdasarkan status 'approved'
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('daftar.nama', 'like', '%' . $search . '%')
                        ->orWhere('daftar.nopkr', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('daftar.nopkr', 'asc') // Urutkan berdasarkan No Perkara
            ->paginate(10); // Pagination

        $data = [
            'user' => $user,
            'penetapan' => $penetapan,
        ];

        return view('dashboard.penetapan.tambah', $data);
    }



    public function penetapantambahstore(Request $request)
    {

        $request->validate([
            'file_penetapan' => 'required|file|mimes:pdf|max:2048', 
        ]);


        if ($request->hasFile('file_penetapan')) {
            $fileName = 'penetapan_' . $request->nopkr . '.' . $request->file('file_penetapan')->getClientOriginalExtension();
            $path = $request->file('file_penetapan')->storeAs('public/penetapan', $fileName);
            
            if ($path) { 
                Alert::success('Berhasil', 'File penetapan berhasil diunggah ke sistem.');
            } else {
                Alert::error('Gagal', 'File tidak berhasil diunggah.');
            }
        } else {
            Alert::error('Gagal', 'File penetapan tidak ditemukan.');
        }
        

        return redirect()->back();
    }




    public function penetapanProses(Request $request)
    {
        $user = User::find(auth()->user()->id);

        $search = $request->input('search');

        if (in_array($user->role, ['admin', 'pn', 'capil'])) {
            $penetapan = Daftar::select('daftar.nopkr', 'daftar.nama', 'proses.updated_at')
                ->join('proses', 'daftar.nopkr', '=', 'proses.nopkr') // Gabungkan tabel 'proses'
                ->where('proses.status', 'approved') // Hanya data dengan status 'approved'
                ->when($search, function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('daftar.nama', 'like', '%' . $search . '%')
                            ->orWhere('daftar.nopkr', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('proses.nopkr', 'asc') // Urutkan berdasarkan waktu terlama ke terbaru
                ->paginate(10);
        } else {
            $penetapan = Daftar::select('daftar.nopkr', 'daftar.nama', 'proses.updated_at')
                ->join('proses', 'daftar.nopkr', '=', 'proses.nopkr') // Gabungkan tabel 'proses'
                ->where('proses.status', 'approved') // Hanya data dengan status 'approved'
                ->where('daftar.email', $user->email) // Filter berdasarkan email pengguna
                ->when($search, function ($query, $search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('daftar.nama', 'like', '%' . $search . '%')
                            ->orWhere('daftar.nopkr', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('proses.nopkr', 'asc') // Urutkan berdasarkan waktu terlama ke terbaru
                ->paginate(10);
        }

        $data = [
            'user' => $user,
            'penetapan' => $penetapan,
        ];

        return view('dashboard.penetapan.proses', $data);
    }

    


    public function salinanajukan()
    {
        $user = User::find(auth()->user()->id);

        $salinanNopkr = Salinan::pluck('nopkr')->toArray();

        if ($user->role === 'admin' || $user->role === 'pn') {
            $penetapan = Daftar::join('proses', 'daftar.nopkr', '=', 'proses.nopkr')
                ->where('proses.status', 'approved')
                ->select('daftar.nopkr', 'daftar.nama', 'daftar.email') 
                ->whereNotIn('daftar.nopkr', $salinanNopkr)
                ->orderBy('proses.nopkr', 'asc') 
                ->get();
        } else {
            $penetapan = Daftar::join('proses', 'daftar.nopkr', '=', 'proses.nopkr')
                ->where('proses.status', 'approved') // Filter berdasarkan status
                ->where('daftar.email', $user->email) // Filter berdasarkan email pengguna
                ->whereNotIn('daftar.nopkr', $salinanNopkr)
                ->select('daftar.nopkr', 'daftar.nama', 'daftar.email') // Pilih kolom yang diperlukan
                ->orderBy('proses.nopkr', 'asc') // Urutkan berdasarkan waktu dari tabel proses
                ->get();
        }

        $data = [
            'user' => $user,
            'penetapan' => $penetapan,
        ];

        return view('dashboard.penetapan.salinan.ajukan', $data);
    }



    public function salinanproses(Request $request)
    {
        $request->validate([
            'nopkr' => 'required|string',
            'jenis' => 'required|string',
            'nama_pihak' => 'required|string',
            'ktp' => 'required|file|mimes:pdf|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('ktp')) {
            $fileName = 'ktp_' . $request->nopkr . '.' . $request->file('ktp')->getClientOriginalExtension();
            $filePath = $request->file('ktp')->storeAs('public/UploadKTP', $fileName);
        }

        $data = Salinan::create([
            'nopkr' => $request->nopkr,
            'jenis' => $request->jenis,
            'nama_pihak' => $request->nama_pihak,
        ]);

        if ($data) {
            Alert::success('Berhasil', 'Ajuan Salinan berhasil diinput.');
        } else {
            Alert::error('Gagal', 'Ajuan Salinan tidak berhasil diinput. Silakan coba lagi.');
        }

        return redirect()->back();
    }



    public function salinanprosesview(Request $request)
    {
        $user = User::find(auth()->user()->id);
    
        $search = $request->input('search');
    
        $salinans = Salinan::query()
            ->join('daftar', 'salinan.nopkr', '=', 'daftar.nopkr') 
            ->when($user->role !== 'admin' && $user->role !== 'pn', function ($query) use ($user) {
                $query->where('daftar.email', $user->email);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('daftar.nama', 'like', "%$search%") 
                        ->orWhere('daftar.nopkr', 'like', "%$search%") 
                        ->orWhere('salinan.nama_pihak', 'like', "%$search%"); 
                });
            })
            ->select('daftar.nopkr', 'daftar.nama', 'salinan.jenis', 'salinan.nama_pihak')
            ->paginate(10);
    
        $data = [
            'user' => $user,
            'salinans' => $salinans,
        ];
    
        return view('dashboard.penetapan.salinan.proses', $data);
    }
    
    public function salinanprosesupload(Request $request)
    {
        $request->validate([
            'nopkr' => 'required',
            'file' => 'required|mimes:pdf|max:2048',
        ]);

        $fileName = 'salinan_' . $request->nopkr . '.pdf';
        $path = $request->file('file')->storeAs('public/UploadSalinan', $fileName);

        if ($path) {
            Alert::success('Berhasil!', 'File salinan berhasil di Upload.');
        }
        return redirect()->back();

        Alert::error('Gagal!', 'File salinan gagall di Upload.');
        return redirect()->back();
    }





}


