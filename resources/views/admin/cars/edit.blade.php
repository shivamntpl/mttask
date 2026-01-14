<form method="POST" enctype="multipart/form-data" action="{{ route('car.update', $car->id)}}" class="row g-3 needs-validation" novalidate>
    @csrf
    @method('PUT')

    <div class="col-md-6">
        <label for="name" class="form-label">Car Name</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter car name" value="{{ $car->name ?? '' }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="type" class="form-label">Car Type</label>
        <select name="type" id="type" class="form-select" required>
            <option value="">Select type</option>
            <option value="most" {{ ($car->type ?? '') == 'most' ? 'selected' : '' }}>Most Searched</option>
            <option value="latest" {{ ($car->type ?? '') == 'latest' ? 'selected' : '' }}>Latest</option>
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="image" class="form-label">Car Image</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*" {{ !isset($car) ? 'required' : '' }}>
        @if(isset($car) && $car->image)
            <div class="mt-2">
                <img src="{{ asset('uploads/car/' . $car->image) }}" alt="Current car image" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
            </div>
        @endif
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary btn-lg">
            Update
        </button>
    </div>
</form>
