<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int)$_SESSION['user_id'];

$r = mysqli_query($conn,
    "SELECT c.*, b.title, b.price, b.stock
     FROM cart c
     JOIN books b ON b.id = c.book_id
     WHERE c.user_id = $uid"
);

$rows = [];
$total = 0;

while ($x = mysqli_fetch_assoc($r)) {

    if ($x['quantity'] > $x['stock']) {
        $x['quantity'] = $x['stock'];
    }

    if ($x['quantity'] > 0) {
        $x['subtotal'] = $x['price'] * $x['quantity'];
        $total += $x['subtotal'];
        $rows[] = $x;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $rows) {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');

    $allowedPayments = [
        'Cash on Delivery',
        'UPI',
        'Card'
    ];

    if (
        $name === '' ||
        $phone === '' ||
        $address === '' ||
        $payment_method === '' ||
        !in_array($payment_method, $allowedPayments, true)
    ) {

        $error = 'Please fill all details and select a valid payment method.';

    } else {

        mysqli_begin_transaction($conn);

        try {

            $safe_payment = mysqli_real_escape_string(
                $conn,
                $payment_method
            );

            mysqli_query(
                $conn,
                "INSERT INTO orders
                (user_id, total_amount, status, payment_method)
                VALUES
                ($uid, $total, 'Pending', '$safe_payment')"
            );

            $oid = mysqli_insert_id($conn);

            foreach ($rows as $x) {

                $bid = (int)$x['book_id'];
                $q = (int)$x['quantity'];
                $price = (float)$x['price'];

                mysqli_query(
                    $conn,
                    "INSERT INTO order_items
                    (order_id, book_id, quantity, price)
                    VALUES
                    ($oid, $bid, $q, $price)"
                );

                mysqli_query(
                    $conn,
                    "UPDATE books
                     SET stock = stock - $q
                     WHERE id = $bid AND stock >= $q"
                );
            }

            mysqli_query(
                $conn,
                "DELETE FROM cart WHERE user_id = $uid"
            );

            mysqli_commit($conn);

            header('Location: orders.php?success=1');
            exit;

        } catch (Exception $e) {

            mysqli_rollback($conn);
            $error = 'Could not place order.';
        }
    }
}

$pageTitle = 'Checkout';
include 'includes/header.php';
?>

<section class="section">

    <h1>Checkout</h1>

    <?php if ($error): ?>

        <div class="alert error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <?php if (!$rows): ?>

        <div class="card empty">
            Your cart is empty.
        </div>

    <?php else: ?>

        <div class="checkout-grid">

            <!-- DELIVERY + PAYMENT FORM -->
            <div class="card">

                <h2>📦 Delivery Details</h2>

                <form method="post">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Enter your full name"
                        required
                    >


                    <label>Phone Number</label>

                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter your phone number"
                        required
                    >


                    <label>Delivery Address</label>

                    <textarea
                        name="address"
                        rows="5"
                        placeholder="Enter your complete address"
                        required
                    ></textarea>


                    <!-- PAYMENT METHOD -->

                    <label>💳 Payment Method</label>

                    <div class="payment-options">

                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="Cash on Delivery"
                                required
                            >

                            <span>
                                💵 Cash on Delivery
                            </span>

                        </label>


                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="UPI"
                            >

                            <span>
                                📱 UPI
                            </span>

                        </label>


                        <label class="payment-option">

                            <input
                                type="radio"
                                name="payment_method"
                                value="Card"
                            >

                            <span>
                                💳 Card
                            </span>

                        </label>

                    </div>


                    <button
                        type="submit"
                        class="btn"
                    >
                        🛍️ Buy Now
                    </button>

                </form>

            </div>


            <!-- ORDER SUMMARY -->

            <div class="card">

                <h2>🛒 Order Summary</h2>

                <?php foreach ($rows as $x): ?>

                    <div class="checkout-item">

                        <span>

                            <?= htmlspecialchars($x['title']) ?>

                            × <?= $x['quantity'] ?>

                        </span>

                        <strong>

                            ₹<?= number_format(
                                $x['subtotal'],
                                2
                            ) ?>

                        </strong>

                    </div>

                <?php endforeach; ?>


                <hr>


                <div class="checkout-total">

                    <span>
                        Order Total
                    </span>

                    <strong>
                        ₹<?= number_format(
                            $total,
                            2
                        ) ?>
                    </strong>

                </div>

            </div>

        </div>

    <?php endif; ?>

</section>


<style>

.checkout-grid {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 25px;
    margin-top: 25px;
}

.checkout-grid .card {
    padding: 25px;
}

.checkout-grid h2 {
    margin-bottom: 20px;
}

.checkout-grid label {
    display: block;
    font-weight: 600;
    margin-top: 15px;
    margin-bottom: 7px;
}

.checkout-grid input,
.checkout-grid textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: inherit;
    font-size: 15px;
    box-sizing: border-box;
}

.checkout-grid input:focus,
.checkout-grid textarea:focus {
    outline: none;
    border-color: #1d4f91;
}


/* PAYMENT */

.payment-options {
    margin-top: 10px;
}

.payment-option {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 13px;
    margin: 8px 0;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500 !important;
    transition: 0.2s;
}

.payment-option:hover {
    border-color: #1d4f91;
    background: #f7faff;
}

.payment-option input {
    width: auto !important;
    margin: 0;
    cursor: pointer;
}

.payment-option span {
    cursor: pointer;
}


/* BUY BUTTON */

.checkout-grid .btn {
    margin-top: 20px;
    width: 100%;
    padding: 13px;
    font-size: 16px;
}


/* ORDER SUMMARY */

.checkout-item {
    display: flex;
    justify-content: space-between;
    padding: 13px 0;
    border-bottom: 1px solid #eee;
}

.checkout-total {
    display: flex;
    justify-content: space-between;
    font-size: 20px;
    margin-top: 15px;
    color: #123b70;
}


/* MOBILE */

@media (max-width: 700px) {

    .checkout-grid {
        grid-template-columns: 1fr;
    }

}

</style>


<?php include 'includes/footer.php'; ?> 