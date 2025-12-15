@extends('layouts.tabler')
@section('content')
{{-- Header --}}
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <!-- Page pre-title -->
                <h2 class="page-title">
                    Data Siswa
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
                        @php
                        $userRole = Auth::user()->role->nama_role ?? '';
                        @endphp

                        @if (in_array($userRole, ['Admin', 'Penilai']))
                        <div class="row mb-3">
                            <div class="col-12">
                                <a href="#" class="btn btn-primary me-2" id="btnTambahAlternatif">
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

                                <!-- Tombol Export ke Excel -->
                                <a href="{{ route('alternatif.export') }}" class="btn btn-success me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-file-spreadsheet" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"></path>
                                        <path d="M9 9h1"></path>
                                        <path d="M9 13h3"></path>
                                        <path d="M9 17h3"></path>
                                        <path d="M13 17h1"></path>
                                        <path d="M13 13h1"></path>
                                    </svg>
                                    Export Excel
                                </a>

                                <!-- Tombol Import Excel (memunculkan modal) -->
                                <button type="button" class="btn btn-info" id="btnImportAlternatif">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon icon-tabler icon-tabler-upload" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                        <path d="M7 9l5 -5l5 5"></path>
                                        <path d="M12 4v12"></path>
                                    </svg>
                                    Import Excel
                                </button>
                            </div>
                        </div>
                        @endif

                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-dark">
                                            <tr>
                                                <th rowspan="2" class="align-middle text-center" style="vertical-align: middle;">No</th>
                                                <th rowspan="2" class="align-middle text-center" style="vertical-align: middle;">Nama Lengkap</th>

                                                @if($kriteria->count() > 0)
                                                <th colspan="{{ $kriteria->count() }}" class="text-center">
                                                    Data Kriteria
                                                </th>
                                                @endif

                                                @if (in_array($userRole, ['Admin', 'Penilai']))
                                                <th rowspan="2" class="align-middle text-center" style="vertical-align: middle;">Aksi</th>
                                                @endif
                                            </tr>

                                            @if($kriteria->count() > 0)
                                            <tr>
                                                @foreach($kriteria as $k)
                                                <th class="text-center" style="min-width: 100px;">
                                                    {{ $k->nama_kriteria }}<br>
                                                </th>
                                                @endforeach
                                            </tr>
                                            @endif
                                        </thead>
                                        <tbody>
                                            @forelse ($alternatif as $a)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $a->nama_lengkap }}</td>

                                                @if($kriteria->count() > 0)
                                                @foreach($kriteria as $k)
                                                <td class="text-center">
                                                    @php
                                                    $nilai = $a->penilaian
                                                    ->where('kode_kriteria', $k->kode_kriteria)
                                                    ->first();

                                                    $nilaiValue = $nilai ? $nilai->nilai : '-';
                                                    @endphp

                                                    <span class="badge {{ $k->type == 'benefit' ? 'bg-success' : 'bg-warning' }}">
                                                        {{ $nilaiValue }}
                                                    </span>
                                                </td>
                                                @endforeach
                                                @else
                                                <td colspan="{{ $kriteria->count() }}" class="text-center text-muted">
                                                    <em>Belum ada kriteria</em>
                                                </td>
                                                @endif

                                                @if (in_array($userRole, ['Admin', 'Penilai']))
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="#" class="edit btn btn-info" id='{{ $a->id }}' title="Edit">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-edit"
                                                                width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"></path>
                                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"></path>
                                                                <path d="M16 5l3 3"></path>
                                                            </svg>
                                                        </a>

                                                        <form action="{{ route('alternatif.delete', ['id' => $a->id]) }}"
                                                            method="POST" style="display:inline;" class="delete-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger delete-confirm" title="Hapus">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash"
                                                                    width="16" height="16" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                    <path d="M4 7l16 0"></path>
                                                                    <path d="M10 11l0 6"></path>
                                                                    <path d="M14 11l0 6"></path>
                                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"></path>
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"></path>
                                                                </svg>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>
                                                @endif
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="{{ 4 + ($kriteria->count() > 0 ? $kriteria->count() : 1) + (in_array($userRole, ['Admin', 'Penilai']) ? 1 : 0) }}"
                                                    class="text-center text-muted py-4">
                                                    <div class="empty-state">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-3 text-muted" width="64" height="64" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                            <path d="M9 4h6a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-6a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2z"></path>
                                                            <path d="M9 8h6"></path>
                                                            <path d="M9 12h6"></path>
                                                            <path d="M9 16h6"></path>
                                                            <circle cx="10" cy="10" r=".2" fill="currentColor"></circle>
                                                            <circle cx="14" cy="14" r=".2" fill="currentColor"></circle>
                                                        </svg>
                                                        <h3>Belum Ada Data</h3>
                                                        <p class="text-muted">Data siswa akan muncul di sini setelah ditambahkan.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforelse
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
</div>

{{-- Modal Import Excel --}}
<div class="modal modal-blur fade" id="modal-importalternatif" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Data Alternatif dari Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('alternatif.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">File Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                        <small class="form-hint">
                            Pastikan format file sesuai template.
                            <a href="{{ asset('template/template_alternatif.xlsx') }}" target="_blank">Download Template</a>
                        </small>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-upload"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" fill="none" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                <path d="M7 9l5 -5l5 5"></path>
                                <path d="M12 4v12"></path>
                            </svg>
                            Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    //tampilkan modal tambah data
    $(function() {
        $("#btnTambahAlternatif").click(function() {
            $("#modal-inputalternatif").modal("show");
        });

        // tampilkan modal import
        $("#btnImportAlternatif").click(function() {
            $("#modal-importalternatif").modal("show");
        });
    });

</script>
@endpush