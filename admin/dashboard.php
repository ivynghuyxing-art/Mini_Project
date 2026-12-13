<?php

include '../_base.php';

$_title = 'Dasboard';
$message = temp('message');

$id = $_SESSION['user']->user_id ?? '';
$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();

$stm = $_db->prepare('SELECT COUNT(*) FROM book');
$stm->execute();
$total = $stm->fetchColumn();


$stm = $_db->prepare('SELECT b.*, c.name FROM book b
                     LEFT JOIN category c ON c.category_id = b.category_id
                     ORDER BY b.book_id DESC
                     LIMIT 4');
$stm->execute();
$book = $stm->fetchAll();

$stm = $_db->prepare('SELECT fed.*, b.title, u.username FROM feedback fed
                    JOIN book b ON b.book_id = fed.book_id
                    JOIN user u ON u.user_id = fed.user_id
                    WHERE fed.rating = 5 LIMIT 6');
$stm->execute();
$feedbacks = $stm->fetchAll();

$stm = $_db->prepare('SELECT bor.*, u.username, b.title FROM borrowing bor
                    JOIN user u ON u.user_id = bor.user_id
                    JOIN book b ON b.book_id = bor.book_id
                    WHERE status = "RETURN" 
                    LIMIT 5
                    ');
$stm->execute();
$borrow = $stm->fetchAll();


include '../admin_header.php';

?>
<main class="main-content admin-dashboard-page">
    <?php if($message):?>
        <div class = "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
<form class="admin-dashboard">
    <section class="admin-dashboard-welcome">
        <div>
            <h1>Welcome to Story Vault, staff <?= encode($u->username) ?>!</h1>
            <p>Explore books and manage your library activities.</p>
        </div>
    </section>

    
<!-- Book Details Section -->
<section class="admin-book-section">

    <div class="admin-section-heading">
        <div>
            <h2>Book Details</h2>
            <p>Total <strong><?= $total ?></strong> book(s)</p>
        </div>

        <a href="/admin/book_management/read_book.php"
           class="admin-view-more">
            View More →
        </a>
    </div>

    <div class="dash-admin">

        <?php foreach ($book as $bok => $b): ?>

            <div class="card-dash-layout">

                <span class="number-dash-admin">
                    <?= $bok + 1 ?>
                </span>

                <div class="card-dash-admin">
                    <img
                        src="/images/Book_pic/<?= encode($b->image) ?>"
                        class="image-dash-admin"
                        alt="<?= encode($b->title) ?>"
                    >
                </div>

                <div class="book-into-dash">

                    <label>Title</label>
                    <p class="text-message">
                        <?= encode($b->title) ?>
                    </p>

                    <label>Author</label>
                    <p class="text-message">
                        <?= encode($b->author) ?>
                    </p>

                    <label>Genre</label>
                    <p class="text-category" id="color-category-dash">
                        <?= encode($b->name ?? 'Uncategorized') ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

    <h3>Top book feedback</h3>
    
        <div class="feedback_card">
                <table>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Book</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                    </tr>

                    <?php foreach($feedbacks as$f=>$fed):?>
                        <tr>
                            <td><?= $f + 1?></td>
                            <td><?= encode($fed->username)?></td>
                            <td><?= encode($fed->title)?></td>
                            <td>
                                <?= str_repeat('★', $fed->rating) ?><?= str_repeat('☆', 5 - $fed->rating) ?>
                                / <?= encode($fed->rating) ?>
                            </td>
                            <td>
                                <?= encode($fed->comment) ?>
                            </td>
                            <td>
                                <?= encode($fed->feedback_date) ?>
                            </td>
                            
                        </tr>
                    <?php endforeach; ?>
                </table>
                
        </div>

        <h3>Book record history</h3>
        
        <div class="borrow_card">
            <div class = "borrow-card-header">
                <a href="/admin/borrowing/borrowing.php"
                    class="admin-view-more">
                        View All →
                </a>
            </div>
                <table>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Book</th>
                        <th>Status</th>
                        <th>Return date</th>
                    </tr>

                    <?php foreach($borrow as $b=>$bor):?>
                        <tr>
                            
                                <td><?= $b + 1?></td>
                                <td><?= encode($bor->username)?></td>
                                <td><?= encode($bor->title)?></td>
                                <td>
                                    <?= encode($bor->status) ?>
                                </td>
                                <td>
                                    <?= encode($bor->return_date) ?>
                                </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

        </div>


</form>
</main>