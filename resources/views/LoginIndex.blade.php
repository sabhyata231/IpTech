<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | App</title>
    <link rel="stylesheet" href="/style1.css" />
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
      #userInfo {
        display: none;
        margin-top: 15px;
        padding: 10px;
        background: #f5f5f5;
        border-radius: 8px;
        align-items: center;
        gap: 12px;
      }
      #userPic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
      }
      .error-message {
        color: red;
        margin-bottom: 10px;
      }
      .success-message {
        color: green;
        margin-bottom: 10px;
      }
    </style>
  </head>
  <body>
    <header>
      <div class="logo">IP Tech Project Management</div>
      <div class="signup-top">
        Don’t have an account?
        <a href="{{ route('signup') }}">
          <button>Sign Up</button>
        </a>
      </div>
    </header>

  

    <div class="container">
      <h2>Welcome back!</h2>
  @if(session('message'))
        <div class="success-message">{{ session('message') }}</div>
      @endif
      <!-- Google Login -->
      <div
        id="g_id_onload"
        data-client_id="46776826227-bd620j3t8butomicsf4566fcnba66j0q.apps.googleusercontent.com"
        data-context="signin"
        data-ux_mode="popup"
        data-callback="handleCredentialResponse"
        data-auto_prompt="false"
      ></div>

      <div
        id="googleBtn"
        class="g_id_signin"
        data-type="standard"
        data-shape="rectangular"
        data-theme="outline"
        data-text="continue_with"
        data-size="large"
        data-logo_alignment="left"
      ></div>

      <!-- User info shown after login -->
      <div id="userInfo">
        <img id="userPic" src="" alt="Profile Picture" />
        <span id="userEmail"></span>
      </div>

      <div class="or">OR</div>

      <!-- Login Form -->
      <form id="loginForm" action="{{route('loginpost')}}" method="POST">
        @csrf
        <div class="input-box">
          <label for="email">Work Email</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your work email"
            required
          />
        </div>

        <div class="input-box">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            required
          />
        </div>

        <div class="forgot">
          <a href="{{ route('forgot') }}">Forgot Password?</a>
        </div>

        <button type="submit" class="btn">Log In</button>
      </form>

      <div class="signup">
        Don’t have an account? <a href="{{ route('signup') }}">Sign Up</a>
      </div>
    </div>

    {{-- <script src="scriptlogin.js"></script> --}}
  </body>
</html>
