<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cetak Barcode - {{ $product->name }}</title>
    <style>
        @page { margin: 0; padding: 10mm; size: auto; }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .label {
            text-align: center;
            width: 200px;
        }
        .label .name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .label .price {
            font-size: 12px;
            color: #555;
            margin-top: 4px;
        }
        .label .brand {
            font-size: 10px;
            color: #999;
            margin-top: 2px;
        }
        .label svg {
            max-width: 100%;
            height: auto;
        }
        @media print {
            body { margin: 0; padding: 10mm; }
            .label { page-break-after: always; }
        }
    </style>
</head>
<body>
    <div class="label">
        <div class="name">{{ $product->name }}</div>
        <div>
            {!! (new \Picqer\Barcode\BarcodeGeneratorSVG)->getBarcode($product->barcode, \Picqer\Barcode\BarcodeGeneratorSVG::TYPE_CODE_128, 2, 50) !!}
        </div>
        <div class="price">Rp {{ number_format($product->price_retail, 0, ',', '.') }}</div>
        <div class="brand">AMEDA</div>
    </div>
    <script>
        window.print();
        window.onafterprint = function() { window.close(); };
        setTimeout(function() { window.close(); }, 1000);
    </script>
</body>
</html>
