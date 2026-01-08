<?php

namespace App\Http\Controllers;

use App\Models\CustomerModel;
use Illuminate\Http\Request;
use App\Models\ProdukModel;
use App\Models\User;
use App\Models\BeliProdukModel;
use App\Models\ScreenshotsProdukModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $messages = [
        'nama.required'      => 'Nama tidak boleh kosong.',
        'deskripsi.required' => 'Deskripsi tidak boleh kosong.',
        'status.required'    => 'Status tidak boleh kosong.',
        'harga.required'     => 'Harga tidak boleh kosong.',
        'harga.numeric'      => 'Inputan harga harus berupa angka.',

        // Validasi Gambar (img)
        'img.image'          => 'File harus berupa gambar.',
        'img.mimes'          => 'Format gambar harus jpeg, png, jpg, gif, atau svg.',
        'img.max'            => 'Ukuran gambar maksimal 2MB.',

        // Validasi File Zip
        'file.extensions'    => 'File zip yang Anda upload tidak valid.',
        'file.mimetypes'     => 'File zip yang Anda upload tidak valid.'
    ];

    protected function setSessionFlash($detectMessage, $message)
    {
        Session::flash($detectMessage, $message);
    }

    public function index(Request $request)
    {
        $user_id = session('id');
        $role = User::find($user_id);

        // Ambil kata kunci pencarian dari form (name="search")
        $keyword = $request->input('search');

        if ($role->role_id == 1) {
            // --- LOGIKA UNTUK ADMIN ---
            $query = ProdukModel::query();

            // Filter Pencarian Admin
            if ($keyword) {
                $query->where('nama', 'LIKE', '%' . $keyword . '%');
            }

            $semuaProduk = $query->orderBy('created_at', 'desc')->get();

        } else if ($role->role_id == 2) {
            // --- LOGIKA UNTUK CUSTOMER ---
            $query = ProdukModel::select(
                'tbl_produk.id AS id_produk',
                'tbl_produk.nama AS nama_produk',
                'tbl_produk.deskripsi AS deskripsi_produk',
                'tbl_produk.harga AS harga_produk',
                'tbl_produk.status AS status_produk',
                'tbl_produk.created_at AS tanggal_buat',
                'tbl_produk.updated_at AS tanggal_ubah',
                'tbl_produk.img AS gambar_produk', // Tambahan: ambil gambar untuk ditampilkan
                'tbl_beli_produk.status AS status_beli',
                'tbl_beli_produk.order_id AS order_id'
            )
            ->leftJoin('tbl_beli_produk', function ($join) use ($user_id) {
                $join->on('tbl_produk.id', '=', 'tbl_beli_produk.produk_id')
                    ->where('tbl_beli_produk.user_id', '=', $user_id);
            })
            ->leftJoin('users', 'users.id', '=', 'tbl_beli_produk.user_id');

            // Filter Pencarian Customer
            if ($keyword) {
                $query->where('tbl_produk.nama', 'LIKE', '%' . $keyword . '%');
            }

            $produkCustomer = $query->orderBy('tbl_produk.created_at', 'desc')->get();
        }

        return view('produk.index', ($role->role_id == 1 ? compact('semuaProduk') : compact('produkCustomer')));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        // VALIDASI
        $rules = [
            'nama'      => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required|numeric',
            'status'    => 'required',
            'file'      => 'nullable|mimetypes:application/zip|extensions:zip',
            // Gunakan 'img' sesuai input name dan kolom DB
            'img'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ];

        $validator = Validator::make($request->all(), $rules, $this->messages);

        if ($validator->fails()) {
            return redirect('/menu_produk/create')
                ->withErrors($validator)
                ->withInput();
        } else {

            $fileName = null;
            $imgName  = null;

            // 1. PROSES UPLOAD GAMBAR (IMG)
            if ($request->hasFile('img')) {
                $image = $request->file('img');
                // Beri nama unik: time() + nama asli
                $imgName = time() . '_' . $image->getClientOriginalName();
                // Simpan ke folder public/assets/img/produk
                $image->move(public_path('assets/img/produk'), $imgName);
            }

            // 2. PROSES UPLOAD ZIP (FILE)
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = $file->getClientOriginalName();
                $destinationPath = public_path('assets');

                // Cek apakah file dengan nama sama sudah ada (opsional)
                if (file_exists($destinationPath . '/' . $fileName)) {
                    // Opsional: rename file jika ada duplikat agar tidak error
                    $fileName = time() . '_' . $fileName;
                }

                $file->move($destinationPath, $fileName);
            }

            // 3. SIMPAN KE DATABASE
            ProdukModel::create([
                'nama'      => $request->input('nama'),
                'deskripsi' => $request->input('deskripsi'),
                'harga'     => $request->input('harga'),
                'status'    => $request->input('status'),
                'file'      => $fileName,
                'img'       => $imgName // Simpan nama file ke kolom 'img'
            ]);

            $this->setSessionFlash('success', 'Data produk telah berhasil ditambahkan.');
            return redirect('/menu_produk');
        }
    }

    public function show(string $id)
    {
        $produkScreenshots = ScreenshotsProdukModel::where('produk_id', $id)->first();

        if ($produkScreenshots) {
            $directory = public_path('assets/' . $produkScreenshots->folder);
            $ImagesArray = [];

            if(is_dir($directory)){
                $dir_contents = scandir($directory);
                $file_display = ['jpg', 'jpeg', 'png'];

                foreach ($dir_contents as $file) {
                    $file_type = pathinfo($file, PATHINFO_EXTENSION);
                    if (in_array(strtolower($file_type), $file_display)) {
                        $ImagesArray[] = $file;
                    }
                }
            }

            $getFiles = $ImagesArray;
            $folderExtract = $produkScreenshots->folder;

            return view('produk.show', compact('getFiles', 'folderExtract'));
        } else {
            $msg = (Auth::user()->role_id == 1 ? 'Upload zip terlebih dahulu yang berisi file screenshots.'
                : 'Admin belum melakukan upload screenshots.');
            $this->setSessionFlash('error', $msg);
            return redirect('/menu_produk');
        }
    }

    public function edit(string $id)
    {
        $data = ProdukModel::find($id);
        return view('produk.edit', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $rules = [
            'nama'      => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required|numeric',
            'status'    => 'required',
            'file'      => 'nullable|mimetypes:application/zip|extensions:zip',
            'img'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ];

        $validator = Validator::make($request->all(), $rules, $this->messages);

        if ($validator->fails()) {
            return redirect('/menu_produk/' . $id . '/edit')
                ->withErrors($validator)
                ->withInput();
        } else {

            $updateProduct = ProdukModel::find($id);
            $updateProduct->nama      = $request->input('nama');
            $updateProduct->deskripsi = $request->input('deskripsi');
            $updateProduct->harga     = $request->input('harga');
            $updateProduct->status    = $request->input('status');

            // UPDATE GAMBAR (IMG)
            if ($request->hasFile('img')) {
                // Hapus gambar lama jika ada
                if ($updateProduct->img) {
                    $oldImgPath = public_path('assets/img/produk/' . $updateProduct->img);
                    if (file_exists($oldImgPath)) {
                        unlink($oldImgPath);
                    }
                }

                $image = $request->file('img');
                $imgName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/img/produk'), $imgName);

                $updateProduct->img = $imgName;
            }

            // UPDATE FILE ZIP
            if ($request->hasFile('file')) {
                // Hapus file lama jika ada
                if ($updateProduct->file) {
                    $oldFilePath = public_path('assets/' . $updateProduct->file);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName(); // Tambah time() biar unik
                $destinationPath = public_path('assets');
                $file->move($destinationPath, $fileName);

                $updateProduct->file = $fileName;
            }

            $updateProduct->save();

            $this->setSessionFlash('success', 'Data produk telah berhasil diupdate.');
            return redirect('/menu_produk');
        }
    }

    public function destroy(string $id)
    {
        $produk = ProdukModel::find($id);

        if ($produk) {
            // Hapus File ZIP
            if ($produk->file) {
                $pathfile = public_path('assets/' . $produk->file);
                if (file_exists($pathfile)) {
                    unlink($pathfile);
                }
            }

            // Hapus File Gambar (IMG)
            if ($produk->img) {
                $pathImg = public_path('assets/img/produk/' . $produk->img);
                if (file_exists($pathImg)) {
                    unlink($pathImg);
                }
            }

            $produk->delete();
            $this->setSessionFlash('success', 'Data produk berhasil dihapus.');
        } else {
            $this->setSessionFlash('error', 'Data produk tidak ditemukan.');
        }

        return redirect('/menu_produk');
    }

    public function beli(string $id, Request $request)
    {
        $idCustomer = $request->session()->get('id');
        $produk = ProdukModel::find($id);

        if (!$produk) {
            return redirect('/menu_produk');
        } else {
            // Cek apakah user sudah pernah beli dan sukses
            $detailStatusBeli = BeliProdukModel::where('produk_id', $id)
                ->where('status', 'success')
                ->where('user_id', $idCustomer)
                ->first();

            if ($detailStatusBeli) {
                // Jika sudah beli, redirect kembali
                return redirect('/menu_produk');
            } else {
                $user = CustomerModel::where('user_id', $idCustomer)->first();
                return view('produk.beli', compact('produk', 'user'));
            }
        }
    }

    public function proses_checkout(Request $request)
    {
        $qty = $request->input('qty');
        $harga = $request->input('harga');
        $idProduk = $request->input('id');
        $idCustomer = $request->session()->get('id');

        // Bersihkan format harga (hapus titik)
        $hapusKoma = str_replace('.', '', $harga);
        $nilaiHarga = intval($hapusKoma);

        $min = 100000;
        $max = 999999;
        $order_id = rand($min, $max);
        $produk = ProdukModel::find($idProduk);

        // Validasi Checkout
        if ($qty > 1 || $qty <= 0 || $nilaiHarga != $produk->harga) {
            $this->setSessionFlash('error', 'Proses beli produk tidak valid. Harap coba lagi.');
            return redirect()->back();
        } else {
            $beliProduk = BeliProdukModel::create([
                'qty'       => $qty,
                'status'    => 'pending',
                'order_id'  => $order_id,
                'produk_id' => $idProduk,
                'user_id'   => $idCustomer
            ]);

            $this->setSessionFlash('success', 'Silakan pilih metode pembayaran.');
            return redirect('/metode_pembayaran/' . $beliProduk->order_id);
        }
    }

    public function produk_terjual()
    {
        $produk = ProdukModel::withSum('produk_terjual', 'jumlah_terjual')
            ->get()
            ->filter(function ($item) {
                return $item->produk_terjual_sum_jumlah_terjual > 0;
            });

        return view('produk.produk_terjual', compact('produk'));
    }

    public function download_produk(string $id_produk)
    {
        $user_id = session('id');
        // Pastikan user benar-benar sudah membeli produk ini
        $detail_produk_beli = BeliProdukModel::where('produk_id', $id_produk)
            ->where('user_id', $user_id)
            ->where('status', 'success') // Tambahkan cek status success biar aman
            ->first();

        if ($detail_produk_beli && $detail_produk_beli->produk->file) {
            $pathfile = public_path('assets/' . $detail_produk_beli->produk->file);

            if (file_exists($pathfile)) {
                $headers = array(
                    'Content-Type: application/zip',
                );
                return response()->download($pathfile, $detail_produk_beli->produk->file, $headers);
            } else {
                abort(404, 'File fisik tidak ditemukan di server.');
            }
        } else {
            abort(404, 'Anda belum membeli produk ini atau file belum tersedia.');
        }
    }
}
