<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1f2937;
            background-color: #f9fafb;
            line-height: 1.6;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
            background-color: white;
        }
        
        @media print {
            body {
                background-color: white;
            }
            .container {
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
        }
        
        .header {
            text-align: center;
            padding-bottom: 30px;
            border-bottom: 3px solid #1e293b;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 14px;
            color: #64748b;
        }
        
        .date-range {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            padding: 16px 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #0284c7;
        }
        
        .stat-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #1e293b;
        }
        
        .section {
            margin-bottom: 35px;
            page-break-inside: avoid;
        }
        
        .section-title {
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: white;
            padding: 12px 16px;
            border-radius: 6px 6px 0 0;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }
        
        table.section-table {
            border-radius: 0 0 6px 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        th {
            background-color: #f1f5f9;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid #e2e8f0;
            color: #475569;
        }
        
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        tbody tr:hover {
            background-color: #f1f5f9;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .number-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: white;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
        }
        
        .footer {
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }
        
        .footer-item {
            margin: 6px 0;
        }
        
        .print-button {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }
        
        @media print {
            .print-button {
                display: none;
            }
            table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <button class="print-button no-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
        
        <div class="header">
            <h1>{{ $title }}</h1>
            <p>Sistem Manajemen Point of Sale</p>
        </div>

        <div class="date-range">
            <strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
        </div>

        {{-- Statistik Ringkas --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Penjualan</div>
                <div class="stat-value">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ $totalTransactions }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Rata-rata per Transaksi</div>
                <div class="stat-value">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Metode Pembayaran --}}
        @if($paymentMethods->count() > 0)
        <div class="section">
            <div class="section-title">💳 Metode Pembayaran</div>
            <table class="section-table">
                <thead>
                    <tr>
                        <th style="width: 50%;">Metode</th>
                        <th class="text-right">Jumlah Transaksi</th>
                        <th class="text-right">Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentMethods as $method)
                    <tr>
                        <td><strong>{{ strtoupper($method->payment_method) }}</strong></td>
                        <td class="text-right">{{ $method->count }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($method->total, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Top Produk Terlaris --}}
        @if($topProducts->count() > 0)
        <div class="section">
            <div class="section-title">🏆 Top 10 Produk Terlaris</div>
            <table class="section-table">
                <thead>
                    <tr>
                        <th style="width: 8%; text-align: center;">No</th>
                        <th style="width: 35%;">Nama Produk</th>
                        <th style="width: 12%; text-align: center;">SKU</th>
                        <th style="width: 15%; text-align: right;">Terjual (Unit)</th>
                        <th style="width: 30%; text-align: right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $index => $product)
                    <tr>
                        <td class="text-center"><span class="number-badge">{{ $index + 1 }}</span></td>
                        <td>{{ $product->name }}</td>
                        <td class="text-center">{{ $product->sku }}</td>
                        <td class="text-right">{{ $product->sold }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($product->revenue, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="footer">
            <div class="footer-item"><strong>Laporan Penjualan {{ config('app.name', 'vorelpos') }}</strong></div>
            <div class="footer-item">Dibuat oleh: {{ $generatedBy }}</div>
            <div class="footer-item">Tanggal: {{ $generatedDate }}</div>
        </div>
    </div>
    
    <script>
        // Auto-trigger print dialog on load
        window.addEventListener('load', function() {
            // Optional: uncomment untuk auto print
            // window.print();
        });
    </script>
</body>
</html>