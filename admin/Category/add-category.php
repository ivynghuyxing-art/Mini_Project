<?php

include '../../_base.php';

$_title = ' Add new books';
auth(['admin']);
if(is_post()){
    $_err=[];
    $_name = req('name');

    if($_name == ''){
        $_err['name'] = 'Required';
    }
    else if(strlen($_name) > 50){
        $_err['name'] = 'No more then 50 character';
    }
    else if(preg_match('/[!@#$%^&*()-+\s]/', $_name)){
        $_err['name'] = 'Name cannot contain special characters';
    }else if(preg_match('/[0-9]/', $_name)){
        $_err['name'] = 'Name cannot contain number character'; 
    }
    else if(strlen($_name) < 0 ){
        $_err['name'] = 'No less then 0 character';
    }
    else if(is_numeric($_name)){
        $_err['name'] = 'Name cannot be number';
    }
    else {
        $stm = $_db->prepare('SELECT COUNT(*) FROM category WHERE name =?');
        $stm->execute([$_name]);
        if($stm->fetchColumn() > 0 ){
        $_err['name'] = 'Cannot create a same name before';
        }
    }

    if(!$_err){
        $stm = $_db->prepare('INSERT INTO category (name) VALUES (?)');    

        $stm->execute([$_name]);
        temp('message','Category added successfully!');
        redirect('/admin/Category/home-category.php');
    }
}


$_title = 'Add category';  
include '../../admin_header.php';
?>
<main class="main-content category-page">

    <div class="category-page-header">
        <h1>Add Category</h1>

        <a href="home-category.php" class="category-back-btn">
            ← Back to home
        </a>
    </div>

    <div class="category-form-card">

        <form method="post">

            <div class="category-form-group">
                <label for="name">Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter category name"
                    required
                >
            </div>
            <div class="error_slot">
                <?php err('name')?>
            </div>

            <div class="category-form-actions">
                <button type="submit" class="category-done">
                    Done
                </button>

                <button type="reset" class="category-reset">
                    Reset
                </button>
            </div>

        </form>

    </div>

</main>
</form>
</main>
<?php
 include '../../_footer.php';
?>