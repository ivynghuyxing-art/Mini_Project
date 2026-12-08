<?php

include '../../_base.php';
auth(['admin']);

$_title='Fine Management';

//for statistic card
include '../../admin_header.php';

$stm = $_db-> prepare("SELECR COALESCE(SUM(amount),0) AS total_fines, COALESCE(SUM(CASE WHEN payment_status = 'Paid' THEN amount ELSE 0 END),0) AS total_paid, COASLESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN amount ELSE 0 END),0) AS total_unpaid, COUNT(*) AS fine_records FROM fine");
$stm -> execute();
$stats = $stm ->fetch(PDO::FETCH_OBJ);

//search, filter and sorting
$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? 'All');
$sort = $_GET['sort'] ?? 'newest';

//pagination
$record_per_page = 10;
$page = max(1,(int)get('page',1));
$offset = ($page - 1) * $record_per_page;

$where = [];
$params=[];

if(!$search !== ''){
    $where[] = "(CAST(f.fine_id AS CHAR) LIKE ? OR u.username LIKE ? OR b.title LIKE ?)";
    $keyword = "%search%";
    $params = [$keyword, $keyword, $keyword];
}
if ($status === 'Paid' || $status === 'Unpaid'){
    $where[] = "f.payment_status = ?";
    $params= $status;
}
$where_sql = '';

if(!empty($where)){
    $where_sql=" WHERE ".implode(" AND",$where);
}

//count sql
$stm = $_db->prepare("SELECT COUNT(*) FROM fine f JOIN borrowing br ON f.borrowing_id = br.borrowing_id JOIN user u ON br.user_id = u.user_id JOIN book b ON br.book_id = b.book_id ");
$stm->execute();
$total_records = $stm->fetchColumn();

$total_pages = max(1,(int)ceil($total_records / $record_per_page));


?>
<div class= "report-container">
    <div class = "report-header">
        <div>
            <h2>Fine Management</h2>
            <p>Manage and monitor member fines record.</p>
        </div>
    </div>
</div>
