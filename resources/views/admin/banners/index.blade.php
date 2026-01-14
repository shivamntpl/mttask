
<h4>Main Banner</h4>
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="title" class="form-control mb-2"
 value="{{ $banner->title ?? '' }}" placeholder="Banner Title">

<input type="file" name="image" class="form-control mb-2">

@if(isset($banner->image))
<img src="{{ asset('storage/images/banner/'.$banner->image) }}" width="250">
@endif

<button class="btn btn-danger">
{{ $banner ? 'Update Banner' : 'Create Banner' }}
</button>

</form>

