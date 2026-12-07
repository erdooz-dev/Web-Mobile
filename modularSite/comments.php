<?php
$page = 'comments';
$path = '';

require $path . '../../pinclude/.secrets/dbConnect.inc';

$error = '';
$name = '';
$message = '';

// Process a submitted comment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        $error = 'Please enter both your name and a comment.';
    } elseif (strlen($name) > 100 || strlen($message) > 2000) {
        $error = 'Your name or comment is too long.';
    } else {
        $stmt = $mysqli->prepare(
            "INSERT INTO comments (name, message) VALUES (?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("ss", $name, $message);

            if ($stmt->execute()) {
                $stmt->close();
                $mysqli->close();

                header('Location: comments.php?submitted=1');
                exit;
            } else {
                $error = 'Unable to submit your comment. Please try again.';
            }

            $stmt->close();
        } else {
            $error = 'Unable to prepare your comment.';
        }
    }
}

// Retrieve existing comments
$records = [];

$result = $mysqli->query(
    "SELECT name, message FROM comments"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
}

require $path . 'assets/inc/header.php';
?>

<main id="main">
    <section class="section comments-section">

        <div class="article-main">
            <p class="eyebrow">JOIN THE CONVERSATION</p>
            <h1>Visitor Comments</h1>

            <p>
                Share your thoughts about Astoria Park or tell us
                about your favorite things to do here.
            </p>
        </div>

        <?php if (isset($_GET['submitted'])): ?>
            <p class="comment-success">
                Your comment was submitted successfully!
            </p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="comment-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <!-- Comment Form -->
        <form class="comment-form" action="comments.php" method="POST">

            <label for="name">Your Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <label for="message">Your Comment</label>
            <textarea
                id="message"
                name="message"
                maxlength="2000"
                rows="5"
                required
            ><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>

            <button type="submit">Submit Comment</button>

        </form>

        <!-- Display Existing Comments -->
        <section class="comment-list">
            <h2>Previous Comments</h2>

            <?php if (count($records) > 0): ?>

                <?php foreach ($records as $record): ?>
                    <article class="comment-card">
                        <h3>
                            <?php echo htmlspecialchars($record['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <p>
                            <?php echo nl2br(htmlspecialchars($record['message'], ENT_QUOTES, 'UTF-8')); ?>
                        </p>
                    </article>
                <?php endforeach; ?>

            <?php else: ?>
                <p>There are no comments yet. Be the first to leave one!</p>
            <?php endif; ?>

        </section>

    </section>
</main>

<?php
require $path . 'assets/inc/footer.php';

mysqli_close($mysqli);
?>
