<header>
  <nav>
    <a href="index.php">Resources</a>
    @if($currentUser)
      <span>Hi, {{ $currentUser }}</span>
      <a href="logout.php">Logout</a>
    @else
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    @endif
  </nav>
</header>