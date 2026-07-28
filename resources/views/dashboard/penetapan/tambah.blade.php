@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PENETAPAN</li>
    <li class="breadcrumb-item active">TAMBAH</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Tambah Penetapan</div>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Form Search -->
                    <form action="{{ url('/penetapan/tambah') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, no perkara..." value="{{ request('search') }}" autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-success btn-rounded">
                                    <i class="mdi mdi-magnify"></i> Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Data Penetapan -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 20%;">No Perkara</th>
                                <th style="width: 25%;">Nama</th>
                                <th style="width: 15%;">Penetapan</th>
                                <th style="width: 15%;">Action</th>
                            </tr>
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
                                            <span class="text-warning">Belum ada penetapan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <!-- Tombol Modal Tambah -->
                                        <button class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#modalTambah{{base64_encode($item->nopkr)}}">
                                            Tambah
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="modalTambah{{base64_encode($item->nopkr)}}" tabindex="-1" aria-labelledby="modalTambahLabel{{base64_encode($item->nopkr)}}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalTambahLabel{{base64_encode($item->nopkr)}}">Tambah Penetapan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('penetapan.tambahstore') }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <!-- Menampilkan NOPKR -->
                                                            <div class="mb-3">
                                                                <label for="nopkr" class="form-label">NO PERKARA</label>
                                                                <input type="text" class="form-control" id="nopkr" value="{{ $item->nopkr }}" disabled>
                                                                <input type="hidden" name="nopkr" value="{{ $item->nopkr }}">
                                                            </div>
                                                            <!-- Menampilkan Nama -->
                                                            <div class="mb-3">
                                                                <label for="nama" class="form-label">NAMA</label>
                                                                <input type="text" class="form-control" id="nama" value="{{ $item->nama }}" disabled>
                                                            </div>
                                                            <!-- Input File Penetapan -->
                                                            <div class="mb-3">
                                                                <label for="file_penetapan" class="form-label">UPLOAD PENETAPAN (berformat .pdf)</label>
                                                                <input type="file" class="form-control @error('file_penetapan') is-invalid @enderror" id="file_penetapan" name="file_penetapan" accept=".pdf" required>
                                                                @error('file_penetapan')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">Tutup</button>
                                                            <button type="submit" class="btn btn-primary btn-rounded">Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data penetapan.</td>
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
