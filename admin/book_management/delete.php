<?php 

include '../../_base.php';

$book_id = req('book_id');
auth(['admin']);

$stm = $_db->prepare('SELECT * FROM book WHERE book_id = ?');
$stm->execute([$book_id]);
    
$book = $stm->fetch();

if(!$book_id){
    temp('message', 'Boodk not found');
    redirect('/admin/book_management/read_book.php');
}

$stm = $_db->prepare('SELECT COUNT(*) FROM borrowing WHERE book_id =? ');
$stm->execute([$book_id]);
$borrow_book = $stm->fetchColumn();

if($borrow_book > 0 ){
    temp('message', "Cannot deleted, book ". ($book->title). " have member borrowed");
    redirect('/admin/book_management/read_book.php');
}


if(is_post()){
    $stm = $_db->prepare('DELETE FROM book WHERE book_id =? ');
    $stm->execute([$book_id]);

    $f = $_SERVER['DOCUMENT_ROOT'] . "/images/Book_pic/$book->image";
    if ($book->image && file_exists($f)) {
        unlink($f);
    }
            
    temp('message', 'Book '.($book->title).' has deleted');
    redirect('/admin/book_management/read_book.php');
}

$stm = $_db->prepare('SELECT COUNT(*) FROM book WHERE book_id <=?');
$stm->execute([$book_id]);
$id = $stm->fetchColumn();

include '../../admin_header.php';
?>
<main class="main-content">
    <div class="Message_delete_book">
        <h1>Deleting Book details</h1>
    </div>
<form method="post">
    <div class="delete-card">
        <label>Delete</label>
        <div class="warning-card">
           <h4> Are you sure delete this book record? </h4>
        </div>
         <div class="info-row">
            <span class="label-delete"> ID </span>
            <span class="value-delete"><?= encode($id)?> </span>

            <span class="label-delete"> Title </span>
            <span class="value-delete"><?= encode($book->title)?></span> 

            <span class="label-delete"> Author </span>
            <span class="value-delete"><?= encode($book->author)?></span> 

            <span class="label-delete"> Description </span> 
            <span class="value-delete"><?= encode($book->description) ?></span> 
            
            <span class="label-delete"> Category </span>
            <span class="value-delete"><?= encode($book->category_id)?></span> 

            <span class="label-delete"> Quantity </span>
            <span class="value-delete"><?= $book->quantity ?></span> 

            <span class="label-delete"> Available quantity </span>
            <span class="value-delete"><?= $book->available_quantity ?></span>

        </div>
        <section>
            <a href="/admin/book_management/read_book.php" class="cancel-btn-delete">Cancel</a>
            <button class="confirm-delete-book">Confirm</button>
        </section>

    </div>
</form>
</main> 

<?php 

include '../../_footer.php';
?>