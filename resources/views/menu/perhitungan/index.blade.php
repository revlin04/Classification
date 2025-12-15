@extends('layouts.tabler')
@section('content')
    {{-- Header --}}
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <h2 class="page-title">
                        Perhitungan Smart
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
                            @include('menu.perhitungan.partials.kriteria')
                            {{-- @include('menu.perhitungan.partials.dataAsli') --}}
                            @include('menu.perhitungan.partials.kriteriaAlternatif')
                            @include('menu.perhitungan.partials.utitlity')
                            @include('menu.perhitungan.partials.nilakAkhir')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
