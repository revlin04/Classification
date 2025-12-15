<form action="{{ route('kriteria.update', ['kode_kriteria' => $kriteria->kode_kriteria]) }}" method="POST"
    id="frmEditKriteria">
    @csrf
    <div class="row">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-barcode" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 7v-1a2 2 0 0 1 2 -2h2"></path>
                        <path d="M4 17v1a2 2 0 0 0 2 2h2"></path>
                        <path d="M16 4h2a2 2 0 0 1 2 2v1"></path>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-1"></path>
                        <path d="M5 11h1v2h-1z"></path>
                        <path d="M10 11l0 2"></path>
                        <path d="M14 11h1v2h-1z"></path>
                        <path d="M19 11l0 2"></path>
                    </svg>
                </span>
                <input type="text" value="{{ $kriteria->kode_kriteria }}" id="kode_kriteria" name="kode_kriteria"
                    class="form-control" placeholder="Kode Kriteria" readonly>
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                    </svg>
                </span>
                <input type="text" id="nama_kriteria" name="nama_kriteria" value="{{ $kriteria->nama_kriteria }}"
                    class="form-control" placeholder="Nama Kriteria">
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <div class="form-label">Jenis</div>
                <select class="form-select" id="jenis" name="jenis">
                    <option value="Cost" {{ $kriteria->jenis == 'Cost' ? 'selected' : '' }}>Cost</option>
                    <option value="Benefit" {{ $kriteria->jenis == 'Benefit' ? 'selected' : '' }}>Benefit</option>
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-weight">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                        <path
                            d="M6.835 9h10.33a1 1 0 0 1 .984 .821l1.637 9a1 1 0 0 1 -.984 1.179h-13.604a1 1 0 0 1 -.984 -1.179l1.637 -9a1 1 0 0 1 .984 -.821z" />
                    </svg>
                </span>
                <input type="text" id="bobot" name="bobot" value="{{ $kriteria->bobot }}" class="form-control"
                    placeholder="Bobot">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <button class="btn btn-primary w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M10 14l11 -11"></path>
                        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5">
                        </path>
                    </svg>
                    Simpan
                </button>
            </div>
        </div>
    </div>
</form>
<script>
    $("#frmEditKriteria").submit(function() {
        var kode_kriteria = $("#frmEditKriteria").find("#kode_kriteria").val()
        var nama_kriteria = $("#frmEditKriteria").find("#nama_kriteria").val()
        var jenis = $("#frmEditKriteria").find("#jenis").val()
        var bobot = $("#frmEditKriteria").find("#bobot").val()

        //jika nip kosong
        if (kode_kriteria == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Kode Kriteria Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#kode_kriteria").focus();
            return false;
        } else if (nama_kriteria == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Nama Kriteria Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#nama_kriteria").focus();
            return false;
        } else if (jenis == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Jenis Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#jenis").focus();
            return false;
        } else if (bobot == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Bobot Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#bobot").focus();
            return false;
        }
    });
</script>
