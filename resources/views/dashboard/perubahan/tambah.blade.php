@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PERUBAHAN DATA</li>
    <li class="breadcrumb-item active">TAMBAH</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">TAMBAH PERUBAHAN</div>

                    <!-- Alert -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Form Search -->
                    <form action="{{ url('/perubahan/Tambah') }}" method="GET" class="mb-3">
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

                    <!-- Table -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Perkara</th>
                                <th>Nama</th>
                                <th>Link Salinan</th>
                                <th>Proses</th>
                                <th>Keterangan</th>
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
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nopkr }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                @php
                                    $filePath = public_path('storage/UploadSalinan/salinan_' . $item->nopkr . '.pdf');
                                @endphp
                                @if (file_exists($filePath))
                                    <a href="{{ asset('storage/UploadSalinan/salinan_' . $item->nopkr . '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">Lihat Salinan</a>
                                @else
                                    <span class="text-muted">Belum ada file</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary btn-rounded" data-bs-toggle="modal" data-bs-target="#modalProses{{ base64_encode($item->nopkr) }}">
                                    Proses
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="modalProses{{ base64_encode($item->nopkr) }}" tabindex="-1" aria-labelledby="modalLabel{{ base64_encode($item->nopkr) }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('perubahan.tambahstore') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalLabel{{ $item->nopkr }}">Proses Data</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- Menampilkan No Perkara (nopkr) -->
                                                    <div class="mb-3">
                                                        <label class="form-label">No Perkara</label>
                                                        <input type="text" class="form-control" id="nopkr" value="{{ $item->nopkr }}" disabled>
                                                        <input type="hidden" name="nopkr" value="{{ $item->nopkr }}">
                                                    </div>
                                                    
                                                    <!-- Menampilkan Nama -->
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama</label>
                                                        <input type="text" class="form-control" id="nama" value="{{ $item->nama }}" disabled>
                                                    </div>

                                                    <!-- Menampilkan Link Salinan -->
                                                    <div class="mb-3">
                                                        <label class="form-label">Link Salinan</label>
                                                        @php
                                                            $filePath = public_path('storage/UploadKTP/ktp_' . $item->nopkr . '.pdf');
                                                        @endphp
                                                        @if (file_exists($filePath))
                                                            <p><a href="{{ asset('storage/UploadSalinan/salinan_' . $item->nopkr . '.pdf') }}" target="_blank" class="btn btn-info btn-rounded">Lihat Salinan</a></p>
                                                        @else
                                                            <p class="text-muted">Belum ada file salinan</p>
                                                        @endif
                                                    </div>

                                                    <!-- Input Status -->
                                                    <div class="mb-3">
                                                        <label for="status" class="form-label">Status</label>
                                                        <div>
                                                            <input type="radio" name="status" value="diproses" id="statusDiproses" required>
                                                            <label for="statusDiproses">Diproses</label>
                                                        </div>
                                                        <div>
                                                            <input type="radio" name="status" value="ditolak" id="statusDitolak" required>
                                                            <label for="statusDitolak">Ditolak</label>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Input Upload File -->
                                                    <div class="mb-3">
                                                        <label for="KTPcapil" class="form-label">Upload File KTP (berformat .pdf) </label>
                                                        <input type="file" name="KTPcapil" class="form-control @error('file_penetapan') is-invalid @enderror" id="KTPcapil" accept="application/pdf">
                                                        @error('KTPcapil')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Input Keterangan -->
                                                    <div class="mb-3">
                                                        <label for="keterangan" class="form-label">Keterangan</label>
                                                        <textarea name="keterangan" class="form-control" id="keterangan" rows="3"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Simpan</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data tersedia.</td>
                        </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        {{ $perubahan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
