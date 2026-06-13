<h2>Add Product</h2>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Product Name"><br>
    <input type="text" name="category" placeholder="Category"><br>
    <input type="number" name="price" placeholder="Price"><br>
    <input type="number" name="quantity_available" placeholder="Quantity"><br>
    <textarea name="description"></textarea><br>
    <input type="file" name="image"><br>

    <button type="submit">Save</button>
</form>