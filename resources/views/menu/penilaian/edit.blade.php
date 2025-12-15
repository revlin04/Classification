<form action="{{ route('penilaian.update', ['id' => $penilaian->first()->id ?? '']) }}" method="POST"
    id="frmEditKriteria">
    @csrf
    @method('PUT')

    <input type="hidden" name="id_alternatif" value="{{ $item->id }}">
    <div class="row">
        <div class="col-12 mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" value="{{ $item->nama_lengkap }}" id="nama_lengkap" name="nama_lengkap"
                class="form-control" placeholder="Nama Lengkap">

        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                @foreach ($kriteria as $c)
                    <div class="mb-3">
                        <label class="form-label">{{ $c->nama_kriteria }}</label>
                        <select name="sub_kriteria_id[]" class="form-select">
                            <option selected disabled>Pilih Sub Kriteria {{ $c->nama_kriteria }}</option>
                            @foreach ($subKriteria as $sc)
                                @if ($c->kode_kriteria == $sc->kode_kriteria)
                                    @php
                                        $isSelected = $penilaian
                                            ->where('kriteria_id', $c->id)
                                            ->pluck('sub_kriteria_id')
                                            ->contains($sc->id);
                                    @endphp
                                    <option value="{{ $sc->id }}"
                                        @if ($isSelected) selected @endif>
                                        {{ $sc->nama_sub }}
                                    </option>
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
        <button type="submit" class="btn btn-primary">Update changes</button>
    </div>
</form>
