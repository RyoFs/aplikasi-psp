@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item">PENETAPAN</li>
    <li class="breadcrumb-item active">AJUKAN SALINAN</li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="card-title">AJUKAN SALINAN</div>
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ url('/salinan/proses') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nopkr">Nomor Perkara</label>
                        <select name="nopkr" id="nopkr" class="form-control select2" style="max-height: 200px; overflow-y: auto;">>
                            <option value="">-- Pilih Nomor Perkara --</option>
                            @foreach($penetapan as $item)
                                <option value="{{ $item->nopkr }}">
                                    {{ $item->nama }} ({{ $item->nopkr }})
                                    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'pn') - {{ $item->email }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('nopkr') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis</label>
                        <div class="d-flex align-items-center gap-5">
                            <label class="ms-4">
                                <input type="radio" name="jenis" value="pihak" 
                                    class="form-check-input @error('jenis') is-invalid @enderror"
                                    {{ old('jenis') == 'pihak' ? 'checked' : '' }}>
                                Pihak
                            </label>
                            <label>
                                <input type="radio" name="jenis" value="non-pihak" 
                                    class="form-check-input @error('jenis') is-invalid @enderror"
                                    {{ old('jenis') == 'non-pihak' ? 'checked' : '' }}>
                                Non-Pihak
                            </label>
                        </div>
                        @error('jenis') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_pihak">Nama Pihak</label>
                        <input type="text" id="nama_pihak" class="form-control @error('nama_pihak') is-invalid @enderror" name="nama_pihak" value="{{ old('nama_pihak') }}">
                        @error('nama_pihak') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="ktp">Upload KTP ( berformat .pdf )</label>
                        <input type="file" id="ktp" class="form-control @error('ktp') is-invalid @enderror" name="ktp" accept=".pdf" required>
                        @error('ktp') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-success btn-rounded">
                        <i class="mdi mdi-check"></i> Save
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
