<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_title ?? 'Library Hub Management' ?></title>
    <link rel="shortcut icon" href="/images/favicon.png">
    <link rel="stylesheet" href="/css/app.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/js/app.js"></script>
</head>

<body>
    <header class="header">
        <div class ="logo">
            <img src="/images/logo.png" alt="Logo">
        </div>
        
        <div class="actions">
            <a href="/logout.php" class="header-btn">Logout</a>
        </div>

    </header>

    <aside class="sidebar-menu">
        <nav class="sidebar">
            <p class= "sidebar-title">Overview</p>
            <a href="/admin/dashboard.php" class="sidebar-link">Dashboard</a>

            <p class="sidebar-title">Management</p>
            <a href="/admin/book_management/read_book.php" class="sidebar-link">Book Management</a>
            <a href="/admin/Category/home-category.php" class="sidebar-link">Category Management</a>
            <a href="/admin/member/member.php" class="sidebar-link">Member Management</a>
            <a href="/admin/borrowing/borrowing.php" class="sidebar-link">Borrowing Management</a>
            <a href="/admin/reservation/reservation.php" class="sidebar-link">Reservation Management</a>
            <a href="/admin/fine/fine.php" class="sidebar-link">Fine Management</a>
            <a href="/admin/report/report.php" class="sidebar-link"> Report Management</a>
            <a href="/admin/Feedback/ratings.php" class="sidebar-link">Feedback Management</a>



        </nav>
    </aside>
    <div id="info"><?= temp('info') ?></div>