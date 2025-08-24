  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <h4> REGISTRATION Details</h4>
   <div class="d-flex justify-content-end mb-6">
     <a href="{{route('crud.create')}}" class="btn btn-secondary">Add</a>
    </div>
<table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Phone</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
       @foreach ( $cruds as $crud)
        <tr>
          <td>{{$crud->id}}</td>
          <td>{{$crud->name}}</td>
          <td>{{$crud->email}}</td>
          <td>{{$crud->phone}}</td>
            <td>
              <a href="" class="btn btn-info btn-sm">EMail Send</a>
                <a href="{{ route('crud.show', $crud->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('crud.edit', $crud->id) }}" class="btn btn-primary">Edit</a>
                <form action="{{ route('crud.destroy', $crud->id) }}" method="POST" onclick="return confirm('Are you sure you want to delete this record?')" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        <!-- Add more rows here -->
      </tbody>
    </table>
       {!! $cruds->links() !!}
