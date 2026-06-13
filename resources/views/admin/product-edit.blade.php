@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-edit me-2 text-primary"></i>Edit Product</h3>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
            
            <div class="card p-4">
                <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name', $product->name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required id="category">
                                <option value="bird" {{ $product->category == 'bird' ? 'selected' : '' }}>Bird</option>
                                <option value="egg" {{ $product->category == 'egg' ? 'selected' : '' }}>Egg</option>
                                <option value="feed" {{ $product->category == 'feed' ? 'selected' : '' }}>Feed</option>
                                <option value="equipment" {{ $product->category == 'equipment' ? 'selected' : '' }}>Equipment</option>
                                <option value="fish" {{ $product->category == 'fish' ? 'selected' : '' }}>Fish</option>
                                <option value="other" {{ $product->category == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 bird-field" style="{{ $product->category == 'bird' ? '' : 'display:none;' }}">
                            <label class="form-label fw-bold">Bird Type</label>
                            <select name="bird_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="chicken" {{ $product->bird_type == 'chicken' ? 'selected' : '' }}>Chicken</option>
                                <option value="turkey" {{ $product->bird_type == 'turkey' ? 'selected' : '' }}>Turkey</option>
                                <option value="duck" {{ $product->bird_type == 'duck' ? 'selected' : '' }}>Duck</option>
                                <option value="quail" {{ $product->bird_type == 'quail' ? 'selected' : '' }}>Quail</option>
                                <option value="guinea_fowl" {{ $product->bird_type == 'guinea_fowl' ? 'selected' : '' }}>Guinea Fowl</option>
                                <option value="other" {{ $product->bird_type == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 bird-field" style="{{ $product->category == 'bird' ? '' : 'display:none;' }}">
                            <label class="form-label fw-bold">Age Category</label>
                            <select name="age_category" class="form-select">
                                <option value="">Select Age</option>
                                <option value="day_old" {{ $product->age_category == 'day_old' ? 'selected' : '' }}>Day Old</option>
                                <option value="grower" {{ $product->age_category == 'grower' ? 'selected' : '' }}>Grower</option>
                                <option value="layer" {{ $product->age_category == 'layer' ? 'selected' : '' }}>Layer</option>
                                <option value="broiler" {{ $product->age_category == 'broiler' ? 'selected' : '' }}>Broiler</option>
                                <option value="mature" {{ $product->age_category == 'mature' ? 'selected' : '' }}>Mature</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Price (N) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required value="{{ old('price', $product->price) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock_quantity" class="form-control" min="0" required value="{{ old('stock_quantity', $product->stock_quantity) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                <option value="piece" {{ $product->unit == 'piece' ? 'selected' : '' }}>Piece</option>
                                <option value="crate" {{ $product->unit == 'crate' ? 'selected' : '' }}>Crate</option>
                                <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Kilogram</option>
                                <option value="bag" {{ $product->unit == 'bag' ? 'selected' : '' }}>Bag</option>
                                <option value="dozen" {{ $product->unit == 'dozen' ? 'selected' : '' }}>Dozen</option>
                                <option value="tray" {{ $product->unit == 'tray' ? 'selected' : '' }}>Tray</option>
                                <option value="litre" {{ $product->unit == 'litre' ? 'selected' : '' }}>Litre</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @if($product->image)
                            <small class="text-muted">Current: <a href="{{ asset('storage/' . $product->image) }}" target="_blank">View Image</a></small>
                            @endif
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="is_available" class="form-check-input" id="is_available" value="1" {{ $product->is_available ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_available">Available for sale</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Update Product
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.getElementById('category').addEventListener('change', function() {
    const birdFields = document.querySelectorAll('.bird-field');
    if (this.value === 'bird') {
        birdFields.forEach(f => f.style.display = 'block');
    } else {
        birdFields.forEach(f => f.style.display = 'none');
    }
});
</script>
@endsection
@endsection