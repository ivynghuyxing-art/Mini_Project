<?php

include '../_base.php';

$_title = 'Dasboard';
$message = temp('message');

$id = $_SESSION['user']->user_id ?? '';
$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();


$stm = $_db->prepare('SELECT b.*, c.name FROM book b
                     JOIN category c ON c.category_id = b.category_id
                     LIMIT 5');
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
<main class="main-content">
    <?php if($message):?>
        <div class = "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
<form class="admin-dashboard">
    <h1>Welcome to Story Vault, staff <?= encode($u->username)?></h1>


    <h3>Book Details</h3>
    <div class="dash-admin">
        <?php foreach($book as $bok=>$b):?>
            <div class="card-dash-layout">
                <span class="number-dash-admin"><?= $bok + 1  ?></span>
                <div class="card-dash-admin">
                    <img src="/images/Book_pic/<?= encode($b->image) ?>" class="image-dash-admin" alt="<?= encode($b->title) ?>">            
                </div>
    
                <div class="book-into-dash">
                    <label>Title</label>
                    <p class="text-message"><?= encode($b->title) ?></p>

                    <label>Author</label>
                    <p class="text-message"><?= encode($b->author) ?></p>

                    <label>Gerne</label>
                    <p class="text-category" id="color-category-dash" ><?= encode($b->name) ?></p>
                </div>
            </div>
           
        <?php endforeach; ?>

        <div class="space-btn-dash">
            <button class="btn-view-details">
                    <a href="/admin/book_management/read_book.php" class="check-book">Visit book record</a>
            </button>
        </div>
    </div>

    <h3>Top book feedback</h3>
    
        <div class="feedback_card">
                <table>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Book</th>
                        <th>Rating</th>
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

                            
                        </tr>
                    <?php endforeach; ?>
                </table>
                
        </div>

        <h3>Book record history</h3>
        <div class="borrow_card">
                <table>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Book</th>
                        <th>Status</th>
                    </tr>

                    <?php foreach($borrow as $b=>$bor):?>
                        <tr>
                            
                                <td><?= $b + 1?></td>
                                <td><?= encode($bor->username)?></td>
                                <td><?= encode($bor->title)?></td>
                                <td>
                                    <?= encode($bor->status) ?>
                                </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

            
        </div>
    



</form>
</main>