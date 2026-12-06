<?php

include '../_base.php';


$id = $_SESSION['user']->user_id ?? '';

$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();

$stm = $_db->prepare('SELECT bor.*, b.*
                    FROM borrowing bor
                    LEFT JOIN book b ON b.book_id = bor.book_id
                    WHERE user_id=?');
$stm->execute([$id]);
$borrow = $stm->fetchAll();

$_title = 'Home';


include '../_head.php';

?>
<main class="main-content">
<form>
    <h1 class="form-user-name"> Welcome to Library Vault <?= encode($u->username) ?></h1>

    <h3>Top recomember book</h3>
    <?php foreach($borrow as $bor): ?>
    <div class="top_book">
        <img src="/images/Book_pic/<?php $bor->image?>" alt="<?php $bor->title ?>">


        <Label>Title</Label>
        <?= encode($bor->title) ?>
    </div>
    <?php endforeach; ?>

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
    </div>
</form>

</main>


