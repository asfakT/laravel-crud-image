@extends('layouts.app')

@section('main')
<div class="container mt-3">c
    <div class="row justify-content-center">

        <div class="col-sm-8">
            <div class="card mt-3 p-3">
                <h5 class="mb-3 text-muted">Edit Product {{ $product->name }}</h5>
                <form method="POST" action="/products/{{ $product->id }}/update" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name',$product->name )}}">
                        @if($errors->has('name'))
                        <span class="text-danger"> {{ $errors->first('name') }} </span>
                        @endif

                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description"
                            rows="5"
                            class="form-control">{{ old('description', $product->description) }}</textarea>

                        @if($errors->has('description'))
                        <span class="text-danger">{{ $errors->first('description') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label>Price</label><br>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">
                        @if($errors->has('price'))
                        <span class="text-danger"> {{ $errors->first('price') }} </span>
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">

                        @if($product->image)
                        <div class="mt-2">
                            <img src="/products/{{ $product->image }}" width="100">
                        </div>
                        @endif

                        @if($errors->has('image'))
                        <span class="text-danger">{{ $errors->first('image') }}</span>
                        @endif
                    </div>
                    <div>

                        <button type="submit" class="btn btn-dark mt-2">
                            Update
                        </button>
                        <a href="/" class="btn btn-primary mt-2">
                            Back
                        </a>

                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection