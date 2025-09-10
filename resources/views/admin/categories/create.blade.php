@extends('admin.master')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Add new Category</h1>
@if (session()->has('msg'))

<div class="alert alert-{{ session('type') }} alert-dismissible fade show" role="alert">
    {{ session('msg') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
  </div>

@endif
<form action="{{ route('admin.categories.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    @include('admin.categories._form')
    <button class="btn btn-success"><i class="fas fa-save"></i> Add</button>

</form>


@endsection

@section('title','Dashboard')
@section('js')
<script>
    function showImage(e){
        const[file] = e.target.files
        if(file){
            preview.src = URL.createObjectURL(file)
        }
    }
</script>
