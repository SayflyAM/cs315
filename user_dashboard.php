<?php
// user_dashboard.php
// لوحة تحكم الزبون

require_once 'functions.php';

// التحقق من أن المستخدم زبون عادي
if (!isUser()) {
    header("Location: login.php");
    exit();
}

$u_no = $_SESSION['u_no'];
$db = connectDB();

// جلب حجوزات الزبون الحالي مع معلومات الصالات
$stmt = $db->prepare("SELECT r.*, m.description, m.price 
                      FROM resv_Info r 
                      JOIN mosque_info m ON r.no = m.no 
                      WHERE r.u_no = :uno 
                      ORDER BY r.r_date DESC");
$stmt->execute([':uno' => $u_no]);
$my_reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الزبون</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>لوحة تحكم الزبون</h2>
        <p>مرحباً بك يا <strong><?php echo htmlspecialchars($_SESSION['Name']); ?></strong>.</p>

        <div class="actions" style="margin-bottom: 20px;">
            <a href="index.php" class="btn">عرض الصالات وحجز جديد</a>
            <a href="logout.php" class="btn logout-btn">تسجيل الخروج</a>
        </div>

        <h3>حجوزاتي السابقة والحالية</h3>
        <?php if (empty($my_reservations)): ?>
            <p class="message info">ليس لديك أي حجوزات بعد. يمكنك حجز صالة بالذهاب إلى الصفحة الرئيسية واختيار الصالة.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم الحجز</th>
                        <th>الصالة</th>
                        <th>التاريخ</th>
                        <th>سعر الصالة</th>
                        <th>المبلغ المدفوع</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_reservations as $res): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($res['r_no']); ?></td>
                            <td><?php echo htmlspecialchars($res['description']); ?></td>
                            <td><?php echo htmlspecialchars($res['r_date']); ?></td>
                            <td><?php echo htmlspecialchars($res['price']); ?> د.ل</td>
                            <td><?php echo htmlspecialchars($res['Paid']); ?> د.ل</td>
                            <td>
                                <?php if ($res['Type'] == 1): ?>
                                    <span class="status confirmed">مؤكد</span>
                                <?php else: ?>
                                    <span class="status pending">مبدئي (تحت المراجعة)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <footer class="main-footer">
            <p>جميع الحقوق محفوظة &copy; 2026 | عمل الطالب ورقم القيد</p>
        </footer>
    </div>
</body>
</html>
