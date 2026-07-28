@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PENETAPAN</li>
    <li class="breadcrumb-item active">PENETAPAN DIPROSES</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Daftar Penetapan Diproses</div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Form Search -->
                    <form action="{{ url('/penetapan/proses') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, no perkara........" value="{{ request('search') }}" autocomplete="off" >
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success btn-rounded">
                                    <i class="mdi mdi-magnify"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <table class="table table-bordered">
                        <thead>
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">No Perkara</th>
                        <th style="width: 25%;">Nama</th>
                        <th style="width: 15%;">Link File</th>
                        </thead>
                        <tbody>
                            @php
                                $filteredPenetapan = $penetapan->filter(function ($item) {
                                    return $item->nopkr !== null && $item->nopkr !== '';
                                });
                            @endphp
                            
                            @forelse ($filteredPenetapan as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nopkr }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        @php
                                            $filePath = public_path('storage/penetapan/penetapan_' . $item->nopkr . '.pdf');
                                        @endphp
                                        @if (file_exists($filePath))
                                            <a href="{{ asset('storage/penetapan/penetapan_' . $item->nopkr . '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">
                                                Lihat Penetapan
                                            </a>
                                        @else
                                            <span class="text-muted">Belum ada penetapan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data penetapan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <!-- Pagination -->
                    <div class="pagination">
                        {{ $penetapan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
