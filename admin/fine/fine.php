<?php

include '../../_base.php';
auth(['admin']);

$_title='Fine Management';


//search, filter and sorting
$search = trim(get('search', ''));
$filter = trim(get('filter', 'All'));
$sort = get('sort', 'newest');
$message = temp('message');

//validate status
if(!in_array($filter,['All','Paid','Unpaid'],true)){
    $filter = 'All';
}

$where = [];
$params=[];

if($search !== ''){
    $where[] = "(CAST(f.fine_id AS CHAR) LIKE ? OR u.username LIKE ? OR b.title LIKE ?)";
    $keyword = "%$search%";
    $params = [$keyword, $keyword, $keyword];
}
if ($filter === 'Paid' || $filter === 'Unpaid'){
    $where[] = "f.payment_status = ?";
    $params[]= $filter;
}
$where_sql = '';

if(!empty($where)){
    $where_sql=" WHERE " . implode(" AND ",$where);
}

//statistic card sql
$stm = $_db->prepare("SELECT COUNT(*) AS fine_records, COALESCE(SUM(amount),0) AS total_fines, COALESCE (SUM(CASE WHEN payment_status = 'Paid' THEN amount ELSE 0 END),0) AS total_paid,COALESCE(SUM(CASE WHEN payment_status = 'Unpaid' THEN amount ELSE 0 END),0) AS total_unpaid FROM fine");
$stm->execute();
$stats = $stm->fetch(PDO::FETCH_OBJ);

//sort options
$sort_options = ['newest' => 'f.created_at DESC', 'oldest' => 'f.created_at ASC','highest' => 'f.amount DESC','lowest'=>'f.amount ASC'];
$order_by = $sort_options[$sort] ?? $sort_options['newest'];

//fines table
$stm = $_db->prepare("SELECT f.fine_id, u.username,b.title,f.amount,f.reason,f.created_at,f.paid_at,f.payment_status FROM fine f JOIN borrowing br ON f.borrowing_id = br.borrowing_id JOIN user u ON br.user_id = u.user_id JOIN book b ON br.book_id = b.book_id $where_sql ORDER BY $order_by");
$stm->execute($params);
$fines = $stm->fetchAll(PDO::FETCH_OBJ);

//pagination
$record_per_page = 10;
$page = (int)get('page',1);

if($page < 1){
    $page =1;
}
$total_records = count($fines);
$total_pages = max(1,(int)ceil($total_records / $record_per_page));
if ($page>$total_pages){
    $page = $total_pages;
}
$offset = ($page-1) * $record_per_page;
$fines = array_slice($fines,$offset,$record_per_page);

include '../../admin_header.php';
?>
<div class= "fine-container">
    <?php if ($message):?>
        <div class = "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>

    <div class = "fine-header">
        <div>
            <h2>Fine Management</h2>
            <p>Manage and monitor member fines record.</p>
        </div>

        <a href = "fine_add.php" class= "fine-add-btn">
            + Add Fine
        </a>
    </div>

    <div class = "fine-stats">
        <div class = "fine-stats-card">
            <h4>Total Fines</h4>
            <h2>RM <?= number_format($stats->total_fines,2) ?></h2>
        </div>
        
        <div class = "fine-stats-card">
            <h4>Total Paid</h4>
            <h2>RM <?= number_format($stats->total_paid,2) ?></h2>
        </div>

        <div class = "fine-stats-card">
            <h4>Total Unpaid</h4>
            <h2>RM<?=number_format($stats->total_unpaid,2)  ?></h2>
        </div>

        <div class = "fine-stats-card">
            <h4>Fine Records</h4>
            <h2><?= $stats->fine_records ?></h2>
        </div>

    </div>

    <div class = "fine-toolbar">
        <form method = "GET" class = "fine-search">
            <input type="text" name ="search" placeholder = "Search Fine ID, username or book" value= "<?= encode($search) ?>">
        
            <select name= "filter">
                <option value ="All" <?= $filter === 'All' ? 'selected' : '' ?>>
                    All Status
                </option>

                <option value = "Paid" <?= $filter === 'Paid' ? 'selected' : '' ?>>
                    Paid
                </option>

                <option value = "Unpaid" <?= $filter === 'Unpaid' ? 'selected':'' ?>>
                    Unpaid
                </option>
            </select>

            <select name = "sort">
                <option value = "newest" <?= $sort === 'newest' ? 'selected' : '' ?>>
                    Newest
                </option>

                <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>
                    Oldest
                </option>

                <option value = "highest" <?= $sort === 'highest' ? 'selected' : '' ?>>
                    Highest
                </option>

                <option value = "lowest" <?= $sort === 'lowest' ? 'selected' :'' ?>>
                    Lowest
                </option>

            </select>

            <button type = "submit">Apply</button>
            <a href="fine.php" class = "reset-btn">Reset</a>
        </form>
    </div>

    <div class = "fine-table-wrapper">
        <table class = "fine-table">
            <thead>
                <tr>
                    <th> No</th>
                    <th>Fine ID</th>
                    <th>Name</th>
                    <th>Book Title</th>
                    <th>Amount</th>
                    <th>Reason</th>
                    <th>Created At</th>
                    <th>Paid At</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if(empty($fines)):?>
                    <tr>
                        <td colspan="10" class ="fine-empty">
                            No fine records.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($fines as $index => $fine):?>
                        <tr>
                            <td>
                                <?= $offset + $index + 1 ?>
                            </td>

                            <td>
                                <?= encode((string)$fine->fine_id) ?>
                            </td>

                            <td>
                                <?= encode($fine->username) ?>
                            </td>

                            <td>    
                                <?= encode($fine->title) ?>
                            </td>

                            <td>
                                RM <?= number_format($fine->amount,2) ?>
                            </td>

                            <td>
                                <?= encode($fine->reason) ?>
                            </td>

                            <td>
                                <?= encode((string)$fine->created_at) ?>
                            </td>

                            <td>
                               <?= ($fine->paid_at && !str_starts_with($fine->paid_at, '0000-00-00')) ? encode((string)$fine->paid_at) : 'Not paid yet' ?>
                            </td>

                            <td>
                                <?php if ($fine->payment_status === 'Paid'):?>
                                    <span class = "status-paid">
                                        Paid
                                    </span>
                                <?php else:?>
                                    <span class = "status-unpaid">
                                        Unpaid
                                    </span>
                                <?php endif;?>
                            </td>

                            <td class = "fines-action">
                                <a href = "fine_view.php?fine_id=<?= urlencode((string)$fine->fine_id) ?>">
                                    View
                                </a>

                                <a href = "fine_edit.php?fine_id=<?= urlencode((string)$fine->fine_id) ?>">
                                    Edit
                                </a>

                                <a href = "fine_delete.php?fine_id=<?= urlencode((string)$fine->fine_id) ?>" onclick = "return confirm ('Are you sure you want to delete this fine record?')">
                                    Delete
                                </a>

                            </td>
                        </tr>
                    <?php endforeach;?>
                <?php endif;?>
            </tbody>
        </table>
    </div>

    <div class ="fine-pagination">
        <?php if ($total_records > 0):?>
            <div class = "pagination">
                <span class = "page-info">
                    Showing <?= $offset +1; ?>- <?= min($offset + $record_per_page,$total_records); ?> of <?= $total_records; ?> records
                </span>

                <form method = "GET" class = "pagination-form">
                    <!--Keep search -->
                    <input type = "hidden" name ="search" value ="<?= encode($search); ?>">
                
                    <!-- Keep filter -->
                    <input type = "hidden" name ="filter" value="<?=  encode($filter); ?>">
                
                    <!-- Keep sort -->
                    <input type ="hidden" name ="sort" value="<?= encode($sort); ?>">

                    <!--previous button -->
                    <?php if ($page>1):?>
                        <button type = "submit" name = "page" value = "<?= $page - 1;?>" class = "page-btn">
                            Previous
                        </button>
                    <?php endif;?>

                    <span class = "page-info">
                        Page <?= $page; ?> of <?=$total_pages;?>
                    </span>

                    <!--Next button-->
                    <?php if ($page<$total_pages):?>
                        <button type = "submit" name="page" value ="<?= $page +1; ?>" class="page-btn">
                            Next
                        </button>
                    <?php endif;?>
                </form>
            </div>
        <?php endif;?>
    </div>
</div>

