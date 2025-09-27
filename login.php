<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #e6e6fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-custom {
      background-color: #6f42c1;
      color: white;
    }
    .btn-custom:hover {
      background-color: #5a32a3;
    }
  </style>
</head>
<body>
  <div class="card p-4" style="width: 400px;">
    <h3 class="text-center mb-4">Login</h3>
    <form action="fungsi.php?act=login" method="POST">
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn btn-custom w-100">Login Now</button>
    </form>
    <p class="text-center mt-3">
      Don’t have an account? <a href="register.php">Register Now</a>
    </p>
  </div>
</body>
</html>
