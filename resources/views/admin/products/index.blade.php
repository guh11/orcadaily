<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Orca Daily - Admin Katalog &amp; Kategori</title>
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>
<body id="page-top">
    @php
        $totalProducts = $products->count();
        $totalCategories = $categories->count();
        $totalStock = $products->sum('stock');
        $lowStockCount = $products->where('stock', '<=', 5)->count();
    @endphp
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.products.index') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-store"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Orca <sup>Admin</sup></div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="{{ route('admin.products.index') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Manajemen Katalog</span>
                </a>
            </li>
        </ul>
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="h6 mb-0 text-gray-700 font-weight-bold d-none d-sm-inline-block">
                        Dashboard Manajemen Katalog &amp; Kategori Produk
                    </span>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-primary mr-2" href="{{ route('products.index') }}">
                                <i class="fas fa-eye fa-sm mr-1"></i> Lihat Katalog User
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Manajemen Katalog &amp; Kategori</h1>
                    </div>
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <!-- Statistik Cards -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Produk</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProducts }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-box fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Kategori Produk</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCategories }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Unit Stok</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalStock, 0, ',', '.') }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-cubes fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stok Menipis (&le; 5)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $lowStockCount }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Ringkasan Kategori Produk -->
                    <div class="card shadow mb-4" id="daftar-kategori">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Kategori Produk Terdaftar</h6>
                        </div>
                        <div class="card-body">
                            @forelse($categories as $cat)
                                <span class="badge badge-primary px-3 py-2 mr-2 mb-2" style="font-size: 0.85rem;">
                                    {{ $cat }} ({{ $products->where('category_name', $cat)->count() }} produk)
                                </span>
                            @empty
                                <span class="text-muted">Belum ada kategori terdaftar.</span>
                            @endforelse
                        </div>
                    </div>
                    <!-- Form Tambah (kiri) & Tabel CRUD (kanan) -->
                    <div class="row">
                        <div class="col-lg-4 mb-4" id="form-tambah-produk">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Tambah Produk Baru</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label class="font-weight-bold">Nama Produk</label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Bakso Ikan Frozen" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Kategori Produk</label>
                                            <input type="text" name="category_name" list="categoryOptions" class="form-control" value="{{ old('category_name') }}" placeholder="Contoh: Makanan" required>
                                            <datalist id="categoryOptions">
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat }}">
                                                @endforeach
                                            </datalist>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-6">
                                                <label class="font-weight-bold">Harga (Rp)</label>
                                                <input type="number" name="price" class="form-control" value="{{ old('price') }}" min="0" required>
                                            </div>
                                            <div class="form-group col-6">
                                                <label class="font-weight-bold">Stok</label>
                                                <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Berat (gram)</label>
                                            <input type="number" name="weight_gram" class="form-control" value="{{ old('weight_gram', 0) }}" min="0">
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Deskripsi</label>
                                            <textarea name="description" rows="2" class="form-control" placeholder="Deskripsi singkat produk...">{{ old('description') }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="font-weight-bold">Gambar Produk</label>
                                            <input type="file" name="image_file" accept="image/*" class="form-control-file">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-save mr-1"></i> Simpan Produk
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 mb-4" id="tabel-produk">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Daftar Produk Katalog</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Gambar</th>
                                                    <th>Nama Produk</th>
                                                    <th>Kategori</th>
                                                    <th>Harga</th>
                                                    <th>Stok</th>
                                                    <th>Berat</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($products as $item)
                                                    <tr>
                                                        <td>
                                                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" width="45" height="45" style="object-fit: cover; border-radius: 4px;">
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-bold text-gray-800">{{ $item->name }}</div>
                                                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->description, 35) }}</small>
                                                        </td>
                                                        <td><span class="badge badge-info">{{ $item->category_name ?? 'Umum' }}</span></td>
                                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                        <td>{{ $item->stock }}</td>
                                                        <td>{{ $item->weight_gram ?? 0 }}g</td>
                                                        <td class="text-nowrap">
                                                            <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#editModal{{ $item->id }}">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </button>
                                                            <form action="{{ route('admin.products.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk {{ $item->name }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    <i class="fas fa-trash"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    <!-- Modal Edit Produk -->
                                                    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <form action="{{ route('admin.products.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit Produk: {{ $item->name }}</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Nama Produk</label>
                                                                            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Kategori Produk</label>
                                                                            <input type="text" name="category_name" class="form-control" value="{{ $item->category_name }}" required>
                                                                        </div>
                                                                        <div class="form-row">
                                                                            <div class="form-group col-6">
                                                                                <label class="font-weight-bold">Harga (Rp)</label>
                                                                                <input type="number" name="price" class="form-control" value="{{ $item->price }}" min="0" required>
                                                                            </div>
                                                                            <div class="form-group col-6">
                                                                                <label class="font-weight-bold">Stok</label>
                                                                                <input type="number" name="stock" class="form-control" value="{{ $item->stock }}" min="0" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Berat (gram)</label>
                                                                            <input type="number" name="weight_gram" class="form-control" value="{{ $item->weight_gram }}" min="0">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Deskripsi</label>
                                                                            <textarea name="description" rows="2" class="form-control">{{ $item->description }}</textarea>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Ganti Gambar (Opsional)</label>
                                                                            <input type="file" name="image_file" accept="image/*" class="form-control-file">
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data produk di database.</td>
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
            </div>
            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Orca Daily 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>
</body>
</html>