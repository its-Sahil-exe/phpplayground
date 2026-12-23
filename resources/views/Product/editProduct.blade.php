@extends('shared._Layout')
@section('title')
    Manage Product
@endsection
@section('body')

<div class="card mt-5">    
    <div class="card-body">
        <!-- <h5 class="card-title">Card title</h5> -->
        <div class="row mt-3">
            <div class="col-md-4">
                <form action="{{route('updateProduct')}}" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                <input type="text" name="product_name" id="product_name" class="form-control @error('product_name') has-error @enderror" value="{{$product->product_name}}" placeholder="Enter Product Name">
                        @error('product_name')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>  
                    <div class="form-group mt-3">
                        <label for="product_image">Change Image</label>
                        <input type="file" name="product_image" id="product_image" accept=".png,.jpeg,.jpg" class="form-control @error('product_image') has-error @enderror">
                        @error('product_image')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="product_price">Product Price</label>
                        <input type="number" name="product_price" id="product_price" class="form-control @error('product_price') has-error @enderror" value="{{$product->product_price}}" placeholder="Enter Product Price">
                        @error('product_price')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="product_description">Product Description</label>
                        <textarea name="product_description" id="product_description" class="form-control @error('product_description') has-error @enderror" placeholder="Enter Product Description">{{$product->product_description}}</textarea>
                        @error('product_description')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-3">
                        @csrf
                        <input type="hidden" name="id" value="{{$product->id}}">
                        <button type="submit" class="btn btn-primary" id="Submitbtn">Update</button>
                    </div>
                </form>
            </div>
            <div class="col-md-8">
               
            </div>
        </div>

        
    </div>
</div>


@endsection
