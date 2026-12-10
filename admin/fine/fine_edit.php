<?php 

include '../../_base.php';
auth(['admin']);

$_title = 'Fine Management';

$fine_id = (int)get('fine_id',0);

if($fine_id <=0){
    redirect ('fine.php');
}

$stm = $_db->prepare("SELECT f.fine_id,u.username,b.title,f.amount,f.reason,f.created_at,f.paid_at,f.payment_status FROM fine f JOIN borrowing br ON f.borrowing_id = br.borrowing_id JOIN user u ON br.user_id = u.user_id JOIN book b ON br.book_id = b.book_id WHERE f.fine_id = ?");
$stm -> execute([$fine_id]);
$fine = $stm->fetch(PDO::FETCH_OBJ);

if(!$fine){
    redirect('fine.php');
}

$error = '';

$amount = $fine->amount;
$reason = $fine->reason;
$payment_status = $fine->payment_status;

if(is_post()){
    $amount = trim(post('amount',''));
    $reason=trim(post('reason',''));
    $payment_status = post('payment_status','');

    if($amount === '' || !is_numeric($amount) || $amount <=0){
        $error = "Please enter a valid fine amount";
    }
    elseif($reason === ''){
        $error = "Please enter the fine reason";
    }
    elseif(!in_array($payment_status,['Paid','Unpaid'])){
        $error = "Invalid payment status";
    }
    else{
        if($payment_status === 'Paid'){
            if ($fine->payment_status ==='Unpaid'){
                $paid_at = date('Y-m-d H:i:s');
            }
            else{
                $paid_at = $fine -> paid_at;
            }
        }
        else{
            $paid_at = '0000-00-00 00:00:00';
        }
        $stm = $_db->prepare("UPDATE fine SET amount = ?,reason = ?,payment_status = ?,paid_at=? WHERE fine_id = ?");
        $stm ->execute([$amount,$reason,$payment_status,$paid_at,$fine_id]);
        temp('message','Fine record updated successful!');
        redirect('fine.php');
    }
}
include '../../admin_header.php';
?>

<div class = "fine-edit-container">
    <div class = "fine-edit-header">
        <div>
            <h2>Edit Fine</h2>
            <p>Update fine record information</p>
        </div>

        <a href = "fine.php" class = "back-btn">
            ← Back
        </a>
    </div>
    <div class = "fine-edit-card">
       <h3>Fine Information</h3>

            <div class = "fine-id-section">
                <label>Fine ID</label>
                <div class = "fine-id-box">
                    <p>#<?= encode((string)$fine->fine_id) ?></p>
                </div>
            </div>

            <div class = "fine-id-section">
                <label>Username</label>
                <div class = "fine-id-box">
                    <p><?= encode($fine->username) ?></p>
                </div>
            </div>

            <div class = "fine-id-section">
                <label>Book Title</label>
                <div class = fine-id-box>
                    <p><?= encode($fine->title) ?></p>
                </div>
            </div>

            <div class = "fine-id-section">
                <label>Created At</label>
                <div class = "fine-id-box">
                    <p><?= encode ($fine->created_at) ?></p>
                </div>
            </div>

        <?php if($error):?>
            <p class = "fine-edit-error">
                <?= encode($error) ?>
            </p>   
        <?php endif;?>

        <form method ="POST">
            <div class = "fine-edit-form-group">
                <label>Amount (RM)</label>
                <input type = "number" name="amount"step = "0.01" min="0.01" value ="<?= encode((string)$amount) ?>" required>
            </div>

            <div class = "fine-edit-form-group">
                <label>Reason</label>
                <textarea name = "reason" rows = "4" required><?= encode($reason) ?></textarea>
            </div>
                
            <div class = "fine-edit-form-group">
                <label>Payment Status</label>
                <select name = "payment_status" required>
                    <option value ="Unpaid"<?= $payment_status === 'Unpaid' ? 'selected' : '' ?>>
                        Unpaid
                    </option>
                    <option value ='Paid'<?= $payment_status === 'Paid' ? 'selected':'' ?>>
                        Paid
                    </option>
                </select>
            </div>
            <div class = "fine-edit-actions">
                <a href ="fine.php" class = "cancel-btn">
                    Cancel
                </a>
                <button type = "submit" class = "save-btn">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>