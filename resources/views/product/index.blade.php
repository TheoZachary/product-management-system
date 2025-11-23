@extends('layouts.app')

@section('title', 'Manajemen Produk')

@push('styles')
<style>
    .card {
        border: none;
        border-radius: 10px;
    }
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    .table-responsive {
        border-radius: 8px;
    }
    .badge {
        padding: 6px 12px;
        font-weight: 500;
    }
    .btn-action {
        margin: 0 2px;
    }
    .modal-content {
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1"><i class="fas fa-box-open me-2 primary-color"></i>Manajemen Produk</h2>
                    <p class="text-muted mb-0">Kelola data produk dengan mudah dan efisien</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus-circle me-2 "></i>Tambah Produk
                    </button>
                </div>
            </div>

            <!-- daftar produk -->    
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Daftar Produk
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- tabel --> 
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-box-open fa-2x primary-color mb-2"></i>
                                    <h3 class="mb-0">{{ count($products) }}</h3>
                                    <small class="text-muted">Total Produk</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x text-success primary-color mb-2"></i>
                                    <h3 class="mb-0">{{ collect($products)->where('stock', '>', 10)->count() }}</h3>
                                    <small class="text-muted">Stok Aman</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                    <h3 class="mb-0">{{ collect($products)->whereBetween('stock', [1, 10])->count() }}</h3>
                                    <small class="text-muted">Stok Menipis</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-danger">
                                <div class="card-body text-center">
                                    <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                    <h3 class="mb-0">{{ collect($products)->where('stock', 0)->count() }}</h3>
                                    <small class="text-muted">Stok Habis</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- tabel produk -->
                    <div class="table-responsive">
                        <table id="productTable" class="table table-striped table-hover table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 60px;">ID</th>
                                    <th>Nama Produk</th>
                                    <th class="text-end" style="width: 150px;">Harga</th>
                                    <th class="text-center" style="width: 120px;">Stok</th>
                                    <th class="text-center" style="width: 180px;">Tanggal Dibuat</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td class="text-center fw-bold">{{ $product['id'] }}</td>
                                    <td>
                                        
                                        <strong>{{ $product['name'] }}</strong>
                                    </td>
                                    <td class="text-end">
                                        <span class=" text-dark">
                                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($product['stock'] > 10)
                                            <span>
                                                {{ $product['stock'] }} unit
                                            </span>
                                        @elseif($product['stock'] > 0)
                                            <span class ="text-warning" >
                                                <i class="fas fa-exclamation-triangle me-1"></i>{{ $product['stock'] }} unit
                                            </span>
                                        @else
                                            <span class="text-danger">
                                                <i class="fas fa-times-circle me-1"></i>Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center text-muted">
                                        <small>
                                            {{ \Carbon\Carbon::parse($product['created_at'])->format('d M Y') }}
                                            <br>
                                            {{ \Carbon\Carbon::parse($product['created_at'])->format('H:i') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-dtl" title="Detail" data-id="{{ $product['id'] }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-edt btn-action" title="Edit" data-id="{{ $product['id'] }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm text-danger btn-action btn-delete" title="Hapus" data-id="{{ $product['id'] }}" data-name="{{ $product['name'] }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada data produk</p>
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

<!-- tambah produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addProductModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addProductForm">
                <div class="modal-body">
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Lengkapi formulir di bawah ini untuk menambahkan produk baru ke dalam sistem.</small>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="productName" class="form-label fw-bold">
                                <i></i>Nama Produk 
                                <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg" 
                                id="productName" 
                                name="name" 
                                placeholder="Contoh: Laptop ASUS ROG" 
                                required
                                minlength="3"
                                maxlength="255">
                            <div class="form-text">Minimal 3 karakter, maksimal 255 karakter</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="productPrice" class="form-label fw-bold">
                                <i></i>Harga 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <i></i> Rp
                                </span>
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    id="productPrice" 
                                    name="price" 
                                    placeholder="0" 
                                    min="1"
                                    step="1000"
                                    required>
                            </div>
                            <div class="form-text">Masukkan harga dalam Rupiah</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="productStock" class="form-label fw-bold">
                                <i></i>Stok 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    id="productStock" 
                                    name="stock" 
                                    placeholder="0" 
                                    min="0"
                                    required>
                                <span class="input-group-text bg-light">
                                    <i></i> unit
                                </span>
                            </div>
                            <div class="form-text">Jumlah stok yang tersedia</div>
                        </div>

                        <div class="col-12">
                            <div class="alert alert-warning mb-0" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <small><strong>Catatan:</strong> Pastikan semua data yang dimasukkan sudah benar sebelum menyimpan.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="saveProductBtn">
                        <i class="fas fa-save me-2"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Produk -->
<div class="modal fade" id="detailProductModal" tabindex="-1" aria-labelledby="detailProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="detailProductModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Detail Produk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detailContent">
                    <p class="text-center text-muted">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/product.js') }}"></script>
@endpush