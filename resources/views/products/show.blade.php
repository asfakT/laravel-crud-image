@extends('layouts.app')

@section('main')

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">

                    <div class="row align-items-center g-5">

                        <!-- Image (larger) -->
                        <div class="col-md-5 text-center">
                            @if($product->image)
                                <img src="/products/{{ $product->image }}"
                                     class="img-fluid rounded-4 border"
                                     style="max-height: 580px; object-fit: contain;"
                                     alt="{{ $product->name }}">
                            @else
                                <div class="text-muted fst-italic">No Image</div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="col-md-7">
                            <h2 class="fw-semibold mb-3">
                                {{ $product->name }}
                            </h2>

                            <p class="text-muted lh-lg">
                                {{ $product->description }}
                            </p>

                            <div class="d-flex align-items-center mt-3">
                                <span class="text-secondary me-2">Price:</span>
                                <span class="fs-4 fw-bold">
                                    {{ $product->price }}
                                </span>
                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <a href="/products/{{ $product->id }}/edit"
                                   class="btn btn-primary btn-sm px-3">
                                    Edit
                                </a>

                                <a href="/"
                                   class="btn btn-outline-secondary btn-sm px-3">
                                    Back to List
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
