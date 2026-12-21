@extends('layouts.app')

@section('title', 'Category')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col">
                <h2 class="fw-light mb-3">
                    Categories
                </h2>

                <!-- form -->
                 <div class="mb-3">
                    <form action="{{route('admin.categories.store')}}" method="post">
                        @csrf
                        <div class="row gx-2">
                            <div class="col">
                                <input type="text" name="name" maxlength="50" placeholder="Add a new category here..."class="form-control" required autofocus>
                            </div>
                            <div class="col-auto">
                                <button type="submit" name="btn_add" class="btn btn-info w-100 fw-bold">
                                     <i class="fa-solid fa-plus"></i>Add
                                </button>
                               
                            </div>
                        </div>
                    </form>
                 </div>
                 
                <!-- Table -->
                 <table class="table table-sm align-middle text-center">
                    <thead class="table-info">
                        <tr>
                            <th>#</th>
                            <th>NAME</th>
                            <th>COUNT</th>
                            <th>LAST UPDATED</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($all_categories as $category)
                           <tr>
                                <td>{{$category->id}}</td>
                                <td>{{$category->name}}</td>
                                <td>{{$category->categoryPosts->count()}}</td>
                                <td>{{$category->updated_at}}</td>
                                <td>
                                        <button name="btn_edit" type="button" class="btn btn-outline-warning border-0" data-bs-toggle="modal"
                                            data-bs-target="#edit-category-{{ $category->id }}"> 
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>

                                        <button name="btn_delete" type="button" class="btn btn-outline-danger border-0" data-bs-toggle="modal"
                                            data-bs-target="#delete-category-{{ $category->id }}"> 
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                </td>
                            </tr> 
                            @include('admin.categories.modals.edit')
                            @include('admin.categories.modals.delete')
                        @endforeach
                        <tr>
                            <td></td>
                            <td>Uncategorized<br><span class="text-secondary">Hidden posts are not included</span></td>
                            <td>{{$uncategorized_count}}</td>
                        </tr>
            
                        
                    </tbody>
                    
                 </table>
            </div>
        </div>
    </div>
@endsection