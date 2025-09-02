<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\AksesModel;
use App\Models\Admin\KaryawanModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Facades\DataTables;

class KaryawanController extends Controller
{
    public function index()
    {
        $data["title"] = "Karyawan";
        $data["hakTambah"] = AksesModel::leftJoin('tbl_menu', 'tbl_menu.menu_id', '=', 'tbl_akses.menu_id')
            ->where([
                'tbl_akses.role_id' => Session::get('user')->role_id,
                'tbl_menu.menu_judul' => 'Karyawan',
                'tbl_akses.akses_type' => 'create'
            ])->count();
        return view('Admin.Karyawan.index', $data);
    }

    public function show(Request $request)
    {
        if ($request->ajax()) {
            $data = KaryawanModel::orderBy('karyawan_id', 'DESC')->get();
            return DataTables::of($data)
                
                ->addIndexColumn() // ini yg bikin DT_RowIndex muncul
                ->addColumn('kode', function ($row) {
                    return $row->karyawan_kode == '' ? '-' : $row->karyawan_kode;
                })
                ->addColumn('divisi', function ($row) {
                    return $row->karyawan_divisi == '' ? '-' : $row->karyawan_divisi;
                })
                ->addColumn('notelp', function ($row) {
                    return $row->karyawan_notelp == '' ? '-' : $row->karyawan_notelp;
                })
                ->addColumn('alamat', function ($row) {
                    return $row->karyawan_alamat == '' ? '-' : $row->karyawan_alamat;
                })
                ->addColumn('action', function ($row) {
                    $array = [
                        "karyawan_id" => trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $row->karyawan_id)),
                        "karyawan_kode" => trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $row->karyawan_kode)),
                        "karyawan_nama" => trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $row->karyawan_nama)),
                        "karyawan_divisi" => trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $row->karyawan_divisi)),
                        "karyawan_alamat" => trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $row->karyawan_alamat)),
                        "karyawan_notelp" => $row->karyawan_notelp
                    ];
                    $button = '';
                    $hakEdit = AksesModel::leftJoin('tbl_menu', 'tbl_menu.menu_id', '=', 'tbl_akses.menu_id')
                        ->where([
                            'tbl_akses.role_id' => Session::get('user')->role_id,
                            'tbl_menu.menu_judul' => 'Karyawan',
                            'tbl_akses.akses_type' => 'update'
                        ])->count();
                    $hakDelete = AksesModel::leftJoin('tbl_menu', 'tbl_menu.menu_id', '=', 'tbl_akses.menu_id')
                        ->where([
                            'tbl_akses.role_id' => Session::get('user')->role_id,
                            'tbl_menu.menu_judul' => 'Karyawan',
                            'tbl_akses.akses_type' => 'delete'
                        ])->count();
                    if ($hakEdit > 0 && $hakDelete > 0) {
                        $button .= '
                        <div class="g-2">
                        <a class="btn modal-effect text-primary btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#UmodalKaryawan" data-bs-toggle="tooltip" data-bs-original-title="Edit" onclick=update(' . json_encode($array) . ')><span class="fe fe-edit text-success fs-14"></span></a>
                        <a class="btn modal-effect text-danger btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#HmodalKaryawan" onclick=hapus(' . json_encode($array) . ')><span class="fe fe-trash-2 fs-14"></span></a>
                        </div>
                        ';
                    } else if ($hakEdit > 0 && $hakDelete == 0) {
                        $button .= '
                        <div class="g-2">
                            <a class="btn modal-effect text-primary btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#UmodalKaryawan" data-bs-toggle="tooltip" data-bs-original-title="Edit" onclick=update(' . json_encode($array) . ')><span class="fe fe-edit text-success fs-14"></span></a>
                        </div>
                        ';
                    } else if ($hakEdit == 0 && $hakDelete > 0) {
                        $button .= '
                        <div class="g-2">
                        <a class="btn modal-effect text-danger btn-sm" data-bs-effect="effect-super-scaled" data-bs-toggle="modal" href="#HmodalKaryawan" onclick=hapus(' . json_encode($array) . ')><span class="fe fe-trash-2 fs-14"></span></a>
                        </div>
                        ';
                    } else {
                        $button .= '-';
                    }
                    return $button;
                })
                ->rawColumns(['action', 'notelp', 'alamat'])->make(true);
        }
    }

    public function proses_tambah(Request $request)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->karyawan)));

        //insert data
        KaryawanModel::create([
            'karyawan_kode' => $request->kode,
            'karyawan_nama' => $request->karyawan,
            'karyawan_divisi' => $request->divisi,
            'karyawan_slug' => $slug,
            'karyawan_notelp'=> $request->notelp,
            'karyawan_alamat'=> $request->alamat,
        ]);

        return response()->json(['success' => 'Berhasil']);
    }

    public function proses_ubah(Request $request, KaryawanModel $karyawan)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->karyawan)));
        // dd($request->all(), $karyawan);
        //update data
        $karyawan->update([
            'karyawan_kode' => $request->kode,
            'karyawan_nama' => $request->karyawan,
            'karyawan_divisi' => $request->divisi,
            'karyawan_slug' => $slug,
            'karyawan_notelp'   => $request->notelp,
            'karyawan_alamat'   => $request->alamat,
        ]);

        return response()->json(['success' => 'Berhasil']);
    }

    public function proses_hapus(Request $request, KaryawanModel $karyawan)
    {
        //delete soft
        $karyawan->delete();

        return response()->json(['success' => 'Berhasil']);
    }
    
}