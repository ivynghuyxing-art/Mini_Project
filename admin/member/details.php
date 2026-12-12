<?php 
include '../../_base.php';

$_id = req('user_id');
$_err = [];

auth(['admin']);
$stm = $_db->prepare('SELECT username , email, profile_photo FROM user 
                    WHERE user_id = ?');
$stm->execute([$_id]);
$u = $stm->fetch();

if(!$u){
    temp('message', 'Member not exits');
    redirect('/admin/member/member.php');
}
$stm = $_db->prepare('SELECT * FROM borrowing WHERE user_id = ? ORDER BY borrow_date DESC');
$stm->execute([$_id]);
$borrow_record = $stm->fetchAll();

$name = $u->username;
$email= $u->email;
$profile_photo= $u->profile_photo;
$photo = $u->profile_photo;




$title = 'Member detail';
include '../../admin_header.php';
?>
<main class="main-content">
    <div class="Back_button">
        <a href="/admin/member/member.php" class="btn-back-member">Back member page</a>
    </div>
<form method="post">
    <div class="u-card">
    <label for="photo">Photo</label>
    <?php if(!empty($u->profile_photo)): ?>
        <img src="/images/profile_pic/<?= encode($u->profile_photo)?>" alt="Profile photo" class="profile_picture">
    <?php else:?>
        <p>No photo yet</p>
    <?php endif; ?>

    <label>Member ID</label>
    <?= encode($_id)?>

    <label for="username">Name</label>
    <?= encode($name) ?>
 

    <label for="email">Email</label>
    <h3 class="email-u">
        <?= encode($u->email)?>
    </h3>
    <?php if($borrow_record):?>
    <table>
        <tr>
            <th>Borrow Id</th>
            <th>Book Id</th>
            <th>Borrow date</th>
            <th>Due date</th>
            <th>Return date</th>
            <th>Status</th>
            <th>Fine </th>
        </tr>
  

        
        <?php foreach($borrow_record as $b):?>
            <tr>
                <td> <?= encode($b->borrowing_id) ?></td>
                <td> <?= encode($b->book_id) ?></td>
                <td> <?= encode($b->borrow_date) ?></td>
                <td> <?= encode($b->due_date) ?></td>

                <?php if($b->status == 'REJECT'){
                    $b->return_date = 'Rejected';
                }
                else if($b->status == 'PENDING'){
                    $b->return_date = 'Waiting approval';
                }
                ?>
                <td> <?= encode($b->return_date ?? 'Not returned')?></td>
                <td> <?= encode($b->status) ?></td>
                <td> <?= encode($b->fine_amount) ?></td>
            </tr>
            <?php endforeach;?>
        <?php else: ?>
            <p>This member has no borrow yet</p>
        <?php endif?>
    </table>

    </div>
</form>
        </main>
<?php 
include '../../_footer.php';
?>