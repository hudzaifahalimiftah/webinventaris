<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code – {{ $aset->kode_aset }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: #f8f8f8; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .label-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            width: 280px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .org-name { font-size: 11px; font-weight: 700; color: #6d28d9; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
        .qr-wrapper { display: flex; justify-content: center; margin-bottom: 12px; }
        .qr-wrapper svg { width: 160px; height: 160px; }
        .asset-name { font-size: 14px; font-weight: 700; color: #1e1b4b; margin-bottom: 4px; }
        .asset-code { font-family: 'Courier New', monospace; font-size: 12px; color: #7c3aed; font-weight: 600; background: #f5f3ff; padding: 4px 10px; border-radius: 8px; display: inline-block; margin-bottom: 4px; }
        .asset-dept { font-size: 11px; color: #64748b; margin-bottom: 8px; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 10px 0; }
        .meta { font-size: 10px; color: #94a3b8; }
        .print-btn { margin-top: 20px; display: block; }
        @media print {
            body { background: white; }
            .print-btn { display: none; }
            .label-card { box-shadow: none; border: 1px solid #ccc; }
        }
    </style>
</head>
<body>
    <div>
        <div class="label-card">
            <p class="org-name">Ar Rahman Islamic Center</p>
            <div class="qr-wrapper">{!! $qrCode !!}</div>
            <p class="asset-code">{{ $aset->kode_aset }}</p>
            <p class="asset-name">{{ $aset->nama_aset }}</p>
            <p class="asset-dept">{{ $aset->departemenPemilik->nama_departemen ?? '' }} · {{ $aset->departemenPemilik->entitas->nama_entitas ?? '' }}</p>
            <hr class="divider">
            <p class="meta">Scan QR untuk info lengkap aset ini</p>
        </div>
        <div class="print-btn" style="text-align:center; margin-top:16px;">
            <button onclick="window.print()"
                style="background:#7c3aed;color:white;border:none;padding:10px 24px;border-radius:10px;font-size:14px;cursor:pointer;font-weight:600;">
                🖨️ Cetak Label
            </button>
            <a href="{{ route('departemen.aset.show', $aset->id_aset) }}"
               style="display:inline-block;margin-left:10px;color:#64748b;font-size:13px;text-decoration:none;">← Kembali</a>
        </div>
    </div>
</body>
</html>
