<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a href="" class="navbar-brand">Tutorial Republic</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav">
          <a href="/" class="nav-item nav-link <?= urlIs('/') ? 'active' : '' ?>">Home</a>
          <a href="/about" class="nav-item nav-link <?= urlIs('/about') ? 'active' : '' ?>">About</a>
          <?php if ($_SESSION['user'] ?? false) : ?>
            <a href="/notes" class="nav-item nav-link <?= urlIs('/notes') ? 'active' : '' ?>">Notes</a>
          <?php endif; ?>
          <a href="/contact" class="nav-item nav-link <?= urlIs('/contact') ? 'active' : '' ?>">Contact</a>
        </div>
        <div class="navbar-nav ms-auto">
          <?php if ($_SESSION['user'] ?? false) : ?>
            <form method="POST" action="/session">
              <input type="hidden" name="_method" value="DELETE">
              <button type="submit" class="nav-item nav-link active">logout</button>
            </form>

          <?php else : ?>
            <a href="/register" class="nav-item nav-link <?= urlIs('/register') ? 'active' : '' ?>">Register</a>
            <a href="/login" class="nav-item nav-link <?= urlIs('/login') ? 'active' : '' ?>">Login</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>