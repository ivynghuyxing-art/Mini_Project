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

if($fine_id <= 0){
    $error_message = 'Invalid fine ID.';
}

if(is_post() && $fine_id >0){
    try{
        $_db->beginTransaction();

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

        redirect("receipt.php?fine_id=$fine_id");
    }
    catch(Throwable $e){
        if($_db->inTransaction()){
            $_db->rollBack();
        }
        $error_message = $e->getMessage();
    }
}

//retrieve fine details for html display
$fine = null;
if($fine_id >0 && !$error_message){
    $stm = $_db->prepare("SELECT fine.fine_id,fine.amount,fine.reason,fine.payment_status,fine.created_at,fine.paid_at,borrowing.due_date,borrowing.return_date,book.title,user.username FROM fine JOIN borrowing ON fine.borrowing_id = borrowing.borrowing_id JOIN book ON borrowing.book_id=book.book_id JOIN user ON borrowing.user_id = user.user_id WHERE fine.fine_id =? AND borrowing.user_id =?");
    $stm -> execute([$fine_id, $user_id]);
    $fine = $stm -> fetch();

    if(!$fine){
        $error_message = 'Fine record not found';
    }else if($fine->payment_status ==='Paid'){
        redirect("receipt.php?fine_id=$fine_id");
    }
}

include '../../_head.php';
?>

<main class="main-content"  id="main-content">

        <div class="payment-header">

            <h1>Fine Payment</h1>

            <p>Review your fine details before making payment.</p>

        </div>


        <!-- Error Message -->

        <?php if ($error_message): ?>

            <div class="payment-error">
                <?= encode($error_message); ?>
            </div>

        <?php endif; ?>

        <?php if ($fine && $fine->payment_status === 'Unpaid'): ?>
            <div class ="payment-card">

                <h2>Payment Summary</h2>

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

                </div>
                <!-- Total Amount -->
                <div class="payment-total">

                    <span>Total Amount</span>
                    <h2>
                        RM <?= number_format($fine->amount, 2); ?>
                    </h2>

                </div>

                <!-- Unpaid Fine -->
                <div class="payment-method">

                    <h3>Payment Method</h3>

                    <div class="method-option">

                        <span class="method-icon">💳</span>

                        <div>

                            <strong>Demo Payment</strong>

                            <p>
                                Simulated payment for project demonstration.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Confirm Payment -->

                <form method="post" class="payment-form">

                    <input
                        type="hidden"
                        name="fine_id"
                        value="<?= $fine->fine_id; ?>"
                    >

                    <button type="submit" class="confirm-payment-btn">
                        Confirm Payment
                    </button>

                    <a href="fines.php" class="cancel-payment-btn">
                        Cancel
                    </a>

                </form>

            </div>

        <?php endif; ?>

    </div>

</main>

</body>
</html>

