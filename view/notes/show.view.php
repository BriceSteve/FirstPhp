<?php
//include(__DIR__ . '/../partials/head1.php'); avant base_path
require base_path('view/partials/head1.php');
require base_path('view/partials/nav.php');
?>
<main>
    <h2 class="my-3"> <?php echo $heading; ?></h2>
    <p class="text-success fw-bold"><?= $note['body'] ?></p>
    <a href="/note/edit?id=<?= $note['id']?>" class="ms-5 btn btn-primary">Edit</a>
</main>
<?php
require base_path('view/partials/footer1.php');
