<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luxury Gems System Login</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #0f111a;
      color: #fff;
    }
    .logo {
      font-size: 4rem;
      color: #FFD700;
      cursor: pointer;
    }
    .login-container {
      background-color: #1c1f2a;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    }
    .form-control, .form-select {
      background-color: #2b2f3a;
      color: #fff;
      border: none;
    }
    .form-control:focus, .form-select:focus {
      border-color: #ffc107;
      box-shadow: 0 0 0 0.25rem rgba(255,193,7,.25);
    }
    .btn-custom {
      background-color: #ffc107;
      color: #0f111a;
      font-weight: 600;
    }
    .btn-custom:hover {
      background-color: #e0a800;
    }
    .toggle-password {
      position: absolute;
      top: 75%;
      right: 1rem;
      transform: translateY(-50%);
      cursor: pointer;
      color: #bbb;
    }
    .tabs div {
      cursor: pointer;
    }
    .tabs .active {
      border-bottom: 2px solid #ffc107;
      color: #ffc107;
    }
    .page-footer {
      font-size: 0.8rem;
      color: #555;
    }
  </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center min-vh-100 p-3">

  <!-- Header -->
  <div class="text-center mb-4">
    <div class="logo mb-2" id="gem-logo">💎</div>
    <h1 class="h4 text-white">Luxury Gems System</h1>
    <p class="text-secondary">Admin & Super Admin Management Portal</p>
  </div>

  <!-- Login Form -->
  <div class="login-container p-4 w-100" style="max-width: 400px;">
    <div class="d-flex justify-content-around mb-3 fw-semibold tabs">
      <div class="active">Login</div>
       <a href="{{ route('register') }}" class="text-decoration-none text-white">Register</a>
    </div>

    <!-- Display validation errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Display success message -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form id="loginForm" method="POST" action="{{ route('login') }}">
      @csrf
      
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" 
               id="email" 
               name="email" 
               class="form-control @error('email') is-invalid @enderror" 
               placeholder="admin@luxurygems.com" 
               value="{{ old('email', 'admin@luxurygems.com') }}" 
               required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3 position-relative">
        <label for="password" class="form-label">Password</label>
        <input type="password" 
               id="password" 
               name="password" 
               class="form-control pe-5 @error('password') is-invalid @enderror" 
               placeholder="••••••••" 
               value="password123" 
               required>
        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">Login As</label>
        <select id="role" 
                name="role" 
                class="form-select @error('role') is-invalid @enderror" 
                required>
          <option value="Admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
          <option value="Super Admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check text-white">
          <input type="checkbox" 
                 class="form-check-input" 
                 id="remember" 
                 name="remember" 
                 {{ old('remember') ? 'checked' : 'checked' }}>
          <label class="form-check-label" for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" class="text-warning text-decoration-none">Forgot password?</a>
      </div>

      <button class="btn btn-custom w-100 d-flex justify-content-center align-items-center" type="submit">
        <i class="fas fa-sign-in-alt me-2"></i> Sign In
      </button>
    </form>
  </div>

  <!-- Page Footer -->
  <div class="page-footer mt-3 text-center w-100">© 2025 Luxury Gems System. All rights reserved.</div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Password toggle
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      togglePassword.classList.toggle('fa-eye-slash');
    });

    // Dark/Light Theme toggle (double-click on eye icon)
    let darkMode = true;
    togglePassword.addEventListener('dblclick', () => {
      darkMode = !darkMode;
      document.body.style.backgroundColor = darkMode ? '#0f111a' : '#f8f9fa';
      document.body.style.color = darkMode ? '#fff' : '#000';
      document.querySelector('.login-container').style.backgroundColor = darkMode ? '#1c1f2a' : '#fff';
      document.querySelectorAll('.form-control, .form-select').forEach(input => {
        input.style.backgroundColor = darkMode ? '#2b2f3a' : '#fff';
        input.style.color = darkMode ? '#fff' : '#000';
      });
    });
  </script>
</body>
</html>