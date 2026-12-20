@extends('shared._Layout')
@section('title')
    Manage Category
@endsection
@section('body')

<div class="card mt-5">    
    <div class="card-body">
        <!-- <h5 class="card-title">Card title</h5> -->
        <div class="row mt-3">
            <div class="col-md-4">
                <form action="{{route('updatecategory')}}" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="c_name">Category Name</label>
                <input type="text" name="c_name" id="c_name" class="form-control @error('c_name') has-error @enderror" value="{{$category->c_name}}" placeholder="Enter Category Name">
                        @error('c_name')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="c_image">Change Image</label>
                        <input type="file" name="c_image" id="c_image" accept=".png,.jpeg,.jpg" class="form-control @error('c_image') has-error @enderror">
                        @error('c_image')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="current_image">Current Image</label>                       
                        <img src="{{'/'.$category->c_image}}" alt="" style="width:100px;">
                        
                    </div>

                    <div class="form-group mt-3">
                        @csrf
                        <input type="hidden" name="id" value="{{$category->id}}">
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
