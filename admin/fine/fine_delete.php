<?php 
include '../../_base.php';
auth(['admin']);
$_title ="Fine Management";

$fine_id = (int)get('fine_id',0);

if($fine_id <=0){
    temp('message','Imvalid fine ID');
    redirect('fine.php');
}

$stm = $_db->prepare("SELECT fine_id FROM fine WHERE fine_id = ?");
$stm -> execute([$fine_id]);
$fine= $stm->fetch();

if(!$fine){
    temp('message','Fine record not found');
    redirect('fine.php');
}
$stm = $_db->prepare("DELETE FROM fine WHERE fine_id = ?");
$stm->execute([$fine_id]);
temp('message','Fine record deleted successfully!');
redirect('fine.php');



include '../../admin_header.php';

?>
