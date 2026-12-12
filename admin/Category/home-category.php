
<?php

include '../../_base.php';

auth(['admin']);

// Get all categories
$stm = $_db->prepare("
    SELECT *
    FROM category
    ORDER BY category_id ASC
");

$stm->execute();
$categories = $stm->fetchAll();

$_title = 'Category Management';

include '../../admin_header.php';

$message = temp('message');

?>

<main class="main-content">

    <!-- PAGE HEADER -->
    <div class="admin-category-management">
        <div>
            <h1>Category Management</h1>
            <p>Manage and organize your book categories.</p>
        </div>

    </div>


    <!-- CATEGORY CARD -->
    <div class="home-cat-card">

        <!-- SUCCESS MESSAGE -->
        <?php if ($message): ?>

            <div class="success-message">
                <?= encode($message) ?>
            </div>

        <?php endif; ?>


        <!-- ADD CATEGORY BUTTON -->
        <a href="/admin/Category/add-category.php"
           class="cat-btn-admin">

            + Add Category

        </a>


        <!-- RECORD COUNT -->
        <div class="count-category">

            <?= count($categories) ?> records

        </div>


        <!-- CATEGORY TABLE -->
        <?php if ($categories): ?>

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($categories as $index => $cat): ?>

                        <tr>

                            <!-- NUMBER -->
                            <td>
                                <?= $index + 1 ?>
                            </td>


                            <!-- CATEGORY NAME -->
                            <td>
                                <h3>
                                    <?= encode($cat->name) ?>
                                </h3>
                            </td>


                            <!-- ACTION -->
                            <td>

                                <a href="cat-update.php?category_id=<?= (int)$cat->category_id ?>">
                                    Update
                                </a>

                                <a href="cat-delete.php?category_id=<?= (int)$cat->category_id ?>">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p>No category added</p>

        <?php endif; ?>

    </div>

</main>


<?php

include '../../_footer.php';

?>
