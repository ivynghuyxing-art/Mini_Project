<?php 

include '../../_base.php';
auth(['member']);

$_title = 'Payment Receipt';

$user_id = $_user -> user_id;

//get fine id

$fine_id = (int)get('fine_id',0);
$error_message ='';
$fine = null;

if($fine_id <0){
    $error_message = "Invalid fine ID";
}else{
    //retrieve paid fine details
     $stm = $_db->prepare("SELECT fine.fine_id,fine.amount,fine.reason,fine.payment_status,fine.created_at,fine.paid_at,borrowing.due_date,borrowing.return_date,book.title,user.username FROM fine JOIN borrowing ON fine.borrowing_id = borrowing.borrowing_id JOIN book ON borrowing.book_id=book.book_id JOIN user ON borrowing.user_id = user.user_id WHERE fine.fine_id =? AND borrowing.user_id =? AND fine.payment_status ='Paid'");
    $stm -> execute([$fine_id,$user_id]);
    $fine = $stm -> fetch();
}

//validate receipt
if(!$fine){
    $error_message = 'Receipt not found.';
}

include '../../_head.php';

?>
<main class ="main-content" id = "main-content">
    <div class ="payment-header">
        <h1>Payment Receipt</h1>
        <p>View your receipt</p>
    </div>

    <?php if ($error_message): ?>
        <div class="payment-error"><?= encode($error_message) ?></div>

    <a href ="fines.php" class ="back-btn">
        Back to fine
    </a>
    
    <?php elseif ($fine): ?>
        <div class = "payment-card">
            <div class = "already-paid">
                <div class ="paid-icon">
                    ✓
                </div>

                <h3> Payment Already Completed.</h3>
                <p class = "paid-description">Payment already been completed</p>
            </div>
            
            <h2> Payment Summary</h2>
            <div class="payment-details">
                 <div class="detail-row">
                        <span>Member Name</span>

                        <strong>
                            <?= encode($fine->username); ?>
                        </strong>

                    </div>

                    <div class="detail-row">

                        <span>Fine ID</span>

                        <strong>
                            #<?= $fine->fine_id; ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Book Title</span>

                        <strong>
                            <?= encode($fine->title); ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Due Date</span>

                        <strong>
                            <?= encode($fine->due_date); ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Return Date</span>

                        <strong>
                            <?= encode($fine->return_date ?? '-'); ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Reason</span>

                        <strong>
                            <?= encode($fine->reason); ?>
                        </strong>

                    </div>


                    <div class="detail-row">

                        <span>Payment Status</span>

                        <strong>
                            <?= encode($fine->payment_status); ?>
                        </strong>

                    </div>

                    <div class ="detail-row">
                        <span>Paid At</span>

                        <strong>
                            <?=encode($fine->paid_at ?? '-');?>
                        </strong>

                    </div>

                </div>


                <!-- Total Amount -->

                <div class="payment-total">

                    <span>Total Amount</span>

                    <h2>
                        RM <?= number_format($fine->amount, 2); ?>
                    </h2>

                </div>
                <a href ="fines.php" class= "back-btn">
                    Back to fines
                </a>
        </div>
    <?php endif; ?>
</main>
