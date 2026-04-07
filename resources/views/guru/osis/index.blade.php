@extends('layouts.guru')

@section('title', 'OSIS & MPK')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-users me-2"></i>Data OSIS & MPK</h3>
            </div>
            <div class="card-body">
                {{-- Nav Tabs --}}
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="osis-tab" data-bs-toggle="tab" data-bs-target="#osis" type="button">
                            <i class="fas fa-user-tie me-2"></i>OSIS
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="mpk-tab" data-bs-toggle="tab" data-bs-target="#mpk" type="button">
                            <i class="fas fa-balance-scale me-2"></i>MPK
                        </button>
                    </li>
                </ul>
                
                {{-- Tab Content --}}
                <div class="tab-content mt-4" id="myTabContent">
                    {{-- OSIS Tab --}}
                    <div class="tab-pane fade show active" id="osis" role="tabpanel">
                        <h5 class="mb-3"><i class="fas fa-user-tie me-2"></i>Struktur Kepengurusan OSIS</h5>
                        @if($osis->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 60px;">No</th>
                                            <th class="text-center">Foto</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Kelas</th>
                                            <th>Periode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($osis as $key => $item)
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td class="text-center">
                                                    @if($item->foto)
                                                        <img src="{{ asset('storage/' . $item->foto) }}" 
                                                             alt="{{ $item->nama }}" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    @else
                                                        <img src="{{ asset('images/123.jpg') }}" 
                                                             alt="Default" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    @endif
                                                </td>
                                                <td><strong>{{ $item->nama }}</strong></td>
                                                <td>
                                                    @if($item->kategori == 'pengurus')
                                                        <span class="badge bg-primary">{{ $item->jabatan }}</span>
                                                    @else
                                                        <span class="badge bg-info">{{ $item->nama_jabatan ?? $item->jabatan }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $item->kelas ?? '-' }}</td>
                                                <td>{{ $item->periode }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Belum ada data OSIS
                            </div>
                        @endif
                    </div>
                    
                    {{-- MPK Tab --}}
                    <div class="tab-pane fade" id="mpk" role="tabpanel">
                        <h5 class="mb-3"><i class="fas fa-balance-scale me-2"></i>Struktur Kepengurusan MPK</h5>
                        @if($mpk->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 60px;">No</th>
                                            <th class="text-center">Foto</th>
                                            <th>Nama</th>
                                            <th>Jabatan</th>
                                            <th>Kelas</th>
                                            <th>Periode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($mpk as $key => $item)
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td class="text-center">
                                                    @if($item->foto)
                                                        <img src="{{ asset('storage/' . $item->foto) }}" 
                                                             alt="{{ $item->nama }}" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    @else
                                                        <img src="{{ asset('images/123.jpg') }}" 
                                                             alt="Default" 
                                                             style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                                    @endif
                                                </td>
                                                <td><strong>{{ $item->nama }}</strong></td>
                                                <td><span class="badge bg-success">{{ $item->jabatan }}</span></td>
                                                <td>{{ $item->kelas ?? '-' }}</td>
                                                <td>{{ $item->periode }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>Belum ada data MPK
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

