<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Eazy Hospitality">
  <meta name="author" content="Prince Siachin Pasombaran">
  <title>Eazy Hospitality</title>

  <link rel="shortcut icon" href="<?= base_url() ?>/asset/img/singlemhi.png" type="image/x-icon">
  <link href='https://fonts.googleapis.com/css?family=Quicksand' rel='stylesheet'>
  <link href="https://fonts.googleapis.com/css?family=Gochi+Hand|Montserrat:300,400,700" rel="stylesheet">

  <!-- COMMON CSS -->
  <link href="<?= base_url() ?>/asset/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>/asset/css/style.css" rel="stylesheet">
  <link href="<?= base_url() ?>/asset/css/vendors.css" rel="stylesheet">
  <!-- CUSTOM CSS -->
  <link href="<?= base_url() ?>/asset/css/custom.css" type="text/css" rel="stylesheet">
</head>
<body>
  <?= $content ?>
  <?= @$js ?>
</body>
</html>
