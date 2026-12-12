<?php
include '../../_base.php';

$_id = req('book_id');
auth(['admin']);

$stm= $_db->prepare('SELECT * FROM book WHERE book_id=?');
$stm->execute([$_id]);
$books = $stm->fetch(PDO::FETCH_OBJ);

$stm= $_db->prepare('SELECT category_id, name FROM category WHERE category_id=?');
$stm->execute([$books->category_id]);
$categories = $stm->fetch();

$stm= $_db->prepare('SELECT COUNT(*) FROM borrowing WHERE book_id=?');
$stm->execute([$_id]);
$borrowes = $stm->fetchColumn();
if(!$books){
    redirect('/');
}


if(is_get()){
$title = $books->title;
$author = $books->author;
$description= $books->description;
$quantity = $books->quantity;
$available_quantity = $books->available_quantity;
$category_id= $books->category_id;
$image= $books->image;
}

$photo = $books->image;


$_oldavailable = (int)$books->available_quantity; 
$_oldquantity = (int)$books->quantity;





if(is_post()){
    $_err=[];
    $_title = req('title');
    $_author = req('author');
    $_descrip = req('description');
    $_photo = $_SESSION['image'] ?? null;
    $f = get_file('image');
    
    $quantity = req('quantity');
    $category_id = req('category_id');

    $_newquantity = (int)$quantity;


    if($_title == ''){
        $_err['title'] = 'Required';
    }else if(strlen($_title) > 100){
        $_err['title'] = 'Not more then 100 character';
    }
    else if(is_numeric($_title)){
        $_err['title'] = 'Title cannot be number';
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
        $_err['description'] = 'Not more 999 or less 0 character';
    }
    else if(is_numeric($_descrip)){
        $_err['description'] = 'Description cannot be number';
    }

    if($category_id == ''){
        $_err['category_id'] = 'Please choose a category';
    }

    if($quantity === ''  || !is_numeric($quantity)){
        $_err['quantity'] = 'Required, enter numberic';
    }else{
       if($_newquantity < 0){
        $_err['quantity'] = 'No less than 0';
       }else if ($_newquantity > 999){
        $_err['quantity'] = 'No more than 999';
       }
    }

    $_dif = $_newquantity - $_oldquantity;
    $_new_available = ($_oldavailable + $_dif); 
    // this is to calculate the new 
    // available with the total of borrow

    if($_new_available < 0){
        $_err['available_quantity'] ='Quantity cannot be bellow then currently borrowed book';
    }
    
    if ($f) {
        if (!str_starts_with($f->type, 'image/')) {
            $_err['image'] = 'Must be image';
        }
        else if ($f->size > 1 * 1024 * 1024) {
            $_err['image'] = 'Maximum 1MB';
        }
    }

    if(!$_err){ 
        if($f){
            $old = $_SERVER['DOCUMENT_ROOT']."/images/Book_pic/$photo";
            if(!empty($photo) && is_file($old)){
            unlink($old);
            }
            $photo = save_photo($f, $_SERVER['DOCUMENT_ROOT'] .'/images/Book_pic');
        }

        $stm = $_db->prepare('UPDATE book SET title=?, author=?, 
        description=?, category_id=?, quantity=?, available_quantity=?, image=?
        WHERE book_id =?');
        $stm->execute([$_title, $_author, $_descrip, $category_id, $_newquantity, $_new_available, $photo, $_id]);

        temp('message', 'Record '.($title). ' updated');
        redirect('/admin/book_management/read_book.php');
    }
   
}

$categories = $_db->query('SELECT category_id, name FROM category')->fetchAll();

$_title = 'Update book detail';
include '../../admin_header.php';
?>

<main class="main-content">
<div class="admin-update-book">
    <h2>Update Book details</h2>

    <p> Update the details </p>
</div>

<div>
    <a href="/admin/book_management/read_book.php" class="back-update-book">Back to home</a>
</div>
<form method="post" enctype="multipart/form-data">
    <div class="add-book-card">
        
        <label for="image">Photo</label>
        <label class="upload" tabindex="0">
        <img id="profile_Preview" class="update-photo" src="/images/Book_pic/<?= $photo ?>" alt="<?= $_title ?>">
        <?php html_file('image', 'image/*', 'hidden') ?>
        </label>

        <div class="error_slot">
            <?php err('image') ?>
        </div>
       

        <label for="title">Title</label>
        <div>
            <?php html_text('title', 'maxlength="100"') ?>

        </div>
        <div class="error_slot">
            <?php err('title')?>
        </div>
        

        <label for="author">Author</label>
        <div class="field">
            <?php html_text('author', 'maxlength="100"') ?>
        </div>
        <div class="error_slot">
            <?php err('author')?>
        </div>

        <label for="description">Description</label>
        <div class="field">
            <?php html_textarea('description', 'maxlength="999" rows="5"') ?>
        </div>
        <div class="error_slot">
            <?php err('description') ?>
        </div>


        <label for="category_id">Category</label>
        <select name="category_id" id="category_id">
            <option value="">--Select Category</option>
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat->category_id ?>"
                    <?= ( ($category_id ?? '') == $cat->category_id) ? 'selected' : '' ?>>
                    <?= encode($cat->name) ?>
                </option>
            <?php endforeach ?>
        </select>
        <div class="error_slot">
            <?php err('category_id')?>
        </div>
        
        <label for="quantity">Quantity</label>
        <div class="field">
            <?php html_text('quantity', 'maxlength="999"') ?>
        </div>
        <div class="error_slot">
           <?php err('quantity') ?>
        </div>


        <label for="available_quantity">Available Quantity</label>
        <div class="field">
            <?php html_text('available_quantity', 'maxlength="999" ') ?>
        </div>
        <div class="error_slot">
            <?php err('available_quantity') ?>
        </div>

        <section>
        <button type="reset" class="btn-reset">
            <a href="/admin/book_management/read_book.php" class="btn-reset-book-update">Cancel</a>
        </button>
        <button class="btn-done">Done</button>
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
