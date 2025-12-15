@extends('layout.app')

@section('main')
    <div class="page-content">
        <section class="section">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        Data Pasien
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <thead>
                            <tr>
                                <th>RM</th>
                                <th>Nama</th>
                                <th>Tanggal Lahir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pasiens as $p)
                                <tr>
                                    <td>{{ $p->rm }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->tgl_lahir->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if (method_exists($pasiens, 'onFirstPage'))
                        <nav aria-label="Page navigation example">
                            <ul class="pagination pagination-primary justify-content-end">
                                {{-- Tombol Previous --}}
                                <li class="page-item {{ $pasiens->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $pasiens->previousPageUrl() ?? '#' }}" tabindex="-1"
                                        aria-disabled="true">Previous</a>
                                </li>

                                {{-- Nomor halaman --}}
                                @foreach ($pasiens->getUrlRange(1, $pasiens->lastPage()) as $page => $url)
                                    <li class="page-item {{ $page == $pasiens->currentPage() ? 'active' : '' }}">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach

                                {{-- Tombol Next --}}
                                <li class="page-item {{ !$pasiens->hasMorePages() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $pasiens->nextPageUrl() ?? '#' }}">Next</a>
                                </li>
                            </ul>
                        </nav>
                    @endif

                </div>
            </div>

        </section>
    </div>
@endsection
