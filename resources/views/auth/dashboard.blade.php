<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <style>
    /* Sidebar styles */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100%;
      background-color: #343a40;
      padding-top: 50px;
    }

    .sidebar ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
    }

    .sidebar ul li {
      padding: 8px 16px;
      color: #ffffff;
      cursor: pointer;
    }

    .sidebar ul li:hover {
      background-color: #495057;
    }

    /* Content area styles */
    .content {
      margin-left: 250px;
      padding: 20px;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <ul>
      <li>Dashboard</li>
      <li>customer</li>
      <li>Posts</li>
      <li>Settings</li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="content">
    <h2>Welcome to Admin Panel Dashboard</h2>
    <p>This is a simple admin panel dashboard.</p>
    <a href="{{ route('logout') }}" class="btn btn-primary text-center">logout</a> 
  </div>

  <!-- Bootstrap JS (optional) -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
