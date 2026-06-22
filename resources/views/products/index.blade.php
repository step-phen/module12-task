<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop System - Product Import/Export</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 30px;
            color: #2c3e50;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        p.subtitle {
            color: #7f8c8d;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .alert-success { background:#e6f6ea; color:#1e7e34; border:1px solid #b5e3c2; }
        .alert-error   { background:#fdecea; color:#c0392b; border:1px solid #f6c6c1; }
        .alert-warning { background:#fff8e1; color:#8a6d3b; border:1px solid #f5e2a8; }
        .errors {
            background:#fdecea; color:#c0392b; border:1px solid #f6c6c1;
            padding: 12px 15px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;
        }
        .errors ul { margin: 0; padding-left: 18px; }

        .upload-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            border: 1px dashed #c9d3dc;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        input[type="file"] { flex: 1; }
        button, .btn {
            background-color: #2d6cdf;
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        button:hover, .btn:hover { background-color: #1f55b5; }
        .btn-export { background-color: #2c9e62; }
        .btn-export:hover { background-color: #237b4d; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #e1e6ea;
            padding: 8px 10px;
            text-align: left;
            font-size: 14px;
        }
        th { background-color: #2d6cdf; color: #fff; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .empty-row { text-align: center; color: #95a5a6; padding: 20px; }
        .toolbar { display:flex; justify-content: space-between; align-items: center; margin: 20px 0 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Shop Product System</h1>
        <p class="subtitle">Import, store, and export your product catalog (CSV / XLS / XLSX)</p>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Validation errors (e.g. wrong file type) --}}
        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Upload form --}}
        <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="upload-box">
                <input type="file" name="file" accept=".csv,.xls,.xlsx">
                <button type="submit">Import Products</button>
            </div>
        </form>

        <div class="toolbar">
            <strong>Product List</strong>
            <a href="{{ route('products.export') }}" class="btn btn-export">⬇ Export Products</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->category ?? '—' }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-row">No products yet. Import a file to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
