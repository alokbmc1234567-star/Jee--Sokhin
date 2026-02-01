@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">បញ្ជីទំនិញ</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">បញ្ចូលទំនិញថ្មី</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>រូបភាព</th>
                <th>ឈ្មោះទំនិញ</th>
                <th>ប្រភេទ</th>
                <th>ចំនួន</th>
                <th>តម្លៃ</th>
                <th>សកម្មភាព</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    @if($product->image)
                        <img src="{{ asset('images/'.$product->image) }}" class="img-thumbnail" width="60" alt="{{ $product->name }}">
                    @else
                        <span>គ្មានរូបភាព</span>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category }}</td>
                <td>{{ $product->qty }}</td>
               <td>{{ number_format($product->price, 0, '.', ',') }} ៛</td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-info text-white me-2">កែប្រែ</a>

                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('តើអ្នកពិតជាចង់លុបទំនិញនេះមែនទេ?')">លុប</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
