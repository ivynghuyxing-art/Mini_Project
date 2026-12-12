
<?php
include '../../_base.php';

$_cat_id = req('category_id');
auth(['admin']);

// Get category information
$stm = $_db->prepare('SELECT * FROM category WHERE category_id = ?');
$stm->execute([$_cat_id]);
$cat = $stm->fetch();

// Check category ID
if (!$cat) {
    temp('message', 'ID not found');
    redirect('/admin/Category/home-category.php');
}

// Delete category
if (is_post()) {

    // Check whether this category is still assigned to books
    $stm = $_db->prepare('SELECT COUNT(*) FROM book WHERE category_id = ?');
    $stm->execute([$_cat_id]);

    if ($stm->fetchColumn() > 0) {
        temp('message', 'Category '.($cat->name).' still assigned with the book');
        redirect('/admin/Category/home-category.php');
    }

    try {
        $stm = $_db->prepare('DELETE FROM category WHERE category_id = ?');
        $stm->execute([$_cat_id]);

        temp('message', 'Category '.($cat->name).' deleted successfully!');

    } catch (Exception $e) {
        temp('message', 'Category '.($cat->name).' cannot be deleted!');
    }

    redirect('/admin/Category/home-category.php');
}

$_title = 'Delete Category';
include '../../admin_header.php';
?>

<main class="main-content category-delete-page">

    <div class="category-delete-header">
        <h1>Delete Category</h1>
        <p>Review the category information before deleting.</p>
    </div>

    <div class="category-delete-card">

        <div class="category-delete-warning">
            <span class="category-delete-warning-icon">!</span>
            <span>Please confirm your action</span>
        </div>

        <div class="category-delete-info">

            <div class="category-delete-row">
                <span>Category Name</span>
                <strong><?= encode($cat->name) ?></strong>
            </div>

        </div>

        <p class="category-delete-question">
            Are you sure you want to delete this category?
        </p>

        <div class="category-delete-actions">

            <a href="home-category.php" class="category-delete-cancel">
                Cancel
            </a>

            <form method="post">
                <button type="submit" class="category-delete-confirm">
                    Confirm Delete
                </button>
            </form>

        </div>

    </div>

</main>

<?php
include '../../_footer.php';
?>
