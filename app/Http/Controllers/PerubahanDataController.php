<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\log;
use App\Models\Daftar;
use App\Models\Proses;
use App\Models\User;
use App\Models\Salinan;
use App\Models\Perubahan;
use Alert;
class PerubahanDataController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function perubahantambah(Request $request)
    {
        $user = User::find(auth()->user()->id);

    $search = $request->input('search');

    $query = DB::table('daftar')
        ->leftJoin('perubahan', 'daftar.nopkr', '=', 'perubahan.nopkr')
        ->select(
            'daftar.nopkr',
            'daftar.nama',
            'perubahan.status',
            'perubahan.keterangan'
        );


    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('daftar.nopkr', 'like', "%$search%")
              ->orWhere('daftar.nama', 'like', "%$search%");
        });
    }


    $perubahan = $query->paginate(10)->appends(['search' => $search]);

    $data = [
        'user' => $user,
        'perubahan' => $perubahan,
        'search' => $search, 
    ];

    return view('dashboard.perubahan.tambah', $data);

    }

    public function perubahantambahstore(Request $request)
    {

        $request->validate([
            'nopkr' => 'required|exists:daftar,nopkr',
            'status' => 'required|in:diproses,ditolak',
            'KTPcapil' => 'nullable|mimes:pdf|max:2048',
            'keterangan' => 'nullable|string'
        ]);

        $nopkr = $request->input('nopkr');
        $status = $request->input('status');
        $keterangan = $request->input('keterangan');

        
        $filePath = null;
        if ($request->hasFile('KTPcapil')) {
            $fileName = 'KTPcapil_' . $nopkr .  '.' . $request->file('KTPcapil')->getClientOriginalExtension();
            $filePath = $request->file('KTPcapil')->storeAs('public/UploadKTPcapil', $fileName);
        }


        DB::table('perubahan')->updateOrInsert(
            ['nopkr' => $nopkr],
            [
                'status' => $status,
                'keterangan' => $keterangan,
            ]
        );

        Alert::success('Berhasil!', 'Perubahan berhasil diproses.');
        return redirect()->back();
    }

    public function perubahanproses(Request $request)
    {
        $user = User::find(auth()->user()->id);
        $search = $request->input('search');

        $query = DB::table('daftar')
            ->leftJoin('perubahan', 'daftar.nopkr', '=', 'perubahan.nopkr')
            ->select(
                'daftar.nopkr',
                'daftar.nama',
                'perubahan.status',
                'perubahan.keterangan'
            );

        if ($user->role == 'admin' || $user->role == 'capil' || $user->role == 'pn') {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('daftar.nopkr', 'like', "%$search%")
                    ->orWhere('daftar.nama', 'like', "%$search%");
                });
            }
            $perubahan = $query->paginate(10);
        } else {
            $query->where('daftar.email', $user->email);
            if ($search) {
                $query->where('daftar.nopkr', 'like', "%$search%");
            }
            $perubahan = $query->paginate(10);
        }

        $data = [
            'user' => $user,
            'perubahan' => $perubahan,
            'search' => $search
        ];

        return view('dashboard.perubahan.proses', $data);
    }


}
