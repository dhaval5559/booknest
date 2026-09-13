<?php

session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';


    /* Validate Details */

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($pass) < 6
    ) {

        $error = 'Enter valid details. Password must be at least 6 characters.';

    }

    /* Confirm Password */

    elseif ($pass !== $confirm_pass) {

        $error = 'Password and Confirm Password do not match.';

    }

    else {

        $e = mysqli_real_escape_string($conn, $email);

        $check = mysqli_query(
            $conn,
            "SELECT id FROM users WHERE email='$e'"
        );


        if (mysqli_num_rows($check)) {

            $error = 'Email already registered.';

        }

        else {

            $n = mysqli_real_escape_string($conn, $name);

            $hash = password_hash(
                $pass,
                PASSWORD_DEFAULT
            );

            mysqli_query(
                $conn,
                "INSERT INTO users(name,email,password)
                 VALUES('$n','$e','$hash')"
            );

            header('Location: login.php?registered=1');
            exit;
        }
    }
}


$pageTitle = 'Register';

include 'includes/header.php';

?>

<section class="auth section">

    <div class="form card">

        <h1>Create Account</h1>


        <?php if ($error): ?>

            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <form method="post">

            <!-- Name -->

            <label>Name</label>

            <input
                type="text"
                name="name"
                placeholder="Enter your name"
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                required
            >


            <!-- Email -->

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                required
            >


            <!-- Password -->

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Minimum 6 characters"
                required
            >


            <!-- Confirm Password -->

            <label>Confirm Password</label>

            <input
                type="password"
                name="confirm_password"
                placeholder="Re-enter your password"
                required
            >


            <!-- Register -->

            <button
                class="btn"
                type="submit"
            >
                Register
            </button>

        </form>


        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</section>


<?php include 'includes/footer.php'; ?>