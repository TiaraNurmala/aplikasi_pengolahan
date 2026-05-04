<!DOCTYPE html>
<html lang="en">
<head>
  <title>Dashboard | Aplikasi Pengolahan SKKP</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">

  <style>
    body {
        background-color: #f5f6fa;
    }

    .pc-content {
        padding: 20px 25px;
    }

    .card {
        border-radius: 10px;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .pc-header {
        background: #fff;
        padding: 10px 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .user-avtar {
        width: 35px;
        border-radius: 50%;
    }

    .pc-footer {
        background: #fff;
        padding: 10px 0;
        margin-top: 20px;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>
  @include('layouts.sidebar')
  <header class="pc-header">
    <div class="d-flex justify-content-end align-items-center">
      <div class="dropdown">
        <a class="d-flex align-items-center gap-2 text-decoration-none" data-bs-toggle="dropdown">
          <img src="{{ asset('assets/images/user/avatar-2.jpg') }}" class="user-avtar">
          <span class="fw-semibold">Petugas</span>
        </a>
      </div>
    </div>
  </header>
  <div class="pc-container">
    <div class="pc-content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </div>
  <footer class="pc-footer text-center">
      <small> Aplikasi Pengolahan SKKP</small>
  </footer>
  <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets/js/pcoded.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
</body>
</html>
