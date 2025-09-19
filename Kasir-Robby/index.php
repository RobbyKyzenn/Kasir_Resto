<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LOGIN - ROBBYRESTO</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('images/Tumpeng.jpg') no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0;
    }

    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border-radius: 16px;
      padding: 40px 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .login-box h3 {
      font-weight: 600;
      margin-bottom: 25px;
      color: #fff;
    }

    .form-control {
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      border: none;
    }

    .form-control:focus {
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
      box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.3);
    }

    .form-floating label {
      color: #e0e0e0;
    }

    .btn-primary {
      background-color: rgba(0, 123, 255, 0.8);
      border: none;
      border-radius: 8px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: rgba(0, 123, 255, 1);
    }

    .logo {
      max-width: 100px;
      margin-bottom: 20px;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
      color: #ddd;
    }

    ::placeholder {
      color: #ccc;
    }
  </style>
</head>

<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
      <div class="login-box text-center">
        <img src="images/logo.png" alt="Logo" class="logo">
        <h3>RobbyResto</h3>
        <form action="koneksi.php" method="post" onsubmit="return validateForm()">
          <div class="form-floating mb-3 text-start">
            <input type="text" class="form-control" id="floatingInput" name="username" placeholder="Username">
            <label for="floatingInput">Username</label>
          </div>
          <div class="form-floating mb-4 text-start position-relative">
            <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
            <label for="floatingPassword">Password</label>
            <i class="fas fa-eye password-toggle" id="togglePassword" onclick="togglePassword()"></i>
          </div>

          <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function validateForm() {
    var username = document.getElementById("floatingInput").value;
    var password = document.getElementById("floatingPassword").value;

    if (username.trim() === "" || password.trim() === "") {
        alert("Username dan password tidak boleh kosong");
        return false;
    }
    return true;
  }

  function togglePassword() {
    const passwordInput = document.getElementById("floatingPassword");
    const toggleIcon = document.getElementById("togglePassword");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
  }
</script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
