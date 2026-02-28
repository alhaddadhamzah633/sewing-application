<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تسجيل الدخول - معمل الخياطة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body.dark-mode { background-color: #0f172a; color: #e2e8f0; }
    body.light-mode { background-color: #f8fafc; color: #0f172a; }

    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      padding: 2rem;
      border-radius: 1rem;
      text-align: center;
      transition: all 0.3s ease;
    }

    body.dark-mode .login-card {
      background-color: #1e293b;
      border: 1px solid #334155;
      box-shadow: 0 6px 12px rgba(0,0,0,0.6);
      color: #e2e8f0;
    }
    body.light-mode .login-card {
      background-color: #ffffff;
      border: 1px solid #e2e8f0;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      color: #0f172a;
    }

    .brand {
      font-weight: 800;
      font-size: 1.75rem;
      color: #38bdf8;
      margin-bottom: .5rem;
    }

    .login-card h5 {
      margin-bottom: 1.5rem;
      font-weight: 600;
    }

    .form-control {
      border-radius: .5rem;
      padding: .75rem 2.5rem .75rem 1rem;
    }

    .input-group-text {
      background: transparent;
      border: none;
      position: absolute;
      right: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
    }

    .btn-login {
      border-radius: .5rem;
      font-weight: 600;
      padding: .75rem;
      background-color: #2e8b57;
      border: #1a5632;
    }

    .toggle-mode {
      margin-top: 1rem;
    }

    .alert {
      border-radius: .5rem;
      margin-bottom: 1rem;
    }

    .is-invalid {
      border-color: #dc3545;
    }

    .invalid-feedback {
      display: block;
      text-align: right;
      color: #dc3545;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
  </style>
</head>
<body class="dark-mode">

  <div class="login-wrapper">
    <div class="login-card">
      <div class="brand"><i class="bi bi-scissors"></i> كادر متخصص للخياطة الرجالية</div>
      <h5>تسجيل الدخول</h5>
       
      @if($errors->any())
        <div class="alert alert-danger">
          @foreach($errors->all() as $error)
            {{ $error }}
          @endforeach
        </div>
      @endif

      @if(session('status'))
        <div class="alert alert-success">
          {{ session('status') }}
        </div>
      @endif

      <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3 position-relative">
          <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
          <input type="text" class="form-control @error('id') is-invalid @enderror" 
                 name="id" placeholder="رقم المستخدم" value="{{ old('id') }}" required autofocus>
          @error('id')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>
        
        <div class="mb-3 position-relative">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control @error('password') is-invalid @enderror" 
                 name="password" placeholder="كلمة المرور" required>
          @error('password')
            <div class="invalid-feedback">
              {{ $message }}
            </div>
          @enderror
        </div>

        <div class="mb-3 form-check text-start">
          <input type="checkbox" class="form-check-input" name="remember" id="remember">
          <label class="form-check-label" for="remember">تذكرني</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">دخول</button>
      </form>
      <button id="toggleMode" class="btn btn-sm toggle-mode"><i class="bi bi-moon-stars"></i></button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const body = document.body;
    const toggleBtn = document.getElementById("toggleMode");
    
    // التحقق من الوضع المحفوظ
    if(localStorage.getItem('theme') === 'light') {
      body.classList.add('light-mode');
      body.classList.remove('dark-mode');
      toggleBtn.innerHTML = '<i class="bi bi-sun"></i>';
    }

    toggleBtn.addEventListener("click", () => {
      body.classList.toggle("dark-mode");
      body.classList.toggle("light-mode");
      
      if(body.classList.contains("light-mode")) {
        toggleBtn.innerHTML = '<i class="bi bi-sun"></i>';
        localStorage.setItem('theme', 'light');
      } else {
        toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i>';
        localStorage.setItem('theme', 'dark');
      }
    });
  </script>
</body>
</html>