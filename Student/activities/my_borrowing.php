<?php

include '../../_base.php';

$_title = 'My Borrowing';
auth(['member']);
$message = temp('message');
$book_id = (int)req('book_id');
$_user = req('user_id');
$_err = [];

$_user = $_SESSION['user']->user_id;

$stm = $_db->prepare('SELECT bk.title, bk.image, bk.author, bk.category_id, bk.description,
                        c.name AS category_name
                        FROM book bk 
                        JOIN category c ON bk.category_id = c.category_id
                        WHERE bk.book_id =?');
$stm->execute([$book_id]);
$_b = $stm->fetch();

if (!$_b) {
    redirect('/Student/book/browse.php');
}


$stm = $_db->prepare("SELECT COUNT(*) FROM borrowing WHERE user_id = ? 
                    AND book_id = ? 
                    AND status IN ('PENDING', 'APPROVAL')");
$stm->execute([$_user, $book_id]);

if($stm->fetchColumn() > 0){
    temp('message', 'The book have borrow before');
    redirect('/Student/book/browse.php');   
}

$_return_date = date('Y-m-d', strtotime('+8 days'));
$_current = date('Y-m-d');
$max_days = date('Y-m-d', strtotime('+2 weeks'));

if(is_post()){
    $_due_date = req('due_date');


    if($_due_date == ''){
        $_err['due_date'] = 'Required, please fill in due date ';
    }
    else if($_due_date == $_current){
        $_err['due_date'] = 'Invalid, return cannot be same as borrow date';
    }
    else if ($_due_date > $max_days){
        $_err['due_date'] = 'Return date cannot more then 2 weeks ';
    }

    if (!$_err) {
        try {

            $stm = $_db->prepare('UPDATE book SET available_quantity = available_quantity - 1 
                            WHERE book_id =? AND available_quantity > 0');
            $stm->execute([$book_id]);

            if ($stm->rowCount() === 0) {
                throw new ErrorException("Sorry, the book out of stock");
            }
            $stm = $_db->prepare('INSERT INTO borrowing (user_id, borrow_date, book_id
            , due_date, status) VALUES (?, ?, ?, ?, ?)');

            $stm->execute([$_user,$_current, $book_id, $_due_date, 'pending']);
            temp('message', 'Borrow successful, now waiting for approval from admin!');
            redirect('/Student/activities/history.php');
        }catch(ErrorException $e){
         echo $e->getMessage();
        }
    }
    
}

include '../../_head.php';

?>
<main class="main-content">

<form method="post" enctype="multipart/form-data">
    <?php if($message):?>
        <div class= "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
    <div class="borrow-card-member">
        <label>Book details</label>

        <div class="books">
            <img src="/images/Book_pic/<?= encode($_b->image) ?>"
                 alt="<?= encode($_b->title) ?>">
        </div>
            <div class="book_detail">
                <p>
                    <strong>Title:</strong> <?= encode($_b->title) ?> <br>
                    <strong>Author:</strong> <?= encode($_b->author) ?> <br>
                    <strong>Description:</strong> <?= encode($_b->description) ?> <br>
                    <strong>Category:</strong> <?= encode($_b->category_name) ?>
                </p>
            </div>
        

        <div class="Date-card">
            <label>Borrow date</label>
            <input type="date" name="borrow_date" value="<?= $_current ?>" readonly>

            <label>Due date</label>
            <?php html_date('due_date',"min='" . date('Y-m-d', strtotime('+1 day')) . "' max='$max_days'")?>
            <?php err('due_date') ?>
        
            <span class="Warning-overdue">
                <p>
                    If member did not return in time before the due time,
                    the libraries have the rule to charge the member. 

                    <br> 
                    Charge 2 to 5 days: RM <strong>5.00</strong> <br>
                    Charge 6 to 10 days: RM <strong>10.00</strong> <br>
                    If member didn't return more than 10 day every 5 day period charge RM 5
                </p>
            </span>

            <section>
                <button  class="cancel-borrow" type="button" onclick="location.href='/student/book/browse.php'">
                    Cancel
                </button>

                <button class="btn-confirm" type="submit">
                    Submit
                </button>
            </section>

        </div>
    </div>
</form>
</main>
<?php
include '../../_footer.php';
?>
