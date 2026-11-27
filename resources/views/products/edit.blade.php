
@extends('templates.layout')

@section('content')

<div class="container-fluid">

    <h3 class="mb-3">Edit Data Product</h3>

    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Form Edit Product</strong>
        </div>

        <div class="card-body">

            <form action="{{ route('products.update', $product->id) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- PRODUCT NAME -->
                <div class="mb-3">
                    <label class="form-label">Product Name</label>

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $product->name) }}"
                        required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- PRICE -->
                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                        name="price"
                        class="form-control"
                        value="{{ old('price', $product->price) }}"
                        min="0"
                        required>

                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- STOCK -->
                <div class="mb-3">
                    <label class="form-label">Stock</label>

                    <input type="number"
                        name="stock"
                        class="form-control"
                        value="{{ old('stock', $product->stock) }}"
                        min="0"
                        required>

                    @error('stock')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                        class="form-control"
                        rows="4"
                        required>{{ old('description', $product->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- OLD IMAGE -->
                <div class="mb-3">
                    <label class="form-label">Current Image</label>
                    <br>

                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            width="120"
                            height="120"
                            class="mb-2 rounded"
                            style="object-fit: cover;"
                            alt="Product Image">
                    @else
                        <p class="text-muted">
                            Gambar produk tidak ditemukan.
                        </p>
                    @endif
                </div>

                <!-- NEW IMAGE -->
                <div class="mb-3">
                    <label class="form-label">Ganti Foto Product</label>

                    <input type="file"
                        name="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/jpg,image/webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Update Product
                </button>

                <a href="{{ route('products.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
