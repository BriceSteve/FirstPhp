<?php
//include (__DIR__.'/../partials/head1.php');
require base_path('view/partials/head1.php');
require base_path('view/partials/nav.php');
?>
<main>
    <div class="container">
        <h1 class="col display-3 text-warning text-center my-4">Login !</h1>
        <div class="formi" style=" width:400px; margin:0 auto;">
            <form method="POST" action="/session">

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email', '') ?>">

                    <?php if (isset($errors['email'])) : ?>
                        <p class="text-danger mt-1"><?= $errors['email']; ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <?php if (isset($errors['password'])) : ?>
                        <p class="text-danger mt-1"><?= $errors['password']; ?></p>
                    <?php endif; ?>
                </div>

                <p>
                    <button type="submit" class="btn btn-primary mt-1">Login</button>
                </p>
            </form>
        </div>

    </div>
</main>
<?php
require base_path('view/partials/footer1.php');
