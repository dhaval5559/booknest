<?php
session_start();
require_once '../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT id, name, email FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
        }

        h1 {
            color: #123c69;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1976d2;
            color: white;
        }

        .back {
            display: inline-block;
            background: #1976d2;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="dashboard.php" class="back">← Dashboard</a>

    <h1>Registered Users</h1>

    <p>Total Registered Users:
        <strong><?php echo mysqli_num_rows($result); ?></strong>
    </p>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        <?php while ($user = mysqli_fetch_assoc($result)): ?>

        <tr>
            <td><?php echo $user['id']; ?></td>

            <td>
                <?php echo htmlspecialchars($user['name']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($user['email']); ?>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>