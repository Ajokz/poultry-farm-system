@extends('layouts.admin')

@section('title', 'Add Product')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-plus me-2 text-primary"></i>Add New Product</h3>
                <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
            
            <div class="card p-4">
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Broiler Chicken">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required id="category">
                                <option value="">Select Category</option>
                                <option value="bird">Bird</option>
                                <option value="egg">Egg</option>
                                <option value="feed">Feed</option>
                                <option value="equipment">Equipment</option>
                                <option value="fish">Fish</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 bird-field" style="display:none;">
                            <label class="form-label fw-bold">Bird Type</label>
                            <select name="bird_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="chicken">Chicken</option>
                                <option value="turkey">Turkey</option>
                                <option value="duck">Duck</option>
                                <option value="quail">Quail</option>
                                <option value="guinea_fowl">Guinea Fowl</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 bird-field" style="display:none;">
                            <label class="form-label fw-bold">Age Category</label>
                            <select name="age_category" class="form-select">
                                <option value="">Select Age</option>
                                <option value="day_old">Day Old</option>
                                <option value="grower">Grower</option>
                                <option value="layer">Layer</option>
                                <option value="broiler">Broiler</option>
                                <option value="mature">Mature</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Price (N) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required placeholder="3500.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock_quantity" class="form-control" min="0" required value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                <option value="piece">Piece</option>
                                <option value="crate">Crate</option>
                                <option value="kg">Kilogram</option>
                                <option value="bag">Bag</option>
                                <option value="dozen">Dozen</option>
                                <option value="tray">Tray</option>
                                <option value="litre">Litre</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Optional. Max 2MB.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe the product..."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="is_available" class="form-check-input" id="is_available" value="1" checked>
                                <label class="form-check-label" for="is_available">Available for sale</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Product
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