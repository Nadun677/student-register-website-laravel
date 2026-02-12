<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="container">
   <form class="mt-5" action="{{ route('student.update', $student->id) }}"method="POST">
    @method('PUT')
     @csrf
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>


            @endforeach
        </ul>
    </div>
    @endif
  <div class="form-group">
    <label for="exampleInputEmail1">Student First Name</label>
    <input type="text" class="form-control" name="first_name" value="{{ $student->first_name }}" placeholder="Enter first name">
  </div>
    <div class="form-group">
    <label for="exampleInputEmail1">Student last Name</label>
    <input type="text" class="form-control" name="last_name" value="{{ $student->last_name }}" placeholder="Enter last name">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">Student Contact Number</label>
    <input type="number" class="form-control" name="contact_no" value="{{ $student->contact_no }} placeholder="Enter contact no">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">Student Address</label>
    <input type="text" class="form-control" name="address" value="{{ $student->address }}" placeholder="Enter address">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">Student Birth Day</label>
    <input type="text" class="form-control" name="birthday" value="{{ $student->birthday }}" placeholder="Enter birthday">
  </div>


  <button type="submit" class="btn btn-primary mt-3">Update</button>
</form>
</body>
</html>
