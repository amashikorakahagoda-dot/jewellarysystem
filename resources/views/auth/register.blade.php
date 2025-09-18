<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Luxury Gems System - Registration</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background: #0f111a; color: #fff; }
    .login-container { background: #1c1f2a; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); padding: 2rem; max-width: 400px; margin: auto; }
    .logo { font-size: 48px; color: #FFD700; cursor: pointer; transition: all 0.3s; }
    .size-control { display: none; position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); background: rgba(28,31,42,0.9); padding: 5px 10px; border-radius: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.3); }
    .logo-container:hover .size-control { display: flex; gap: 5px; align-items: center; }
    .size-btn { background: none; border: none; color: #ffc107; cursor: pointer; font-size: 14px; }
    .size-btn:hover { transform: scale(1.2); }
    .tabs .active { border-bottom: 2px solid #ffc107; color: #ffc107; }
    .form-text { font-size: 0.8rem; color: #888; }
    .btn-primary { background: #ffc107; color: #0f111a; font-weight: 600; transition: 0.3s; }
    .btn-primary:hover { background: #e0a800; }
    .page-footer { font-size: 0.8rem; color: #555; margin-top: 1.5rem; text-align: center; }
    .form-control:focus { box-shadow: 0 0 0 0.2rem rgba(255,193,7,.25); border-color: #ffc107; }
    .password-toggle {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #bbb;
    }
    .position-relative { position: relative; }
    .alert { font-size: 0.9rem; }
    .is-invalid { border-color: #dc3545 !important; }
    .invalid-feedback { display: block; color: #dc3545; font-size: 0.8rem; }
    @media (max-width: 576px) {
      .login-container { padding: 1.5rem; }
      .logo { font-size: 36px; }
      .page-footer { font-size: 0.8rem; color: #555; }
    }
  </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center min-vh-100 px-3">

  <!-- Header -->
  <div class="text-center mb-4">
    <div class="position-relative d-inline-block mb-2 logo-container">
      <div class="logo" id="gem-logo">💎</div>
      <div class="size-control">
        <button class="size-btn" id="decrease-size"><i class="fas fa-minus"></i></button>
        <span class="size-display" id="size-display">48px</span>
        <button class="size-btn" id="increase-size"><i class="fas fa-plus"></i></button>
      </div>
    </div>
    <h1 class="h4 mb-1">Luxury Gems System</h1>
    <p class="text-secondary">Admin & Super Admin Management Portal</p>
  </div>

  <!-- Success/Error Messages -->
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width: 400px; width: 100%;">
      <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width: 400px; width: 100%;">
      <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if($errors->has('general'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width: 400px; width: 100%;">
      <i class="fas fa-exclamation-triangle me-2"></i>{{ $errors->first('general') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- Registration Form -->
  <div class="login-container p-4 w-100" style="max-width: 400px;">
    <div class="d-flex justify-content-around mb-3 tabs">
      <a href="{{ route('login') }}" class="text-decoration-none text-white">Login</a>
      <div class="tab-btn active">Register</div>
    </div>

  <form action="{{ route('register') }}" method="POST" id="registerForm">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control bg-dark text-white border-0" id="name" name="name" placeholder="John Doe" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-0" id="email" name="email" placeholder="admin@luxurygems.com" required>
    </div>

    <div class="mb-3 position-relative">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control bg-dark text-white border-0" id="password" name="password" placeholder="Enter your password" required>
        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
        <div class="form-text">At least 8 characters</div>
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirm Password</label>
        <input type="password" class="form-control bg-dark text-white border-0" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required>
    </div>

    <!-- Role Selection: Only for Super Admins -->
 @auth
        @if(auth()->user()->role === 'super_admin')
        <div class="mb-3">
            <label for="role" class="form-label">Register As</label>
            <select class="form-select bg-dark text-white border-0" id="role" name="role" required>
                <option value="admin">Admin</option>
            </select>
        </div>
        @else
        <input type="hidden" name="role" value="super_admin">
        @endif
    @else
        <input type="hidden" name="role" value="super_admin">
    @endauth

   <div class="mb-3">
        <label for="access_code" class="form-label">Access Code</label>
        <input type="text" class="form-control bg-dark text-white border-0" id="access_code" name="access_code" placeholder="Enter authorization code" required>
        <div class="form-text">Required for account creation verification</div>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-user-plus"></i> Create Account
    </button>
</form>

  </div>

  <!-- Footer -->
  <div class="page-footer mt-3 text-center w-100">© 2025 Luxury Gems System. All rights reserved.</div>

  <!-- Bootstrap JS & Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Password toggle function
    function setupPasswordToggle(inputId, toggleId) {
      const input = document.getElementById(inputId);
      const toggle = document.getElementById(toggleId);

      toggle.addEventListener('click', () => {
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        toggle.classList.toggle('fa-eye-slash');
        toggle.classList.toggle('fa-eye');
      });
    }

    setupPasswordToggle('password', 'togglePassword');
    setupPasswordToggle('password_confirmation', 'toggleConfirm');

    // Logo size adjustment
    const gemLogo = document.getElementById('gem-logo');
    const sizeDisplay = document.getElementById('size-display');
    const increaseBtn = document.getElementById('increase-size');
    const decreaseBtn = document.getElementById('decrease-size');
    let logoSize = 48;

    increaseBtn.addEventListener('click', () => {
      logoSize += 4;
      gemLogo.style.fontSize = logoSize + 'px';
      sizeDisplay.textContent = logoSize + 'px';
    });

    decreaseBtn.addEventListener('click', () => {
      logoSize -= 4;
      gemLogo.style.fontSize = logoSize + 'px';
      sizeDisplay.textContent = logoSize + 'px';
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      });
    }, 5000);
  </script>
</body>
</html>