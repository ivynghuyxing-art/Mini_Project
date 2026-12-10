
<?php
include '../../_base.php';
auth(['admin']);

$_title = "Fine Management";

$error = '';
$borrowing_id = '';
$amount = '';
$reason = '';

// Get Search Keyword
$keyword = is_post()
    ? post('search', '')
    : get('search', '');

$records = [];
$selected_record = null;
$message = temp('message');

// Search Borrowing Record
if ($keyword != '') {

    $search = '%' . $keyword . '%';

    $stm = $_db->prepare("
        SELECT
            br.borrowing_id,
            u.user_id,
            u.username,
            b.title,
            br.borrow_date,
            br.due_date
        FROM borrowing br
        JOIN user u ON br.user_id = u.user_id
        JOIN book b ON br.book_id = b.book_id
        WHERE
            u.username LIKE ?
            OR b.title LIKE ?
            OR CAST(br.borrowing_id AS CHAR) LIKE ?
        ORDER BY br.borrowing_id DESC
        LIMIT 20
    ");

    $stm->execute([
        $search,
        $search,
        $search
    ]);

    $records = $stm->fetchAll(PDO::FETCH_OBJ);
}


// Handle Submission
if (is_post()) {

    // Select Borrowing Record
    if (post('select_borrowing') == '1') {

        $borrowing_id = post('borrowing_id');

    }

    // Add Fine
    else {

        $borrowing_id = post('borrowing_id');
        $amount = post('amount');
        $reason = post('reason');

        // Validate Required Fields
        if (
            $borrowing_id == '' ||
            $amount == '' ||
            $reason == ''
        ) {

            $error = "Please fill in all required fields.";

        }

        // Validate Borrowing ID
        elseif (!ctype_digit((string)$borrowing_id)) {

            $error = "Please select a valid borrowing record.";

        }

        // Validate Fine Amount
        elseif (!is_numeric($amount) || $amount <= 0) {

            $error = "Fine amount must be greater than 0.";

        }

        else {

            // Check Borrowing Record
            $stm = $_db->prepare("
                SELECT borrowing_id
                FROM borrowing
                WHERE borrowing_id = ?
            ");

            $stm->execute([$borrowing_id]);

            $borrowing = $stm->fetch(PDO::FETCH_OBJ);

            if (!$borrowing) {

                $error = "Invalid borrowing record.";

            }

            else {

                // Insert Fine
                $stm = $_db->prepare("
                    INSERT INTO fine
                    (borrowing_id, amount, reason, payment_status)
                    VALUES (?, ?, ?, 'Unpaid')
                ");

                $stm->execute([
                    $borrowing->borrowing_id,
                    $amount,
                    $reason
                ]);
                temp('message','Fine record added successfully!');
                redirect('fine.php');

            }
        }
    }
}


// Get Selected Borrowing Record
if ($borrowing_id != '' && ctype_digit((string)$borrowing_id)) {

    $stm = $_db->prepare("
        SELECT
            br.borrowing_id,
            u.user_id,
            u.username,
            b.title
            FROM borrowing br
            JOIN user u ON br.user_id = u.user_id
            JOIN book b ON br.book_id = b.book_id
            WHERE br.borrowing_id = ?
    ");

    $stm->execute([$borrowing_id]);

    $selected_record = $stm->fetch(PDO::FETCH_OBJ);
}


include '../../admin_header.php';

?>


<div class="fine-form-container">
    <?php if($message):?>
        <div class= "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>
    
    <div class="fine-form-header">

        <div>
            <h2>Add Fine</h2>
            <p>Add an additional fine for a borrowing record.</p>
        </div>


        <!-- Error Message -->
        <?php if ($error): ?>

            <div class="form-error">
                <?= encode($error) ?>
            </div>

        <?php endif; ?>


        <!-- Search Borrowing Record -->
        <form method="get" class="fine-search-form">

            <div class="form-group">

                <label for="search">
                    Search Borrowing Record
                </label>

                <div class="search-input-group">

                    <input
                        type="text"
                        name="search"
                        id="search"
                        placeholder="Enter member name or book title..."
                        value="<?= encode($keyword) ?>"
                    >

                    <button type="submit" class="search-btn">
                        Search
                    </button>

                </div>

            </div>

        </form>


        <!-- Search Results -->
        <?php if ($keyword != ''): ?>

            <div class="borrowing-search-results">

                <h3>Search Results</h3>

                <?php if (!$records): ?>

                    <p>No borrowing records found.</p>

                <?php else: ?>

                    <?php foreach ($records as $record): ?>

                        <form method="post" class="borrowing-result-form">

                            <!-- Keep Search Keyword -->
                            <input
                                type="hidden"
                                name="search"
                                value="<?= encode($keyword) ?>"
                            >

                            <!-- Borrowing ID -->
                            <input
                                type="hidden"
                                name="borrowing_id"
                                value="<?= encode((string)$record->borrowing_id) ?>"
                            >

                            <div class="borrowing-result-info">

                                <strong>
                                    <?= encode($record->username) ?>
                                    -
                                    <?= encode($record->title) ?>
                                </strong>
                                <small>
                                    User ID:
                                    <?= encode((string)$record->user_id) ?>
                                </small>

                                <small>
                                    Borrowing ID:
                                    <?= encode((string)$record->borrowing_id) ?>
                                </small>

                                <small>
                                    Borrow Date:
                                    <?= encode($record->borrow_date) ?>
                                    |
                                    Due Date:
                                    <?= encode($record->due_date) ?>
                                </small>

                            </div>

                            <button
                                type="submit"
                                name="select_borrowing"
                                value="1"
                                class="select-record-btn"
                            >
                                Select
                            </button>

                        </form>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <!-- Selected Borrowing Record -->
        <?php if ($selected_record): ?>

            <div class="selected-borrowing">

                <h3>Selected Borrowing Record</h3>

                <p>
                    <?= encode($selected_record->username) ?>
                    -
                    <?= encode($selected_record->title) ?>
                </p>

                <small>
                    User ID:
                    <?= encode((string)$selected_record->user_id) ?>
                </small><br>

                <small>
                    Borrowing ID:
                    <?= encode((string)$selected_record->borrowing_id) ?>
                </small>

            </div>

        <?php endif; ?>


        <!-- Add Fine Form -->
        <form method="post" class="fine-form">

            <!-- Keep Search Keyword -->
            <input
                type="hidden"
                name="search"
                value="<?= encode($keyword) ?>"
            >

            <!-- Selected Borrowing ID -->
            <input
                type="hidden"
                name="borrowing_id"
                value="<?= encode((string)$borrowing_id) ?>"
            >


            <div class="form-group">

                <label for="amount">
                    Fine Amount (RM)
                </label>

                <input
                    type="number"
                    name="amount"
                    id="amount"
                    min="0.01"
                    step="0.01"
                    placeholder="Enter amount"
                    value="<?= encode((string)$amount) ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="reason">
                    Reason
                </label>

                <textarea
                    name="reason"
                    id="reason"
                    rows="4"
                    placeholder="Enter reason"
                    required
                ><?= encode($reason) ?></textarea>

            </div>


            <div class="form-group">

                <label>Payment Status</label>

                <input
                    type="text"
                    value="Unpaid"
                    disabled
                >

            </div>


            <div class="fine-form-actions">

                <a href="fine.php" class="fine-cancel-btn">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="fine-submit-btn"
                >
                    Add Fine
                </button>

            </div>

        </form>

    </div>

</div>
