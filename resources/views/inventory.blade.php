<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WMS PT REMAJA - Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .kpi-card-custom { transition: transform 0.2s; }
        .kpi-card-custom:hover { transform: translateY(-5px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-warehouse me-2"></i>WMS PT XYZ</a>
        </div>
    </nav>

    <div class="container mt-4">
        <header class="bg-white p-3 rounded shadow-sm mb-4">
            <h1 class="h3 text-primary mb-0"><i class="fas fa-chart-line me-2"></i>Dashboard Inventaris</h1>
        </header>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card kpi-card-custom text-white bg-primary">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-cubes fa-3x me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Total Tipe</h5>
                            <p class="h2 fw-bold">{{ $total_barang }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card kpi-card-custom bg-success text-white">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-box-open fa-3x me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Total Unit</h5>
                            <p class="h2 fw-bold">{{ $total_unit }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card kpi-card-custom bg-warning text-dark">
                    <div class="card-body d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-3x me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Barang Restock</h5>
                            <p class="h2 fw-bold">{{ $barang_restock }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Daftar Barang</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($gudang as $barang)
                        @php $status = $barang->getStatusStok(); @endphp
                        <tr>
                            <td><strong>{{ $barang->kode_barang }}</strong></td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td><span class="badge border text-dark">{{ $barang->kategori }}</span></td>
                            <td>{{ $barang->stok }}</td>
                            <td>{{ $barang->letak_barang }}</td>
                            <td><span class="badge bg-{{ $status['class'] }}">{{ $status['status'] }}</span></td>
                            <td>
                                <form action="{{ route('spareparts.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Barang Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('spareparts.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Kode</label>
                            <input type="text" name="kode_barang" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="OTOMOTIF">OTOMOTIF</option>
                                <option value="ELEKTRONIK">ELEKTRONIK</option>
                                <option value="HIDROLIK">HIDROLIK</option>
                                <option value="MESIN">MESIN</option>
                                <option value="UMUM">UMUM</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Merk</label>
                            <input type="text" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lokasi Rak</label>
                            <input type="text" name="letak_barang" class="form-control" placeholder="Contoh: Rak A-1" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i>Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>