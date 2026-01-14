<!DOCTYPE html>
<html>
<head>
    <title>Car Enquiry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-4 text-center">Car Enquiry Form</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST">
            @csrf

            <input class="form-control mb-3" name="name" placeholder="Name">
            <input class="form-control mb-3" name="phone" placeholder="Phone Number">
            <input class="form-control mb-3" name="email" placeholder="Email ID">
            <textarea class="form-control mb-3" name="address" placeholder="Address"></textarea>

            <label class="fw-bold">Select Car Type</label><br>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="car_type[]" value="Hatchback"> Hatchback
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="car_type[]" value="Sedan"> Sedan
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="car_type[]" value="SUV"> SUV
            </div>

            <button class="btn btn-danger w-100">Submit</button>
        </form>
    </div>
</div>

</body>
</html>
