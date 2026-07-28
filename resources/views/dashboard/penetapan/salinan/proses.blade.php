@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PENETAPAN</li>
    <li class="breadcrumb-item active">SALINAN DIPROSES</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">SALINAN DIPROSES</div>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <!-- Form Search -->
                    <form action="{{ url('/salinan/prosesview') }}" method="GET" class="mb-3">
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

                    <!-- Tabel Data -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No Perkara</th>
                                <th>Jenis</th>
                                <th>Nama Pihak</th>
                                <th>Upload KTP</th>
                                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'pn')
                                <th>Proses</th>
                                @endif
                                <th>Link Salinan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salinans as $salinan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $salinan->nama }}</td>
                                    <td>{{ $salinan->nopkr }}</td>
                                    <td>{{ $salinan->jenis }}</td>
                                    <td>{{ $salinan->nama_pihak }}</td>
                                    <td>
                                        @php
                                            $filePath = public_path('storage/UploadKTP/ktp_' . $salinan->nopkr . '.pdf');
                                        @endphp
                                        @if (file_exists($filePath))
                                            <a href="{{ asset('storage/UploadKTP/ktp_' . $salinan->nopkr. '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">
                                                Lihat KTP
                                            </a>
                                        @else
                                            <span class="text-warning">KTP tidak tersedia</span>
                                        @endif
                                    </td>
                                    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'pn')
                                    <td>
                                        <button class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#modalAction{{ base64_encode($salinan->nopkr) }}">
                                            Action
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="modalAction{{ base64_encode($salinan->nopkr) }}" tabindex="-1" aria-labelledby="modalLabel{{ base64_encode($salinan->nopkr) }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalLabel{{ $salinan->nopkr }}">Proses Salinan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ url('/salinan/prosesupload') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="nopkr" class="form-label">No Perkara</label>
                                                                <input type="text" class="form-control" id="nopkr" name="nopkr" value="{{ $salinan->nopkr }}" readonly>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="nama" class="form-label">Nama</label>
                                                                <input type="text" class="form-control" id="nama" value="{{ $salinan->nama }}" readonly>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="file" class="form-label">Upload Salinan ( format file .pdf )</label>
                                                                <input type="file" class="form-control" id="file" name="file" accept=".pdf" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                            <button type="submit" class="btn btn-primary">Upload</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    @endif
                                    <td>
                                        @php
                                            $salinanPath = 'storage/UploadSalinan/salinan_' . $salinan->nopkr . '.pdf';
                                        @endphp
                                        @if (file_exists(public_path($salinanPath)))
                                            <a href="{{ asset($salinanPath) }}" target="_blank" class="btn btn-info btn-rounded">Link Salinan</a>
                                        @else
                                            <span class="text-muted">Belum tersedia</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        {{ $salinans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
