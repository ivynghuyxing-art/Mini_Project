<?php

include '../_base.php';
auth(['admin']);

$_title = 'Home';

$id = $_SESSION['user']->user_id ?? '';
$stm = $_db->prepare('SELECT * FROM user WHERE user_id=?');
$stm->execute([$id]);
$u = $stm->fetch();

$stm = $_db->prepare('SELECT b.*, c.name FROM book b
                     JOIN category c ON c.category_id = b.category_id
                     LIMIT 5');
$stm->execute();
$book = $stm->fetchAll();

include '../admin_header.php';

?>

<main class="main-content">
<form class="form-home">
    <h1>Welcome to Story Vault, staff <?= encode($u->username)?></h1>
    
    <?php foreach($book as $b):?>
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
                

                    
                </div>
    <?php endforeach;?>
</form>
</main>