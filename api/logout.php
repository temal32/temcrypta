<?php
// api/logout.php
require_once 'config.php';

if (isLoggedIn()) {
    removeCurrentSessionRecord(getCurrentUserId());
}

clearSessionData();
jsonResponse(['success' => true]);
?>
