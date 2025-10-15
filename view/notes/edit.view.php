<?php
//include (__DIR__.'/../partials/head1.php');
require base_path('view/partials/head1.php');
require base_path('view/partials/nav.php');
?>
<main>
    <div class="container">
        <h1 class="col display-3 text-warning text-center my-4"><?= $heading ?></h1>
        <div class="formi border p-3 rounded shadow" style=" width:400px; margin:0 auto;">
            <form method="POST" action="/note">
                <input type="hidden" name="_method" value="PATCH">
                <input type="hidden" name="id" value="<?= $note['id'] ?>">

                <div class="form-group">
                    <label for="body" class="form-label">Description</label>
                    <textarea name="body" id="body" class="form-control"><?= $note['body']?></textarea>
                    <?php if (isset($errors['body'])) : ?>
                        <p class="text-danger mt-1">
                            <?= $errors['body']; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <p>
                    <a href="/notes" class="btn btn-danger mt-2">Cancel</a>
                    <button type="submit" class="btn btn-primary mt-2">Update</button>
                </p>
            </form>
        </div>

    </div>
</main>
<?php
require base_path('view/partials/footer1.php');
