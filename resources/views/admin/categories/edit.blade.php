@extends('admin.master')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Edit Category</h1>
@if (session()->has('msg'))

<div class="alert alert-{{ session('type') }} alert-dismissible fade show" role="alert">
    {{ session('msg') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
  </div>

@endif
<form action="{{ route('admin.categories.update', $category->id) }}" method="post" >
    @csrf
    @method('put')
    @include('admin.categories._form')
    <button class="btn btn-info"><i class="fas fa-save"></i> Update</button>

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
