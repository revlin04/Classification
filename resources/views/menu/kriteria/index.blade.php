@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Data Kriteria
                    </h2>
                </div>

            </div>
        </div>
    </div>
    {{-- Header --}}
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    @if (Session::get('success'))
                                        <div class="alert alert-success">
                                            {{ Session::get('success') }}
                                        </div>
                                    @endif
                                    @if (Session::get('warning'))
                                        <div class="alert alert-warning">
                                            {{ Session::get('warning') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if (Auth::check() && Auth::user()->role->nama_role == 'Admin')
                                <div class="row">
                                    <div class="col-12">

                                        <a href="#" class="btn btn-primary" id="btnTambahKriteria">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="icon icon-tabler icon-tabler-plus" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M12 5l0 14"></path>
                                                <path d="M5 12l14 0"></path>
                                            </svg>
                                            Tambah Data
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="row mt-2">
                                <div class="col-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Kriteria</th>
                                                <th>Kriteria</th>
                                                <th>Jenis</th>
                                                <th>Bobot</th>
                                                @if (Auth::check() && Auth::user()->role->nama_role == 'Admin')
                                                    <th>Aksi</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kriteria as $k)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $k->kode_kriteria }}</td>
                                                    <td>{{ $k->nama_kriteria }}</td>
                                                    <td>{{ $k->jenis }}</td>
                                                    <td>{{ $k->bobot }}</td>
                                                    @if (Auth::check() && Auth::user()->role->nama_role == 'Admin')
                                                        <td>
                                                            <a href="#" class="edit btn btn-info btn-sm"
                                                                kode_kriteria='{{ $k->kode_kriteria }}'><svg
                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                    class="icon icon-tabler icon-tabler-edit" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none">
                                                                    </path>
                                                                    <path
                                                                        d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1">
                                                                    </path>
                                                                    <path
                                                                        d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z">
                                                                    </path>
                                                                    <path d="M16 5l3 3"></path>
                                                                </svg>
                                                            </a>
                                                            <form
                                                                action="{{ route('kriteria.delete', ['kode_kriteria' => $k->kode_kriteria]) }}"
                                                                method="POST">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-danger btn-sm delete-confirm">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="icon icon-tabler icon-tabler-trash"
                                                                        width="24" height="24" viewBox="0 0 24 24"
                                                                        stroke-width="2" stroke="currentColor"
                                                                        fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z"
                                                                            fill="none">
                                                                        </path>
                                                                        <path d="M4 7l16 0"></path>
                                                                        <path d="M10 11l0 6"></path>
                                                                        <path d="M14 11l0 6"></path>
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12">
                                                                        </path>
                                                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3">
                                                                        </path>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Kriteria --}}
    <div class="modal modal-blur fade" id="modal-inputkriteria" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('kriteria.store') }}" method="POST" id="frmKriteria">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-barcode"
                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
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
                                    <input type="text" value="" id="kode_kriteria" name="kode_kriteria"
                                        class="form-control" placeholder="Kode Kriteria">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user"
                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                                        </svg>
                                    </span>
                                    <input type="text" id="nama_kriteria" name="nama_kriteria" value=""
                                        class="form-control" placeholder="Nama Kriteria">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <div class="form-label">Jenis</div>
                                    <select class="form-select" fdprocessedid="xs7acj" id="jenis" name="jenis">
                                        <option value="" disabled selected>Pilih Jenis</option>
                                        <option value="Cost">Cost</option>
                                        <option value="Benefit">Benefit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-weight">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                            <path
                                                d="M6.835 9h10.33a1 1 0 0 1 .984 .821l1.637 9a1 1 0 0 1 -.984 1.179h-13.604a1 1 0 0 1 -.984 -1.179l1.637 -9a1 1 0 0 1 .984 -.821z" />
                                        </svg>
                                    </span>
                                    <input type="text" id="bobot" name="bobot" value=""
                                        class="form-control" placeholder="Bobot">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <button class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-send"
                                            width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M10 14l11 -11"></path>
                                            <path
                                                d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5">
                                            </path>
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Modal Tambah Kriteria --}}
    {{-- Modal Edit --}}
    <div class="modal modal-blur fade" id="modal-editkriteria" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="loadeditform">

                </div>
            </div>
        </div>
    </div>
    {{-- Modal Edit --}}
@endsection
@push('myscript')
    <script>
        //tampilkan modal tambah data
        $(function() {
            $("#btnTambahKriteria").click(function() {
                $("#modal-inputkriteria").modal("show");
            });
        });

        // tampilkan modal edit
        $(function() {
            $(".edit").click(function() {
                var kode_kriteria = $(this).attr('kode_kriteria');
                //mengirimkan form edit ke file edit.blade.php
                $.ajax({
                    type: 'POST',
                    url: '/kriteria/edit',
                    cache: false,
                    data: {
                        _token: "{{ csrf_token() }}",
                        kode_kriteria: kode_kriteria
                    },
                    success: function(respond) {
                        $("#loadeditform").html(respond);
                    }
                });
                $("#modal-editkriteria").modal("show");
            });
        });

        // delete
        $(".delete-confirm").click(function(e) {
            var form = $(this).closest('form');
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Apakah Anda Yakin Ingin Menghapus Ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus ini!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                    Swal.fire(
                        'Dihapus!',
                        'Data berhasil dihapus!',
                        'success'
                    );
                }
            });
        });

        //validasi form
        $("#frmKriteria").submit(function() {
            var kode_kriteria = $("#kode_kriteria").val()
            var nama_kriteria = $("#nama_kriteria").val()
            var jenis = $("#jenis").val()
            var bobot = $("#bobot").val()
            // var kode_dept = $("#frmPegawai").find("#kode_dept").val()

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
            } else if (jenis === null || jenis === '') {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Jenis Harus Dipilih',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                $("#role_id").focus();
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
@endpush
