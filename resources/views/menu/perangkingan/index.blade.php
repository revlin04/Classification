@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Rangking Penentuan Kelas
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
                            <div class="card mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h4 class="m-0 font-weight-bold text-primary">Guru Terbaik</h4>
                                    <div class="d-flex flex-row align-items-end justify-content-end d-print-none">
                                        <button
                                            onclick="{{ 'window.location.href=\'' . route('perangkingan.cetak') . '\'' }}"
                                            class="btn btn-danger">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-pdf">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                                                <path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6" />
                                                <path d="M17 18h2" />
                                                <path d="M20 15h-3v6" />
                                                <path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z" />
                                            </svg> Cetak Data
                                        </button>
                                    </div>
                                </div>

                                <div class="table-responsive px-3 pb-3 mt-3">
                                    <table class="table align-items-center table-hover table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nama Lengkap</th>
                                                <th>Nilai Akhir</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $a = 1;
                                            @endphp
                                            @foreach ($nilaiAkhir as $i)
                                                <tr>
                                                    <td>{{ $i['nama_lengkap'] }} (A{{ $a++ }})</td>
                                                    <td>{{ $i['nilai_akhir'] }}</td>
                                                    @foreach ($ranking as $r)
                                                        @if ($r['nama_lengkap'] == $i['nama_lengkap'])
                                                            <td>{{ $r['ranking'] }}</td>
                                                        @endif
                                                    @endforeach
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
@endsection
