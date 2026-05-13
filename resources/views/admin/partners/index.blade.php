@extends('layout.admin')

    @section('content')
    <div class="container mt-4">
        
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Partner Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ url('/admin/partners') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-5">
                            <div class="mb-3">
                                <label class="form-label">Nama Partner</label>
                                <input type="text" name="name" class="form-control" placeholder="Masukkan nama partner" required>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="mb-3">
                                <label class="form-label">URL Logo</label>
                                <input type="text" name="logo_url" class="form-control" placeholder="https://placehold.co/200x200" required>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="mb-3 w-100">
                                <button type="submit" class="btn btn-success w-100">Simpan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold">Daftar Partner Terdaftar</h2>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Partner</th>
                            <th class="text-center">Logo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($partners as $partner)
                        <tr>
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle fw-semibold">{{ $partner->name }}</td>
                            <td class="text-center">
                                <img src="{{ $partner->logo_url }}" 
                                    alt="Logo {{ $partner->name }}" 
                                    class="img-thumbnail" 
                                    style="max-height: 50px; min-width: 50px;">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">Belum ada data partner.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection