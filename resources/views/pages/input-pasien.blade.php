@extends('layout.app')

@section('main')
    <div class="page-content">
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="card-header">
                            <h4 class="card-title">Input Data Pasien</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form method="POST" action="{{ route('input-pasien.store') }}" class="form">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="data_pasien">Data Pasien</label>
                                                <input type="text" id="data_pasien" value="{{ old('data_pasien') }}"
                                                    class="form-control @error('data_pasien') is-invalid @enderror"
                                                    placeholder="Format: RM(No Rekam Medik) Nama Tanggal Lahir"
                                                    name="data_pasien">
                                                <small class="text-muted">Contoh: 00-22-32-22 Nando Hidayat 19-09-1990</small>
                                                @error('data_pasien')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
                                        <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection


