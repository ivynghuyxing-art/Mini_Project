<?php 

include '../../_base.php';
auth(['member']);

$_title = 'Payment';

$user_id = $_user->user_id;
$fine_id = 0;

if(is_get()){
    $fine_id = (int)get('fine_id',0);
}else if (is_post()){
    $fine_id = (int)post('fine_id',0);
}

$error_message ='';
$success_message ='';

if($fine_id <= 0){
    $error_message = 'Invalid fine ID.';
}

if(is_post() && $fine_id >0){
    try{
        _db->beginTransaction();

        $stm = $_db -> prepare("SELECT fine.fine_id, fine.amount,fine.payment_status FROM fine JOIN borrowing ON fine.borrowing_id = borrowing.borrowing_id WHERE fine.fine_id =? AND borrowing.user_id=? FOR UPDATE");
        $stm -> execute([$fine_id, $user_id]);
        $fine = $stm -> fetch();

        if(!$fine){
            throw new Exception('Fine not found or does not belong to the user.');
        }
        if($fine->payment_status ==='Paid'){
            throw new Exception('This fine has already been paid.');
        }
        if($fine->payment_status != 'Unpaid'){
            throw new Exception('This fine is not eligible for payment.');
        }
        $stm = $_db->prepare("UPDATE fine SET payment_status ='Paid',paid_at = CURRENT_TIMESTAMP WHERE fine_id =? AND payment_status = 'Unpaid'");
        $stm -> execute([$fine_id]);

        if($stm->rowCount() !==1){
            throw new Exception('Payment could not be completed.');
        }
        $_db->commit();

        redirect("payment.php?fine_id=$fine_id&paid=1");
    }
    catch(Trowable $e){
        if($_db->inTransaction()){
            $_db->rollBack();
        }
        $error_message = $e->getMessage();
    }
}

//retrieve fine details for html display
$fine = null;
if($fine_id >0){
    $stm = $_db->prepare("SELECT fine.fine_id,fine.amount,fine.reason,fine.payment_status,fine.created_at,fine.paid_at,borrowing.due_date,borrowing.return_date,book.title FROM fine JOIN borrowing ON fine.borrowing_id = borrowing.borrowing_id JOIN book ON borrowing.book_id=book.book_id WHERE fine.fine_id =? AND borrowing.user_id =?");
    $stm -> execute([$fine_id, $user_id]);
    $fine = $stm -> fetch();

    if(!$fine){
        $error_message = 'Fine record not found';
    }
}

//payment success message
if($fine && $fine -> payment_status =='Paid' && isset($_GET['paid'])){
    $success_message = 'Payment successful';
}
include '../../_head.php';
?>

<main class="main-content" id="main-content">

    <div class="fine-header">
        <h1>Pay Now</h1>
        <p>Pay your fine now</p>
    </div>
