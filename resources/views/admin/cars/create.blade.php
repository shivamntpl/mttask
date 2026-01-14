<form method="POST" enctype="multipart/form-data"
 action="{{route('car.store') }}">
@csrf
<input class="form-control mb-2" name="name" placeholder="Car Name"
 value="{{ $car->name ?? '' }}">

<select name="type" class="form-control mb-2">
<option value="">Select Type</option>
<option value="most">Most Searched</option>
<option value="latest">Latest</option>
</select>

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-primary">
Save 
</button>
</form>
