@extends('auth.layout')

@section('title', 'Pendaftaran - Zenith Store')

@section('content')

<div class="card card-primary">
    <div class="card-body">
        <h4 class="text-center text-primary">Pendaftaran</h4>
        <form method="POST" action="{{url('proses_pendaftaran')}}">
            @csrf

            {{-- 1. Input Nama --}}
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" class="form-control @error('nama') is-invalid @enderror" name="nama"
                    tabindex="1" autocomplete="off" value="{{old('nama')}}" autofocus>

                @if ($errors->has('nama'))
                <p class="mt-3" style="font-size: 15px; color:red;"><i class="bi bi-exclamation-octagon-fill"></i>
                    {{ucfirst($errors->first('nama'))}}
                </p>
                @endif
            </div>

            {{-- 2. Input Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                    tabindex="2" autocomplete="off" value="{{old('email')}}">

                @if ($errors->has('email'))
                <p class="mt-3" style="font-size: 15px; color:red;"><i class="bi bi-exclamation-octagon-fill"></i>
                    {{ucfirst($errors->first('email'))}}
                </p>
                @endif
            </div>

            {{-- 3. Input No. Telp --}}
            <div class="form-group">
                <label for="no_telp">No. Telepon</label>
                <input id="no_telp" type="number" class="form-control @error('no_telp') is-invalid @enderror" name="no_telp"
                    tabindex="3" autocomplete="off" value="{{old('no_telp')}}">

                @if ($errors->has('no_telp'))
                <p class="mt-3" style="font-size: 15px; color:red;"><i class="bi bi-exclamation-octagon-fill"></i>
                    {{ucfirst($errors->first('no_telp'))}}
                </p>
                @endif
            </div>

            {{-- 4. Input Password --}}
            <div class="form-group">
                <div class="d-block">
                    <label for="password" class="control-label">Password</label>
                </div>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" tabindex="4" autocomplete="off">

                @if ($errors->has('password'))
                <p class="mt-3" style="font-size: 15px; color:red;"><i class="bi bi-exclamation-octagon-fill"></i>
                    {{ucfirst($errors->first('password'))}}
                </p>
                @endif
            </div>

            {{-- 5. Input Konfirmasi Password --}}
            <div class="form-group">
                <div class="d-block">
                    <label for="password_confirmation" class="control-label">Konfirmasi Password</label>
                </div>
                <input id="password_confirmation" type="password" class="form-control"
                    name="password_confirmation" tabindex="5" autocomplete="off">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="6">
                    Daftar
                </button>
            </div>

            <hr />

            <div class="text-center mb-3">Atau</div>

            <div class="form-group">
                <a href="{{url('redirect')}}" class="btn btn-light btn-lg btn-block" tabindex="7">
                    <i class="bi bi-google"></i> Daftar Dengan Google
                </a>
            </div>
        </form>
    </div>
</div>

<div class="text-muted text-center mb-3">
    Sudah punya akun? <a href="{{url('/login')}}">Login disini</a>
</div>
@endsection
