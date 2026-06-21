<?php
// hall_delete.php
// حذف صالة من قاعدة البيانات بواسطة المدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['no'])) {
    $no = $_GET['no'];
    
    // تنفيذ الحذف
    if (deleteHall($no)) {
        // إعادة التوجيه لصفحة عرض وإدارة الصالات بعد نجاح الحذف
        header("Location: halls.php");
        exit();
    } else {
        echo "حدث خطأ أثناء محاولة حذف الصالة. تأكد من عدم وجود حجوزات مرتبطة بها.";
    }
} else {
    header("Location: halls.php");
    exit();
}
?>
