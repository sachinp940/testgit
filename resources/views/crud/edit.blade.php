<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Example</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4">
    <h2 class="mb-4">Registration Form</h2>
    <div class="d-flex justify-content-end mb-4">
     <a href="#" class="btn btn-secondary">Back</a>
    </div>
    <form action="{{ route('crud.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="inputName" class="form-label">Name</label>
                <input type="text" class="form-control"name="name" value="{{$crud->name}}" id="inputName" placeholder="Enter name">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="inputName" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="{{$crud->email}}" id="inputName" placeholder="Enter name">
            </div>
        </div>
       @If(isset($crud->password))
         <div class="row">
            <div class="col-md-6 mb-3">
            <label for="inputName" class="form-label">password</label>
            <input type="text" class="form-control" name="password" id="inputName" placeholder="Enter name">
            </div>
        </div>
        @endif

        <div class="row">
        <div class="col-md-6 mb-3">
            <label for="inputName" class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone" value="{{$crud->phone}}" id="inputName" placeholder="Enter name">
        </div>
        </div>

      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="exampleCheck1">
        <label class="form-check-label" for="exampleCheck1">Check me out</label>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>

  <!-- Bootstrap JS Bundle (with Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
