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
        temp('info','Category added successfully!');
        redirect('/admin/Category/home-category.php');
    }
}


$_title = 'Add category';  
include '../../admin_header.php';
?>
<main class="main-content">


<form method="post" enctype="multipart/form-data">
    <div class="display-message-cat">
        <h1>Add category</h1>
    </div>

    <div>
        <a href="/admin/Category/home-category.php">&lt;--- Back to home</a>
    </div>
    <div class="add-book-card-cat">
        
        <label for="name">Name</label>
        <?php html_text('name', 'maxlength="100"') ?>
        <?php err('name') ?>

    <section>
        <button>Done</button>
        <button type="reset">Reset</button>
    </section>

    </div>

</form>
</main>
<?php
 include '../../_footer.php';
?>