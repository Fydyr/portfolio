<?php

$header_path = __DIR__ . '/../includes/header.php';
if (file_exists($header_path)) {
    include $header_path;
} else {
    include 'includes/header.php';
}
?>

<?= $content ?? '' ?>

<?php
$footer_path = __DIR__ . '/../includes/footer.php';
if (file_exists($footer_path)) {
    include $footer_path;
} else {
    include 'includes/footer.php';
}
?>
