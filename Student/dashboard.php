<?php

include '../_base.php';


$id = $_SESSION['user']->user_id ?? '';
$book_id = req('book_id');


$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();
$message = temp('message');

if(!$u){
    redirect('/login/login.php');
}

$stm = $_db->prepare('SELECT bor.*, b.*, c.name, u.user_id
                    FROM borrowing bor
                    JOIN book b ON b.book_id = bor.book_id
                    JOIN category c ON b.category_id = c.category_id
                    JOIN user u ON u.user_id = bor.user_id
                    WHERE u.user_id =?
                    ');
$stm->execute([$id]);
$borrow = $stm->fetchAll();

$stm = $_db->prepare('SELECT b.*, c.name , f.rating FROM book b
                    JOIN category c ON c.category_id = b.category_id
                    JOIN feedback f ON f.book_id = b.book_id
                    GROUP BY b.book_id
                    ORDER BY rating DESC
                    LIMIT 5');
$stm->execute();
$book = $stm->fetchAll();



$_title = 'Home';


include '../_head.php';

?>
<main class="main-content">
    <?php if($message):?>
        <div class = "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
<form>
    <h1 class="form-user-name"> Welcome to Library Vault <?= encode($u->username) ?></h1>
    
    <h3 class="message-top-recommend">Top most recommend book</h3>
    <?php if($book):?>
        <div class="dashboard-member">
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
                        <a href="/Student/book/book_details.php?book_id=<?= encode($b->book_id) ?>" class="check-btn">View details</a>
                    </button>
                </div>
                
            <?php endforeach; ?>
        <?php else: ?>

            <div class="no-recommend-book-dash">
                <p>No recommend book feedback yet</p>
            </div>
    <?php endif?>
    </div>
    
    <h3>My borrow book</h3>
    <div class="box-borrow">
        <?php if($borrow):?>
            <table>
                <tr>
                    <th>No.</th>
                    <th>Title</th>
                    <th>Borrow date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
                    <?php foreach($borrow as $r => $b):?>
                <tr>
                
                    <td><?= $r + 1?></td>
                    <td><?= encode($b->title) ?></td>
                    <td><?= encode($b->borrow_date) ?></td>
                    <td><?= encode($b->due_date) ?></td>
                    <td><?= encode($b->status) ?></td>
                </tr>
                <?php endforeach;?>
            </table>

            <button class="view-history-btn">
                <a href="/Student/activities/history.php" class="btn-view">View book History</a>
            </button>

        <?php else:?>
            <p>No book has borrow yet</p>
        <?php endif?>

    </div>


    
</form>

</main>


