<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>To Do List</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- feather icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <link rel="stylesheet" href="CSS/style.css" />
    
  </head>
  <body>
    <!-- Navbar start -->
    <nav class="navbar">
      <a href="#" class="navbar-logo">To Do <span>List</span></a>
  
      <div class="navbar-nav">
        <a href="#">Home</a>
        <a href="#about">About Us</a>
        <a href="#menu">Features</a>
        <a href="#contact">Contact</a>
      </div>

      <div class="navbar-extra">
        <a href="#" id="search"><i data-feather="search"></i></a>
        <a href="#" id="shopping-cart"><i data-feather="user"></i></a>
        <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
      </div>
    </nav>
    <!-- Navbar end -->
     <main>
      <!-- view content -->
    <div class="view-content">
      <div class="title">
        <h1>Simplify Your Day, <br />Starting Now.</h1>
      </div>
      <div class="sub-title">
        <h3>
        Manage your activities, capture ideas, and achieve your goals <br />
        with a To-Do List app that supports every step <br />
        of your productivity.
        </h3>
      </div>
      <div>
        <div class="login-container">
          <button>Login</button>
          <button>Register</button>
        </div>
      </div>
    </div>
    <!-- viev content end -->
    <!-- POPUP LOGIN -->
    <div class="popup-container" id="popup-login">
      <div class="popup">
        <span class="close" data-close="popup-login">&times;</span>
        <h2>Login</h2>
        <form action="login.php" method="POST">
          <input type="text" name="login_id" placeholder="Username" required />
          <input type="password" name="password"    placeholder="Password" required />
          <button type="submit" name="masuk"> Login</button>
        </form>

      </div>
    </div>
    <!-- POPUP DAFTAR -->
    <div class="popup-container" id="popup-daftar">
      <div class="popup">
        <span class="close" data-close="popup-daftar">&times;</span>
        <h2>Register</h2>
        <form action="register.php" method="POST">
          <input type="text" name="username" placeholder="Username" required />
          <input type="email" name="email" placeholder="Email" required />
          <input type="password" name="password" placeholder="Password" required />
          <button type="submit" name="daftar">Register</button>
        </form>

      </div>
    </div>
     </main>
    <footer class="footer-container">
      <div class="footer-logo">To Do <span>List</span></div>
      <div class="footer-content">
        <h3>Bergabunglah dengan jutaan orang yang<br> mengatur pekerjaan dan kehidupan <br> dengan To Do List.</h3>
        <h4>Security | Privacy | Terms | Cookie preferences | © Doist Inc.</h4>
      </div>
        
    </footer>
  
    <!-- Feather icon -->
    <script>
      feather.replace();
    </script>

    <!-- My Javascript -->
    <script src="js/script.js"></script>
  </body>
</html>
