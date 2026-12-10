<?php
include_once __DIR__ . '/_base.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_title ?? 'Library Hub' ?></title>
    <link rel="shortcut icon" href="/images/favicon.png">
    <link rel="stylesheet" href="/css/app.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>
    <header class="header">
        <div class ="logo">
            <img src="/images/logo.png" alt="Logo">
        </div>

        <div class="actions">
            <?php if($_user): ?>
                <a href="/logout.php" class="header-btn">Logout</a>
            <?php else: ?>
                <a href="login/login.php" class="header-btn">Login</a>
               
            <?php endif; ?>

        </div>

    </header>

    <aside class="sidebar-menu">
        <nav class="sidebar">
            <p class= "sidebar-title">Overview</p>
            <a href="/student/dashboard.php" class="sidebar-link <?= $current_page =='dashboard.php'?'active':'' ?>"> Home</a>

            <p class="sidebar-title">Books</p>
            <a href="/student/book/browse.php" class="sidebar-link <?= $current_page == 'browse.php'?'active':'' ?>"> Browse Books</a>

            <p class="sidebar-title">My Activities</p>
            <a href="/student/activities/reservation.php" class="sidebar-link"> My Reservations</a>
            <a href="/student/activities/fines.php" class="sidebar-link"> My Fines</a>
            <a href="/student/activities/history.php" class="sidebar-link"> My Borrowing History</a>
            <a href="/student/activities/rating.php" class="sidebar-link"> My Ratings</a>

            <p class="sidebar-title">Engagement</p>
            <a href="/student/engagement/wishlist.php" class="sidebar-link <?=$current_page == 'wishlist.php'?'active':'' ?>"> My WishList</a>

            <p class="sidebar-title">Account</p>
            <a href="/student/profile.php" class="sidebar-link <?= $current_page == 'profile.php'?'active':'' ?>"> My Profile</a> 

            <p class ="sidebar-title">Conversations</p>
            <a href ="/student/conversation/conversation.php" class="sidebar-link <?= $current_page == 'chat.php'?'active':'' ?>"> Chat</a>
        

        </nav>
    </aside>
<?php 
$stm = $_db->prepare('SELECT b.*, c.name , f.rating FROM book b
                    JOIN category c ON c.category_id = b.category_id
                    JOIN feedback f ON f.book_id = b.book_id
                    GROUP BY b.book_id
                    ORDER BY rating DESC
                    LIMIT 5');
$stm->execute();
$book_guest_member = $stm->fetchAll();

?>
    
<?php if (empty($_user)): ?>
    <?php $message = temp('message'); ?>

    <main class="main-content">
        <?php if($message):?>
            <div class = "success-message">
                <?= encode($message) ?>
            </div>
        <?php endif;?>
        <form>
            <h1>Welcome to StoryVault Library</h1>

            <h2 class="message-home-member">Top popular story book</h2>
                <div class="box-card-book">
                    
                    <?php foreach($book_guest_member as $book_look_details):?>    
                        <div class="top_book">

                            <div class="box-image-dash">
                                <img src="/images/Book_pic/<?= encode($book_look_details->image) ?>" alt="<?=encode($book_look_details->title)?>">
                            </div>
                                
                            <div class="book-info-dash">
                                <Label>Title</Label>
                                <?= encode($book_look_details->title)?>

                                <Label>Author</Label>
                                <?= encode($book_look_details->author) ?>
                            </div>
                            

                            <button class="btn-borrow-dash">
                                <a href="/Student/book/book_details.php?book_id=<?= encode($book_look_details->book_id) ?>" class="check-btn">View details</a>
                            </button>
                        </div>
                    <?php endforeach;?>
                </div>  
        </form>
    </main>
<?php endif;?>
            