@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PERUBAHAN DATA</li>
    <li class="breadcrumb-item active">PROSES PERUBAHAN</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">PROSES PERUBAHAN</div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ url('/perubahan/Proses') }}" method="GET" class="mb-3">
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
                            <tr>
                                <th>No</th>
                                <th>No Perkara</th>
                                <th>Nama</th>
                                <th>Link Penetapan</th>
                                <th>Status</th>
                                <th>Unduh KTP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $filteredPerubahan = $perubahan->filter(function ($item) {
                                    $salinanPath = public_path('storage/UploadSalinan/salinan_' . $item->nopkr . '.pdf');
                                    $penetapanPath = storage_path('app/public/penetapan/penetapan_' . $item->nopkr . '.pdf');

                                    return file_exists($salinanPath) && file_exists($penetapanPath);
                                });
                            @endphp

                            @forelse($filteredPerubahan as $item)
                                <tr>
                                    <td>{{ $loop->iteration + ($perubahan->currentPage() - 1) * $perubahan->perPage() }}</td>
                                    <td>{{ $item->nopkr }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>
                                        @if (Storage::exists('public/penetapan/penetapan_' . $item->nopkr . '.pdf'))
                                            <a href="{{ asset('storage/penetapan/penetapan_' . $item->nopkr . '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">Lihat Penetapan</a>
                                        @else
                                            <span class="text-muted">Belum ada penetapan</span>
                                        @endif
                                    </td>
                                    <td>
                                    @if($item->status == 'diproses')
                                        <span class="badge bg-success">Diproses</span>
                                    @elseif($item->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="text-warning">Belum diproses</span>
                                    @endif
                                    </td>
                                    <td>
                                        @if (Storage::exists('public/UploadKTPcapil/KTPcapil_' . $item->nopkr . '.pdf'))
                                            <a href="{{ asset('storage/UploadKTPcapil/KTPcapil_' . $item->nopkr . '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">Lihat KTP</a>
                                        @else
                                            <span class="text-muted">Tidak tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="pagination">
                        {{ $perubahan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
