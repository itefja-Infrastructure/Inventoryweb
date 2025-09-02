<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\AksesModel;
use App\Models\Admin\BarangmasukModel;
use App\Models\Admin\BarangModel;
use App\Models\Admin\KaryawanModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class BarangmasukController extends Controller
{
    public function index()
    {
        $data["title"] = "Barang Masuk";
        $data["hakTambah"] = AksesModel::leftJoin('tbl_submenu', 'tbl_submenu.submenu_id', '=', 'tbl_akses.submenu_id')->where(array('tbl_akses.role_id' => Session::get('user')->role_id, 'tbl_submenu.submenu_judul' => 'Barang Masuk', 'tbl_akses.akses_type' => 'create'))->count();
        $data["karyawan"] = KaryawanModel::all(); // tambahkan ini
        return view('Admin.BarangMasuk.index', $data);
    }
    public function generateKodeBM()
{
    $prefix = "BM-";

    // Ambil kode terakhir dari database
    $last = BarangmasukModel::orderBy('bm_id', 'desc')->first();

    if (!$last) {
        $newNumber = "0001"; // kalau belum ada data
    } else {
        // ambil 4 digit terakhir dari bm_kode
        $lastNumber = (int) substr($last->bm_kode, -4);
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    return response()->json($prefix . $newNumber);
}
 public function show(Request $request)
{
    if ($request->ajax()) {
        $data = BarangmasukModel::leftJoin('tbl_barang', 'tbl_barang.barang_kode', '=', 'tbl_barangmasuk.barang_kode')
            ->leftJoin('tbl_karyawan', 'tbl_karyawan.karyawan_id', '=', 'tbl_barangmasuk.karyawan_id')
            // Hapus join ke tbl_customer jika tidak ada kolom customer_id
            // ->leftJoin('tbl_customer', 'tbl_customer.customer_id', '=', 'tbl_barangmasuk.customer_id')
            ->orderBy('bm_id', 'DESC')
            ->get([
                'tbl_barangmasuk.*',
                'tbl_barang.barang_nama',
                'tbl_karyawan.karyawan_nama',
            ]);

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('tgl', function ($row) {
                $tgl = $row->bm_tanggal == '' ? '-' : Carbon::parse($row->bm_tanggal)->translatedFormat('d F Y');
                return $tgl;
            })
            ->addColumn('karyawan', function ($row) {
                $karyawan = $row->karyawan_id == '' ? '-' : $row->karyawan_nama;
                return $karyawan;
            })
            ->addColumn('barang', function ($row) {
                $barang = empty($row->barang_nama) ? '-' : $row->barang_nama;
                return $barang;
            })
            ->addColumn('action', function ($row) {
                // dd($row);
                $array = array(
                    "bm_id" => $row->bm_id,
                    "bm_kode" => $row->bm_kode,
                    "barang_kode" => $row->barang_kode,
                    "barang_nama" => $row->barang_nama,
                    "karyawan_id" => $row->karyawan_id,
                    "bm_tanggal" => $row->bm_tanggal,
                    "bm_jumlah" => $row->bm_jumlah
                );
                $button = '';
                $hakEdit = AksesModel::leftJoin('tbl_submenu', 'tbl_submenu.submenu_id', '=', 'tbl_akses.submenu_id')->where(array('tbl_akses.role_id' => Session::get('user')->role_id, 'tbl_submenu.submenu_judul' => 'Barang Masuk', 'tbl_akses.akses_type' => 'update'))->count();
                $hakDelete = AksesModel::leftJoin('tbl_submenu', 'tbl_submenu.submenu_id', '=', 'tbl_akses.submenu_id')->where(array('tbl_akses.role_id' => Session::get('user')->role_id, 'tbl_submenu.submenu_judul' => 'Barang Masuk', 'tbl_akses.akses_type' => 'delete'))->count();
                if ($hakEdit > 0 && $hakDelete > 0) {
                   $button .= '
                        <div class="g-2">
                            <a class="btn modal-effect text-primary btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#Umodaldemo8" data-bs-toggle="tooltip" data-bs-original-title="Edit" onclick="update(' . json_encode($array) . ')"><span class="fe fe-edit text-success fs-14"></span></a>
                            <a class="btn modal-effect text-danger btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#Hmodaldemo8" onclick="hapus(' . json_encode($array) . ')"><span class="fe fe-trash-2 fs-14"></span></a>
                        </div>
                        ';
                    } else if ($hakEdit > 0 && $hakDelete == 0) {
                        $button .= '
                        <div class="g-2">
                            <a class="btn modal-effect text-primary btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#Umodaldemo8" data-bs-toggle="tooltip" data-bs-original-title="Edit" onclick=update(' . json_encode($array) . ')><span class="fe fe-edit text-success fs-14"></span></a>
                        </div>
                        ';
                    } else if ($hakEdit == 0 && $hakDelete > 0) {
                        $button .= '
                        <div class="g-2">
                        <a class="btn modal-effect text-danger btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#Hmodaldemo8" onclick=hapus(' . json_encode($array) . ')><span class="fe fe-trash-2 fs-14"></span></a>
                        </div>
                        ';
                    } else {
                        $button .= '-';
                    }
                    return $button;
                })
                ->rawColumns(['action', 'tgl', 'karyawan', 'barang'])->make(true);
        }
    }

    public function proses_tambah(Request $request)
    {
        //insert data
        BarangmasukModel::create([
            'bm_tanggal' => $request->bm_tgl,
            'bm_kode' => $request->bm_kode,
            'barang_kode' => $request->barang_kode,
            'barang_nama' => $request->barang_nama,
            'karyawan_id'  => $request->karyawan_id, // tambahkan ini
            'bm_jumlah'   => $request->bm_jumlah,
        ]);
        
        return response()->json(['success' => 'Berhasil']);
    }


    public function proses_ubah(Request $request, BarangmasukModel $barangmasuk)
    {
        //update data
        $barangmasuk->update([
            'bm_tanggal' => $request->bm_tgl,
            'bm_kode' => $request->bm_kode,
            'barang_kode' => $request->barang_kode,
            'barang_nama' => $request->barang_nama,
            'karyawan_id'  => $request->karyawan_id, // tambahkan ini
            'bm_jumlah'   => $request->bm_jumlah,
        ]);

        return response()->json(['success' => 'Berhasil']);
    }

    public function proses_hapus(Request $request, BarangmasukModel $barangmasuk)
    {
        //delete
        $barangmasuk->delete();

        return response()->json(['success' => 'Berhasil']);
    }

}
