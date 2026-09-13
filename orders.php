<?php

session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int)$_SESSION['user_id'];

/* Get Orders with Book Names */
$orders = mysqli_query(
    $conn,
    "SELECT 
        o.id,
        o.total_amount,
        o.status,
        o.payment_method,
        o.created_at,
        GROUP_CONCAT(
            CONCAT(b.title, ' (x', oi.quantity, ')')
            SEPARATOR ', '
        ) AS book_names
     FROM orders o
     LEFT JOIN order_items oi ON oi.order_id = o.id
     LEFT JOIN books b ON b.id = oi.book_id
     WHERE o.user_id = $uid
     GROUP BY o.id
     ORDER BY o.id DESC"
);

$pageTitle = 'My Orders';

include 'includes/header.php';

?>

<section class="section">

    <h1>My Orders</h1>

    <?php if (isset($_GET['success'])): ?>

        <div class="alert success">
            Order placed successfully!
        </div>

    <?php endif; ?>


    <div class="tablewrap card">

        <table>

            <tr>
                <th>Order ID</th>
                <th>Book Name</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
            </tr>


            <?php if ($orders && mysqli_num_rows($orders) > 0): ?>

                <?php while ($o = mysqli_fetch_assoc($orders)): ?>

                    <tr>

                        <!-- Order ID -->
                        <td>
                            <strong>
                                #<?= $o['id'] ?>
                            </strong>
                        </td>


                        <!-- Book Name -->
                        <td>

                            <?php if (!empty($o['book_names'])): ?>

                                <?= htmlspecialchars($o['book_names']) ?>

                            <?php else: ?>

                                <span>Book not available</span>

                            <?php endif; ?>

                        </td>


                        <!-- Total -->
                        <td>
                            <strong>
                                ₹<?= number_format(
                                    (float)$o['total_amount'],
                                    2
                                ) ?>
                            </strong>
                        </td>


                        <!-- Payment -->
                        <td>

                            <?php
                            $payment = $o['payment_method']
                                ?? 'Cash on Delivery';

                            if ($payment === 'Cash on Delivery') {
                                echo '💵 Cash on Delivery';
                            } elseif ($payment === 'UPI') {
                                echo '📱 UPI';
                            } elseif ($payment === 'Card') {
                                echo '💳 Card';
                            } else {
                                echo htmlspecialchars($payment);
                            }
                            ?>

                        </td>


                        <!-- Status -->
                        <td>

                            <span class="status status-<?= strtolower($o['status']) ?>">

                                <?= htmlspecialchars($o['status']) ?>

                            </span>

                        </td>


                        <!-- Date -->
                        <td>
                            <?= htmlspecialchars($o['created_at']) ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6" style="text-align:center; padding:30px;">

                        You have no orders yet. 📚

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</section>


<style>

.tablewrap {
    overflow-x: auto;
}

.tablewrap table {
    width: 100%;
    border-collapse: collapse;
}

.tablewrap th,
.tablewrap td {
    padding: 12px;
    text-align: left;
}

.tablewrap th {
    white-space: nowrap;
}

.tablewrap td:nth-child(2) {
    min-width: 220px;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
}

</style>


<?php include 'includes/footer.php'; ?>