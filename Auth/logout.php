<?php

define('UMDC_APP', true);
require_once __DIR__ . '/../Config/security.php';
require_once __DIR__ . '/../Config/db.php';

// Open the correct role session based on _sess param
$_sessName = $_GET['_sess'] ?? '';
if (in_array($_sessName, ['UMDC_ADMIN', 'UMDC_ORG', 'UMDC_USER'], true)) {
    umdc_session_start($_sessName === 'UMDC_ADMIN' ? 'admin' : ($_sessName === 'UMDC_ORG' ? 'organization' : 'user'));
} else {
    umdc_session_start();
}

// Audit log before destroying
if (isset($_SESSION['user_id'])) {
    try {
        $pdo = db();
        auditLog($pdo, $_SESSION['user_id'], 'logout');
    } catch (Throwable $e) {
        error_log('Logout audit failed: ' . $e->getMessage());
    }
}

// Clear session data
$_SESSION = [];

// Expire the role-specific cookie
$name = session_name();
$p    = session_get_cookie_params();
setcookie($name, '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
session_destroy();

header('Location: /main/index.php?logged_out=1');
exit;
