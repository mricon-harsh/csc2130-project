<?php
// includes/header.php
// The top of every page: <head>, logo and menu.
// The page sets these BEFORE including this file:
//   $base       = "" for main pages, "../" for pages inside student/ or admin/
//   $page_title = text shown in the browser tab
//   $page_css   = (optional) the extra CSS file for this page
if (!isset($page_title)) { $page_title = "NESTORA"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($page_title); ?> | NESTORA</title>

    <!-- CSS shared by all pages -->
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
    <?php if (isset($page_css)) { ?>
    <!-- CSS only for this page -->
    <link rel="stylesheet" href="<?php echo $base; ?>css/<?php echo $page_css; ?>">
    <?php } ?>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo $base; ?>index.php" class="logo">NESTORA</a>
        <button id="menu-button" class="menu-button">&#9776;</button>

        <nav id="main-nav">
            <ul>
                <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                <li><a href="<?php echo $base; ?>hostels.php">Hostels</a></li>
                <li><a href="<?php echo $base; ?>contact.php">Contact</a></li>

                <?php if (is_logged_in()) { ?>
                    <li><a href="<?php echo $base . $_SESSION["role"]; ?>/dashboard.php">My Dashboard</a></li>
                    <li><a href="<?php echo $base; ?>logout.php">Logout</a></li>
                <?php } else { ?>
                    <li><a href="<?php echo $base; ?>login.php">Login</a></li>
                    <li><a href="<?php echo $base; ?>register.php">Register</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>

<main class="page-content">
    <div class="container">
        <?php show_message(); ?>












        



       
       
        

        

       
        
