  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2>Details of ID: {{ $crud->id }}</h2>

    <table class="table table-bordered">
        <tr>
            <th>Name</th>
            <td>{{ $crud->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $crud->email }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $crud->phone }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $crud->created_at }}</td>
        </tr>
    </table>

    <a href="{{ route('crud.index') }}" class="btn btn-secondary">Back to List</a>
</div>
