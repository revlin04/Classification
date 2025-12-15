@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Sub Kriteria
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
                                        <a href="#" class="btn btn-primary" id="btnTambahSubkriteria">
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
                                    @foreach ($kriteria as $item)
                                        <div class="card shadow mb-4">
                                            <div class="card-header py-2">
                                                <h3 class="font-weight-bold text-primary">{{ $item->nama_kriteria }}
                                                    ({{ $item->kode_kriteria }})
                                                </h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Nama Sub Kriteria</th>
                                                                <th>Bobot</th>
                                                                @if (Auth::check() && Auth::user()->role->nama_role == 'Admin')
                                                                    <th>Aksi</th>
                                                                @endif
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php $number = 1; @endphp
                                                            @forelse ($subKriteria as $c)
                                                                @if ($item->kode_kriteria == $c->kode_kriteria)
                                                                    <tr>
                                                                        <td>{{ $number++ }}</td>
                                                                        <!-- Gunakan variabel penghitung untuk mengatur nomor -->
                                                                        <td>{{ $c->nama_sub }}</td>
                                                                        <td>{{ $c->bobot }}</td>
                                                                        @if (Auth::check() && Auth::user()->role->nama_role == 'Admin')
                                                                            <td>
                                                                                <div class="d-flex align-items-center">
                                                                                    <!-- Edit Button -->
                                                                                    <a href="#"
                                                                                        class="edit btn btn-info btn-sm me-2"
                                                                                        id="{{ $c->id }}">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                                            class="icon icon-tabler icon-tabler-edit"
                                                                                            width="24" height="24"
                                                                                            viewBox="0 0 24 24"
                                                                                            stroke-width="2"
                                                                                            stroke="currentColor"
                                                                                            fill="none"
                                                                                            stroke-linecap="round"
                                                                                            stroke-linejoin="round">
                                                                                            <path stroke="none"
                                                                                                d="M0 0h24v24H0z"
                                                                                                fill="none"></path>
                                                                                            <path
                                                                                                d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1">
                                                                                            </path>
                                                                                            <path
                                                                                                d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z">
                                                                                            </path>
                                                                                            <path d="M16 5l3 3"></path>
                                                                                        </svg>
                                                                                    </a>
                                                                                    <!-- Delete Button -->
                                                                                    <form
                                                                                        action="{{ route('subkriteria.delete', ['id' => $c->id]) }}"
                                                                                        method="POST">
                                                                                        @csrf
                                                                                        <button type="submit"
                                                                                            class="btn btn-danger btn-sm delete-confirm">
                                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                                class="icon icon-tabler icon-tabler-trash"
                                                                                                width="24"
                                                                                                height="24"
                                                                                                viewBox="0 0 24 24"
                                                                                                stroke-width="2"
                                                                                                stroke="currentColor"
                                                                                                fill="none"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round">
                                                                                                <path stroke="none"
                                                                                                    d="M0 0h24V0H0z"
                                                                                                    fill="none"></path>
                                                                                                <path d="M4 7l16 0"></path>
                                                                                                <path d="M10 11l0 6"></path>
                                                                                                <path d="M14 11l0 6"></path>
                                                                                                <path
                                                                                                    d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12">
                                                                                                </path>
                                                                                                <path
                                                                                                    d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3">
                                                                                                </path>
                                                                                            </svg>
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            </td>
                                                                        @endif
                                                                    </tr>
                                                                @endif
                                                            @empty
                                                                <tr>
                                                                    <td class="text-center" colspan="4">Data Kosong</td>
                                                                </tr>
                                                            @endforelse

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah SubKriteria --}}
    <div class="modal modal-blur fade" id="modal-inputsubkriteria" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Sub Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('subkriteria.store') }}" method="POST" id="frmSubkriteria">
                        @csrf
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="kode_kriteria" class="form-label">Pilih Kriteria</label>
                                <select name="kode_kriteria" class="form-select" id="kode_kriteria"
                                    aria-label="Default select example">
                                    <option value="" disabled selected>Pilih Kriteria</option>
                                    @foreach ($kriteria as $item)
                                        <option value="{{ $item->kode_kriteria }}">{{ $item->nama_kriteria }}</option>
                                    @endforeach
                                </select>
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
                                    <input type="text" id="nama_sub" name="nama_sub" value=""
                                        class="form-control" placeholder="Nama Sub">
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
                                    <input type="text" id="bobot_sub" name="bobot" value=""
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
    <div class="modal modal-blur fade" id="modal-editsubkriteria" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data SubKriteria</h5>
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
            $("#btnTambahSubkriteria").click(function() {
                $("#modal-inputsubkriteria").modal("show");
            });
        });

        // tampilkan modal edit
        $(function() {
            $(".edit").click(function() {
                var id = $(this).attr('id');
                //mengirimkan form edit ke file edit.blade.php
                $.ajax({
                    type: 'POST',
                    url: '/subkriteria/edit',
                    cache: false,
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function(respond) {
                        $("#loadeditform").html(respond);
                    }
                });
                $("#modal-editsubkriteria").modal("show");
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
        $("#frmSubkriteria").submit(function() {
            var kode_kriteria = $("#kode_kriteria").val()
            var nama_sub = $("#nama_sub").val()
            var bobot_sub = $("#bobot_sub").val()
            // var kode_dept = $("#frmPegawai").find("#kode_dept").val()

            if (kode_kriteria === null || jenis === '') {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Kriteria Harus Dipilih',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                $("#role_id").focus();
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
@endpush
