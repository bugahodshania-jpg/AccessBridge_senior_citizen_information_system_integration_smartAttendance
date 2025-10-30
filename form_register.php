<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
        background: url("back10.png") no-repeat center center fixed; 
        background-size: cover; 
    }
    .form-label {
      font-weight: 700;
    }
</style>
</head>
<body class="bg-light">
  <div class="container my-5">
    <h1 style="color: white;" class="mb-4">User Registration</h1>
    <h4 style="color: white;" class="mb-4">Create Account</h4>
    <a style href="form_senior_data.php">!Proceed to Personal Information Registration form</a><br><br>

    <form action="register_backend.php" method="POST">
      <div class="card mb-4">
        <div class="card-body row g-3">
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="confirm_password" required>
          </div>
        </div>
      </div>
      
      <div class="text-end">
        <button style="background-color: rgb(242, 242, 247);color: black; width: 200px; height: 50px; border-color: aliceblue; font-weight: 600;" type="submit" class="btn btn-primary">Register</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
