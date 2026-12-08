<?php

include '../_base.php';


$id = $_SESSION['user']->user_id ?? '';

$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();

$stm = $_db->prepare('SELECT bor.*, b.*, c.name
                    FROM borrowing bor
                    JOIN book b ON b.book_id = bor.book_id
                    JOIN category c ON b.category_id = c.category_id
                    ');
$stm->execute();
$borrow = $stm->fetchAll();

$stm = $_db->prepare('SELECT b.*, c.name , f.rating FROM book b
                    JOIN category c ON c.category_id = b.category_id
                    JOIN feedback f ON f.book_id = b.book_id
                    GROUP BY b.book_id
                    ORDER BY rating DESC
                    LIMIT 2');
$stm->execute();
$book = $stm->fetchAll();



$_title = 'Home';


include '../_head.php';

?>
<main class="main-content">
<form>
    <h1 class="form-user-name"> Welcome to Library Vault <?= encode($u->username) ?></h1>

    <h3>Top recomember book</h3>
    <?php if($book):?>
        <?php foreach($book as $b): ?>
            <div class="top_book">

                <div class="box-image-dash">
                    <img src="/images/Book_pic/<?= encode($b->image) ?>" alt="<?=encode($b->title)?>">
                </div>
                
                <div class="book-info-dash">
                    <Label>Title</Label>
                    <?= encode($b->title)?>

                    <Label>Author</Label>
                    <?= encode($b->author) ?>
                </div>
            

                <button class="btn-borrow-dash">
                    <a href="/Student/book/browse.php" class="check-btn">Ready to borrow</a>
                </button>
            </div>
        <?php endforeach; ?>
    <?php else: ?>

        <div class="no-recommend-book-dash">
            <p>No recommend book feedback yet</p>
        </div>
    <?php endif?>
    <h3>My borrow book</h3>

    <div class="box-borrow">
        <table>
            <tr>
                <th>No.</th>
                <th>Title</th>
                <th>Borrow date</th>
                <th>Due Date</th>
            </tr>
                <?php foreach($borrow as $r => $b):?>
            <tr>
               
                <td><?= $r + 1?></td>
                <td><?= encode($b->title) ?></td>
                <td><?= encode($b->borrow_date) ?></td>
                <td><?= encode($b->due_date) ?></td>
            </tr>
            <?php endforeach;?>
        </table>

        <button class="view-history-btn">
            <a href="/Student/activities/history.php" class="btn-view">View book History</a>
        </button>
    </div>


    
</form>

</main>


