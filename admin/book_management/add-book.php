<?php

include '../../_base.php';

$_title = ' Add new books';
auth(['admin']);

if(is_post()){
    $_err=[];
    $_title = req('title');
    $_author = req('author');
    $_descrip = req('description');
    $_photo = $_SESSION['image'] ?? '';
    $f = get_file('image');
    $_quantity = req('quantity');
    $available_quantity = req('available_quantity');
    $_categoryid = req('category_id');

    if($_title == ''){
        $_err['title'] = 'Required';
    }else if(strlen($_title) > 100){
        $_err['title'] = 'Not more then 100 character';
    }else if(is_numeric($_title)){
        $_err['title'] = 'Title cannot be number';
    }else{
        $stm = $_db->prepare('SELECT COUNT(*) FROM book WHERE title=?');
        $stm->execute([$_title]);

        if($stm->fetchColumn() > 0){
            $_err['title'] = 'Cannot create a same title name';
        }

    }

    if($_author == ''){
        $_err['author'] = 'Required';
    }
    else if(strlen($_author) > 30){
        $_err['author'] = 'No more then 30 character';
    }
    else if(is_numeric($_author)){
        $_err['author'] = 'Author name cannot be number';
    }

    if($_descrip ==''){
        $_err['description'] = 'Required';
    }
    else if(strlen($_descrip) > 999){
        $_err['description'] = 'Not more than 100 character';
    }
    else if(is_numeric($_descrip)){
        $_err['description'] = 'Description cannot be number';
    }

    if($_categoryid == ''){
        $_err['category_id'] = 'Please choose a category';
    }

    if($_quantity == '' || !is_numeric($_quantity)){
        $_err['quantity'] = 'Required, enter numberic';
    }else if($_quantity > 999){
        $_err['quantity'] = 'Not more than 999';
    }else if($_quantity < 0){
        $_err['quantity'] = 'Cannot be negative';
    }

    if($available_quantity == '' || !is_numeric($available_quantity)){
        $_err['available_quantity'] = 'Required, enter numberic';
    }
    else if ($available_quantity > 999){
        $_err['available_quantity'] ='Value cannot more than 999';
    }
    else if($available_quantity < 0){
        $_err['available_quantity'] = 'Cannot be negative';
    }
    else if ($available_quantity > $_quantity){
        $_err['available_quantity'] = 'Available quantity must be same';
    }

    if ($f) {
        if (!str_starts_with($f->type, 'image/')) {
            $_err['image'] = 'Must be image';
        }
        else if ($f->size > 1 * 1024 * 1024) {
            $_err['image'] = 'Maximum 1MB';
        }
    }else if(!$_photo){
        $_err['image'] = 'Image required';
    }

    if(!$_err){
        if($f){
            $_photo = save_photo($f, $_SERVER['DOCUMENT_ROOT'] .'/images/Book_pic');
        }

        $stm = $_db->prepare('INSERT INTO book (title, author, description, category_id, quantity, available_quantity, image) VALUES 
                                (?,?,?,?,?,?,?)');    

        $stm->execute([$_title,$_author,$_descrip,$_categoryid,$_quantity,$available_quantity,$_photo]);
        temp('message', 'Book has added successfully');
        redirect('/admin/book_management/read_book.php');
    }
}

$categories = $_db->query('SELECT category_id, name FROM category')->fetchAll();

$_title = 'Add book';
include '../../admin_header.php';

?>
<main class="main-content">
    <div class="admin-book-management">
        <h2>Book management</h2>
    </div>

    <div class="button-back">
        <a href="/admin/book_management/read_book.php" class="Button-add-book">Back to home</a>
    </div>
<form method="post" enctype="multipart/form-data">
    <div class="add-book-card">
        
        <label for="image">Photo</label>

        <label class="upload" tabindex="0">        
        <img id="profile_Preview"  class="book_photo" src="../../images/Book_pic/<?= $_photo ?>" alt="Book photo">
        <div>
            <?php html_file('image', 'image/*', 'hidden') ?>
            
        </div>
        </label>
        <div class="error_slot">
            <?php err('image') ?>
        </div>

        <label for="title">Title</label>
        <div>
            <?php html_text('title', 'maxlength="100" placeholder="Enter a title"') ?>
        </div>
        <div class="error_slot">
            <?php err('title') ?>
        </div>
        

        <label for="author">Author</label>
        <div>
            <?php html_text('author', 'maxlength="100" placeholder="Enter a author"') ?>
        </div>
        <div class="error_slot">
            <?php err('author') ?>
        </div>

        <label for="description">Description</label>
        <div class="field">
            <?php html_textarea('description', ' "maxlength="999" rows="5"  placeholder="Description" ') ?>
            <?php err('description') ?>
        </div>

        <label>Category</label>
        <select name="category_id">
            <option value="">--Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat->category_id ?>"><?= $cat->name ?></option>
            <?php endforeach ?>
        </select>
        <div class="error_slot">
            <?php err('category_id') ?>
        </div>
       
        

        <label for="quantity">Quantity</label>
        <div>
            <?php html_text('quantity', 'maxlength="999" placeholder="Quantity for book"') ?>
            
        </div>
        <div class="error_slot">
             <?php err('quantity') ?>
        </div>

        <label for="available_quantity">Available Quantity</label>
        <div>
            <?php html_text('available_quantity', 'maxlength="999" placeholder="Available quantity"') ?>
        </div>  
        <div class="error_slot">
             <?php err('available_quantity') ?>
        </div>

        <section>
        <button class="btn-done">Done</button>
        <button type="reset" class="btn-reset">Reset</button>
    </section>

    </div>

</form>
</main>
<script>
    document.addEventListener('DOMContentLoaded', ()=>{
        const quantity = document.querySelector('input[name="quantity"]');
        const availble = document.getElementById('available_quantity');

        if(quantity && availble){
            quantity.addEventListener('input', ()=> availble.value = quantity.value);
        }
    });
</script>

<?php
 include '../../_footer.php';
?>