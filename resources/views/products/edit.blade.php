@extends('layouts.app')

@section('content')
<h2 class="mb-4">កែប្រែព័ត៌មានទំនិញ</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">ឈ្មោះទំនិញ:</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">ប្រភេទ:</label>
        <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $product->category) }}">
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="qty" class="form-label">ចំនួន:</label>
        <input type="number" class="form-control @error('qty') is-invalid @enderror" id="qty" name="qty" value="{{ old('qty', $product->qty) }}">
        @error('qty')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">តម្លៃ:</label>
        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="current_image" class="form-label">រូបភាពបច្ចុប្បន្ន:</label><br>
        @if($product->image)
            <img src="{{ asset('images/'.$product->image) }}" class="img-thumbnail" width="100" alt="{{ $product->name }}"><br>
        @else
            <span>គ្មានរូបភាព</span><br>
        @endif
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">ជ្រើសរើសរូបភាពថ្មី (បើចង់ប្តូរ):</label>
        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">ធ្វើបច្ចុប្បន្នភាព</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">ត្រឡប់ក្រោយ</a>
</form>
@endsection
