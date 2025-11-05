@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Data Meja</h4>
                    @if(auth()->user() && auth()->user()->role !== 'admin')
                    <a href="{{ route('mejas.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Meja
                    </a>
                    @endif
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>No Meja</th>
                                <th>Kapasitas</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                @if(auth()->user())
                                <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mejas as $meja)
                            <tr>
                                <td>{{ $meja->nomor_meja }}</td>
                                <td>{{ $meja->kapasitas }} orang</td>
                                <td>
                                    @if($meja->status == 'tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($meja->status == 'terisi')
                                        <span class="badge bg-danger">Terisi</span>
                                    @elseif($meja->status == 'reserved')
                                        <span class="badge bg-warning">Reserved</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($meja->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $meja->keterangan ?? '-' }}</td>
                                @if(auth()->user())
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('mejas.edit', $meja) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('mejas.destroy', $meja) }}" method="POST" 
                                              style="display: inline-block;"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if($mejas->isEmpty())
                        <div class="text-center py-4">
                            <p>Belum ada data meja</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
