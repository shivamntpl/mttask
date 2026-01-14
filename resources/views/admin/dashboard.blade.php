<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Admin Panel</h2>

    <h4 class="mt-4">Banners</h4>
    <a href="#" class="btn btn-success btn-sm">Add Banner</a>

    <table class="table mt-2">
        <tr><th>Image</th><th>Action</th></tr>
        @foreach($banners as $b)
        <tr>
            <td><img src="{{ asset('uploads/banner/'.$b->image) }}" width="120"></td>
            <td>
                <a class="btn btn-warning btn-sm">Edit</a>
                <a class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>

    <h4 class="mt-4">Cars</h4>
    <a href="#" class="btn btn-success btn-sm">Add Car</a>
     <table class="table mt-2">
        <tr><th>Image</th><th>Action</th></tr>
        @foreach($cars as $c)
        <tr>
            <td><img src="{{ asset('uploads/car/'.$c->image) }}" width="120"></td>
            <td>
                <a class="btn btn-warning btn-sm">Edit</a>
                <a class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
