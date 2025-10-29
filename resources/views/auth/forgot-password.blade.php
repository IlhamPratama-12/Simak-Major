<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - SIMAK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1;
            display: flex;
            justify-content: center; 
            align-items: center;     
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 600px; 
        }
    </style>
</head>
<body class="h-screen bg-cover bg-center"
      style="background-image: url('{{ asset('bg/bglogin.png') }}');">

    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(5px); box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('logo/intel amfibi.png') }}" alt="Logo" width="40" height="40" class="me-2 rounded-circle shadow-sm">
                <span class="fw-bold">SIMAK</span>
            </a>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container content">
        <div class="card shadow">
            <div class="card-header bg-primary text-white" style=background-color: rgba(0, 255, 34, 0.32); >
                <h5 class="mb-0">Forgot Password</h5>
            </div>
            <div class="card-body">
                <!-- Alert sukses -->
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <!-- Alert error -->
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('password-request.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Kembali ke Login</a>
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer-->
    <footer class="text-white text-center py-3 mt-auto" style="background-color: rgba(0, 0, 0, 0.3); backdrop-filter: blur(5px);">
        &copy; {{ date('Y') }} SIMAK. All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
