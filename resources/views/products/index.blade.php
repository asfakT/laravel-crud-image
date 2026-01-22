@extends('layouts.app')

@section('main')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Product List</h1>
        <a href="/products/create" class="btn btn-dark btn-sm">New Product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width:60px;">#</th>
                        <th style="width:120px;">Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th style="width:120px;">Price</th>
                        <th style="width:100px;" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->index + 1 }} </td>

                        <td>
                            @if($product->image)
                            <img src="products/{{ $product->image }}" width="70" class="img-thumbnail">
                            @else
                            <span class="text-muted small">No Image</span>
                            @endif
                        </td>

                        <td class="fw-medium">
                            <a class="text-dark text-decoration-none"
                                href="/products/{{ $product->id }}/show">
                                {{ $product->name }}
                            </a>
                        </td>
                        <td class="text-muted small">
                            {{ $product->description }}
                        </td>

                        <td>{{ $product->price }}</td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/products/{{ $product->id }}/edit"
                                    class="btn btn-sm btn-primary">
                                    Edit
                                </a>

                                <form action="products/{{ $product->id }}/delete" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>


                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No products found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center align-items-center mt-4">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>
@endsection