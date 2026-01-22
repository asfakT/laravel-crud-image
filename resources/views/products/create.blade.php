@extends('layouts.app')

@section('main')
    <div class="container mt-3">
        <div class="row justify-content-center">

            <div class="col-sm-8">
                <div class="card mt-3 p-3">

                    <form method="POST" action="/products/store" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name')}}">
                            @if($errors->has('name'))
                            <span class="text-danger"> {{ $errors->first('name') }} </span>
                            @endif

                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" row="5" class="form-control" value="{{ old('description')}} "></textarea>
                            @if($errors->has('description'))
                            <span class="text-danger"> {{ $errors->first('description') }} </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Price</label><br>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}">
                            @if($errors->has('price'))
                            <span class="text-danger"> {{ $errors->first('price') }} </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" value="{{ old('image')}} ">
                            @if($errors->has('image'))
                            <span class="text-danger"> {{ $errors->first('image') }} </span>
                            @endif

                        </div>

                        <button type="submit" class="btn btn-dark mt-2">Submit</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection