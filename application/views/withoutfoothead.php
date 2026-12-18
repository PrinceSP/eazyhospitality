<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($page_description ?? 'Eazy Hospitality') ?>">
  <meta name="author" content="Prince Siachin Pasombaran">
  <meta name="csrf-name" content="<?= e($this->security->get_csrf_token_name()) ?>">
  <meta name="csrf-token" content="<?= e($this->security->get_csrf_hash()) ?>">
  <title><?= e($page_title ?? 'Eazy Hospitality') ?></title>
  <link rel="shortcut icon" href="<?= base_url() ?>/asset/img/singlemhi.png" type="image/x-icon">
  <link href="<?= base_url() ?>asset/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>asset/css/style.css" rel="stylesheet">
  <link href="<?= base_url() ?>asset/css/vendors.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="<?= base_url() ?>asset/css/custom.css" type="text/css" rel="stylesheet">
  <?= $css ?? '' ?>
  <!-- Skip navigation link for WCAG 2.4.1 -->
  <style>
    .sr-only-focusable {
      position: absolute;
      left: -10000px;
      width: 1px;
      height: 1px;
      overflow: hidden;
    }
    .sr-only-focusable:focus {
      position: fixed;
      top: 0;
      left: 0;
      width: auto;
      height: auto;
      padding: 12px 24px;
      background: #1a1a2e;
      color: #fff;
      z-index: 10000;
      font-size: 16px;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <a href="#main-content" class="sr-only-focusable">Skip to main content</a>
  <div id="main-content">
    <?= $content ?>
  </div>
  <script src="<?= base_url() ?>asset/js/jquery-3.7.1.min.js"></script>
  <script src="<?= base_url() ?>asset/js/jquery-migrate-3.4.1.min.js"></script>
  <script src="<?= base_url() ?>asset/js/common_scripts_min.js"></script>
  <script src="<?= base_url() ?>asset/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>asset/js/functions.js"></script>
  <?= @$js ?>
</body>

</html>