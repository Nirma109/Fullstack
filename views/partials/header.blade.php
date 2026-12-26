
<header class="header">

    <a class="logo" href="index.php#home">
        <img src="Images/image.png" width="150" alt="LearnBright logo">
    </a>

    <nav aria-label="Main navigation">
        <a href="index.php#home">Home</a>
        <a href="index.php#about">About Us</a>
        <a href="index.php#courses">Courses</a>
        <a href="index.php#resources">Resources</a>

        <a href="add-resource.php">Add Resources</a>

        <a href="index.php#academic">Academic Support</a>
        <a href="index.php#media">Media Library</a>
        <a href="index.php#contact">Contact</a>

        @if (isset($_SESSION['user_id']))
            
            <a href="logout.php">Logout</a>
        @else
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        @endif
    </nav>

</header>
