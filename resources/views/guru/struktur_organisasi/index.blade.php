te_path>resources/views/guru/struktur_organisasi/index.blade.php</absolute_path>
<parameter name="content">
@extends('layouts.guru')

@section('title', 'Struktur Organisasi - SMPN KUTIME')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Struktur Organisasi</h1>
                </div>
        </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Struktur Organisasi</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($strukturOrganisasis as $key => $struktur)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $struktur->nama }}</td>
                                        <td>{{ $struktur->jabatan }}</td>
                                        <td>{{ $struktur->kategori }}</td>
                                        <td>
                                            @if($struktur->status)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                </div>
        </div>
    </section>
</div>
@endsection
