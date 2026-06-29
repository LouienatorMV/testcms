
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        .product-added {
            margin-top: 4em;
        }

        .product-added table td {
            padding: 0.5em;
        }

        .product-added {
            margin-bottom: 2em;
        }

    </style>
</head>
<body>
    <h1>Add product</h1>

    

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf
    @if(session('success'))
        <script>
            alert(@json(session('Added successfully!')));
        </script>
    @endif
    @error('product_name')
    <div style="color:red">{{ $message }}</div>
@enderror
    <input type="file" name="product_image">

    <label>Name:</label>
    <input type="text" name="product_name" placeholder="Product Name" required>

    <label>Description:</label>
    <textarea name="product_description" placeholder="Product Description"></textarea>

    <label>Price:</label>
    <input type="number" name="price" placeholder="Price" step="0.01" required>

    <label>Performance:</label>
    <input type="number" name="product_performance" placeholder="Performance" step="0.1" min="0" max="10">

    <label>Control:</label>
    <input type="number" name="product_control" placeholder="Control" step="0.1" min="0" max="10">

    <label>Spin:</label>
    <input type="number" name="product_spin" placeholder="Spin" step="0.1" min="0" max="10">
    <button type="submit">Add</button>
</form>




<div class="product-added">
    <h4>Available Products</h4>    
    
    @if ( $products->isNotEmpty() )
        <table>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th></th> 
            </tr>
            @foreach ( $products as $product )
                <tr>
                    <td><img src="{{ asset('images/' . $product->product_image) }}" height="40" width="40" alt=""></td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->price }}</td>
                    <td><a href="{{ route('edit', $product->id) }}">Edit</a></td>
                    <td>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    @else
        <p>There's no product added</p>
    @endif
    

</div>

</body>
</html>