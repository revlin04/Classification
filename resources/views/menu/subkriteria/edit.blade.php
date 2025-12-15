<form action="{{ route('subkriteria.update', ['id' => $subkriteria->id]) }}" method="POST" id="frmEditSubkriteria">
    @csrf


    <div class="row">
        <div class="col-12 mb-3">
            <label for="kode_kriteria" class="form-label">Pilih Kriteria</label>
            <select name="kode_kriteria" class="form-select" aria-label="Default select example">
                <option disabled {{ is_null($subkriteria->kode_kriteria) ? 'selected' : '' }}>Pilih</option>
                @foreach ($kriteria as $item)
                    <option value="{{ $item->kode_kriteria }}"
                        {{ $item->kode_kriteria == $subkriteria->kode_kriteria ? 'selected' : '' }}>
                        {{ $item->nama_kriteria }}
                    </option>
                @endforeach
            </select>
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
                <input type="text" id="nama_sub" name="nama_sub" value="{{ $subkriteria->nama_sub }}"
                    class="form-control" placeholder="Nama Sub">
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
                <input type="text" id="bobot_sub" name="bobot" value="{{ $subkriteria->bobot }}"
                    class="form-control" placeholder="Bobot">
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
    $("#frmEditSubkriteria").submit(function() {
        var kode_kriteria = $("#frmEditSubkriteria").find("#kode_kriteria").val()
        var nama_sub = $("#frmEditSubkriteria").find("#nama_sub").val()
        var bobot_sub = $("#frmEditSubkriteria").find("#bobot_sub").val()

        if (kode_kriteria == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Kode Kriteria Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#kode_kriteria").focus();
            return false;
        } else if (nama_sub == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Nama Kriteria Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#nama_sub").focus();
            return false;
        } else if (bobot_sub == '') {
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
