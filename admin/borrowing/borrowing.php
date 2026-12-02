<?php 
include '../../_base.php'; 

$_title = 'Borrow Book';

// Automatically update overdue borrowing records
$stm = $_db->prepare("
    UPDATE borrowing
    SET status = 'OVERDUE'
    WHERE status = 'APPROVAL'
    AND due_date < CURDATE()
");
$stm->execute();

$user_id = req('user_id');

$stm= $_db->prepare('SELECT bor.*, username, title FROM borrowing bor
                    LEFT JOIN book b ON b.book_id = bor.book_id
                    LEFT JOIN user u ON u.user_id = bor.user_id
                    ORDER BY bor.borrowing_id DESC');
$stm->execute();
$borrows = $stm->fetchAll();


auth(['admin']);
include '../../admin_header.php';
?>
<main class="main-content">


<form>
    <div class="admin-borrow-managment">
        <h1>Borrow management</h1>

        <p>All the borrow record from member</p>
    </div>
    <div class="borrow-card">
        <?php if($borrows):?>
            <?php foreach($borrows as $r=>$row): ?>
                <table class="borrow-t">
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

                    <tr>
                        <td><?= $r + 1?></td>
                        <td><?= encode($row->username ?? 'Unknown') ?></td>
                        <td><?= encode($row->title) ?></td>
                        <td><?= encode($row->borrow_date) ?></td>
                        <td><?= encode($row->due_date) ?></td>
                        <?php if($row->status == 'RETURN'):?>
                            <td><?= encode($row->return_date) ?></td>

                        <?php elseif($row->status == 'REJECT'):?>
                             <td>Book has rejected</td>
                        <?php else:?>
                            <td>Not yet return</td>
                        <?php endif?>
                        <td class="status-<?= strtolower(encode($row->status)) ?>">
                            <?= encode($row->status)?>
                        </td>
                        <td>RM<?= encode($row->fine_amount) ?></td>
                        <td>
                            <button>
                                <a href="/admin/borrowing/update.php?borrowing_id=<?= $row->borrowing_id ?>" id="Bor-admin">Update</a>
                            </button>
                        </td>

                    </tr>
                </table>
            <?php endforeach ?>
        <?php else: ?>
                <h3>No borrow book found</h3>
        <?php endif ?>

    </div>



</form>
</main>
<?php 
include '../../_footer.php'; 
?>