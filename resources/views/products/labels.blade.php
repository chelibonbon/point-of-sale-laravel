<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Labels - POS System</title>
    <style>
        @page {
            margin: 5mm;
            size: A4;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            background: white;
        }
        
        .label-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2mm;
            width: 100%;
        }
        
        .label-item {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: center;
            page-break-inside: avoid;
            background: white;
            box-sizing: border-box;
            height: 30mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        
        .product-name {
            font-weight: bold;
            font-size: 8px;
            margin-bottom: 1px;
            line-height: 1.0;
            max-height: 16px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            text-transform: uppercase;
        }
        
        .barcode-section {
            margin: 2px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .barcode-image {
            max-width: 100%;
            height: 15px !important;
            margin-bottom: 1px;
        }
        
        .barcode-code {
            font-size: 7px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #000;
            letter-spacing: 0.3px;
            margin-bottom: 1px;
        }
        
        .product-price {
            font-size: 9px;
            font-weight: bold;
            color: #000;
        }
        
        .no-print {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .no-print button {
            padding: 10px 20px;
            margin-right: 10px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .no-print button:hover {
            background: #f0f0f0;
        }
        
        .print-info {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                padding: 0;
                margin: 0;
            }
            
            .label-item {
                border: 1px solid #ccc;
            }
            
            .label-container {
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div class="print-info">
            <strong>📋 Print Preview - Barcode Labels</strong><br>
            Total Labels: {{ $totalLabels ?? count($productsToPrint) }}
        </div>
        <button onclick="window.print()">
            🖨️ Print Labels
        </button>
        <button onclick="window.close()">
            ❌ Close
        </button>
        <button onclick="window.location.reload()">
            🔄 Refresh
        </button>
    </div>

    <div class="label-container">
        @php
            $totalLabels = 0;
        @endphp
        @foreach($productsToPrint as $item)
            @for($i = 0; $i < $item['qty']; $i++)
                @php
                    $totalLabels++;
                @endphp
                <div class="label-item">
                    <!-- Product Name -->
                    <div class="product-name">{{ Str::upper(Str::limit($item['product']->name, 20)) }}</div>
                    
                    <!-- Barcode Section -->
                    <div class="barcode-section">
                        @php
                            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                            $barcodeData = $generator->getBarcode($item['product']->barcode, $generator::TYPE_CODE_128);
                            $base64 = base64_encode($barcodeData);
                        @endphp
                        <img src="data:image/png;base64,{{ $base64 }}" alt="barcode" class="barcode-image">
                        <div class="barcode-code">{{ $item['product']->barcode }}</div>
                    </div>
                    
                    <!-- Product Price -->
                    <div class="product-price">Rp {{ number_format($item['product']->price, 0, ',', '.') }}</div>
                </div>
            @endfor
        @endforeach
    </div>

    <script>
        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            if (e.key === 'Escape') {
                window.close();
            }
        });
    </script>
</body>
</html>
