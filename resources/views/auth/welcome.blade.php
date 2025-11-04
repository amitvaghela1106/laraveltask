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
    
      <div class="row pt-5 mt-5">
        <h1 class="text-primary">Welcome to the site </h1>
      </div>
      <div>
       <a href="{{ route('logout') }}" class="btn btn-primary text-center">logout</a> 
      </div>
    </div>
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
