<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Prevent browser caching of dynamic cart/order/session pages.
// This avoids showing an old page until the user manually refreshes.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');

$isAdminPage = strpos(
    str_replace('\\', '/', $_SERVER['PHP_SELF']),
    '/admin/'
) !== false;

$base = $isAdminPage ? '../' : '';

$cartCount = 0;

if (isset($_SESSION['user_id'])) {

    $uid = (int)$_SESSION['user_id'];

    $r = mysqli_query(
        $conn,
        "SELECT COALESCE(SUM(quantity),0) AS c
         FROM cart
         WHERE user_id=$uid"
    );

    if ($r) {
        $cartCount = (int)mysqli_fetch_assoc($r)['c'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?= htmlspecialchars($pageTitle ?? 'Book Store') ?> | BookNest
</title>

<link rel="stylesheet" href="<?= $base ?>css/style.css?v=<?= time() ?>">

<style>

/* Mobile */

@media (max-width: 800px) {

    .user-profile {
        padding: 5px 8px;
    }

    .user-name {
        max-width: 100px;
    }

}

</style>

</head>

<body>

<header class="navbar">

    <!-- LOGO -->

    <a
        class="logo"
        href="<?= $base ?>index.php"
    >

        <span class="logo-icon">📚</span>

        <span>
            Book<span class="logo-accent">Nest</span>
        </span>

    </a>


    <nav>

        <!-- HOME -->

        <a href="<?= $base ?>index.php">
            Home
        </a>


        <!-- BOOKS -->

        <a href="<?= $base ?>books.php">
            Books
        </a>


        <?php if (isset($_SESSION['user_id'])): ?>


            <?php if (($_SESSION['role'] ?? '') !== 'admin'): ?>

                <!-- NORMAL USER -->

                <a href="<?= $base ?>cart.php">
                    Cart
                    <span class="nav-badge">
                        <?= $cartCount ?>
                    </span>
                </a>

                <a href="<?= $base ?>orders.php">
                    My Orders
                </a>

                <a href="<?= $base ?>feedback.php">
                    Feedback
                </a>

            <?php endif; ?>


            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>

                <!-- ADMIN -->

                <a
                    class="admin-link"
                    href="<?= $base ?>admin/dashboard.php"
                >
                    Admin Panel
                </a>

            <?php endif; ?>


            <!-- USER NAME + ICON -->

            <div class="user-profile">

                <span class="user-icon">
                    👤
                </span>

                <span class="user-name">
                    <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>
                </span>

            </div>


            <!-- LOGOUT -->

            <a href="<?= $base ?>logout.php">
                Logout
            </a>


        <?php else: ?>

            <!-- GUEST -->

            <a href="<?= $base ?>login.php">
                Login
            </a>

            <a
                class="nav-cta"
                href="<?= $base ?>register.php"
            >
                Register
            </a>

        <?php endif; ?>

    </nav>

</header>

<main>