<?php include 'head1.php'; ?>
<?php include 'nav.php'; ?>
<main>
   <h1 class="ms-5 my-3"><?php echo $heading; ?></h2>
      <?php if (parse_url($_SERVER['REQUEST_URI'])['path'] == '/') : ?>
         <h2 class="ms-3 fw-bold text-primary">Hello, <?= $_SESSION['user']['email'] ?? 'Guest' ?> Welcome to home page</h2>
      <?php endif; ?>
</main>
<?php include 'footer1.php'; ?>