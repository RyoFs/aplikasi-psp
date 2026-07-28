@extends('layouts.dashboard')

@section('breadcrumb')
   <li class="breadcrumb-item">Dashboard</li>
   <li class="breadcrumb-item active">Status Permohonan</li>
@endsection

@section('content')
   <div class="card">
      <div class="card-body">
         <div class="card-title">Status Permohonan</div>

         @if(session('success'))
            <div class="alert alert-success">
               {{ session('success') }}
            </div>
         @endif

         <form method="GET" action="{{ url('/status') }}" class="mb-3">
            <div class="row">
               <div class="col-md-6">
                  <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan No Perkara, Nama......" value="{{ request('search') }}" autocomplete="off">
               </div>
               <div class="col-md-6">
                  <button type="submit" class="btn btn-success btn-rounded">
                     <i class="mdi mdi-magnify"></i> Search
                  </button>
               </div>
            </div>
         </form>

         <div class="table-responsive mb-3">
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th scope="col">No</th>
                     <th scope="col">No Perkara</th>
                     <th scope="col">Nama</th>
                     <th scope="col">No HP</th>
                     <th scope="col">Email</th>
                     <th scope="col">Alamat</th>
                     <th scope="col">Status</th>
                     <th scope="col">Keterangan</th>  
                  </tr>
               </thead>
               <tbody>
               @if($permohonan->isEmpty())
                  <tr>
                     <td colspan="8" class="text-center text-muted">Belum ada data</td>
                  </tr>
               @else
                  @foreach ($permohonan as $index => $item)
                     <tr>
                        <td>{{ $index + 1 }}</td>
                        <!-- Menampilkan No Perkara dari proses -->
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
                           @if ($item->status === 'Approved')
                              <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                           @elseif ($item->status === 'Rejected')
                              <span class="badge bg-danger">{{ ucfirst($item->status) }}</span>
                           @else
                              <span class="text-warning">Pending</span>
                           @endif
                        </td>
                        <td>
                           @if($item->keterangan)
                              <button type="button" class="btn btn-info btn-sm btn-rounded" data-bs-toggle="modal" data-bs-target="#keteranganModal{{ base64_encode($item->nopkr) }}">
                                 Lihat Keterangan
                              </button>
                           @else
                              <span>-</span>
                           @endif
                        </td>
                     </tr>
                  @endforeach
               @endif
               </tbody>
            </table>
         </div>

         <!-- Pagination -->
         <div class="pagination">
            {{ $permohonan->links() }}
         </div>
      </div>
   </div>

   @foreach ($permohonan as $item)
      <!-- Modal untuk menampilkan keterangan -->
      <div class="modal fade" id="keteranganModal{{ base64_encode($item->nopkr) }}" tabindex="-1" aria-labelledby="keteranganModalLabel{{ base64_encode($item->nopkr) }}" aria-hidden="true">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="keteranganModalLabel{{ base64_encode($item->nopkr) }}">Keterangan untuk No Perkara: {{ $item->nopkr }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  {{ $item->keterangan }}
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">Tutup</button>
               </div>
            </div>
         </div>
      </div>
   @endforeach

@endsection
