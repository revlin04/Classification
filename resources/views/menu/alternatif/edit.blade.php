<form action="{{ route('alternatif.update', ['id' => $alternatif->id]) }}" method="POST" id="frmEditAlternatif">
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
                <input type="text" value="{{ $alternatif->nama_lengkap }}" id="nama_lengkap" name="nama_lengkap"
                    class="form-control" placeholder="Nama Lengkap" required>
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
                <input type="text" id="username" name="username" value="{{ $alternatif->username }}"
                    class="form-control" placeholder="Username" required>
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mail">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                        <path d="M3 7l9 6l9 -6" />
                    </svg>
                </span>
                <input type="email" id="email" name="email" value="{{ $alternatif->email }}"
                    class="form-control" placeholder="Email" required>
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <input type="hidden" id="password" name="password" class="form-control"
                    placeholder="Password (Isi jika ingin mengganti)">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group">
                <button class="btn btn-primary w-100" type="submit">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    $("#frmEditAlternatif").submit(function() {
        var nama_lengkap = $("#frmEditAlternatif").find("#nama_lengkap").val()
        var username = $("#frmEditAlternatif").find("#username").val()
        var email = $("#frmEditAlternatif").find("#email").val()


        if (nama_lengkap == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Nama Lengkap Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#nama_lengkap").focus();
            return false;
        } else if (username == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Username Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#username").focus();
            return false;
        } else if (email == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Email Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#email").focus();
            return false;
        }
    });
</script>
