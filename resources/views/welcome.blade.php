<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Page</title>
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('/img/techerudite_cover.jpg'); /* Add your image path here */
      background-size: cover;
      background-position: center;
      height: 100vh; /* Set the height to cover the entire viewport */
    }
    .jumbotron {
      background-color: rgba(255, 255, 255, 0.7); /* Add a semi-transparent background color to make the text readable */
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    
      {{-- <h1 class="display-4">Welcome to Our Website!</h1> --}}
      {{-- <p class="lead">This is a simple welcome page.</p> --}}
      <hr class="my-4">
      <p>Please choose one of the following options:</p>
      <div class="row">
        <div class="col-md-6 mb-3">
          <a href="{{ route('customer.register')}}" class="btn btn-primary btn-lg btn-block">Customer Register</a>
        </div>
        <div class="col-md-6">
          <a href="{{ route('admin.register')}}" class="btn btn-secondary btn-lg btn-block">Admin Register</a>
        </div>
        <div class="col-md-6">
          <a href="{{ route('admin.login')}}" class="btn btn-success btn-lg btn-block">Login</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
