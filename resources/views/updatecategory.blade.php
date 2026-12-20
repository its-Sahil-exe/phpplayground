@extends('shared._Layout')

@section('title')
    Manage Category
@endsection

@section('body')
<div class="card mt-5">
    <div class="card-body">
        <div class="row mt-3">
            <div class="col-md-4">
                <form
                    action="{{ route('updatecategory', $category->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="form-group">
                        <label for="c_name">Category Name</label>
                        <input
                            type="text"
                            name="c_name"
                            id="c_name"
                            class="form-control @error('c_name') is-invalid @enderror"
                            value="{{ old('c_name', $category->c_name) }}"
                            placeholder="Enter Category Name"
                        >

                        @error('c_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-3">
                        <label for="c_image">Change Image</label>
                        <input
                            type="file"
                            name="c_image"
                            id="c_image"
                            accept=".png,.jpeg,.jpg"
                            class="form-control @error('c_image') is-invalid @enderror"
                        >

                        @error('c_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mt-3">
                        <label>Current Image</label><br>
                        <img
                            src="{{ asset($category->c_image) }}"
                            alt="{{ $category->c_name }}"
                            style="width:100px;"
                        >
                    </div>

                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>

                        <a href="{{ route('category') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            <div class="col-md-8"></div>
        </div>
    </div>
</div>
@endsection