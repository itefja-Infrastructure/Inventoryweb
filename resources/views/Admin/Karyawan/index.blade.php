@extends('Master.Layouts.app', ['title' => $title])

@section('content')
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Karyawan</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item text-gray">Admin</li>
                <li class="breadcrumb-item active" aria-current="page">Karyawan</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- ROW -->
    <div class="row row-sm">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header justify-content-between">
                    <h3 class="card-title">Data</h3>
                    @if ($hakTambah > 0)
                        <div>
                            <a class="modal-effect btn btn-primary-light" data-bs-effect="effect-super-scaled"
                                data-bs-toggle="modal" href="#modaldemo8">Tambah Data
                                <i class="fe fe-plus"></i></a>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="table-1" width="100%"
                            class="table table-bordered text-nowrap border-bottom dataTable no-footer dtr-inline collapsed">
                            <thead>
                                <th class="border-bottom-0" width="1%">No</th>
                                <th class="border-bottom-0">NIK</th>
                                <th class="border-bottom-0">Karyawan</th>
                                <th class="border-bottom-0">Divisi</th>
                                <th class="border-bottom-0">No Telp</th>
                                <th class="border-bottom-0">Cabang</th>
                                <th class="border-bottom-0" width="1%">Action</th>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END ROW -->

    @include('Admin.Karyawan.tambah')
    @include('Admin.Karyawan.edit') 
    @include('Admin.Karyawan.hapus')

    <script>
        function update(data) {
            console.log(data);
            
            $("input[name='karyawanidU']").val(data.karyawan_id.replace(/_/g, ' '));
            $("input[name='kodekaryawanU']").val(data.karyawan_kode.replace(/_/g, ' '));
            $("input[name='karyawanU']").val(data.karyawan_nama.replace(/_/g, ' '));
            $("input[name='divisiU']").val(data.karyawan_divisi.replace(/_/g, ' '));
            $("input[name='notelpU']").val(data.karyawan_notelp);
            $("textarea[name='alamatU']").val(data.karyawan_alamat.replace(/_/g, ' '));
        }

        function hapus(data) {
            $("input[name='idkaryawan']").val(data.karyawan_id);
            $("#vkaryawan").html("karyawan " + "<b>" + data.karyawan_nama.replace(/_/g, ' ') + "</b>");
        }

        function validasi(judul, status) {
            swal({
                title: judul,
                type: status,
                confirmButtonText: "Iya."
            });
        }
    </script>
@endsection

@section('scripts')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table;
        $(document).ready(function() {
            //datatables
            table = $('#table-1').DataTable({

                "processing": true,
                "serverSide": true,
                "info": true,
                "order": [],
                "stateSave": true,
                "lengthMenu": [
                    [5, 10, 25, 50, 100],
                    [5, 10, 25, 50, 100]
                ],
                "pageLength": 10,

                lengthChange: true,

                "ajax": {
                    "url": "{{ route('karyawan.getkaryawan') }}",
                },

                "columns": 
                    [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        searchable: false
                    },
                     {
                        data: 'karyawan_kode',
                        name: 'karyawan_kode',
                    },
                    {
                        data: 'karyawan_nama',
                        name: 'karyawan_nama',
                    },
                    {
                        data: 'karyawan_divisi',
                        name: 'karyawan_divisi',
                    },
                    {
                        data: 'notelp',
                        name: 'karyawan_notelp',
                    },
                    {
                        data: 'alamat',
                        name: 'karyawan_alamat',
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });
    </script>
@endsection