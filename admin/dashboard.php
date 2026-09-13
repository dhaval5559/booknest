<?php

session_start();

require_once '../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

/* Books Count */
$books = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM books")
)['c'];

/* Users Count */
$users = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS c FROM users")
)['c'];

/* Orders Count
   Delivered Cancelled orders count 
*/
$orders = (int)mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c
         FROM orders
         WHERE status NOT IN ('Delivered', 'Cancelled')"
    )
)['c'];

/* Feedback Count */
$feedback = 0;

$feedbackTable = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'feedback'"
);

if ($feedbackTable && mysqli_num_rows($feedbackTable) > 0) {

    $feedbackResult = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS c FROM feedback"
    );

    if ($feedbackResult) {
        $feedback = (int)mysqli_fetch_assoc($feedbackResult)['c'];
    }
}

$pageTitle = 'Admin Dashboard';

include '../includes/header.php';

?>

<section class="section">

    <h1>Admin Dashboard</h1>

    <!-- Statistics -->
    <div class="grid three">

        <div class="stat card">
            <b><?= $books ?></b>
            <span>Books</span>
        </div>

        <div class="stat card">
            <b><?= $users ?></b>
            <span>Users</span>
        </div>

        <div class="stat card">
            <b><?= $orders ?></b>
            <span>Orders</span>
        </div>

        <div class="stat card">
            <b><?= $feedback ?></b>
            <span>Feedback ⭐</span>
        </div>

    </div>

    <!-- Admin Links -->
    <div class="card links">

        <a href="users.php" class="btn">
            Manage Users
        </a>

        <a class="btn" href="books.php">
            Manage Books
        </a>

        <a class="btn" href="add-book.php">
            Add Book
        </a>

        <a class="btn" href="orders.php">
            Manage Orders
        </a>

        <a class="btn" href="feedback.php">
            ⭐ Feedback
        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>