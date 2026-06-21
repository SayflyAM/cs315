<?php
// admin_dashboard.php
// لوحة تحكم مدير النظام

require_once 'functions.php';

// التحقق من الصلاحية، إذا لم يكن مديراً يتم توجيهه لصفحة الدخول
if (!isAdmin()) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المدير</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>لوحة تحكم مدير النظام</h2>
        <p>مرحباً بك يا <strong><?php echo htmlspecialchars($_SESSION['Name']); ?></strong>. يمكنك التحكم في جميع أجزاء النظام من هنا.</p>
        
        <div class="dashboard-grid">
            <div class="card">
                <h3>إدارة الصالات</h3>
                <p>إضافة صالات جديدة للمسجد، تعديل مواصفاتها وأسعارها، أو حذفها.</p>
                <a href="halls.php" class="btn">عرض وإدارة الصالات</a>
                <a href="hall_add.php" class="btn btn-add">إضافة صالة جديدة</a>
            </div>

            <div class="card">
                <h3>الحجوزات المعلقة (تأكيد الحجز)</h3>
                <p>مراجعة طلبات الحجز المبدئي للزبائن وتأكيدها بعد دفع العربون.</p>
                <a href="reservation_confirm.php" class="btn">تأكيد الحجوزات</a>
            </div>

            <div class="card">
                <h3>إلغاء وإدارة الحجوزات</h3>
                <p>البحث عن الحجوزات حسب الشهر ونوعها، وإمكانية إلغائها.</p>
                <a href="reservation_cancel.php" class="btn btn-cancel">إلغاء حجز</a>
            </div>
        </div>

        <hr>
        <div class="actions">
            <a href="index.php" class="btn">الصفحة الرئيسية للموقع</a>
            <a href="logout.php" class="btn logout-btn">تسجيل الخروج</a>
        </div>

        <footer class="main-footer">
            <p>جميع الحقوق محفوظة &copy; 2026 | عمل الطالب ورقم القيد</p>
        </footer>
    </div>
</body>
</html>
