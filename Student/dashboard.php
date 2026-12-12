
<?php

include '../_base.php';

$id = $_SESSION['user']->user_id ?? '';

if (!$id) {
    redirect('/login/login.php');
}

// Get current user
$stm = $_db->prepare('SELECT * FROM user WHERE user_id = ?');
$stm->execute([$id]);
$u = $stm->fetch();

if (!$u) {
    redirect('/login/login.php');
}

$message = temp('message');

// Get top 5 recommended books based on average rating
$stm = $_db->prepare("
    SELECT
        b.book_id,
        b.title,
        b.author,
        b.image,
        AVG(f.rating) AS average_rating,
        COUNT(f.rating) AS total_ratings
    FROM book b
    JOIN feedback f ON f.book_id = b.book_id
    GROUP BY b.book_id, b.title, b.author, b.image
    ORDER BY average_rating DESC, total_ratings DESC
    LIMIT 5
");
$stm->execute();
$books = $stm->fetchAll();

// Get latest 5 borrowing records for current member
$stm = $_db->prepare("
    SELECT
        bor.borrowing_id,
        bor.borrow_date,
        bor.due_date,
        bor.return_date,
        bor.status,
        b.title
    FROM borrowing bor
    JOIN book b ON b.book_id = bor.book_id
    WHERE bor.user_id = ?
    ORDER BY bor.borrowing_id DESC
    LIMIT 5
");
$stm->execute([$id]);
$borrowings = $stm->fetchAll();

// Get total borrowing records
$stm = $_db->prepare("
    SELECT COUNT(*)
    FROM borrowing
    WHERE user_id = ?
");
$stm->execute([$id]);
$total_borrowed = $stm->fetchColumn();

// Get total reservations
$stm = $_db->prepare("
    SELECT COUNT(*)
    FROM reservation
    WHERE user_id = ?
");
$stm->execute([$id]);
$total_reservations = $stm->fetchColumn();

// Get unpaid fine amount
$stm = $_db->prepare("
    SELECT COALESCE(SUM(f.amount), 0)
    FROM fine f
    JOIN borrowing bor ON bor.borrowing_id = f.borrowing_id
    WHERE bor.user_id = ?
    AND f.payment_status = 'Unpaid'
");
$stm->execute([$id]);
$unpaid_fines = $stm->fetchColumn();

$_title = 'Home';

include '../_head.php';

?>

<main class="main-content dashboard-page">

    <?php if ($message): ?>
        <div class="success-message">
            <?= encode($message) ?>
        </div>
    <?php endif; ?>

    <!-- Welcome Section -->
    <section class="dashboard-welcome">
        <div>
            <h1>Welcome back, <?= encode($u->username) ?>!</h1>
            <p>Explore books and manage your library activities.</p>
        </div>
    </section>

    <!-- Dashboard Statistics -->
    <section class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div>
                <p>Total Borrowed</p>
                <h2><?= (int)$total_borrowed ?></h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🔖</div>
            <div>
                <p>Reservations</p>
                <h2><?= (int)$total_reservations ?></h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div>
                <p>Unpaid Fines</p>
                <h2>RM <?= number_format((float)$unpaid_fines, 2) ?></h2>
            </div>
        </div>

    </section>

    <!-- Recommended Books -->
    <section class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>Top Recommended Books</h2>
                <p>Discover popular books rated by members.</p>
            </div>

            <a href="/Student/book/browse.php" class="section-link">
                Browse Books →
            </a>
        </div>

        <?php if ($books): ?>

            <div class="dashboard-book-grid">

                <?php foreach ($books as $b): ?>

                    <div class="dashboard-book-card">

                        <div class="dashboard-book-image">
                            <img
                                src="/images/Book_pic/<?= encode($b->image) ?>"
                                alt="<?= encode($b->title) ?>"
                            >
                        </div>

                        <div class="dashboard-book-info">

                            <h3><?= encode($b->title) ?></h3>

                            <p>
                                Author: <?= encode($b->author) ?>
                            </p>

                            <div class="book-rating">
                                ⭐ <?= number_format((float)$b->average_rating, 1) ?>/5
                                <span>
                                    (<?= (int)$b->total_ratings ?> ratings)
                                </span>
                            </div>

                            <a
                                href="/Student/book/book_details.php?book_id=<?= (int)$b->book_id ?>"
                                class="dashboard-view-btn"
                            >
                                View Details
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="dashboard-empty">
                <p>No recommended books available yet.</p>
            </div>

        <?php endif; ?>

    </section>

    <!-- Recent Borrowing -->
    <section class="dashboard-section">

        <div class="section-heading">
            <div>
                <h2>My Recent Borrowing</h2>
                <p>View your latest borrowing activities.</p>
            </div>

            <a href="/Student/activities/history.php" class="section-link">
                View All →
            </a>
        </div>

        <?php if ($borrowings): ?>

            <div class="dashboard-table-wrapper">

                <table class="dashboard-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Book Title</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($borrowings as $i => $b): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td><?= encode($b->title) ?></td>

                                <td><?= encode($b->borrow_date) ?></td>

                                <td><?= encode($b->due_date) ?></td>

                                <td>
                                    <span class="borrow-status">
                                        <?= encode($b->status) ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="dashboard-empty">
                <p>You have not borrowed any books yet.</p>
                <a href="/Student/book/browse.php">
                    Explore Books
                </a>
            </div>

        <?php endif; ?>

    </section>

</main>
