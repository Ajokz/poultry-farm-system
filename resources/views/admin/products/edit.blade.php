<h2>Edit Product</h2>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $product->name }}"><br>
    <input type="text" name="category" value="{{ $product->category }}"><br>
    <input type="number" name="price" value="{{ $product->price }}"><br>
    <input type="number" name="quantity_available" value="{{ $product->quantity_available }}"><br>
    <textarea name="description">{{ $product->description }}</textarea><br>
    <input type="file" name="image"><br>

    <button type="submit">Update</button>
</form>