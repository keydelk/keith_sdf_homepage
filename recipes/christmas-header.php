<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title ?></title>
  <meta name="keywords" content="blog, web dev, unix, netbsd, SDF">
  <meta name="description" content="Home of Keith's Blog and other stuff">
  <meta name="author" content="Keith Keydel">
  <link rel="stylesheet" href="../css/simple.css">
  <link rel="stylesheet" href="../css/christmas.css">
  <link rel="stylesheet" href="../fa/css/all.min.css">
  <link rel="icon" type="image/png" href="../favicon/christmas-favicon-32x32.png" sizes="32x32">
  <link rel="icon" type="image/svg+xml" href="../favicon/christmas-favicon.svg">
  <link rel="shortcut icon" href="../favicon/christmas-favicon.ico">
  <link rel="apple-touch-icon" sizes="180x180" href="../favicon/christmas-apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
  <meta name="apple-mobile-web-app-title" content="Keith's SDF">
  <link rel="manifest" href="../favicon/christmas.webmanifest">
</head>

<body>
  <header>
    <?php include "../nav.php" ?>

    <!-- Include Title in H1-->
      <h1>
          <img src="/images/christmas_tree.PNG"
               alt="stylized Christmas tree" />
          <?php echo $title ?>
          <img src="/images/presents.PNG"
                alt="stylized Christmas presents" />
      </h1>
  </header>
  <main id="main">
