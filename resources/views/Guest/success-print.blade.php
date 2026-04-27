<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $transaction->invoice }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fff;
            padding: 0;
            line-height: 1.4;
        }

        .receipt-container {
            width: 80mm;
            margin: 0 auto;
            padding: 10mm;
            background-color: white;
            page-break-after: avoid;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000;
        }

        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 11px;
            color: #666;
            margin-bottom: 1px;
        }

        .invoice-number {
            text-align: center;
            margin-bottom: 15px;
            padding: 8px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .invoice-number label {
            display: block;
            font-size: 9px;
            color: #999;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .invoice-number .number {
            font-size: 13px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
            color: #000;
            letter-spacing: 0.5px;
        }

        .details-section {
            margin-bottom: 12px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin-bottom: 4px;
            align-items: center;
        }

        .detail-label {
            flex: 1;
            color: #666;
            font-weight: 500;
        }

        .detail-value {
            flex: 1;
            text-align: right;
            font-weight: 600;
            color: #000;
        }

        .divider {
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }

        .section-title {
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #333;
            margin-bottom: 8px;
            padding: 5px 0;
            border-bottom: 1px solid #ddd;
        }

        .items-section {
            margin-bottom: 12px;
        }

        .item-row {
            font-size: 10px;
            margin-bottom: 6px;
            page-break-inside: avoid;
        }

        .item-name {
            font-weight: 600;
            color: #000;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-bottom: 2px;
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #666;
        }

        .qty-price {
            flex: 1;
        }

        .subtotal {
            text-align: right;
            font-weight: 600;
            color: #000;
        }

        .summary-section {
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin-bottom: 6px;
            align-items: center;
        }

        .summary-label {
            flex: 1;
            color: #666;
            font-weight: 500;
        }

        .summary-value {
            flex: 1;
            text-align: right;
            font-weight: 600;
            color: #000;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: bold;
            margin-top: 8px;
            padding: 8px 0;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        .total-label {
            flex: 1;
        }

        .total-value {
            flex: 1;
            text-align: right;
            color: #000;
        }

        .footer {
            text-align: center;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 10px;
            color: #999;
        }

        .footer p {
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .thanks {
            font-size: 11px;
            font-weight: 600;
            color: #000;
            margin-bottom: 6px;
        }

        /* Print Styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: none;
            }

            .receipt-container {
                width: 100%;
                padding: 0;
                margin: 0;
                box-shadow: none;
            }

            @page {
                size: 80mm auto;
                margin: 0;
                padding: 0;
            }
        }

        /* Screen Display Styles */
        @media screen {
            .receipt-container {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                border-radius: 4px;
                margin-top: 20px;
                margin-bottom: 20px;
                max-width: 400px;
            }

            body {
                background-color: #f5f5f5;
                padding: 20px;
            }

            .print-only {
                display: none;
            }

            .screen-only {
                text-align: center;
                margin-bottom: 20px;
            }

            .screen-only button {
                padding: 10px 20px;
                background-color: #667eea;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
                transition: background-color 0.3s;
            }

            .screen-only button:hover {
                background-color: #5568d3;
            }

            .back-link {
                text-align: center;
                margin-top: 20px;
            }

            .back-link a {
                color: #667eea;
                text-decoration: none;
                font-size: 14px;
            }

            .back-link a:hover {
                text-decoration: underline;
            }
        }
    </style>
</head>
<body>
    <!-- Screen Display Only -->
    <div class="screen-only">
        <button onclick="window.print()">🖨️ Cetak Struk</button>
    </div>

    <!-- Receipt Container -->
    <div class="receipt-container">
        <!-- Header -->
        <div class="header">
            <h1>{{ config('app.name', 'VORELPOS') }}</h1>
            <p>Toko Online Premium</p>
            <p style="font-size: 10px; margin-top: 3px;">Struk Pembayaran Digital</p>
        </div>

        <!-- Invoice Number -->
        <div class="invoice-number">
            <label>Nomor Invoice</label>
            <div class="number">{{ $transaction->invoice }}</div>
        </div>

        <!-- Transaction Details -->
        <div class="details-section">
            <div class="detail-row">
                <span class="detail-label">Tanggal</span>
                <span class="detail-value">{{ $transaction->created_at->format('d/m/Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Waktu</span>
                <span class="detail-value">{{ $transaction->created_at->format('H:i') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Metode</span>
                <span class="detail-value">
                    @if($transaction->payment_method === 'cash')
                        💵 Tunai
                    @elseif($transaction->payment_method === 'qris')
                        📱 QRIS
                    @else
                        {{ ucfirst($transaction->payment_method) }}
                    @endif
                </span>
            </div>
        </div>

        <div class="divider"></div>

        <!-- Items Section -->
        <div class="section-title">Daftar Produk</div>
        <div class="items-section">
            @foreach($transaction->items as $item)
                <div class="item-row">
                    <div class="item-name">{{ $item->product->name }}</div>
                    <div class="item-details">
                        <div class="qty-price">
                            {{ $item->quantity }}x @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                        </div>
                        <div class="subtotal">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="divider"></div>

        <!-- Summary Section -->
        <div class="summary-section">
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
                <div class="summary-row">
                    <span class="summary-label">Diskon</span>
                    <span class="summary-value">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <!-- Total -->
        <div class="total-row">
            <span class="total-label">TOTAL</span>
            <span class="total-value">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>

        <div class="summary-row" style="margin-top: 8px;">
            <span class="summary-label">Pembayaran</span>
            <span class="summary-value">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
        </div>

        @if($transaction->change > 0)
            <div class="summary-row">
                <span class="summary-label">Kembalian</span>
                <span class="summary-value">Rp {{ number_format($transaction->change, 0, ',', '.') }}</span>
            </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p class="thanks">Terima Kasih! 🙏</p>
            <p>Atas pembelian Anda</p>
            <p style="margin-top: 8px; font-size: 9px;">
                ━━━━━━━━━━━━━━━━━<br>
                monzyyakun@gmail.com<br>
                +62-8384-4383-514<br>
                ━━━━━━━━━━━━━━━━━
            </p>
            <p style="margin-top: 8px; font-size: 9px; color: #bbb;">
                Cetak: {{ now()->format('d/m/Y H:i:s') }}
            </p>
        </div>
    </div>

    <!-- Back Link (Screen Only) -->
    <div class="back-link" style="display: none;" class="screen-only">
        <a href="{{ route('home') }}">← Kembali ke Beranda</a>
    </div>

    <script>
        // Auto hide screen elements when printing
        window.addEventListener('beforeprint', function() {
            document.querySelector('.screen-only').style.display = 'none';
            document.querySelector('.back-link').style.display = 'none';
        });

        window.addEventListener('afterprint', function() {
            document.querySelector('.screen-only').style.display = 'block';
            document.querySelector('.back-link').style.display = 'block';
        });
    </script>
</body>
</html>
