<?php
    session_start();

    if(!isset($_SESSION['user_id'], $_SESSION['user_name'])){
        header('Location: login.html');
        exit;
    }

    $username = htmlspecialchars($_SESSION['user_name']);  //Salma Rejeb
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic meta tags -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Responsive Navbar with Hover Effects</title>

    <!-- Link to CSS -->
    <link rel="stylesheet" href="navbar.css" />

    <!-- Font Awesome for icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
</head>
<body>
    <header>
        <nav class="navbar" role="navigation" aria-label="Main Navigation">
            <div class="logo">
                <a href="#">TaherSession</a>
            </div>

            <!-- Mobile menu toggle -->
            <input type="checkbox" id="checkbox_toggle" />
            <label for="checkbox_toggle" class="hamburger">&#9776;</label>

            <ul class="menu">
                <li><a href="#">Home</a></li>
                <li><a href="#">About</a></li>
                <li class="services">
                    <a href="#">
                      Services <i class="fas fa-caret-down"></i>
                    </a>
                    <ul class="dropdown">
                        <li><a href="#">Web Design</a></li>
                        <li><a href="#">Graphic Design</a></li>
                        <li><a href="#">SEO</a></li>
                    </ul>
                </li>
                <li><a href="#">Pricing</a></li>
                <li><a href="#">Contact</a></li>
            </ul>

            <div class="user-info">
                Hello, <?php echo $username; ?> | <a href="../php/logout.php">Logout</a>
            </div>
        </nav>
    </header>

    <main>
        <h1>Welcome to Our Website</h1>
        <p>
          This is a demonstration of a responsive navbar with hover effects.
          Resize your browser window to see how it adapts to different screen sizes.
        </p>
    </main>
</body>
</html>
