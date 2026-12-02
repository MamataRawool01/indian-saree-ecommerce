<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header>

    <div class="logo">
        🛍 Indian Saree Shop
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>

    <div class="search-box">
        <form action="products.php" method="GET">

            <input
                type="text"
                name="search"
                placeholder="Search Saree..."
            >

            <button type="submit">
                Search
            </button>

        </form>
    </div>

    <div class="icons">

        <a href="wishlist.php">
            ❤️ 
        </a>

        <a href="cart.php">
            🛒 Cart
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php">
                👤 
            </a>
        <?php endif; ?>

    </div>

</header>
