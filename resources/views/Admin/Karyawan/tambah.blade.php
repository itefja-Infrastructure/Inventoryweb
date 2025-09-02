<!-- MODAL TAMBAH -->
<div class="modal fade" data-bs-backdrop="static" id="modaldemo8">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Tambah Karyawan</h6><button aria-label="Close" class="btn-close"
                    data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="kode" class="form-label">Nomor Induk Karyawan <span class="text-danger">*</span></label>
                    <input type="number" name="kode" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="karyawan" class="form-label">Nama Karyawan <span class="text-danger">*</span></label>
                    <input type="text" name="karyawan" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="divisi" class="form-label">Divisi Karyawan <span class="text-danger"></span></label>
                    <input type="text" name="divisi" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="notelp" class="form-label">No Telepon</label>
                    <input type="number" name="notelp" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="alamat" class="form-label">Cabang</label>
                    <textarea name="alamat" class="form-control" rows="1"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary d-none" id="btnLoader" type="button" disabled="">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Loading...
                </button>
                <a href="javascript:void(0)" onclick="checkFormKaryawan()" id="btnSimpan" class="btn btn-primary">Simpan <i
                        class="fe fe-check"></i></a>
                <a href="javascript:void(0)" class="btn btn-light" onclick="resetKaryawan()" data-bs-dismiss="modal">Batal <i
                        class="fe fe-x"></i></a>
            </div>
        </div>
    </div>
</div>

@section('formTambahJS')
    <script>
        function checkFormKaryawan() {
            const kode = $("input[name='kode']").val();
            const karyawan = $("input[name='karyawan']").val();
            const divisi = $("input[name='divisi']").val();
            const notelp = $("input[name='notelp']").val();
            const alamat = $("input[name='alamat']").val();
            
            setLoadingKaryawan(true);
            resetValidKaryawan();

            if (karyawan == "") {
                validasi('Nama Karyawan wajib di isi!', 'warning');
                $("input[name='karyawan']").addClass('is-invalid');
                setLoadingKaryawan(false);
                return false;
            } else if (kode == "") {
                validasi('NIK wajib di isi!', 'warning');
                $("input[name='kode']").addClass('is-invalid');
                setLoadingKaryawan(false);
                return false;
            } else {
                submitFormKaryawan();
            }
        }

        function submitFormKaryawan() {
            const kode = $("input[name='kode']").val();
            const karyawan = $("input[name='karyawan']").val();
            const divisi = $("input[name='divisi']").val();
            const notelp = $("input[name='notelp']").val();
            const alamat = $("textarea[name='alamat']").val();

            $.ajax({
                type: 'POST',
                url: "{{ route('karyawan.store') }}",
                enctype: 'multipart/form-data',
                data: {
                    kode: kode,
                    karyawan: karyawan,
                    divisi: divisi,
                    notelp: notelp,
                    alamat: alamat
                },
                success: function(data) {
                    $('#modaldemo8').modal('toggle');
                    swal({
                        title: "Berhasil ditambah!",
                        type: "success"
                    });
                    table.ajax.reload(null, false);
                    resetKaryawan();
                }
            });
        }

        function resetValidKaryawan() {
            $("input[name='karyawan']").removeClass('is-invalid');
        };

        function resetKaryawan() {
            resetValidKaryawan();
            $("input[name='kode']").val('');
            $("input[name='karyawan']").val('');
            $("input[name='divisi']").val('');
            $("input[name='notelp']").val('');
            $("textarea[name='alamat']").val('');
            setLoadingKaryawan(false);
        }

        function setLoadingKaryawan(bool) {
            if (bool == true) {
                $('#btnLoader').removeClass('d-none');
                $('#btnSimpan').addClass('d-none');
            } else {
                $('#btnSimpan').removeClass('d-none');
                $('#btnLoader').addClass('d-none');
            }
        }
    </script>
@endsection