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
                <form action="{{route('addcategory')}}" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="c_name">Category Name</label>
                <input type="text" name="c_name" id="c_name" class="form-control @error('c_name') has-error @enderror" value="{{old('c_name')}}" placeholder="Enter Category Name">
                        @error('c_name')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="c_image">Category Image</label>
                        <input type="file" name="c_image" id="c_image" accept=".png,.jpeg,.jpg" class="form-control @error('c_image') has-error @enderror">
                        @error('c_image')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        @csrf
                        <button type="submit" class="btn btn-primary" id="Submitbtn">Submit</button>
                    </div>
                </form>
            </div>
            <div class="col-md-8">
                <form action="" method="GET">
                    <input type="text" class="form-control" name="search_query" value="{{$search_query}}" placeholder="Search category">
                    <button class="btn btn-primary" style="margin:10px;" id="searchStudentbtn">
                            Search
                    </button>
                </form>
                <table id="table" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S no.</th>
                            <th>Category Name</th>
                            <th style="width:120px; text-align:center;">Image</th>
                            <th style="text-align:center; width:75px;">Action</th>
                            <th style="text-align:center; width:75px;">View Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->c_name }}</td>
                                <td>
                                    <img src="{{ '/'.$category->c_image }}" style="width:100px;">
                                </td>
                                <td>
                                    <!-- Query parameter /url?id=1
                                    Route parameter /url/1 -->
                                <a href="/editcategory/{{ $category->id }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <button type="button" class="btn btn-danger" style="margin-top:10px;" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                    Delete
                                </button>
                                    <div class="modal fade"
                                        id="deleteCategoryModal{{ $category->id }}"
                                        tabindex="-1"
                                        aria-labelledby="deleteCategoryLabel{{ $category->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteCategoryLabel{{ $category->id }}">
                                                        Delete Confirmation
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    Are you sure you want to delete?
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>

                                                    <form action="{{ route('deletecategory', $category->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">
                                                            Confirm Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="/viewcategory/{{ $category->id }}" class="btn btn-info">
                                    View
                                </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-danger">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>


@endsection
