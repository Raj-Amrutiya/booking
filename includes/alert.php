<?php
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>' . 
            htmlspecialchars($_SESSION['success_message']) . 
          '</div>';
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>' . 
            htmlspecialchars($_SESSION['error_message']) . 
          '</div>';
    unset($_SESSION['error_message']);
}
?> 