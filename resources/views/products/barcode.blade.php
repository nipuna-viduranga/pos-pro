<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barcode — {{ $product->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; padding: 30px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { font-size: 20px; font-weight: 700; }
        .print-controls { display: flex; gap: 10px; }
        .btn { padding: 9px 18px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background: #6366f1; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }

        .label-options { background: #fff; padding: 20px; border-radius: 16px; margin-bottom: 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end; }
        .label-options label { font-size: 12px; font-weight: 600; color: #64748b; display: block; margin-bottom: 4px; }
        .label-options input, .label-options select { border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px 10px; font-size: 13px; }

        .labels-container { display: flex; flex-wrap: wrap; gap: 10px; }
        .barcode-label {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
            display: inline-block;
        }

        .label-name { font-size: 10px; font-weight: 700; margin-bottom: 4px; max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .label-price { font-size: 14px; font-weight: 800; color: #6366f1; margin-top: 4px; }
        .label-sku { font-size: 9px; color: #94a3b8; margin-top: 2px; }

        @media print {
            body { background: #fff; padding: 0; }
            .page-header, .label-options { display: none; }
            .barcode-label { border: 1px solid #000; break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h1><i>Barcode Label — {{ $product->name }}</i></h1>
        <div class="print-controls">
            <a href="{{ route('products.show', $product) }}" class="btn btn-secondary" style="text-decoration: none;">← Back</a>
            <button class="btn btn-primary" onclick="window.print()">🖨️ Print Labels</button>
        </div>
    </div>

    <div class="label-options">
        <div>
            <label>Number of Labels</label>
            <input type="number" id="labelCount" value="6" min="1" max="100" onchange="renderLabels()">
        </div>
        <div>
            <label>Label Size</label>
            <select id="labelSize" onchange="renderLabels()">
                <option value="small">Small (58mm)</option>
                <option value="medium" selected>Medium (80mm)</option>
                <option value="large">Large (A6)</option>
            </select>
        </div>
        <div>
            <label>Show Price</label>
            <input type="checkbox" id="showPrice" checked onchange="renderLabels()" style="width: 18px; height: 18px; accent-color: #6366f1;">
        </div>
    </div>

    <div class="labels-container" id="labelsContainer"></div>

    <script>
    const product = {
        name: "{{ addslashes($product->name) }}",
        price: "{{ currency() }}{{ number_format($product->selling_price, 2) }}",
        barcode: "{{ $product->barcode ?? $product->sku }}",
        sku: "{{ $product->sku }}"
    };

    const sizes = {
        small:  { width: 150, height: 80 },
        medium: { width: 200, height: 100 },
        large:  { width: 260, height: 130 },
    };

    function renderLabels() {
        const count = parseInt(document.getElementById('labelCount').value) || 1;
        const size  = document.getElementById('labelSize').value;
        const showPrice = document.getElementById('showPrice').checked;
        const { width, height } = sizes[size];
        const container = document.getElementById('labelsContainer');
        container.innerHTML = '';

        for (let i = 0; i < count; i++) {
            const div = document.createElement('div');
            div.className = 'barcode-label';
            div.style.width = width + 'px';

            const nameEl = document.createElement('div');
            nameEl.className = 'label-name';
            nameEl.style.maxWidth = (width - 20) + 'px';
            nameEl.textContent = product.name;

            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.id = 'barcode-' + i;

            const skuEl = document.createElement('div');
            skuEl.className = 'label-sku';
            skuEl.textContent = product.sku;

            div.appendChild(nameEl);
            div.appendChild(svg);
            if (showPrice) {
                const priceEl = document.createElement('div');
                priceEl.className = 'label-price';
                priceEl.textContent = product.price;
                div.appendChild(priceEl);
            }
            div.appendChild(skuEl);
            container.appendChild(div);

            const barcodeValue = product.barcode || product.sku || ('P' + i);
            try {
                JsBarcode('#barcode-' + i, barcodeValue, {
                    format: 'CODE128',
                    width: 1.5,
                    height: Math.floor(height * 0.4),
                    displayValue: true,
                    fontSize: 9,
                    margin: 2,
                });
            } catch(e) {
                // Barcode might be invalid EAN/etc
                JsBarcode('#barcode-' + i, 'INVALID', { format: 'CODE128', width: 1.5, height: 40 });
            }
        }
    }
    renderLabels();
    </script>
</body>
</html>
