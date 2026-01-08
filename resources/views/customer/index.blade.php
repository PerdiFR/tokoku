@extends('landing')

@section('title', 'Profile')

@section('content')

@if($success = Session::get('success'))
<script>
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });
    Toast.fire({ icon: "success", title: "{{ $success }}" });
</script>
@endif

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="text-primary mb-0">Edit Profile</h4>
                </div>

                <div class="card-body">
                    <form method="post" action="{{url('update_profile')}}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group mb-3">
                            <label for="name">Nama Lengkap</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                </div>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" id="name" autocomplete="off" placeholder="Nama Lengkap"
                                    value="{{ old('name', Auth::user()->name) }}">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="bi bi-envelope-at-fill"></i></span>
                                </div>
                                <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" readonly>
                            </div>
                            <small class="text-muted">Email tidak dapat diubah.</small>
                        </div>

                        @php
                            // Ambil no_telp dari tabel users langsung (sesuai update auth controller sebelumnya)
                            $no_telp = Auth::user()->no_telp;
                        @endphp

                        <div class="form-group mb-3">
                            <label for="no_telp">Nomor Telepon</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                </div>
                                <input type="number" class="form-control @error('no_telp') is-invalid @enderror"
                                    name="no_telp" id="no_telp" placeholder="Contoh: 08123456789"
                                    value="{{ old('no_telp', $no_telp) }}">
                            </div>
                            @error('no_telp')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            @if(empty($no_telp))
                                <small class="text-warning"><i class="bi bi-exclamation-circle"></i> Mohon lengkapi nomor telepon Anda.</small>
                            @endif
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
