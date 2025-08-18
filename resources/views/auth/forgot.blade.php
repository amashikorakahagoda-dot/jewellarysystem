<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Password Recovery - Luxury Gems System</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-dark: #0f111a;
      --card-bg: #1c1f2a;
      --input-bg: #2b2f3a;
      --gold: #FFD700;
      --gold-hover: #e0a800;
      --text-light: #f8f9fa;
      --text-secondary: #adb5bd;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg-dark);
      color: var(--text-light);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 20px;
    }
    
    .logo-container {
      text-align: center;
      margin-bottom: 2rem;
      animation: fadeIn 0.8s ease-in-out;
    }
    
    .logo {
      font-size: 4.5rem;
      color: var(--gold);
      cursor: pointer;
      transition: transform 0.3s ease;
      display: inline-block;
    }
    
    .logo:hover {
      transform: rotate(15deg) scale(1.1);
    }
    
    .recovery-container {
      background-color: var(--card-bg);
      border-radius: 12px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
      max-width: 480px;
      width: 100%;
      margin: 0 auto;
      overflow: hidden;
      animation: slideUp 0.6s ease-out;
    }
    
    .recovery-header {
      background: linear-gradient(135deg, #1c1f2a 0%, #2a2e3b 100%);
      border-bottom: 2px solid rgba(255, 215, 0, 0.2);
      padding: 1.5rem 2rem;
      text-align: center;
    }
    
    .recovery-header h2 {
      font-weight: 600;
      margin: 0;
      background: linear-gradient(to right, var(--gold), #ffea80);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      font-size: 1.8rem;
    }
    
    .recovery-body {
      padding: 2rem;
    }
    
    .recovery-steps {
      display: flex;
      justify-content: space-between;
      margin-bottom: 2rem;
      position: relative;
    }
    
    .recovery-steps:before {
      content: '';
      position: absolute;
      top: 20px;
      left: 0;
      right: 0;
      height: 3px;
      background: rgba(255, 215, 0, 0.2);
      z-index: 1;
    }
    
    .step {
      text-align: center;
      z-index: 2;
      position: relative;
      width: 33.33%;
    }
    
    .step-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--input-bg);
      border: 2px solid rgba(255, 215, 0, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px;
      color: var(--text-secondary);
      font-size: 1.1rem;
      transition: all 0.3s ease;
    }
    
    .step.active .step-icon {
      background: var(--gold);
      color: var(--bg-dark);
      border-color: var(--gold);
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
    }
    
    .step-label {
      font-size: 0.85rem;
      color: var(--text-secondary);
      font-weight: 500;
    }
    
    .step.active .step-label {
      color: var(--gold);
    }
    
    .form-group {
      margin-bottom: 1.5rem;
    }
    
    .form-label {
      font-weight: 500;
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
    }
    
    .form-label i {
      margin-right: 8px;
      color: var(--gold);
    }
    
    .form-control {
      background-color: var(--input-bg);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--text-light);
      padding: 0.8rem 1rem;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
    }
    
    .btn-gold {
      background-color: var(--gold);
      color: var(--bg-dark);
      font-weight: 600;
      padding: 0.8rem;
      border-radius: 8px;
      border: none;
      width: 100%;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    
    .btn-gold:hover {
      background-color: var(--gold-hover);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    }
    
    .btn-gold:active {
      transform: translateY(0);
    }
    
    .btn-back {
      background: transparent;
      color: var(--text-secondary);
      border: none;
      font-weight: 500;
      display: flex;
      align-items: center;
      padding: 0.5rem 0;
      margin-top: 1rem;
      transition: color 0.3s ease;
    }
    
    .btn-back:hover {
      color: var(--gold);
    }
    
    .btn-back i {
      margin-right: 8px;
    }
    
    .recovery-footer {
      text-align: center;
      padding: 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.05);
      font-size: 0.85rem;
      color: var(--text-secondary);
    }
    
    .recovery-footer a {
      color: var(--gold);
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .recovery-footer a:hover {
      text-decoration: underline;
    }
    
    .page-footer {
      margin-top: 2rem;
      text-align: center;
      font-size: 0.85rem;
      color: var(--text-secondary);
      padding: 1rem;
    }
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    
    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(30px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    /* Responsive adjustments */
    @media (max-width: 576px) {
      .recovery-container {
        border-radius: 10px;
      }
      
      .recovery-body {
        padding: 1.5rem;
      }
      
      .step-label {
        font-size: 0.75rem;
      }
    }
    
    /* Verification code inputs */
    .code-inputs {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 10px;
    }
    
    .code-input {
      width: 50px;
      height: 60px;
      font-size: 24px;
      text-align: center;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      background: var(--input-bg);
      color: white;
    }
    
    .code-input:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
      outline: none;
    }
    
    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: var(--text-secondary);
    }
  </style>
</head>
<body>
  <div class="text-center mb-4">
    <div class="logo mb-2" id="gem-logo">💎</div>
    <h1 class="h4 text-white">Luxury Gems System</h1>
    <p class="text-secondary">Admin & Super Admin Management Portal</p>
  </div>
  
  <div class="recovery-container">
    <div class="recovery-header">
      <h2>Reset Your Password</h2>
    </div>
    
    <div class="recovery-body">
      <div class="recovery-steps">
        <div class="step active">
          <div class="step-icon"><i class="fas fa-envelope"></i></div>
          <div class="step-label">Enter Email</div>
        </div>
        <div class="step">
          <div class="step-icon"><i class="fas fa-lock"></i></div>
          <div class="step-label">Verify Code</div>
        </div>
        <div class="step">
          <div class="step-icon"><i class="fas fa-key"></i></div>
          <div class="step-label">New Password</div>
        </div>
      </div>
      
      <!-- Step 1: Email Verification -->
      <form id="recoveryForm" class="step-content" data-step="1" method="POST" action="{{ route('password.email') }}">
    @csrf
        <div class="form-group">
          <label for="email" class="form-label">
            <i class="fas fa-envelope"></i> Email Address
          </label>
          <input 
            type="email" 
            id="email" 
            class="form-control" 
            placeholder="Enter your registered email"
            required
          >
        </div>
        
        <div class="form-group">
          <label for="role" class="form-label">
            <i class="fas fa-user-tag"></i> Account Type
          </label>
          <select id="role" class="form-select" required>
            <option value="">Select account type</option>
            <option>Admin</option>
            <option>Super Admin</option>
          </select>
        </div>
        
        <button type="submit" class="btn-gold">
          <i class="fas fa-paper-plane me-1"></i> Send Reset Link
        </button>
      </form>
      
      <!-- Step 2: Verification Code -->
<div class="step-content d-none" data-step="2">
    <input type="hidden" id="step2-email" name="email">
    <div class="form-group">
        <label class="form-label">
            <i class="fas fa-shield-alt"></i> Verification Code
        </label>
        <p class="text-secondary mb-3">We've sent a 6-digit code to your email. Please enter it below.</p>
        
        <div class="code-inputs">
            <input type="text" class="code-input" maxlength="1" data-index="1">
            <input type="text" class="code-input" maxlength="1" data-index="2">
            <input type="text" class="code-input" maxlength="1" data-index="3">
            <input type="text" class="code-input" maxlength="1" data-index="4">
            <input type="text" class="code-input" maxlength="1" data-index="5">
            <input type="text" class="code-input" maxlength="1" data-index="6">
        </div>
        
        <div class="text-center mt-3">
            <a href="#" class="text-warning text-decoration-none" id="resendCode">Resend Code</a>
            <p class="text-secondary mt-1" id="timer">Resend available in 1:00</p>
        </div>
    </div>
    
    <button class="btn-gold" id="verifyCodeBtn">
        <i class="fas fa-check-circle me-1"></i> Verify Code
    </button>
</div>

<!-- Step 3: New Password -->
<div class="step-content d-none" data-step="3">
    <input type="hidden" id="step3-email" name="email">
    <input type="hidden" id="step3-token" name="token">
    <div class="form-group">
        <label for="newPassword" class="form-label">
            <i class="fas fa-key"></i> New Password
        </label>
        <div class="position-relative">
            <input type="password" id="newPassword" class="form-control" placeholder="Create a strong password" required>
            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
        </div>
        <div class="mt-2">
            <div class="password-strength d-flex gap-2 mb-2">
                <div class="strength-bar flex-fill" style="height: 4px; background: #2b2f3a;"></div>
                <div class="strength-bar flex-fill" style="height: 4px; background: #2b2f3a;"></div>
                <div class="strength-bar flex-fill" style="height: 4px; background: #2b2f3a;"></div>
                <div class="strength-bar flex-fill" style="height: 4px; background: #2b2f3a;"></div>
            </div>
            <small class="text-secondary">Use 8+ characters with a mix of letters, numbers & symbols</small>
        </div>
    </div>
    
    <div class="form-group">
        <label for="confirmPassword" class="form-label">
            <i class="fas fa-key"></i> Confirm Password
        </label>
        <input type="password" id="confirmPassword" class="form-control" placeholder="Re-enter your new password" required>
    </div>
    
    <button class="btn-gold" id="resetPasswordBtn">
        <i class="fas fa-sync-alt me-1"></i> Reset Password
    </button>
</div>
     <a href="{{ route('login') }}" class="btn-back" id="backToLogin">
    <i class="fas fa-arrow-left me-1"></i> Back to Login
</a>
</div>
   
  </div>
  
  <div class="page-footer">
    © 2025 Luxury Gems System. All rights reserved.
  </div>
  
  <!-- Bootstrap JS with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Elements
      const recoveryForm = document.getElementById('recoveryForm');
      const verifyCodeBtn = document.getElementById('verifyCodeBtn');
      const resetPasswordBtn = document.getElementById('resetPasswordBtn');
      const backToLoginBtn = document.getElementById('backToLogin');
      const togglePassword = document.getElementById('togglePassword');
      const newPasswordInput = document.getElementById('newPassword');
      const resendCodeLink = document.getElementById('resendCode');
      const timerElement = document.getElementById('timer');
      const codeInputs = document.querySelectorAll('.code-input');
      
      // Password toggle
      togglePassword.addEventListener('click', function() {
        const type = newPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        newPasswordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
      });
      
      // Auto-tab between code inputs
      codeInputs.forEach((input, index) => {
        input.addEventListener('input', function() {
          if (this.value.length === 1 && index < codeInputs.length - 1) {
            codeInputs[index + 1].focus();
          }
        });
        
        input.addEventListener('keydown', function(e) {
          if (e.key === 'Backspace' && this.value === '' && index > 0) {
            codeInputs[index - 1].focus();
          }
        });
      });
      
      // Form submission - Step 1
     recoveryForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const role = document.getElementById('role').value;
    
    if (!email || !role) {
        showAlert('Please fill in all required fields', 'error');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Sending...';
    submitBtn.disabled = true;
    
    // Simulate or replace with actual API call
    setTimeout(() => {
        submitBtn.innerHTML = originalBtnText;
        submitBtn.disabled = false;
        showAlert('Password reset link sent to your email!', 'success');
        goToStep(2);
        startResendTimer();
    }, 1500);
});
      // Step 2: Verify code
      verifyCodeBtn.addEventListener('click', function() {
    const code = Array.from(codeInputs).map(input => input.value).join('');
    const email = document.getElementById('email').value;

    if (code.length !== 6) {
        showAlert('Please enter the full 6-digit code', 'error');
        return;
    }

    // Show loading state
    const originalBtnText = this.innerHTML;
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Verifying...';
    this.disabled = true;

    // Make AJAX request
    fetch('{{ route('password.verify') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ code, email }),
    })
    .then(response => response.json())
    .then(data => {
        this.innerHTML = originalBtnText;
        this.disabled = false;

        if (data.success) {
            goToStep(3);
        } else {
            showAlert('Invalid verification code', 'error');
        }
    })
    .catch(error => {
        this.innerHTML = originalBtnText;
        this.disabled = false;
        showAlert('An error occurred. Please try again.', 'error');
    });
});
      
      // Step 3: Reset password
    resetPasswordBtn.addEventListener('click', function() {
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const email = document.getElementById('email').value;
    // Assume token is stored or passed from previous step
    const token = 'YOUR_TOKEN_HERE'; // Replace with actual token logic

    if (!newPassword || !confirmPassword) {
        showAlert('Please fill in both password fields', 'error');
        return;
    }

    if (newPassword !== confirmPassword) {
        showAlert('Passwords do not match', 'error');
        return;
    }

    if (newPassword.length < 8) {
        showAlert('Password must be at least 8 characters', 'error');
        return;
    }

    // Show loading state
    const originalBtnText = this.innerHTML;
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Resetting...';
    this.disabled = true;

    // Make AJAX request
    fetch('{{ route('password.update') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ email, password: newPassword, password_confirmation: confirmPassword, token }),
    })
    .then(response => response.json())
    .then(data => {
        this.innerHTML = originalBtnText;
        this.disabled = false;

        if (data.success) {
            showAlert('Password successfully reset! Redirecting to login...', 'success');
            setTimeout(() => {
                window.location.href = '{{ route('login') }}';
            }, 2000);
        } else {
            showAlert(data.error || 'An error occurred. Please try again.', 'error');
        }
    })
    .catch(error => {
        this.innerHTML = originalBtnText;
        this.disabled = false;
        showAlert('An error occurred. Please try again.', 'error');
    });
});
          
          
      
      // Resend code functionality
     resendCodeLink.addEventListener('click', function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value;
    const role = document.getElementById('role').value;

    if (!email || !role) {
        showAlert('Email and role are required to resend the code', 'error');
        return;
    }

    fetch('{{ route('password.email') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ email, role }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('New verification code sent to your email!', 'success');
            startResendTimer();
        } else {
            showAlert(data.error || 'Failed to resend code. Please try again.', 'error');
        }
    })
    .catch(error => {
        showAlert('An error occurred. Please try again.', 'error');
    });
});
      
      // Back to login
      backToLoginBtn.addEventListener('click', function() {
        window.location.href = 'login.html';
      });
      
      // Password strength indicator
      newPasswordInput.addEventListener('input', function() {
        const password = this.value;
        const strengthBars = document.querySelectorAll('.strength-bar');
        let strength = 0;
        
        // Reset bars
        strengthBars.forEach(bar => bar.style.background = '#2b2f3a');
        
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        // Update bars
        for (let i = 0; i < strength; i++) {
          if (i < 2) {
            strengthBars[i].style.background = '#dc3545'; // Red for weak
          } else if (i < 4) {
            strengthBars[i].style.background = '#ffc107'; // Yellow for medium
          } else {
            strengthBars[i].style.background = '#198754'; // Green for strong
          }
        }
      });
      
      // Logo double-click for theme toggle
      const logo = document.querySelector('.logo');
      let darkMode = true;
      
      logo.addEventListener('dblclick', function() {
        darkMode = !darkMode;
        document.body.style.backgroundColor = darkMode ? '#0f111a' : '#f8f9fa';
        document.body.style.color = darkMode ? '#fff' : '#000';
        document.querySelector('.recovery-container').style.backgroundColor = darkMode ? '#1c1f2a' : '#fff';
        document.querySelectorAll('.form-control, .form-select, .code-input').forEach(input => {
          input.style.backgroundColor = darkMode ? '#2b2f3a' : '#f8f9fa';
          input.style.color = darkMode ? '#fff' : '#000';
        });
      });
      
      // Helper functions
     function goToStep(step) {
    document.querySelectorAll('.step-content').forEach(el => {
        el.classList.add('d-none');
    });

    document.querySelector(`.step-content[data-step="${step}"]`).classList.remove('d-none');

    document.querySelectorAll('.step').forEach((el, index) => {
        index + 1 === step ? 
            el.classList.add('active') : 
            el.classList.remove('active');
    });

    if (step === 2) {
        codeInputs[0].focus();
        document.getElementById('step2-email').value = document.getElementById('email').value;
    } else if (step === 3) {
        document.getElementById('step3-email').value = document.getElementById('email').value;
        // Retrieve token from URL or previous step
        const urlParams = new URLSearchParams(window.location.search);
        const token = urlParams.get('token') || 'YOUR_TOKEN_HERE'; // Replace 'YOUR_TOKEN_HERE' with fallback if needed
        document.getElementById('step3-token').value = token;
    }
}
      }
      
      function startResendTimer() {
        let timeLeft = 60;
        resendCodeLink.classList.add('disabled');
        resendCodeLink.style.pointerEvents = 'none';
        
        const timer = setInterval(() => {
          timeLeft--;
          timerElement.textContent = `Resend available in ${timeLeft}`;
          
          if (timeLeft <= 0) {
            clearInterval(timer);
            timerElement.textContent = '';
            resendCodeLink.classList.remove('disabled');
            resendCodeLink.style.pointerEvents = 'auto';
          }
        }, 1000);
      }
      
      function showAlert(message, type) {
        // Remove existing alerts
        const existingAlert = document.querySelector('.custom-alert');
        if (existingAlert) existingAlert.remove();
        
        const alert = document.createElement('div');
        alert.className = `custom-alert alert alert-${type === 'error' ? 'danger' : 'success'} position-fixed top-0 start-50 translate-middle-x mt-3`;
        alert.style.zIndex = '1000';
        alert.style.opacity = '0';
        alert.style.transition = 'opacity 0.3s, transform 0.3s';
        alert.style.transform = 'translateY(-20px)';
        alert.innerHTML = `
          <div class="d-flex align-items-center">
            <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle'} me-2"></i>
            <span>${message}</span>
          </div>
        `;
        
        document.body.appendChild(alert);
        
        // Animate in
        setTimeout(() => {
          alert.style.opacity = '1';
          alert.style.transform = 'translateY(0)';
        }, 10);
        
        // Auto remove after delay
        setTimeout(() => {
          alert.style.opacity = '0';
          alert.style.transform = 'translateY(-20px)';
          setTimeout(() => {
            alert.remove();
          }, 300);
        }, 3000);
      });
  </script>
</body>
</html>