<?php use function Cornerstone\escape; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?></title>
    <link rel="stylesheet" href="<?= escape($site->url('/assets/site.css')) ?>">
</head>
<body>
<main class="example-page">
    <a class="example-back" href="<?= escape($site->url('/examples')) ?>">Back to examples</a>
