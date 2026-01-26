<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Umpan Balik Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">🔧 Admin - Kelola Umpan Balik Aspirasi</h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <a href="{{ route('aspirasi.form') }}" class="btn btn-primary mb-3">🏠 Kembali ke Form</a>
                <a href="{{ route('aspirasi.daftar') }}" class="btn btn-info mb-3">📋 Lihat Daftar</a>

                @forelse($aspirasis as $item)
                    <div class="card mb-3">
                        <div class="card-header bg-light">
                            <strong>{{ $item->nama_siswa }}</strong> - {{ $item->kelas }} 
                            <span class="badge bg-info float-end">{{ $item->kategori_pengaduan }}</span>
                        </div>
                        <div class="card-body">
                            <p><strong>Detail:</strong> {{ $item->detail_pengaduan }}</p>
                            
                            @if($item->foto_sarana)
                                <img src="{{ asset('storage/' . $item->foto_sarana) }}" 
                                     alt="Foto Sarana" class="img-thumbnail mb-2" style="max-width: 200px;">
                            @endif

                            <form action="{{ route('feedback.update', $item->id) }}" method="POST" class="mt-3">
                                @csrf
                                @method('PUT')
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Pending" {{ $item->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Diproses" {{ $item->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-8">
                                        <label class="form-label fw-bold">Umpan Balik Admin</label>
                                        <textarea name="umpan_balik" class="form-control" rows="2" 
                                                  placeholder="Berikan umpan balik...">{{ $item->umpan_balik }}</textarea>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-success mt-2">💾 Simpan Perubahan</button>
                            </form>
                        </div>
                        <div class="card-footer text-muted">
                            <small>Dibuat: {{ $item->created_at->format('d M Y H:i') }}</small>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">Belum ada aspirasi yang perlu ditanggapi</div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>