<?php

include '../../_base.php';
auth(['admin']);

$_title='Report Management';

$report_type = post('report_type','borrowing');
$allowed_types = ['borrowing','book','member','fine','reservation'];

if(!in_array($report_type,$allowed_types,true)){
    $report_type = 'borrowing';
}

$date_range = post('date_range','1');

if(!in_array($date_range,['1','3','6','12','all'],true)){
    $date_range='1';
}

if($date_range === 'all'){
    $start_date = '1900-01-01';
}else{
    $start_date = date ('Y-m-d',strtotime("-$date_range months"));
}

$total_borrowings = 0;
$returned_books = 0;
$overdue_books = 0;
$currently_borrowed = 0;
$borrowings = [];

//inventory variables
$total_books = 0;
$total_quantity = 0;
$total_available = 0;
$inventory_books = [];

//total member 
$total_members = 0;
$active_members=0;
$members=[];

//fine
$total_fine = 0;
$paid_fine = 0;
$unpaid_fine = 0;
$fine_records=[];

//reservation
$total_reservations = 0;
$pending_reservations = 0;
$approved_reservations = 0;
$completed_reservations = 0;
$reservations=[];

//statistics
$statistics = [];
$details_headers =[];
$details_rows = [];

$record_per_page = 5;
$borrowing_page = (int)post('borrowing_page',1);

if($borrowing_page<1){
    $borrowing_page = 1;
}

$chart_period = post('chart_period','daily');

if(!in_array($chart_period,['daily','weekly','monthly','yearly'],true)){
    $chart_period= 'daily';
}

$chart_labels=[]; //x-asis
$chart_values=[]; //y-axis

if($report_type === 'borrowing'){

    //total borrowing
    $stm = $_db->prepare("SELECT COUNT(*) FROM borrowing bor JOIN book bk ON bk.book_id = bor.book_id WHERE bor.borrow_date >= ? AND bor.borrow_date <= CURDATE()");
    $stm->execute([$start_date]);
    $total_borrowings = $stm->fetchColumn();

    //return booked
    $stm = $_db->prepare("SELECT COUNT(*) FROM borrowing bor JOIN book bk ON bk.book_id = bor.book_id WHERE bor.borrow_date >= ? AND bor.borrow_date <= CURDATE() AND bor.status = 'RETURN'");
    $stm ->execute([$start_date]);
    $returned_books = $stm ->fetchColumn();

    //currently booked
    $stm = $_db->prepare("SELECT COUNT(*) FROM borrowing bor JOIN book bk ON bk.book_id = bor.book_id WHERE bor.borrow_date >=? AND bor.borrow_date <= CURDATE() AND bor.status ='APPROVAL' AND bor.due_date >= CURDATE() ");
    $stm ->execute([$start_date]);
    $currently_borrowed = $stm -> fetchColumn();

    //overdue booked
    $stm = $_db->prepare("SELECT COUNT(*) FROM borrowing bor JOIN book bk ON bk.book_id = bor.book_id WHERE bor.borrow_date >= ? AND bor.borrow_date <= CURDATE() AND (bor.status ='OVERDUE' OR (bor.status='APPROVAL' AND bor.due_date < CURDATE()))");
    $stm -> execute([$start_date]);
    $overdue_books = $stm->fetchColumn();

    $statistics = [
        ['Total Borrowings',$total_borrowings,'📚'],
        ['Returned Books',$returned_books,'✅'],
        ['Currently Borrowed',$currently_borrowed,'📖'],
        ['Overdue Books',$overdue_books,'⏰']
    ];

    //borrowing details 
    $stm = $_db->prepare("SELECT bk.book_id,bk.title,(SELECT COUNT(*) FROM borrowing bor WHERE bor.book_id = bk.book_id AND bor.status ='RETURN' AND bor.borrow_date >=? AND bor.borrow_date <= CURDATE()) AS returned,(SELECT COUNT(*) FROM borrowing bor WHERE bor.book_id = bk.book_id AND bor.borrow_date >=? AND bor.borrow_date <= CURDATE()) AS total_borrowing,(SELECT COUNT(*) FROM borrowing bor WHERE bor.book_id = bk.book_id AND bor.status ='APPROVAL' AND bor.due_date >= CURDATE() AND bor.borrow_date >=? AND bor.borrow_date <= CURDATE()) AS currently_borrowed ,SUM(CASE WHEN bor.status ='OVERDUE' OR(bor.status='APPROVAL' AND bor.due_date<CURDATE()) AND bor.borrow_date>=? AND bor.borrow_date<=CURDATE()THEN 1 ELSE 0 END)AS overdue FROM borrowing bor JOIN book bk ON bor.book_id = bk.book_id GROUP BY bk.book_id, bk.title ORDER BY total_borrowing DESC");
    $stm ->execute([$start_date,$start_date,$start_date,$start_date]);
    $borrowings=$stm->fetchAll();

    $details_headers=['Book ID','Book Title','Returned','Total Borrowing','Currently Borrowed','Overdue'];
    foreach($borrowings as $index => $borrowing){
        $details_rows[]=[
            $index +1,
            $borrowing->title,
            $borrowing->returned,
            $borrowing->total_borrowing,
            $borrowing->currently_borrowed,
            $borrowing -> overdue
        ];
    }

    //borrowing chart
    if($chart_period === 'daily'){
        $group_expression = "DATE_FORMAT(bor.borrow_date,'%Y-%m-%d')";
    }else if($chart_period === 'weekly'){
        $group_expression = "CONCAT(YEAR(bor.borrow_date), '-W', LPAD(WEEK(bor.borrow_date, 1), 2, '0'))";
    }else if($chart_period === 'monthly'){
        $group_expression = "DATE_FORMAT(bor.borrow_date,'%Y-%m')";
    }else{
        $group_expression ="YEAR(bor.borrow_date)";
    }

    $stm = $_db->prepare("SELECT $group_expression AS period_label, COUNT(*) AS total FROM borrowing bor WHERE bor.borrow_date >=? AND bor.borrow_date<= CURDATE() GROUP BY period_label ORDER BY period_label");
    $stm -> execute([$start_date]);
    $chart_data = $stm->fetchAll();

    //seperate label and value
    foreach($chart_data as $data){
        $chart_labels[]= $data->period_label;
        $chart_values[]=(int)$data->total;
    }

    //most borrowed book category
    $stm = $_db ->prepare("SELECT c.name, COUNT(*) AS total_borrowings FROM borrowing bor JOIN book bk ON bor.book_id = bk.book_id JOIN category c ON bk.category_id = c.category_id WHERE bor.borrow_date >=? AND bor.borrow_date <= CURDATE() GROUP BY c.category_id, c.name ORDER BY total_borrowings DESC");
    $stm -> execute([$start_date]);
    $most_borrowed_categories = $stm->fetchAll();

    //prepare pie chart 
    $category_labels = []; //x asis
    $category_values = []; //y asis

    foreach($most_borrowed_categories as $category){
        $category_labels[] = $category->name;
        $category_values[] = (int)$category->total_borrowings;
    }

}elseif($report_type === 'book'){

//total number of book records
    $stm = $_db->prepare("SELECT COUNT(*) FROM book");
    $stm -> execute();
    $total_books = $stm->fetchColumn();

//total quantity of all books
    $stm = $_db->prepare("SELECT COALESCE (SUM(quantity),0) FROM book");
    $stm -> execute();
    $total_quantity = $stm->fetchColumn();

//total available quantity
    $stm = $_db->prepare("SELECT COALESCE (SUM(available_quantity),0) FROM book");
    $stm->execute();
    $total_available = $stm->fetchColumn();

//out of stock
    $stm=$_db->prepare("SELECT COUNT(*) FROM book WHERE available_quantity=0");
    $stm->execute();
    $out_of_stock=$stm->fetchColumn();

    $statistics=[
        ['Total Books',$total_books,'📚'],
        ['Total Quantity',$total_quantity,'📦'],
        ['Available Quantity',$total_available,'✅'],
        ['Out of stock',$out_of_stock,'⚠️']
    ];

//inventory details
    $stm=$_db->prepare("SELECT book_id,title,quantity,available_quantity FROM book ORDER BY title ASC");
    $stm->execute();
    $inventory_books = $stm->fetchAll();

    $details_headers=['Book ID','Book Title','Total Quantity','Available Quantity'];

    foreach($inventory_books as $index => $book){
        $details_rows[]=[
            $index +1,
            $book->title,
            $book->quantity,
            $book->available_quantity
        ];
    }

    $chart_labels=[
        'Total Quantity',
        'Available Quantity',
        'Out of Stock'
    ];

    $chart_values = [
        (int)$total_quantity,
        (int)$total_available,
        (int)$out_of_stock,
    ];
}

//member report
elseif($report_type === 'member'){
    // Member registration period
    $member_period = post('member_period', '12');

    $allowed_periods = ['12', '24', '36', 'all'];

    if (!in_array($member_period, $allowed_periods, true)) {
        $member_period = '12';
    }

//total member
    $stm = $_db->prepare("SELECT COUNT(*) FROM user");
    $stm -> execute();
    $total_members = $stm->fetchColumn();

//active member
    $stm = $_db -> prepare("SELECT COUNT(*) FROM user WHERE valid =1");
    $stm -> execute();
    $active_members = $stm -> fetchColumn();

//inactive members
    $stm = $_db->prepare("SELECT COUNT(*) FROM user WHERE valid =0");
    $stm -> execute();
    $inactive_members = $stm -> fetchColumn();

//verified members
    $stm = $_db->prepare("SELECT COUNT(*) FROM user WHERE email_verified = 1");
    $stm ->execute();
    $verified = $stm->fetchColumn();

    //pie chart
    $member_status_labels =['Active','Inactive','Verified'];
    $member_status_values =[(int)$active_members,(int)$inactive_members,(int)$verified];

    $statistics =[
        ['Total Members',$total_members,'👥'],
        ['Active Members',$active_members,'🟢'],
        ['Inactive Members',$inactive_members,'🔴'],
        ['Verified Users',$verified,'✔️']
    ];

    //member details
    $stm = $_db->prepare("SELECT user_id,username,email,role,valid,email_verified,created_at FROM user ORDER BY user_id ASC");
    $stm ->execute();
    $members = $stm->fetchAll();

    $details_headers=[
        'Member ID',
        'Username',
        'Email',
        'Role',
        'Account Status',
        'Email Verification',
        'Created At'
    ];

    foreach ($members as $index=> $member){
        $details_rows[]=[
            $index+1,
            $member->username,
            $member->email,
            ucfirst($member->role),
            $member->valid ==1 ?'Active' :'Inactive',
            $member -> email_verified == 1?'Verified' : 'Not Verified',
            $member -> created_at ? date('Y-m-d',strtotime($member->created_at)) : ''
        ];
    }

//pie chart

    $chart_labels=[];
    $chart_values=[];

//if period is all

    if($member_period === 'all'){
        $stm = $_db ->prepare("SELECT YEAR (created_at) AS period,COUNT(*) AS total_members FROM user WHERE created_at IS NOT NULL GROUP BY YEAR(created_at) ORDER BY period ASC");
        $stm->execute();
        $registration_trend = $stm->fetchAll(PDO::FETCH_KEY_PAIR);

        //generate yearly chart
        if(!empty($registration_trend)){
            $first_year = (int)array_key_first($registration_trend);
            $current_year = (int)date('Y');

            for($year = $first_year; $year <= $current_year; $year++){
                $chart_labels[] = (string)$year;
                $chart_values[] = (int)($registration_trend[$year] ?? 0);
            }
        }

    }else{
        $months = (int)$member_period;
        $start_date = date('Y-m-01', strtotime('-'.($months-1).' months'));
        $stm = $_db->prepare("SELECT DATE_FORMAT(created_at, '%Y-%m') AS period, COUNT(*) AS total_members FROM user WHERE created_at IS NOT NULL AND created_at >= ? GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY period ASC");
        $stm->execute([$start_date]);
        $registration_trend = $stm->fetchAll(PDO::FETCH_KEY_PAIR);

            for ($i=$months -1;$i >=0;$i--){
                $month = date('Y-m', strtotime("-$i months"));
                $chart_labels[] = date('M Y', strtotime($month . '-01'));
                $chart_values[] = (int)($registration_trend[$month] ?? 0);
            }
    }
}

//fine report


$total_borrowing_records = count($details_rows);
$total_borrowing_pages = max(1,(int)ceil($total_borrowing_records/$record_per_page));

if($borrowing_page > $total_borrowing_pages){
    $borrowing_page = $total_borrowing_pages;
}
$borrowing_offset = ($borrowing_page -1) * $record_per_page;

$details_rows = array_slice($details_rows,$borrowing_offset,$record_per_page);
//Chart titles
$chart_titles =[
    'borrowing' => 'Borrowing Trends',
    'book' => 'Inventory Overview',
    'member' => 'Member Registration Trends',
    'fine' => 'Fine Overview',
    'reservation' => 'Reservation Trends'
];

$chart_descriptions=[
    'borrowing' => 'Overview of borrowing activities',
    'book' => 'Overview of book quantities',
    'member' => 'Overview of member registrations',
    'fine' => 'Overview of fine payments',
    'reservation' => 'Overview of reservation activities'
];

include '../../admin_header.php';
?>

<link rel="stylesheet" href = '../../css/app.css'>
<div class= "report-container">
    <div class = "report-header">
        <div>
            <h2>Report Management</h2>
            <p>Generate, analyse and export library reports.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class = "filters">
        <h2>Report Filter</h2>
        <form id="reportForm" method ="POST">
            <input type="hidden" name="chart_period" value="<?= encode($chart_period) ?>">
            <div class = "filter-group">
                <label for = "reportType"> Report Type</label>
                <select name = "report_type" id ="reportType">
                    <option value="borrowing" <?= $report_type === 'borrowing' ? 'selected' : '' ?>>Borrowing</option>
                    <option value="book" <?= $report_type === 'book'?'selected':'' ?>>Book Inventory</option>
                    <option value="member" <?= $report_type === 'member' ? 'selected' :'' ?>>Member</option>
                    <option value="fine" <?= $report_type === 'fine' ?'selected' :'' ?>>Fine</option>
                    <option value="reservation" <?= $report_type === 'reservation' ? 'selected' :'' ?>>Reservation</option>
                </select>
            </div>

        <?php if($report_type === 'borrowing' || $report_type ==='fine' || $report_type ==='reservation'):?>
            <div class ="filter-group">
                <label for="dateRange">Date Range</label>
                <select name="date_range" id ="dateRange">
                    <option value ="1" <?= $date_range === '1'?'selected':'' ?>>Last 1 month</option>
                    <option value ="3" <?= $date_range === '3'?'selected':'' ?>>Last 3 month</option>
                    <option value ="6" <?= $date_range === '6'?'selected':''?>>Last 6 month</option>
                    <option value ="12" <?= $date_range === '12'?'selected':'' ?>>Last 12 month</option>
                    <option value="all" <?= $date_range === 'all' ? 'selected':'' ?>>All Time</option>
                </select>
            </div>
        <?php endif ;?>

            <button type ="submit" class ="generate-btn">Generate Report</button>
        </form>
    </div>

        <div id ="reportResult">
            <div class = "reportp-result-header">
                <div class = "export-report-container">
                    <button type ="button" class = "export-pdf-btn" id="exportPdfBtn">
                        <span>📄</span>
                        Export Report
                    </button>
                </div>
            </div>

            <div id = reportToExport>
                <div class ="statistics-container">
                    <?php foreach($statistics as $stat):?>
                        <div class ="stat-card">
                            <div class ="stat-icon">
                                <?= $stat[2] ?>
                            </div>

                            <div class ="stat-info">
                                <h3><?= encode($stat[0]) ?></h3>
                                <p><?= encode($stat[1]) ?></p>
                            </div>
                        </div>
                    <?php endforeach;?>

                </div>
                <div class = "chart-grid">
                    <div class = "chart-container">
                        <div class = "chart-header">
                            <div>
                                <h2><?= encode($chart_titles[$report_type]) ?></h2>
                                <p><?= encode($chart_descriptions[$report_type]) ?></p>
                            </div>

                        <?php if($report_type === 'member'): ?>
                            <form method="POST" class="chart-filter">
                                <input type="hidden" name="report_type" value="member">

                                <select name="member_period" onchange="this.form.submit()">

                                    <option value="12" <?= $member_period === '12' ? 'selected' : '' ?>>
                                        Last 12 Months
                                    </option>

                                    <option value="24" <?= $member_period === '24' ? 'selected' : '' ?>>
                                        Last 2 Years
                                    </option>

                                    <option value="36" <?= $member_period === '36' ? 'selected' : '' ?>>
                                        Last 3 Years
                                    </option>

                                    <option value="all" <?= $member_period === 'all' ? 'selected' : '' ?>>
                                        All Time
                                    </option>

                                </select>

                            </form>

                        <?php endif; ?>

                        <?php if($report_type === 'borrowing' || $report_type ==='fine' || $report_type ==='reservation'):?>
                            <form method="post" class = "chart-filter" id="chartFilter">
                                <input type ="hidden" name ="date_range" id="dateRangeHidden" value ="<?= encode($date_range) ?>">
                                <input type="hidden" name="report_type" value="<?= encode($report_type) ?>">
                                <select name="chart_period" id="chartPeriod" onchange="updateChartFilter()">
                                    <option value="daily"<?= $chart_period === 'daily' ?'selected':'' ?>>
                                        Daily
                                    </option>

                                    <option value="weekly"<?= $chart_period === 'weekly'?'selected':'' ?>>
                                        Weekly
                                    </option>

                                    <option value="monthly"<?= $chart_period === 'monthly'?'selected':'' ?>>
                                        Monthly
                                    </option>

                                    <option value="yearly"<?= $chart_period === 'yearly'?'selected':'' ?>>
                                        Yearly
                                    </option>
                                </select>
                            </form>
                        <?php endif;?>
                        </div>
                            <div class = "chart-content">
                                <canvas id = "borrowingChart"></canvas>
                            </div>
                    </div>

                    <?php if($report_type === 'member'): ?>
                        <div class = "chart-container">
                            <div class = "chart-header">
                                <h2>Member Status Distribution</h2>
                                <p>Distribution of active, inactive and verified members</p>
                            </div>

                            <div class = "chart-content">
                                <canvas id = "memberStatusChart"></canvas>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if($report_type === 'borrowing'): ?>
                        <div class = "chart-container">
                            <div class = "chart-header">
                                <div>
                                    <h2>Most Borrowed Book Categories</h2>
                                    <p>Distribution of most borrowed book categories</p>
                                </div>
                            </div>

                            <div class = "category-pie-content">
                                <div class ="category-pie-wrapper">
                                    <canvas id = "mostBorrowedCategoriesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

            <div class = "report-details">
                <h2><?= encode($chart_titles[$report_type]) ?> Details</h2>
                <table class ="report-table">
                    <thead>
                        <tr>
                            <?php foreach($details_headers as $header):?>
                                <th><?= encode($header) ?></th>
                            <?php endforeach;?>
                        </tr>
                    </thead>

                    <tbody>
                       <?php if (!empty($details_rows)):?>
                            <?php foreach($details_rows as $row):?>
                                <tr>
                                    <?php foreach ($row as $value):?>
                                        <td><?= encode((string)($value ?? '')) ?></td>
                                    <?php endforeach;?>
                                </tr>
                            <?php endforeach;?>
                        <?php else:?>
                            <tr>
                                <td colspan="<?= count($details_headers) ?>" class = "no-records-found">
                                    No record found.
                                </td>
                            </tr>
                        <?php endif;?>
                    </tbody>
                </table>
                    
                <?php if ($total_borrowing_records > 0): ?>
                        <div class = "pagination">
                            <span class ="page-info">
                                Showing <?= $borrowing_offset +1; ?> - <?= min($borrowing_offset + $record_per_page,$total_borrowing_records); ?> of <?= $total_borrowing_records; ?> records
                            </span>

                            <form method ="POST" class="pagination-form">
                                <input type = "hidden" name="report_type" value ="<?= encode($report_type); ?>">
                                <input type = "hidden" name="date_range" value ="<?= encode($date_range); ?>">
                                <input type="hidden" name ="chart_period" value="<?= encode($chart_period); ?>">
                                
                                <?php if($report_type === 'member'): ?>
                                    <input type="hidden" name="member_period" value="<?= encode($member_period); ?>">
                                <?php endif;?>
                                
                                <?php if($borrowing_page >1):?>
                                    <button type ="submit" name="borrowing_page" value ="<?= $borrowing_page -1; ?>" class = "page-btn"> Previous</button>

                                 <?php endif;?>
                                    <span class = "page-info">Page<?= $borrowing_page; ?> of <?= $total_borrowing_pages ?> </span>

                                <?php if ($borrowing_page < $total_borrowing_pages):?>
                                    <button type ="submit" name ="borrowing_page" value ="<?= $borrowing_page +1; ?>" class = "page-btn">Next</button>
                                <?php endif;?>

                            </form>
                        </div>
                    <?php endif;?>
            </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<!-- Pass PHP data to JavaScript -->
<script>
    window.chartLabels = <?= json_encode($chart_labels) ?>;
    window.chartValues = <?= json_encode($chart_values) ?>;
    window.reportType = <?= json_encode($report_type) ?>;
    window.memberStatusLabels = <?= json_encode($member_status_labels ?? []) ?>;
    window.memberStatusValues = <?= json_encode($member_status_values ?? []) ?>;
    window.categoryLabels = <?= json_encode($category_labels ?? []) ?>;
    window.categoryValues = <?= json_encode($category_values ?? []) ?>;

    function updateChartFilter() {
    const dateRange = document.getElementById('dateRange').value;

    document.getElementById('dateRangeHidden').value = dateRange;

    document.getElementById('chartFilter').submit();
}
</script>

<?php
include '../../_footer.php';
?>