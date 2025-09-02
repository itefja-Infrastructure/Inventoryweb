<!-- MODAL HAPUS -->
<div class="modal fade" data-bs-backdrop="static" id="HmodalKaryawan">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-body text-center p-4 pb-5">
                <button type="reset" aria-label="Close" class="btn-close position-absolute" data-bs-dismiss="modal"><span aria-hidden="true">×</span></button>
                <br>
                <i class="icon icon-exclamation fs-70 text-warning lh-1 my-5 d-inline-block"></i>
                <h3 class="mb-5">Yakin hapus <span id="vkaryawan"></span> ?</h3>
                <input type="hidden" name="idkaryawan" id="idkaryawan">
                <button class="btn btn-danger-light pd-x-25 d-none" id="btnLoaderH" type="button" disabled="">
                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    Loading...
                </button>
                <button onclick="submitFormHKaryawan()" class="btn btn-danger-light pd-x-25" id="btnSubmit">Iya</button>
                <button type="reset" data-bs-dismiss="modal" class="btn btn-default pd-x-25">Batal</button>
            </div>
        </div>
    </div>
</div>

@section('formHapusJS')
<script>
    function submitFormHKaryawan() {
        setLoadingHKaryawan(true);
        const id = $("input[name='idkaryawan']").val();
        console.log(id);
        
        $.ajax({
            type: 'POST',
            url: "{{url('admin/karyawan/proses_hapus')}}/" + id,
            enctype: 'multipart/form-data',
            success: function(data) {
                swal({
                    title: "Berhasil dihapus!",
                    type: "success"
                });
                $('#HmodalKaryawan').modal('toggle');
                table.ajax.reload(null, false);
                resetHKaryawan();
            }
        });
    }

    function resetHKaryawan() {
        $("input[name='idkaryawan']").val('');
        setLoadingHKaryawan(false);
    }

    function setLoadingHKaryawan(bool) {
        if (bool == true) {
            $('#btnLoaderH').removeClass('d-none');
            $('#btnSubmit').addClass('d-none');
        } else {
            $('#btnSubmit').removeClass('d-none');
            $('#btnLoaderH').addClass('d-none');
        }
    }
</script>
@endsection