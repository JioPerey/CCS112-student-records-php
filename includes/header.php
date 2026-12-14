<?php

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? 'Rollbook';
$activePage = $activePage ?? '';
$flashMessage = pullFlashMessage();

function getNavigationClass($linkPage, $activePage)
{
    if ($linkPage === $activePage) {
        return 'sidebar-link is-active';
    }

    return 'sidebar-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= escapeOutput($pageTitle) ?> | Rollbook</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Reddit+Sans:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-top">
        <a class="brand" href="index.php">
          <span class="brand-mark"><?php renderIcon('book'); ?></span>
          <span class="brand-name">rollbook</span>
        </a>
        <button type="button" class="icon-button sidebar-close" data-sidebar-close aria-label="Close menu">
          <?php renderIcon('close'); ?>
        </button>
      </div>

      <nav class="sidebar-nav" aria-label="Main">
        <a class="<?= getNavigationClass('records', $activePage) ?>" href="index.php">
          <?php renderIcon('students'); ?>
          <span>Students</span>
        </a>
        <a class="<?= getNavigationClass('create', $activePage) ?>" href="create.php">
          <?php renderIcon('plus'); ?>
          <span>New Student</span>
        </a>
      </nav>
    </aside>

    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="app-main">
      <header class="top-bar">
        <button type="button" class="icon-button menu-button" data-sidebar-open aria-label="Open menu" aria-controls="sidebar">
          <?php renderIcon('menu'); ?>
        </button>
        <a href="create.php" class="button button-primary">
          <?php renderIcon('plus'); ?>
          <span>New Student</span>
        </a>
      </header>

      <main class="page">
        <?php if ($flashMessage !== null) : ?>
          <div class="toast toast-<?= escapeOutput($flashMessage['type']) ?>" role="status" data-toast>
            <?php if ($flashMessage['type'] === 'success') : ?>
              <?php renderIcon('check'); ?>
            <?php else : ?>
              <?php renderIcon('warning'); ?>
            <?php endif; ?>
            <span class="toast-text"><?= escapeOutput($flashMessage['text']) ?></span>
            <button type="button" class="icon-button toast-close" data-toast-close aria-label="Close message">
              <?php renderIcon('close'); ?>
            </button>
          </div>
        <?php endif; ?>
