<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Success Message -->
<?php if (isset($_SESSION['success_message'])) : ?>
    <div class="container mx-auto mt-4 px-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <strong>Success!</strong> <?php echo htmlspecialchars($_SESSION['success_message']); ?>
        </div>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<!-- Error Message -->
<?php if (isset($_SESSION['error_message'])) : ?>
    <div class="container mx-auto mt-4 px-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <strong>Error!</strong> <?php echo htmlspecialchars($_SESSION['error_message']); ?>
        </div>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>
