<?php
session_start();
require_once '../config/database.php';

/* Admin Login Check */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/* Check admin role */
$user_id = $_SESSION['user_id'];

$adminCheck = $conn->prepare("SELECT role FROM users WHERE id = ?");
$adminCheck->bind_param("i", $user_id);
$adminCheck->execute();
$adminResult = $adminCheck->get_result();
$admin = $adminResult->fetch_assoc();

if (!$admin || $admin['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

/* Create feedback table if it doesn't exist */
$conn->query("
    CREATE TABLE IF NOT EXISTS feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        book_id INT NOT NULL,
        rating INT NOT NULL,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

/* Delete Feedback */
if (isset($_GET['delete'])) {

    $feedback_id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM feedback WHERE id = ?");
    $stmt->bind_param("i", $feedback_id);
    $stmt->execute();
    $stmt->close();

    header("Location: feedback.php");
    exit();
}

/* Get Feedback */
$sql = "
    SELECT
        f.id,
        f.rating,
        f.comment,
        f.created_at,
        u.name AS user_name,
        u.email,
        b.title AS book_title
    FROM feedback f
    LEFT JOIN users u ON f.user_id = u.id
    LEFT JOIN books b ON f.book_id = b.id
    ORDER BY f.created_at DESC
";

$feedbacks = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Feedback</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f6f7f9;
    color: #222;
}

/* Header */

.header {
    background: #ffffff;
    border-bottom: 1px solid #e5e5e5;
    padding: 18px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header h2 {
    font-size: 24px;
}

.back-btn {
    text-decoration: none;
    color: #333;
    background: #f0f0f0;
    padding: 10px 16px;
    border-radius: 7px;
}

/* Container */

.container {
    width: 95%;
    max-width: 1200px;
    margin: 35px auto;
}

.title {
    margin-bottom: 20px;
}

.title h1 {
    font-size: 28px;
}

.title p {
    color: #777;
    margin-top: 5px;
}

/* Table */

.table-box {
    background: #ffffff;
    border-radius: 12px;
    overflow-x: auto;
    box-shadow: 0 3px 18px rgba(0,0,0,0.06);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f1f3f5;
    padding: 15px;
    text-align: left;
    font-size: 14px;
}

td {
    padding: 15px;
    border-top: 1px solid #eeeeee;
    vertical-align: top;
}

tr:hover {
    background: #fafafa;
}

/* User */

.user-name {
    font-weight: bold;
}

.email {
    font-size: 13px;
    color: #888;
    margin-top: 4px;
}

/* Book */

.book {
    font-weight: bold;
}

/* Rating */

.rating {
    color: #f4b400;
    font-size: 20px;
    white-space: nowrap;
}

/* Comment */

.comment {
    max-width: 350px;
    line-height: 1.5;
    color: #555;
}

/* Date */

.date {
    color: #888;
    font-size: 13px;
}

/* Delete */

.delete-btn {
    display: inline-block;
    text-decoration: none;
    background: #e53935;
    color: white;
    padding: 8px 13px;
    border-radius: 6px;
    font-size: 13px;
}

.delete-btn:hover {
    background: #c62828;
}

/* Empty */

.empty {
    text-align: center;
    padding: 50px;
    color: #777;
}

/* Mobile */

@media(max-width: 700px) {

    .header {
        padding: 15px;
    }

    .container {
        width: 94%;
    }

    th,
    td {
        padding: 10px;
    }

}

</style>

</head>

<body>

<div class="header">

    <h2>📚 Book Store Admin</h2>

    <a href="index.php" class="back-btn">
        ← Admin Dashboard
    </a>

</div>


<div class="container">

    <div class="title">

        <h1>Customer Feedback ⭐</h1>

        <p>View and manage customer reviews.</p>

    </div>


    <div class="table-box">

        <?php if ($feedbacks && $feedbacks->num_rows > 0): ?>

        <table>

            <thead>

                <tr>

                    <th>User</th>

                    <th>Book</th>

                    <th>Rating</th>

                    <th>Feedback</th>

                    <th>Date</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php while ($row = $feedbacks->fetch_assoc()): ?>

                <tr>

                    <td>

                        <div class="user-name">
                            <?php echo htmlspecialchars($row['user_name'] ?? 'Unknown User'); ?>
                        </div>

                        <div class="email">
                            <?php echo htmlspecialchars($row['email'] ?? ''); ?>
                        </div>

                    </td>


                    <td>

                        <div class="book">

                            <?php
                            echo htmlspecialchars(
                                $row['book_title'] ?? 'Deleted Book'
                            );
                            ?>

                        </div>

                    </td>


                    <td>

                        <div class="rating">

                            <?php

                            for ($i = 1; $i <= 5; $i++) {

                                if ($i <= $row['rating']) {
                                    echo "★";
                                } else {
                                    echo "☆";
                                }

                            }

                            ?>

                        </div>

                    </td>


                    <td>

                        <div class="comment">

                            <?php
                            echo nl2br(
                                htmlspecialchars($row['comment'])
                            );
                            ?>

                        </div>

                    </td>


                    <td>

                        <div class="date">

                            <?php

                            echo date(
                                "d M Y, h:i A",
                                strtotime($row['created_at'])
                            );

                            ?>

                        </div>

                    </td>


                    <td>

                        <a
                            href="feedback.php?delete=<?php echo $row['id']; ?>"
                            class="delete-btn"
                            onclick="return confirm('Delete this feedback?');"
                        >
                            Delete
                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

        <?php else: ?>

            <div class="empty">

                <h3>No Feedback Yet</h3>

                <p>Customer feedback will appear here.</p>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>