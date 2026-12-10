
<?php

include '../../_base.php';

auth(['admin']);

$_title = 'Update Category';
$_err = [];

// Get Category ID
$category_id = req('category_id');

// Check Category ID
if (!$category_id || !is_numeric($category_id)) {
    temp('message', 'No category ID is found');
    redirect('/admin/Category/home-category.php');
}

// Get existing category
$stm = $_db->prepare(
    'SELECT * FROM category WHERE category_id = ?'
);
$stm->execute([$category_id]);

$category = $stm->fetch();

// Check whether category exists
if (!$category) {
    temp('message', 'Category not found');
    redirect('/admin/Category/home-category.php');
}

// Default input value
$name = $category->name;


// Handle form submission
if (is_post()) {

    $name = trim(req('name'));

    // Validation
    if ($name == '') {
        $_err['name'] = 'Required';
    }
    else if (is_numeric($name)) {
        $_err['name'] = 'Name cannot be number';
    }else if(preg_match('/[0-9]/', $name)){
        $_err['name'] = 'Name cannot contain number character'; 
    }
    else if (preg_match('/[!@#$%^&*()\-+\s]/', $name)) {
        $_err['name'] = 'Name cannot contain special characters';
    }
    else if (strlen($name) > 50) {
        $_err['name'] = 'No more than 50 characters';
    }
    else {

        // Check duplicate name
        // Exclude current category ID
        $stm = $_db->prepare(
            'SELECT COUNT(*) FROM category
             WHERE name = ? AND category_id != ?'
        );

        $stm->execute([$name, $category_id]);

        if ($stm->fetchColumn() > 0) {
            $_err['name'] = 'Category name already exists';
        }
    }

    // Update category if no errors
    if (!$_err) {

        $stm = $_db->prepare(
            'UPDATE category
             SET name = ?
             WHERE category_id = ?'
        );

        $stm->execute([$name, $category_id]);

        temp('message', 'Record category updated');

        redirect('/admin/Category/home-category.php');
    }
}


include '../../admin_header.php';
?>

<main class="main-content category-page">

    <div class="category-page-header">

        <h1>Update Category Name</h1>

        <a href="home-category.php" class="category-back-btn">
            <span>←</span> Back to home
        </a>

    </div>

    <div class="category-form-card">

        <form method="post">

            <input
                type="hidden"
                name="category_id"
                value="<?= encode($category_id) ?>"
            >

            <div class="category-form-group">

                <label for="name">Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= encode($name) ?>"
                    placeholder="Enter category name"
                    required
                >

                <?php err('name') ?>

            </div>

            <div class="category-form-actions">

                <button
                    type="submit"
                    class="category-done"
                >
                    Done
                </button>

                <button
                    type="reset"
                    class="category-reset"
                >
                    Reset
                </button>

            </div>

        </form>

    </div>

</main>

<?php
include '../../_footer.php';
?>
