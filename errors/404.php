<?php
use function Cornerstone\escape;
$title = 'Nothing at this address.';
require __DIR__ . '/../partials/header.php';
?>
<main id="main" class="not-found">
    <p class="eyebrow">404 · Page not found</p>
    <h1>Nothing at<br><em>this address.</em></h1>
    <p>Perhaps the page moved. Perhaps it never was.</p>
    <a class="button" href="<?= escape($site->url('/')) ?>">Back to the beginning</a>
    <p class="small-note">This is a real 404 response. You can make your own in <code>errors/404.php</code>.</p>
</main>
<?php require __DIR__ . '/../partials/footer.php'; ?>
