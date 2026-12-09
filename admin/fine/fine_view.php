<?php

include '../../_base.php';

auth(['admin']);

$_title = "Fine Details";

$fine_id = get('fine_id',0);

if($fine_id <=0){
    redirect('fine.php');
}

//get fine details
$stm = $_db->prepare("SELECT f.fine_id, u.username,b.title,f.amount,f.reason,f.created_at,f.paid_at,f.payment_status FROM fine f JOIN borrowing br ON f.borrowing_id = br.borrowing_id JOIN user u ON br.user_id = u.user_id JOIN book b ON br.book_id = b.book_id WHERE f.fine_id = ? ");
$stm ->execute([$fine_id]);
$fine = $stm->fetch(PDO::FETCH_OBJ);

if(!$fine){
    redirect ('fine.php');

}
include '../../admin_header.php';
?>
<div class = "main-content">
    <div class="fine-view-container">

        <div class="fine-view-header">
            <div>
                <h2>Fine Details</h2>
                <p>View detailed information about this fine record</p>
            </div>

            <a href="fine.php" class="back-btn">← Back</a>
        </div>

        <div class="fine-view-card">

            <div class="fine-view-title">
                <h3>Fine ID: #<?= encode((string)$fine->fine_id) ?></h3>

                <span class="fine-status <?= strtolower($fine->payment_status) ?>">
                    <?= encode($fine->payment_status) ?>
                </span>
            </div>

            <h3 class="fine-section-title">Fine Information</h3>

            <div class="fine-detail-grid">

                <div class="fine-detail-item">
                    <label>Username</label>
                    <p><?= encode($fine->username) ?></p>
                </div>

                <div class="fine-detail-item">
                    <label>Book Title</label>
                    <p><?= encode($fine->title) ?></p>
                </div>

                <div class="fine-detail-item">
                    <label>Amount</label>
                    <p>RM <?= number_format((float)$fine->amount, 2) ?></p>
                </div>

                <div class="fine-detail-item">
                    <label>Payment Status</label>
                    <p><?= encode($fine->payment_status) ?></p>
                </div>

                <div class="fine-detail-item">
                    <label>Created At</label>
                    <p><?= encode($fine->created_at) ?></p>
                </div>

                <div class="fine-detail-item">
                    <label>Paid At</label>
                    <p>
                        <?= (!$fine->paid_at || str_starts_with($fine->paid_at, '0000-00-00'))
                            ? 'Not Paid Yet'
                            : encode($fine->paid_at) ?>
                    </p>
                </div>

                <div class="fine-detail-item full-width">
                    <label>Reason</label>
                    <p><?= encode($fine->reason) ?></p>
                </div>

            </div>

        </div>
    </div>
</div>