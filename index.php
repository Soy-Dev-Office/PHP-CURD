<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to PHP 8.6!</title>
  <link rel="shortcut icon" href="https://www.php.net/favicon.ico?v=2">
  <!-- bootstrap style -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
  <!-- bootstrap icon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
  <!-- swiper style -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
  <!-- external css -->
  <link rel="stylesheet" href="styles.css"/>
  <!-- momentjs -->
  <script src="https://cdn.jsdelivr.net/npm/moment@2.31.0/min/moment.min.js"></script>
</head>
<body>
  <?php include("actions.php") ?>
  <?php include("navbar.php") ?>

  <main
    class="container-fluid d-flex flex-column gap-4 px-0" 
    style="margin-top: 72px; max-width: 500px;"
  >
    <?php include("card.php") ?>
    <?php include("add_modal.php") ?>
    <?php include("edit_modal.php") ?>
  </main>

  <!-- bootstrap.js -->
  <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
  <!-- swiper.js -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

  <script> 
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 8,
      pagination: {
        el: ".swiper-pagination",
        clickable: true, // <-- This makes the bullets clickable
      },
    });
  </script>
</body>
</html>