<?php
session_start();
require_once '../config/database.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$allowedStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');

    if ($id <= 0 || !in_array($status, $allowedStatuses, true)) {

        $error = 'Invalid order status.';

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE orders SET status=? WHERE id=?"
        );

        mysqli_stmt_bind_param($stmt, 'si', $status, $id);
        mysqli_stmt_execute($stmt);

        $changed = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        header('Location: orders.php?updated=' . ($changed >= 0 ? '1' : '0'));
        exit;
    }
}


/* Delivered and Cancelled orders will not appear in Manage Orders */

$orders = mysqli_query(
    $conn,
    "SELECT o.*, u.name, u.email
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     WHERE o.status NOT IN ('Delivered', 'Cancelled')
     ORDER BY o.id DESC"
);

$pageTitle = 'Manage Orders';

include '../includes/header.php';
?>

<section class="section">

    <div class="sectionhead">

        <div>
            <h1>Manage Orders</h1>

            <p class="section-intro">
                Update order status and keep customers informed.
            </p>
        </div>

    </div>


    <?php if (isset($_GET['updated'])): ?>

        <div class="alert success">
            Order status updated successfully.
            The new status will appear in My Orders.
        </div>

    <?php endif; ?>


    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <div class="tablewrap card admin-orders">

        <table>

            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Payment Method</th>
                <th>Current Status</th>
                <th>Update Status</th>
            </tr>


            <?php while ($o = mysqli_fetch_assoc($orders)): ?>

                <?php

                $current = in_array(
                    $o['status'],
                    $allowedStatuses,
                    true
                ) ? $o['status'] : 'Pending';

                ?>


                <tr>

                    <!-- ORDER ID -->

                    <td>
                        <strong>
                            #<?= $o['id'] ?>
                        </strong>
                    </td>


                    <!-- CUSTOMER -->

                    <td>
                        <?= htmlspecialchars(
                            $o['name'] ?? 'Deleted user'
                        ) ?>
                    </td>


                    <!-- EMAIL -->

                    <td>
                        <?= htmlspecialchars(
                            $o['email'] ?? '-'
                        ) ?>
                    </td>


                    <!-- TOTAL -->

                    <td>
                        <strong>
                            ₹<?= number_format(
                                (float)$o['total_amount'],
                                2
                            ) ?>
                        </strong>
                    </td>


                    <!-- PAYMENT METHOD -->

                    <td>

                        <span class="payment-method">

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

                        </span>

                    </td>


                    <!-- CURRENT STATUS -->

                    <td>

                        <span class="status status-<?= strtolower($current) ?>">

                            <?= htmlspecialchars($current) ?>

                        </span>

                    </td>


                    <!-- UPDATE STATUS -->

                    <td>

                        <form
                            class="inline"
                            method="post"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= $o['id'] ?>"
                            >


                            <select
                                name="status"
                                aria-label="Order status"
                            >

                                <?php foreach ($allowedStatuses as $s): ?>

                                    <option
                                        value="<?= $s ?>"
                                        <?= $current === $s ? 'selected' : '' ?>
                                    >
                                        <?= $s ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>


                            <button
                                class="btn smallbtn"
                                type="submit"
                            >
                                Save
                            </button>

                        </form>

                    </td>

                </tr>


            <?php endwhile; ?>

        </table>

    </div>

</section>


<style>

.payment-method {
    display: inline-block;
    padding: 7px 10px;
    border-radius: 7px;
    background: #f1f5f9;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.admin-orders table {
    width: 100%;
}

.admin-orders th,
.admin-orders td {
    padding: 12px;
}

</style>


<?php include '../includes/footer.php'; ?>