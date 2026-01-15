<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 100%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .content { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Product Details</h1>
        </div>
        <div class="content">
            <p><strong>Product Name:</strong> {{ $product->name }}</p>
            <p><strong>Product Description:</strong> {{ $product->description }}</p>
            <h2>Brands</h2>
            <table>
                <thead>
                    <tr>
                        <th>Brand Name</th>
                        <th>Brand Image</th>
                        <th>Brand Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->brands as $brand)
                    <tr>
                        <td>{{ $brand->name }}</td>
                        <td><img src="{{ storage_path('app/public/' . $brand->image) }}" alt="{{ $brand->name }}" width="100"></td>
                        <td>{{ $brand->price }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <h3>Total Price: {{ $totalPrice }}</h3>
        </div>
    </div>
</body>
</html>
