<?php 
include '../../_base.php'; 

$_title = 'Member';
auth(['admin']);
include '../../admin_header.php';

$stm= $_db->prepare('SELECT * FROM user WHERE role = "member"');
$stm->execute();
$u = $stm->fetchAll();

?>
<main class="main-content">
<form>
    <div class="admin-member-management">
        <div>
            <h1>Member management</h1>
            <p>View all the member detail</p>
        </div>
    </div>
    
    <div class="member-card">
        <?php if($u):?>
            <table class="member-table">
                  <tr>
                        <th>Profile photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        
                    </tr>
               <?php foreach($u as $member): ?>
                    <tr>
                        <td>
                          <?php if($member->profile_photo): ?>
                            <img src="/images/profile_pic/<?= encode($member->profile_photo)?>" alt="Profile photo" class="profile_picture">
                           <?php else: ?>
                            <img src="/images/profile_pic/sample.jpg" alt="No profile photo" class="profile_picture">
                            <?php endif ?>
                        </td>
                        <td><?= encode($member->username) ?></td>
                        <td><?= encode($member->email) ?></td>
                        <td>
                            <a href="/admin/member/details.php?user_id=<?=$member->user_id?>" class="btn-details-m">Details</a>
                        </td>   
                        
                        
                    </tr>
                <?php endforeach ?>
             </table>
        <?php else: ?>
                <h3>No member found</h3>
        <?php endif ?>

    </div>
</form>
</main>
<?php 
include '../../_footer.php'; 
?>