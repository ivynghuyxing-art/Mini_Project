
<?php
include '../../_base.php';

auth(['admin']);

$search_term = trim(get('search', ''));
$category_id = get('category_id', '');

$all_book = [];


// ==========================================
// GET MESSAGE
// ==========================================

$message = temp('message');

// Get books with search and category filter
$sql = "
    SELECT book.*, category.name
    FROM book
    LEFT JOIN category
        ON book.category_id = category.category_id
    WHERE 1 = 1
";

$params = [];

if ($search_term !== '') {
    $sql .= " AND (
        book.title LIKE ?
        OR book.author LIKE ?
        OR category.name LIKE ?
    )";

    $search = "%$search_term%";

    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

if ($category_id !== '') {
    $sql .= " AND book.category_id = ?";
    $params[] = $category_id;
}

$sql .= " ORDER BY book.book_id DESC";

$stm = $_db->prepare($sql);
$stm->execute($params);
$all_book = $stm->fetchAll();

// Get categories
$stm = $_db->prepare("SELECT * FROM category ORDER BY name");
$stm->execute();
$categories = $stm->fetchAll();


$_title = 'Book Management';

include '../../admin_header.php';
?>

<main class="main-content">
    <?php if($message):?>
        <div class= "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>

    <!-- Page Heading -->
    <div class="book-page-heading">
        <div>
            <h1>Book Management</h1>
            <p>Manage and organize your library book records.</p>
        </div>
    </div>

    <!-- Search Section -->
    <form method="get" action="read_book.php" class="book-search-form">

        <input
            type="text"
            name="search"
            value="<?= encode($search_term) ?>"
            placeholder="Search by title, author, or genre"
            class="search-input"
        >

        <select name="category_id" class="category-select">
            <option value="">All Categories</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int)$category->category_id ?>"
                    <?= (string)$category_id === (string)$category->category_id ? 'selected' : '' ?>
                >
                    <?= encode($category->name) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit" class="search-button">
            Search
        </button>

        <a href="read_book.php" class="book-reset-btn">
            Reset
        </a>

    </form>

    <!-- Book Count and Add Button -->
    <div class="book-count-m">

        <div class="count-record-book">
            Showing <strong><?= count($all_book) ?></strong> book(s)
        </div>

        <a href="add-book.php" class="btn-add-book">
            + New Book
        </a>

    </div>

    <!-- Book Grid -->
    <div class="book-grid">

        <?php if ($all_book): ?>

            <?php foreach ($all_book as $book): ?>

                <div class="book-card">

                    <div class="book-cover">

                        <?php if (!empty($book->image)): ?>

                            <img
                                src="/images/Book_pic/<?= encode($book->image) ?>"
                                alt="<?= encode($book->title) ?>"
                            >

                        <?php else: ?>

                            <div class="no-cover">
                                No Cover
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="book-info">

                        <span class="category-tag book-id-tag">
                            ID: <?= (int)$book->book_id ?>
                        </span>

                        <h3><?= encode($book->title) ?></h3>

                        <p>
                            <strong>Author:</strong>
                            <?= encode($book->author) ?>
                        </p>

                        <span class="category-tag">
                            Genre: <?= encode($book->name ?? 'Uncategorized') ?>
                        </span>

                        <span class="category-tag">
                            Availability:
                            <?= (int)$book->available_quantity ?>
                            /
                            <?= (int)$book->quantity ?>
                        </span>

                        <div class="book-action-buttons">

                            <a
                                href="update.php?book_id=<?= (int)$book->book_id ?>"
                                class="book-update-btn"
                            >
                                Update
                            </a>

                            <a
                                href="delete.php?book_id=<?= (int)$book->book_id ?>"
                                class="book-delete-btn"
                            >
                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="book-empty">
                <h3>No Books Found</h3>
                <p>Try another search keyword or category.</p>
            </div>

        <?php endif; ?>

    </div>

</main>

<?php
include '../../_footer.php';
?>
