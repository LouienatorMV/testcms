<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Product</title>

    <style>
        .edit-wrap__forms form {
            max-width: 400px;
            display: flex;
            row-gap: 1em;
            flex-direction: column;
        }
        
        .edit-wrap__forms form input,
        .edit-wrap__forms form textarea {
            padding: 0.4em;
        }

        .edit-wrap__forms form textarea {
            height: 100px;
            resize: none;
        }

        .edit-wrap__submit button {
            padding: 0.4em 0.8em;
            font-weight: 700;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    
   <div class="edit-wrap">
    <h1>Edit product</h1>

    <div class="edit-wrap__forms">
        @if(session('success'))
            <script>
                alert("Product updated successfully!");
            </script>
        @endif
        <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="file" name="product_image">

            <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}">

            <textarea name="product_description">{{ old('product_description', $product->product_description) }}</textarea>

            <input type="text" name="price" value="{{ old('price', $product->price) }}">

            <input type="text" name="product_performance" value="{{ old('product_performance', $product->product_performance) }}">

            <input type="text" name="product_control" value="{{ old('product_control', $product->product_control) }}">

            <input type="text" name="product_spin" value="{{ old('product_spin', $product->product_spin) }}">

            <div class="edit-wrap__submit">
                <button type="submit">Update</button>
                <a href="{{ route('add') }}">Back</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>