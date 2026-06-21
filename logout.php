<?php
// logout.php
// تسجيل الخروج وإتلاف الجلسة

require_once 'functions.php';

// تفريغ مصفوفة الجلسة بالكامل
$_SESSION = array();

// مسح ملف تعريف الارتباط الخاص بالجلسة (session cookie)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// تدمير الجلسة في الخادم
session_destroy();

// التوجيه لصفحة تسجيل الدخول
header("Location: login.php");
exit();
?>
