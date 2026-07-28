<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Daftar;
use App\Models\Proses;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data = [
            'user' => user::find(auth()->user()->id),
        ];

    $totalPermohonan = Daftar::count();

    $totalApproved = Proses::where('status', 'Approved')->count();

    $totalRejected = Proses::where('status', 'Rejected')->count();

    return view('dashboard.index', $data , compact('totalPermohonan', 'totalApproved', 'totalRejected'));
    }
}
