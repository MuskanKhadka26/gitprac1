<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Portal - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Reset & Base Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Rubik', sans-serif;
      background: linear-gradient(-45deg,rgb(203, 167, 239),rgb(173, 203, 239), #a5b4fc, #818cf8);
      background-size: 400% 400%;
      animation: gradientShift 18s ease infinite;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    @keyframes gradientShift {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      background-color: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 20px rgba(9, 1, 1, 0.91);
    }

    .logo {
      font-size: 2rem;
      font-weight: bold;
      color: #ffffff;
      letter-spacing: 1px;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 30px;
    }

    .nav-links li a {
      color: #ccc;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .nav-links li a:hover,
    .nav-links li a.active {
      color: #fff;
      text-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
    }

    /* Hero Section */
    .hero-section {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 80px 20px;
    }

    .hero-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 50px;
      max-width: 720px;
      text-align: center;
      box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(16px);
      color: #f5f5f5;
    }

    .hero-card h1 {
      font-size: 2.8rem;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .hero-card p {
      font-size: 1.1rem;
      line-height: 1.7;
      max-width: 600px;
      margin: 0 auto 35px;
      color: #e5e7eb;
    }

    .hero-buttons {
      display: flex;
      justify-content: center;
      gap: 25px;
      flex-wrap: wrap;
    }

    .btn {
      padding: 14px 30px;
      border: none;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .btn.primary {
      background-color: #ffffff;
      color: #6366f1;
    }

    .btn.primary:hover {
      background-color: #e2e8f0;
      transform: translateY(-2px);
    }

    .btn.secondary {
      background-color: #1f2937;
      color: #ffffff;
    }

    .btn.secondary:hover {
      background-color: #111827;
      transform: translateY(-2px);
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 20px;
      background-color: rgba(31, 31, 31, 0.9);
      color: #ccc;
      font-size: 0.95rem;
      backdrop-filter: blur(8px);
      border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    footer p {
      color: #ccc;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <header>
    <nav class="navbar">
      <div class="logo">StudentPortal</div>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <main class="hero-section">
    <div class="hero-card">
      <h1>Welcome to the Student Portal</h1>
      <p>Manage your profile, view your enrolled courses, and stay connected with your academic progress—all in one place.</p>
      <div class="hero-buttons">
        <a href="login.php" class="btn primary">Login</a>
        <a href="signup.php" class="btn secondary">Sign Up</a>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> Student Portal. All Rights Reserved.</p>
  </footer>

</body>
</html>
