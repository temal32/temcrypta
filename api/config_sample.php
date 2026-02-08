<?php
// api/config.php RENAME THIS FILE TO config.php AND FILL IN YOUR DATABASE CREDENTIALS
function getDb() {
    $host = 'localhost';
    $dbname = '';
    $username = '';
    $password = '';
    
    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $db = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        return $db;
    } catch (PDOException $e) {
        logServerError('Database connection failed', $e);
        throw new Exception('Database connection failed');
    }
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Function to validate and sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function ensureSessionStarted() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn() {
    ensureSessionStarted();
    return isset($_SESSION['user_id']);
}

// Get current user ID
function getCurrentUserId() {
    ensureSessionStarted();
    return $_SESSION['user_id'] ?? null;
}

function getCurrentSessionToken($createIfMissing = true) {
    ensureSessionStarted();

    if (!isset($_SESSION['session_token']) && $createIfMissing) {
        $_SESSION['session_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['session_token'] ?? null;
}

function getClientIpAddress() {
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

function registerCurrentSession($userId) {
    $sessionToken = getCurrentSessionToken(true);
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $ipAddress = getClientIpAddress();

    $db = getDb();
    $stmt = $db->prepare('
        INSERT INTO sessions (user_id, session_token, user_agent, ip_address)
        VALUES (:user_id, :session_token, :user_agent, :ip_address)
        ON DUPLICATE KEY UPDATE
            user_id = VALUES(user_id),
            user_agent = VALUES(user_agent),
            ip_address = VALUES(ip_address),
            last_activity = CURRENT_TIMESTAMP
    ');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':session_token', $sessionToken, PDO::PARAM_STR);
    $stmt->bindValue(':user_agent', $userAgent, PDO::PARAM_STR);
    $stmt->bindValue(':ip_address', $ipAddress, PDO::PARAM_STR);
    $stmt->execute();
}

function touchCurrentSessionActivity($userId) {
    $sessionToken = getCurrentSessionToken(false);
    if (!$sessionToken) {
        return;
    }

    try {
        $db = getDb();
        $stmt = $db->prepare('
            UPDATE sessions
            SET last_activity = CURRENT_TIMESTAMP
            WHERE user_id = :user_id AND session_token = :session_token
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':session_token', $sessionToken, PDO::PARAM_STR);
        $stmt->execute();
    } catch (Exception $e) {
        logServerError('touchCurrentSessionActivity failed', $e);
    }
}

function removeCurrentSessionRecord($userId = null) {
    $sessionToken = getCurrentSessionToken(false);
    if (!$sessionToken) {
        return;
    }

    try {
        $db = getDb();
        if ($userId !== null) {
            $stmt = $db->prepare('
                DELETE FROM sessions
                WHERE user_id = :user_id AND session_token = :session_token
            ');
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        } else {
            $stmt = $db->prepare('
                DELETE FROM sessions
                WHERE session_token = :session_token
            ');
        }

        $stmt->bindValue(':session_token', $sessionToken, PDO::PARAM_STR);
        $stmt->execute();
    } catch (Exception $e) {
        logServerError('removeCurrentSessionRecord failed', $e);
    }
}

function clearSessionData() {
    ensureSessionStarted();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function logServerError($context, $e = null) {
    if ($e instanceof Throwable) {
        error_log(sprintf('%s: %s', $context, $e->getMessage()));
        return;
    }

    error_log((string) $context);
}
?>
