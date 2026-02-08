<?php
// logout.php
require_once 'api/config.php';

if (isLoggedIn()) {
    removeCurrentSessionRecord(getCurrentUserId());
}

clearSessionData();

header('Location: login.php');
exit;
?>
