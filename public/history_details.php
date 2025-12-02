<?php
include 'includes/header.php';
?>
<link rel="stylesheet" href="css/history.css">

<?php
// ============================
// GET PAGE PARAMETER
// ============================
$page = $_GET['page'] ?? 'pre-colonial';

// ============================
// INCLUDE HISTORY CONTENT
// ============================
include 'history_content.php'; 

// Fallback to pre-colonial if page does not exist
if (!array_key_exists($page, $history_content)) {
    $page = 'pre-colonial';
}

$data = $history_content[$page];
?>

<section class="history-details">

    <h1><?php echo $data['title']; ?></h1>
    <div class="history-content">
        <?php echo $data['content']; ?>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
