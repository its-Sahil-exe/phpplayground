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
                <form action="{{route('addproduct')}}" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="P_name">Product Name</label>
                <input type="text" name="P_name" id="P_name" class="form-control @error('P_name') has-error @enderror" value="{{old('P_name')}}" placeholder="Enter Product Name">
                        @error('P_name')
                            <span style="color: red;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="P_image">Product Image</label>
                        <input type="file" name="P_image" id="P_image" accept=".png,.jpeg,.jpg" class="form-control @error('P_image') has-error @enderror">
                        @error('P_image')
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
                    <input type="text" class="form-control" name="search_querys" value="{{$search_query}}" placeholder="Search Product">
                    <button class="btn btn-primary" style="margin:10px;" id="searchStudentbtn">
                            Search
                    </button>
                </form>
                <table id="table" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S no.</th>
                            <th>Product Name</th>
                            <th style="width:120px; text-align:center;">Image</th>
                            <th style="text-align:center; width:75px;">Action</th>
                            <th style="text-align:center; width:75px;">View Product</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->P_name }}</td>
                                <td>
                                    <img src="{{ '/'.$product->P_image }}" style="width:100px;">
                                </td>
                                <td>
                                    <!-- Query parameter /url?id=1
                                    Route parameter /url/1 -->
                                <a href="/editproduct/{{ $product->id }}" class="btn btn-primary">
                                    Edit
                                </a>

                                <button type="button" class="btn btn-danger" style="margin-top:10px;" data-bs-toggle="modal" data-bs-target="#deleteProductModal{{ $product->id }}">
                                    Delete
                                </button>
                                    <div class="modal fade"
                                        id="deleteProductModal{{ $product->id }}"
                                        tabindex="-1"
                                        aria-labelledby="deleteProductLabel{{ $product->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteProductLabel{{ $product->id }}">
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

                                                    <form action="{{ route('deleteproduct', $product->id) }}"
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
                                    <a href="/viewproduct/{{ $product->id }}" class="btn btn-info">
                                    View
                                </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-danger">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>


@endsection
