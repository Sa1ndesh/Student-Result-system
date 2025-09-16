<?php
session_start();
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>

<?php if ($is_logged_in): ?>
    <a class="dropdown-item" href="../php/logout.php">Logout</a>
<?php else: ?>
    <a class="dropdown-item" href="../service-pages/admin-login.php">As Admin</a>
<?php endif; ?>
