
<header>
    <img src="logo.png" alt="Learnova Logo">

    <div class="top">
        <h1>Learnova</h1>
        <p>Your Learning Journey Starts Here</p>
    </div>

    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#resources">Courses</a></li>
            <li><a href="index.php#Features">Features</a></li>
            <li><a href="index.php#contact">Contact</a></li>

            @if ($username)
                <li>Hello, {{ $username }}</li>
                <li><a href="logout.php">Logout</a></li>
            @else
                <li><a href="register.php">Register</a></li>
                <li><a href="login.php">Login</a></li>
            @endif
        </ul>
    </nav>
</header>
