<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eduvanta Course - Register</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }} ">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  <link rel="shortcut icon" href="/assets/images/eduvanta-favicon.png" type="image/x-icon">
</head>

<body class="hold-transition login-page" style="font-family: Poppins">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <img src="{{ asset('assets/images/eduvanta-logo-main.png') }}" alt="Eduvanta Logo" class="img-fluid" style="max-width: 150px;">
    </div>
    <div class="card-body">

      @if (session('failed'))
           <div class="alert alert-danger"> {{ session('failed') }} </div>
      @endif
      
      <p class="login-box-msg"><b style="font-size: 1.5rem">Hello, Friend!</b> <br>Register with your personal details to use all the site features</p>

      <form action="/register" method="post">
        @csrf
        @error('name')
          <small class="text-danger">{{ $message }}</small>
        @enderror
        <div class="input-group mb-3">
          <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        @error('email')
          <small class="text-danger">{{ $message }}</small>
        @enderror
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>  
        </div>

        @error('password')
          <small class="text-danger">{{ $message }}</small>
        @enderror
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" id="password">
          <div class="input-group-append show-password">
            <div class="input-group-text">
              <span class="fas fa-lock" id="password-lock"></span>
            </div>
          </div>
        </div>

        @error('confirm_password')
          <small class="text-danger">{{ $message }}</small>
        @enderror
        <div class="input-group mb-3">
          <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" id="confirm_password">
          <div class="input-group-append show-confirm-password">
            <div class="input-group-text">
              <span class="fas fa-lock" id="confirm_password-lock"></span>
            </div>
          </div>
        </div>
        <div class="row" style="justify-content: center">
          <div class="col-6"">
            <button type="submit" class="btn btn-primary btn-block" style="display: flex; justify-content: center;">Create Account</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      {{-- <div class="social-auth-links text-center mt-2 mb-3">
        <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
        </a>
      </div>
      <!-- /.social-auth-links -->

      <p class="mb-1">
        <a href="forgot-password.html">I forgot my password</a>
      </p> --}}
      <p class="mb-0">
        <a href="/login" class="text-center" style="text-decoration: underline; justify-content: center; display: flex; margin-top: 1rem; font-size: 0.9rem;">Already have an account? Login here</a>
      </p>
    {{-- </div> --}}
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
</body>

<script>
  $('.show-password').on('click', function(){
    if($('#password').attr('type') === 'password'){
      $('#password').attr('type', 'text');
      $('#password-lock').attr('class', 'fas fa-unlock');
    } else {
      $('#password').attr('type', 'password');
      $('#password-lock').attr('class', 'fas fa-lock');
    }
  })

  $('.show-confirm-password').on('click', function(){
    if($('#confirm_password').attr('type') === 'password'){
      $('#confirm_password').attr('type', 'text');
      $('#confirm_password-lock').attr('class', 'fas fa-unlock');
    } else {
      $('#confirm_password').attr('type', 'password');
      $('#confirm_password-lock').attr('class', 'fas fa-lock');
    }
  })
</script>

</html>
