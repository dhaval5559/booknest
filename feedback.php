<?php
session_start();
require_once 'config/database.php';

/* Login check */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* Create feedback table if not exists */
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

/* Submit Feedback */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $book_id = intval($_POST['book_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if ($book_id <= 0 || $rating < 1 || $rating > 5 || empty($comment)) {
        $message = "Please fill all fields correctly.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO feedback (user_id, book_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iiis",
            $user_id,
            $book_id,
            $rating,
            $comment
        );

        if ($stmt->execute()) {
            $message = "Feedback submitted successfully!";
        } else {
            $message = "Something went wrong.";
        }

        $stmt->close();
    }
}

/* Get books */
$books = $conn->query("
    SELECT id, title
    FROM books
    ORDER BY title ASC
");

/* Get latest feedback */
$feedbacks = $conn->query("
    SELECT 
        f.rating,
        f.comment,
        f.created_at,
        b.title,
        u.name
    FROM feedback f
    LEFT JOIN books b ON f.book_id = b.id
    LEFT JOIN users u ON f.user_id = u.id
    ORDER BY f.created_at DESC
    LIMIT 10
");
?>
<?php
$pageTitle = 'Feedback';
include 'includes/header.php';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Feedback - Book Store</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f6f8fb;
            color: #222;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
        }

        .feedback-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
            color: #222;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        .message {
            background: #e8f8ee;
            color: #16803c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        select:focus,
        textarea:focus {
            border-color: #555;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 5px;
        }

        .rating input {
            display: none;
        }

        .rating label {
            font-size: 35px;
            color: #ccc;
            cursor: pointer;
            margin: 0;
        }

        .rating label:hover,
        .rating label:hover ~ label,
        .rating input:checked ~ label {
            color: #f5b301;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #222;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #444;
        }

        .reviews {
            margin-top: 40px;
        }

        .reviews h2 {
            margin-bottom: 20px;
        }

        .review {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 8px;
        }

        .user-name {
            font-weight: bold;
        }

        .book-name {
            color: #777;
            font-size: 14px;
        }

        .stars {
            color: #f5b301;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .comment {
            color: #555;
            line-height: 1.6;
        }

        .date {
            color: #999;
            font-size: 12px;
            margin-top: 10px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #333;
        }

        @media (max-width: 600px) {

            .container {
                width: 94%;
                margin: 20px auto;
            }

            .feedback-box {
                padding: 20px;
            }

            .review-header {
                flex-direction: column;
                gap: 5px;
            }
        }

    </style>
</head>

<body>

<div class="container">

    <a href="index.php" class="back-btn">← Back to Home</a>

    <div class="feedback-box">

        <h1>Share Your Feedback</h1>

        <p class="subtitle">
            Tell us about your experience with our books and service.
        </p>

        <?php if (!empty($message)): ?>

            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <!-- Book -->

            <div class="form-group">

                <label>Select Book</label>

                <select name="book_id" required>

                    <option value="">-- Select a Book --</option>

                    <?php if ($books && $books->num_rows > 0): ?>

                        <?php while ($book = $books->fetch_assoc()): ?>

                            <option value="<?php echo $book['id']; ?>">
                                <?php echo htmlspecialchars($book['title']); ?>
                            </option>

                        <?php endwhile; ?>

                    <?php endif; ?>

                </select>

            </div>


            <!-- Rating -->

            <div class="form-group">

                <label>Rating</label>

                <div class="rating">

                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5">★</label>

                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4">★</label>

                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3">★</label>

                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2">★</label>

                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1">★</label>

                </div>

            </div>


            <!-- Comment -->

            <div class="form-group">

                <label>Your Feedback</label>

                <textarea
                    name="comment"
                    placeholder="Write your feedback here..."
                    required
                ></textarea>

            </div>


            <button type="submit" class="submit-btn">
                Submit Feedback
            </button>

        </form>

    </div>


    <!-- Reviews -->

    <div class="reviews">

        <h2>Recent Feedback</h2>

        <?php if ($feedbacks && $feedbacks->num_rows > 0): ?>

            <?php while ($feedback = $feedbacks->fetch_assoc()): ?>

                <div class="review">

                    <div class="review-header">

                        <div>

                            <div class="user-name">
                                <?php echo htmlspecialchars($feedback['name'] ?? 'User'); ?>
                            </div>

                            <div class="book-name">
                                Book:
                                <?php echo htmlspecialchars($feedback['title'] ?? 'Unknown Book'); ?>
                            </div>

                        </div>

                    </div>


                    <div class="stars">

                        <?php
                        for ($i = 1; $i <= 5; $i++) {

                            if ($i <= $feedback['rating']) {
                                echo "★";
                            } else {
                                echo "☆";
                            }

                        }
                        ?>

                    </div>


                    <div class="comment">

                        <?php
                        echo nl2br(
                            htmlspecialchars($feedback['comment'])
                        );
                        ?>

                    </div>


                    <div class="date">

                        <?php
                        echo date(
                            "d M Y",
                            strtotime($feedback['created_at'])
                        );
                        ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="review">

                <p>No feedback available yet.</p>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>