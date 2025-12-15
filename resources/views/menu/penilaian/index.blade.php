@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Penilaian Kinerja Guru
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
                            <div class="row mt-2">
                                <div class="col-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Lengkap</th>
                                                <th>Status Penilaian</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($alternatif as $a)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $a->nama_lengkap }}</td>
                                                    <td>
                                                        @if ($a->penilaian->isNotEmpty())
                                                            <span class="badge bg-success text-white">Sudah
                                                                Dinilai
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger text-white">
                                                                Belum Dinilai
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($a->penilaian->isNotEmpty())
                                                            <a href="#" class="edit btn btn-success btn-sm"
                                                                id='{{ $a->id }}'>
                                                                <svg xmlns="http://www.w3.org/2000/svg"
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
                                                        @else
                                                            <a href="" class="btn btn-danger btn-sm mr-1"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#Penilaian-{{ $a->id }}">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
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
                                                        @endif

                                                    </td>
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


    <!-- Modal Tambah Penilaian -->
    @foreach ($alternatif as $item)
        <div class="modal fade" id="Penilaian-{{ $item->id }}" tabindex="-1" aria-labelledby="PenilaianModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="PenilaianModalLabel">Penilaian Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('penilaian.store') }}" method="POST" class="frmPenilaian">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="id_alternatif" value="{{ $item->id }}">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" value="{{ $item->nama_lengkap }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-12">
                                    @foreach ($kriteria as $c)
                                        <div class="mb-3">
                                            <label class="form-label">{{ $c->nama_kriteria }}</label>
                                            <select name="sub_kriteria_id[]" class="form-select sub_kriteria">
                                                <option selected disabled>Pilih Sub Kriteria {{ $c->nama_kriteria }}
                                                </option>
                                                @foreach ($subKriteria as $sc)
                                                    @if ($c->kode_kriteria == $sc->kode_kriteria)
                                                        <option value="{{ $sc->id }}">{{ $sc->nama_sub }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Modal Tambah Nilai --}}

    {{-- Modal Edit --}}
    <div class="modal modal-blur fade" id="modal-editpenilaian" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Penilaian Kinerja Guru</h5>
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
        // tampilkan modal edit
        $(function() {
            $(".edit").click(function() {
                var id = $(this).attr('id');
                $.ajax({
                    type: 'POST',
                    url: '/penilaian/edit',
                    cache: false,
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: function(response) {
                        $("#loadeditform").html(response);
                        $("#modal-editpenilaian").modal("show");
                    }
                });
            });
        });


        // Validasi form penilaian
        $(".frmPenilaian").submit(function(e) {
            let isValid = true;

            // Cek apakah semua dropdown sub_kriteria telah dipilih
            $(this).find(".sub_kriteria").each(function() {
                if ($(this).val() === null) {
                    isValid = false;
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Harap Isi Semua Penilaian',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    $(this).focus();
                    return false; // Hentikan loop jika ada yang belum dipilih
                }
            });

            // Jika tidak valid, cegah form submit
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
@endpush
