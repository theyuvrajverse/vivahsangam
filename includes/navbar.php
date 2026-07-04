<header>
    <nav class="navbar">

        <div class="logo">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="VivahSangam" height="54">
                <span class="logo-text">VivahSangam</span>
            </a>
        </div>

        <ul class="nav-links" id="navLinks">

            <?php if (isset($_SESSION['user_id'])): ?>

                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profiles.php">Search</a></li>
                <li><a href="preferred-profiles.php">Matches</a></li>
                <li><a href="membership.php">Membership</a></li>
                <li><a href="logout.php">Logout</a></li>

            <?php else: ?>

                <li><a href="index.php">Home</a></li>
                <li><a href="profiles.php">Search</a></li>
                <li><a href="membership.php">Membership</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>

            <?php endif; ?>

        </ul>

        <div class="menu-btn" onclick="toggleMenu()">
            ☰
        </div>

    </nav>
</header>
