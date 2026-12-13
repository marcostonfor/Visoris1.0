<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    require_once __DIR__ . '/core/previewerParts/usePrevier.php';
?>
    <link rel="stylesheet" href="./css/previewer.css">
    <link rel="stylesheet" href="./css/navigation.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.9.0/github-markdown-light.min.css" integrity="sha512-P1HblB9m0U4VIhm9yWNrCuFLbHfDdR31lkAU+m4dvr8tffc5xtZdaFGT9yugmgjEU3gYSb6i3w/fjUU8XsLHww==" crossorigin="anonymous" referrerpolicy="no-referrer">
<!--     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.9.0/github-markdown-dark-dimmed.min.css" integrity="sha512-u6lpuFrFWFdp0YFgu+DpEpPfskTuklrx9Waw/2v+7cwvePZktIBTyKu13rQmjGtLmgZueswKNrJPIjO9x2Ee1Q==" crossorigin="anonymous" referrerpolicy="no-referrer"> -->
<!--     <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.8.1/github-markdown-dark.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/prismjs@1.29.0/themes/prism-tomorrow.min.css" rel="stylesheet" />
    <link rel="shortcut icon" href="./favicon/favicon.ico" type="image/x-icon">
    <script>
        /* Set the width of the side navigation to 250px and the left margin of the page content to 250px and add a black background color to body */
function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
  document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
}

/* Set the width of the side navigation to 0 and the left margin of the page content to 0, and the background color of body to white */
function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft = "0";
  document.body.style.backgroundColor = "white";
}
    </script>
