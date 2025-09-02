<!-- MODAL EDIT -->
<div class="modal fade" data-bs-backdrop="static" id="UmodalKaryawan">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Ubah Data Karyawan</h6>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                {{-- <div class="form-group">
                    <label for="karyawan_id" class="form-label">Karyawan Id<span class="text-danger">*</span></label> --}}
                    <input type="text" name="karyawanidU" id="karyawanidU" class="form-control" placeholder="" hidden>
                {{-- </div> --}}
                <div class="form-group">
                    <label for="kodekaryawanU" class="form-label">Nomor Induk Karyawan <span class="text-danger">*</span></label>
                    <input type="text" name="kodekaryawanU" id="kodekaryawanU" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="karyawanU" class="form-label">Nama Karyawan <span class="text-danger">*</span></label>
                    <input type="text" name="karyawanU" class="form-control" placeholder="">
                </div>
                  <div class="form-group">
                    <label for="divisikaryawanU" class="form-label">Divisi Karyawan <span class="text-danger"></span></label>
                    <input type="text" name="divisiU" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="notelpU" class="form-label">No Telepon</label>
                    <input type="number" name="notelpU" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="alamatU" class="form-label">Cabang</label>
                    <textarea name="alamatU" class="form-control" rows="1"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success d-none" id="btnLoaderU" type="button" disabled="">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Loading...
                </button>
                <a href="javascript:void(0)" onclick="checkFormKaryawanU()" id="btnSimpanU" class="btn btn-success">Simpan Perubahan <i class="fe fe-check"></i></a>
                <a href="javascript:void(0)" class="btn btn-light" onclick="resetKaryawanU()" data-bs-dismiss="modal">Batal <i class="fe fe-x"></i></a>
            </div>
        </div>
    </div>
</div>

@section('formEditJS')
<script>
    
    function checkFormKaryawanU() {
        const karyawan = $("input[name='karyawanU']").val();
        setLoadingKaryawanU(true);
        resetValidKaryawanU();

        if (karyawan == "") {
            validasi('Nama Karyawan wajib di isi!', 'warning');
            $("input[name='karyawanU']").addClass('is-invalid');
            setLoadingKaryawanU(false);
            return false;
        } else {
            submitFormKaryawanU();
        }
    }

    function submitFormKaryawanU() {
        const id = $("input[name='karyawanidU']").val();
        const kode = $("input[name='kodekaryawanU']").val();
        const karyawan = $("input[name='karyawanU']").val();
        const divisi = $("input[name='divisiU']").val();
        const notelp = $("input[name='notelpU']").val();
        const alamat = $("textarea[name='alamatU']").val();
        
        $.ajax({
            type: 'POST',
            url: "{{url('admin/karyawan/proses_ubah')}}/" + id,
            enctype: 'multipart/form-data',
            data: {
                id: id,
                kode: kode,
                karyawan: karyawan,
                divisi: divisi,
                notelp: notelp,
                alamat: alamat
            },
            success: function(data) {
                swal({
                    title: "Berhasil diubah!",
                    type: "success"
                });
                $('#UmodalKaryawan').modal('toggle');
                table.ajax.reload(null, false);
                resetKaryawanU();
            }
        });
    }

    function resetValidKaryawanU() {
        $("input[name='idkaryawanU']").removeClass('is-invalid');
        $("input[name='karyawanU']").removeClass('is-invalid');
        $("input[name='notelpU']").removeClass('is-invalid');
        $("textarea[name='alamatU']").removeClass('is-invalid');
    };

    function resetKaryawanU() {
        resetValidKaryawanU();
        $("input[name='idkaryawanU']").val('');
        $("input[name='karyawanU']").val('');
        $("input[name='notelpU']").val('');
        $("textarea[name='alamatU']").val('');
        setLoadingKaryawanU(false);
    }

    function setLoadingKaryawanU(bool) {
        if (bool == true) {
            $('#btnLoaderU').removeClass('d-none');
            $('#btnSimpanU').addClass('d-none');
        } else {
            $('#btnSimpanU').removeClass('d-none');
            $('#btnLoaderU').addClass('d-none');
        }
    }
</script>
@endsection