@extends('.layout')

@section('title', 'Produk Terbaru')

@section('content')

    <div class="section-header mb-4">
        <h1>Produk Terbaru</h1>
    </div>

    @if(isset($data_produk) && $data_produk->count() > 0)

    <div class="row">
        @foreach($data_produk as $item)
        <div class="col-12 col-sm-6 col-md-6 col-lg-3">
            <div class="card card-primary shadow-sm" style="border-radius: 15px; overflow: hidden; margin-bottom: 30px;">

                <div style="height: 200px; overflow: hidden; background: #f9f9f9; display:flex; align-items:center; justify-content:center;">
                     <img src="{{ asset('assets/img/produk/' . $item->file) }}"
                          alt="{{ $item->nama }}"
                          style="width: 100%; height: 100%; object-fit: cover;"
                          onerror="this.onerror=null;this.src='https://via.placeholder.com/300?text=No+Image';">
                </div>

                <div class="card-body">
                    <h6 class="font-weight-bold text-dark" style="font-size: 1.1rem; min-height: 40px;">
                        {{ Str::limit($item->nama, 30) }}
                    </h6>

                    <p class="text-muted small mb-2">
                        {{ Str::limit($item->deskripsi, 50) }}
                    </p>

                    <div class="mb-3">
                        <span class="text-primary font-weight-bold" style="font-size: 18px;">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </span>

                        <div class="mt-1">
                            <span class="badge {{ $item->status == 'tersedia' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ url('beli/' . $item->id) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-shopping-cart mr-1"></i> Beli Sekarang
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $data_produk->links() }}
    </div>

    @else
    <div class="col-12">
        <div class="alert alert-warning text-center">
            <h4><i class="fas fa-exclamation-triangle"></i> Produk belum tersedia.</h4>
        </div>
    </div>
    @endif

@endsection
