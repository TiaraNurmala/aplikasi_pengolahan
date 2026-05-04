<!DOCTYPE html>
<html lang="en">

<head>
  <title>Login | Mantis Admin</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="icon" href="../assets/images/favicon.svg" type="image/x-icon">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">

  <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css">
  <link rel="stylesheet" href="../assets/fonts/feather.css">
  <link rel="stylesheet" href="../assets/fonts/fontawesome.css">
  <link rel="stylesheet" href="../assets/fonts/material.css">

  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/style-preset.css">
</head>

<body>

<div class="auth-main">
  <div class="auth-wrapper v3">
    <div class="auth-form">
      <div class="auth-header text-center mb-4">
        <h3>LOGIN</h3>
      </div>
      <div class="card">
        <div class="card-body">

          {{-- ERROR --}}
          @if(session('error'))
              <div class="alert alert-danger">
                  {{ session('error') }}
              </div>
          @endif

          {{-- FORM LOGIN --}}
          <form method="POST" action="/login">
              @csrf

              <div class="form-group mb-3">
                <label>Email Address</label>
                <input type="email" class="form-control" name="email" placeholder="Email" required>
              </div>

              <div class="form-group mb-3">
                <label>Password</label>
                <input type="password" class="form-control" name="password" placeholder="Password" required>
              </div>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary">
                  Login
                </button>
              </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="../assets/js/plugins/bootstrap.min.js"></script>

</body>
</html>
