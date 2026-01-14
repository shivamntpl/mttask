<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Manage Cars</h4>
        <a href="{{ route('car.create') }}" class="btn btn-danger">
            + Add Car
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="120">Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th width="160" class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($cars as $c)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/images/car/'.$c->image) }}"
                                     class="img-thumbnail"
                                     style="width:100px;height:65px;object-fit:cover;">
                            </td>

                            <td class="fw-semibold">{{ $c->name }}</td>

                            <td>
                                <span class="badge 
                                    {{ $c->type=='most' ? 'bg-primary' : 'bg-success' }}">
                                    {{ ucfirst($c->type) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('car.edit',$c) }}"
                                   class="btn btn-outline-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('car.destroy',$c) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Delete this car?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No cars found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
