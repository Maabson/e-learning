<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <!-- botstrap css -->
    <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.min.css">
    <!-- my css -->

    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body>

    <!-- main form -->
    <div class="container">
        <h3 class="font-weight-No.rmal">Aplikasi E-Learning <br> SMK Maju Jaya</h3>
        <a href="<?= $url ?>students" class="btn btn-primary">logsin students</a>
        <a href="<?= $url ?>teachers" class="btn btn-primary">logsin teachers</a>
        <a href="<?= $url ?>admin" class="btn btn-primary">logsin admin</a>
    </div>

</body>

</html>

