
<?php 
include '../../_base.php'; 

$_title = 'Borrow Management';

// Automatically update overdue borrowing records
$stm = $_db->prepare("
    UPDATE borrowing
    SET status = 'OVERDUE'
    WHERE status = 'APPROVAL'
    AND due_date < CURDATE()
");
$stm->execute();

$user_id = req('user_id');

$stm = $_db->prepare('
    SELECT bor.*, username, title
    FROM borrowing bor
    LEFT JOIN book b ON b.book_id = bor.book_id
    LEFT JOIN user u ON u.user_id = bor.user_id
    ORDER BY bor.borrowing_id DESC
');
$stm->execute();
$borrows = $stm->fetchAll();
// ==========================================
// GET MESSAGE
// ==========================================

$message = temp('message');


auth(['admin']);
include '../../admin_header.php';
?>

<div class = "main-content">
    <?php if($message):?>
        <div class= "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
    
    <div class="admin-borrow-managment">
        <div>
            <h1>Borrow management</h1>
            <p>All the borrow record from member</p>
        </div>
    </div>

    <div class="borrow-card">

        <?php if($borrows): ?>

            <table class="borrow-t">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Book name</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($borrows as $r => $row): ?>

                        <tr>
                            <td><?= $r + 1 ?></td>

                            <td>
                                <?= encode($row->username ?? 'Unknown') ?>
                            </td>

                            <td>
                                <?= encode($row->title) ?>
                            </td>

                            <td>
                                <?= encode($row->borrow_date) ?>
                            </td>

                            <td>
                                <?= encode($row->due_date) ?>
                            </td>

                            <?php if($row->status == 'RETURN'): ?>

                                <td>
                                    <?= encode($row->return_date) ?>
                                </td>

                            <?php elseif($row->status == 'REJECT'): ?>

                                <td>Book has rejected</td>

                            <?php elseif($row->status == 'PENDING'): ?>

                                <td>Waiting approval</td>

                            <?php else: ?>

                                <td>Not yet return</td>

                            <?php endif ?>

                           <td>
                                <span class="borrow-status status-<?= strtolower(encode($row->status)) ?>">
                                      <?= encode($row->status) ?>
                                 </span>
                            </td>

                            <td>
                                RM<?= number_format((float)$row->fine_amount, 2) ?>
                            </td>

                           <td>
                    
                               <a href="/admin/borrowing/update.php?borrowing_id=<?= $row->borrowing_id ?>" class="borrow-update-btn">
                                 Update
                                </a>
                            </td>
                            
                    <?php endforeach ?>
                </tbody>

            </table>

        <?php else: ?>

            <h3>No borrow book found</h3>

        <?php endif ?>

    </div>
</div>
</main>

<?php 
include '../../_footer.php'; 
?>
