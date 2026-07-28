<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

use App\Models\Daftar;
use App\Models\Proses;
use App\Models\User;
use Alert;
class ProsesController extends Controller
{
    public function index(Request $request)
    {
        $user = User::find(auth()->user()->id);
    
        $search = $request->input('search');
    
        // Menggunakan query builder untuk join dan pencarian yang lebih bersih
        $perkara = Daftar::leftJoin('proses', 'daftar.nopkr', '=', 'proses.nopkr')
            ->whereNull('proses.status')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('daftar.nama', 'like', '%' . $search . '%')
                      ->orWhere('daftar.nopkr', 'like', '%' . $search . '%')
                      ->orWhere('daftar.email', 'like', '%' . $search . '%');
                });
            })
            ->select('daftar.*')
            ->paginate(10); // Gunakan paginate untuk pagination yang lebih mudah
    
        // Kirimkan data ke view
        return view('dashboard.permohonan.proses.proses', [
            'user' => $user,
            'perkara' => $perkara,
        ]);
    }
    

    public function addNopkr(Request $request, $id)
    {
        // Decode ID yang diterima dalam format base64
        $decodedId = base64_decode($id);

        // Validasi input
        $request->validate([
            'nopkr' => 'required|string', // Validasi bahwa input harus ada
        ]);

        $nopkr = $request->input('nopkr');

        // Cek apakah NOPKR sudah ada di tabel Daftar
        $existingDaftar = Daftar::where('nopkr', $nopkr)->exists();
        if ($existingDaftar) {
            Alert::error('Gagal!', 'No Perkara sudah ada.');
            return redirect()->back();
        }

        // Cek apakah NOPKR sudah ada di tabel Proses
        $existingProses = Proses::where('nopkr', $nopkr)->exists();
        if ($existingProses) {
            Alert::error('Gagal!', 'No Perkara sudah ada.');
            return redirect()->back();
        }

        // Temukan data di tabel Daftar
        $daftar = Daftar::where('id', $decodedId)->first();
        if (!$daftar) {
            Alert::error('Gagal!', 'Data Daftar tidak ditemukan.');
            return redirect()->back();
        }

        // Perbarui kolom nopkr pada tabel Daftar
        $daftar->nopkr = $nopkr;
        $daftar->save();

        // Temukan atau buat data di tabel Proses
        Proses::updateOrCreate(
            ['daftar_id' => $decodedId],
            ['nopkr' => $nopkr]
        );

        // Berikan alert sukses
        Alert::success('Berhasil!', 'No Perkara berhasil ditambahkan.');
        return redirect()->back();
    }



    public function approve(Request $request, $nopkr)
    {
        $nopkr = base64_decode($nopkr);
        $request->validate([
            'keterangan' => 'nullable|string|max:255',
        ]);

        $dapet=Proses::updateOrCreate(
            ['nopkr' => $nopkr],
            ['status' => 'Approved', 'keterangan' => $request->keterangan]
        );

        if($dapet) :
            Alert::success('Berhasil!', 'Data Berhasil Diapprove');
        else :
            Alert::error('Gagal!', 'Data Gagal Diappprove');
        endif;

        return redirect()->back();
    }


    public function reject(Request $request, $nopkr)
    {
        $nopkr = base64_decode($nopkr);
        $request->validate([
            'keterangan' => 'nullable|string|max:255',
        ]);

        $dapet=Proses::updateOrCreate(
            ['nopkr' => $nopkr],
            ['status' => 'Rejected', 'keterangan' => $request->keterangan]
        );

        if($dapet) :
            Alert::success('Berhasil!', 'Data Berhasil Direject');
        else :
            Alert::error('Gagal!', 'Data Gagal Direject');
        endif;

        return redirect()->back();
    }


    public function statusPermohonan(Request $request)
    {
        $user = User::find(auth()->user()->id);

        $query = Daftar::leftJoin('proses', 'daftar.id', '=', 'proses.daftar_id')
                    ->select('daftar.*', 'proses.nopkr', 'proses.status', 'proses.keterangan');

        if ($user->role !== 'admin' && $user->role !== 'pn') {
            $query = $query->where('daftar.email', $user->email);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query = $query->where(function ($q) use ($search) {
                $q->where('daftar.nopkr', 'like', "%$search%")
                ->orWhere('daftar.nama', 'like', "%$search%")
                ->orWhere('daftar.nohp', 'like', "%$search%")
                ->orWhere('daftar.email', 'like', "%$search%")
                ->orWhere('daftar.alamat', 'like', "%$search%");
            });
        }

        $permohonan = $query->paginate(10);

        return view('dashboard.status.status', compact('user', 'permohonan'));
    }

    

    



}
