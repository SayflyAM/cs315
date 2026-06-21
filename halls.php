<?php
// halls.php
// عرض الصالات وإدارتها للمدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

$db = connectDB();
$stmt = $db->query("SELECT * FROM mosque_info");
$halls = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الصالات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>عرض وإدارة الصالات</h2>
        
        <div class="actions" style="margin-bottom: 20px;">
            <a href="hall_add.php" class="btn btn-add">إضافة صالة جديدة</a>
            <a href="admin_dashboard.php" class="btn">الرجوع للوحة التحكم</a>
        </div>

        <?php if (empty($halls)): ?>
            <p class="message info">لا توجد صالات مضافة حالياً في النظام.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم الصالة</th>
                        <th>مواصفات الصالة</th>
                        <th>السعر اليومي</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($halls as $hall): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($hall['no']); ?></td>
                            <td><?php echo htmlspecialchars($hall['description']); ?></td>
                            <td><?php echo htmlspecialchars($hall['price']); ?> د.ل</td>
                            <td>
                                <a href="hall_edit.php?no=<?php echo $hall['no']; ?>" class="btn-action edit">تعديل</a>
                                <a href="hall_delete.php?no=<?php echo $hall['no']; ?>" class="btn-action delete" onclick="return confirm('هل أنت متأكد من حذف هذه الصالة؟');">حذف</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
