<?php 
include '../../_base.php';
auth(['admin']);

$_title = "Fine Management";

$error ='';
$user_id ='';
$book_id ='';
$amount='';
$reason = '';

$member_keyword = get('member_search','');
$book_keyword = get('book_search','');

$members = [];
$books=[];

//search member
if($member_keyword != ''){
    $stm = $_db->prepare("SELECT user_id, username FROM user WHERE username LIKE ? ORDER BY username ASC LIMIT 20");
    $stm -> execute(['%'.$member_keyword.'%']);
    $members = $stm->fetchAll(PDO::FETCH_OBJ);
}

//search book
if($book_keyword !=''){
    $stm = $_db->prepare("SELECT book_id, title FROM book WHERE title LIKE ? ORDER BY title ASC LIMIT 20");
    $stm -> execute(['%'.$book_keyword.'%']);
    $books = $stm->fetchAll(PDO::FETCH_OBJ);
}

//handle submission
if(is_post()){
    $user_id = post('user_id');
    $book_id = post('book_id');
    $amount = post('amount');
    $reason = post('reason');

    if($user_id== '' || $book_id == '' || $amount == '' || $reason==''){
        $error = "Please fill in all required fields.";
    }
    elseif (!ctype_digit((string)$user_id) || !ctype_digit((string)$book_id)){
        $error = "Please select a valid member and book.";
    }
    elseif (!is_numeric($amount) || $amount <= 0){
        $error = 'Fine amount must be greater than 0';
    }
    else{
        //check member
        $stm = $_db->prepare("SELECT user_id FROM user WHERE user_id =?");
        $stm->execute([$user_id]);
        $member =$stm ->fetch();

        //check book
        $stm = $_db->prepare("SELECT book_id FROM book WHERE book_id =?");
        $stm ->execute(['book_id']);
        $book = $stm->fetch();

        if(!$member || !$book){
            $error = "Invalid member or book.";
        }
        else{
            //find matching borrowing records
            $stm = $_db->prepare("SELECT borrowing_id FROM borrowing WHERE user_id = ? AND book_id = ? ORDER BY borrowing_id DESC LIMIT 1");
            $stm -> execute([$user_id,$book_id]);
            $borrowing = $stm->fetch(PDO::FETCH_OBJ);
        }
    }
}

//get borrowing records
$stm = $_db->prepare("SELECT br.borrowing_id, u.username, b.title,b");

include '../../admin_header.php';

?>