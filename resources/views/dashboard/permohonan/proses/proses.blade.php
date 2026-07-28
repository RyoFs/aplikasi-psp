@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">Permohonan</li>
    <li class="breadcrumb-item active">Proses</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">Daftar Permohonan</div>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                <!-- Form Search -->
                    <form action="{{ url('/proses') }}" method="GET" class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, no perkara, atau email........" value="{{ request('search') }}" autocomplete="off" >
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
                                <th style="width: 5%;">No</th>
                                <th style="width: 20%;">No Perkara</th>
                                <th style="width: 20%;">Nama</th>
                                <th style="width: 15%;">No HP</th>
                                <th style="width: 10%;">Email</th>
                                <th style="width: 25%;">Alamat</th>
                                <th style="width: 15%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($perkara as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if(is_null($item->nopkr))
                                    <span class="text-muted">Belum ada No Perkara</span>
                                    @else
                                    {{ $item->nopkr }}
                                    @endif
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->nohp }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>
                                    @if(is_null($item->nopkr))
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded" data-bs-toggle="modal" data-bs-target="#addNopkrModal{{ base64_encode($item->id) }}">
                                            Tambah No Perkara
                                        </button>
                                    @else
                                        <div class="row">
                                        <button type="button" class="btn btn-success btn-sm btn-rounded" data-bs-toggle="modal" data-bs-target="#approveModal{{ base64_encode($item->nopkr) }}">
                                            Approve
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm btn-rounded" data-bs-toggle="modal" data-bs-target="#rejectModal{{ base64_encode($item->nopkr) }}">
                                            Reject
                                        </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Tidak ada data</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="pagination">
                    {{ $perkara->links() }}
                </div>
            </div>     
        </div>
    </div>

    @foreach ($perkara as $item)
    <!-- Modal untuk tambah No Perkara -->
    <div class="modal fade" id="addNopkrModal{{ base64_encode($item->id) }}" tabindex="-1" aria-labelledby="addNopkrModalLabel{{ base64_encode($item->id) }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNopkrModalLabel{{ base64_encode($item->id) }}">Tambah No Perkara</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ url('/proses/add-nopkr/' . base64_encode($item->id)) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nopkr">No Perkara</label>
                            <input type="text" name="nopkr" id="nopkr" class="form-control" placeholder="Masukkan No Perkara" required>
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

    <!-- Modal untuk approve -->
    <div class="modal fade" id="approveModal{{ base64_encode($item->nopkr) }}" tabindex="-1" aria-labelledby="approveModalLabel{{ base64_encode($item->nopkr) }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel{{ base64_encode($item->nopkr) }}">Approve Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ url('/proses/approve/' . base64_encode($item->nopkr)) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menyetujui permohonan ini?</p>
                        <div class="form-group">
                            <label for="keterangan">Isi Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Isi keterangan di sini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-success btn-rounded">Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal untuk reject -->
    <div class="modal fade" id="rejectModal{{ base64_encode($item->nopkr) }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ base64_encode($item->nopkr) }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel{{ base64_encode($item->nopkr) }}">Reject Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ url('/proses/reject/' . base64_encode($item->nopkr)) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menolak permohonan ini?</p>
                        <div class="form-group">
                            <label for="keterangan">Isi Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Isi keterangan di sini..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-danger btn-rounded">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endsection
