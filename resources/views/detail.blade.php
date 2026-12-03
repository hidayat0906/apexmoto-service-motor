<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }} — APEXMOTO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --accent-orange: #ea580c; --border-subtle: #e4e4e7; }
        body { font-family: 'Inter', sans-serif; background: #f4f4f5; color: #18181b; }
        h1, h2, h3, h4, h5 { font-family: 'Space Grotesk', sans-serif; }
        .panel-card { background: #fff; border: 1px solid var(--border-subtle); border-radius: 16px; overflow: hidden; }
        .panel-header { padding: 1.1rem 1.35rem; border-bottom: 1px solid var(--border-subtle); background: #fafafa; font-weight: 700; }
        .detail-label { width: 220px; color: #52525b; font-weight: 600; font-size: .85rem; background: #fafafa; }
        .detail-value { font-size: .92rem; }
        .table-garage thead th { background: #18181b; color: #e4e4e7; font-size: .74rem; text-transform: uppercase; letter-spacing: .6px; border: none; }
        .btn-orange { background: var(--accent-orange); border-color: var(--accent-orange); color: #fff; font-weight: 600; }
        .btn-orange:hover { background: #c2410c; border-color: #c2410c; color: #fff; }
    </style>
</head>
<body>
<div class="container py-4" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="fw-bold mb-0">APEX<span style="color:#fb923c;">MOTO</span> — {{ $judul }}</h4>
        <a href="{{ url('/') }}" id="btnKembali" class="btn btn-orange btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="panel-card mb-4">
        <div class="panel-header"><i class="bi bi-info-circle text-warning me-2"></i>{{ $judul }}</div>
        <table class="table mb-0">
            <tbody>
                @foreach($rows as $label => $nilai)
                <tr>
                    <td class="detail-label">{{ $label }}</td>
                    <td class="detail-value">{{ $nilai }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @foreach($relasi as $r)
    <div class="panel-card mb-4">
        <div class="panel-header"><i class="bi bi-list-ul me-2"></i>{{ $r['judul'] }}</div>
        <div class="table-responsive">
            <table class="table table-garage mb-0">
                <thead>
                    <tr>@foreach($r['header'] as $h)<th>{{ $h }}</th>@endforeach</tr>
                </thead>
                <tbody>
                    @forelse($r['baris'] as $baris)
                    <tr>@foreach($baris as $sel)<td>{{ $sel }}</td>@endforeach</tr>
                    @empty
                    <tr><td colspan="{{ count($r['header']) }}" class="text-center py-3 text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

<script>
    // Kembali ke menu yang sama di dashboard
    document.getElementById('btnKembali').addEventListener('click', function () {
        try { localStorage.setItem('activeGarageMenu', @json($tab)); } catch (e) {}
    });
</script>
</body>
</html>
