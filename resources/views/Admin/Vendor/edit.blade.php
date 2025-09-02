<!-- MODAL EDIT -->
<div class="modal fade" data-bs-backdrop="static" id="UmodalVendor">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Ubah Vendor</h6>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="idvendorU">
                <div class="form-group">
                    <label for="vendorU" class="form-label">Nama Vendor <span class="text-danger">*</span></label>
                    <input type="text" name="vendorU" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="notelpU" class="form-label">No Telepon</label>
                    <input type="text" name="notelpU" class="form-control" placeholder="">
                </div>
                <div class="form-group">
                    <label for="alamatU" class="form-label">Alamat</label>
                    <textarea name="alamatU" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success d-none" id="btnLoaderU" type="button" disabled="">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Loading...
                </button>
                <a href="javascript:void(0)" onclick="checkFormVendorU()" id="btnSimpanU" class="btn btn-success">Simpan Perubahan <i class="fe fe-check"></i></a>
                <a href="javascript:void(0)" class="btn btn-light" onclick="resetVendorU()" data-bs-dismiss="modal">Batal <i class="fe fe-x"></i></a>
            </div>
        </div>
    </div>
</div>

@section('formEditJS')
<script>
    function checkFormVendorU() {
        const vendor = $("input[name='vendorU']").val();
        setLoadingVendorU(true);
        resetValidVendorU();

        if (vendor == "") {
            validasi('Nama Vendor wajib di isi!', 'warning');
            $("input[name='vendorU']").addClass('is-invalid');
            setLoadingVendorU(false);
            return false;
        } else {
            submitFormVendorU();
        }
    }

    function submitFormVendorU() {
        const id = $("input[name='idvendorU']").val();
        const vendor = $("input[name='vendorU']").val();
        const notelp = $("input[name='notelpU']").val();
        const alamat = $("textarea[name='alamatU']").val();

        $.ajax({
            type: 'POST',
            url: "{{url('admin/vendor/proses_ubah')}}/" + id,
            enctype: 'multipart/form-data',
            data: {
                vendor: vendor,
                notelp: notelp,
                alamat: alamat
            },
            success: function(data) {
                swal({
                    title: "Berhasil diubah!",
                    type: "success"
                });
                $('#UmodalVendor').modal('toggle');
                table.ajax.reload(null, false);
                resetVendorU();
            }
        });
    }

    function resetValidVendorU() {
        $("input[name='vendorU']").removeClass('is-invalid');
        $("input[name='notelpU']").removeClass('is-invalid');
        $("textarea[name='alamatU']").removeClass('is-invalid');
    };

    function resetVendorU() {
        resetValidVendorU();
        $("input[name='idvendorU']").val('');
        $("input[name='vendorU']").val('');
        $("input[name='notelpU']").val('');
        $("textarea[name='alamatU']").val('');
        setLoadingVendorU(false);
    }

    function setLoadingVendorU(bool) {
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