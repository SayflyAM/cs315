<?php
// index.php
// الصفحة الرئيسية للموقع

require_once 'functions.php';

// جلب الصالات المتوفرة لعرضها للزوار
$db = connectDB();
$stmt = $db->query("SELECT * FROM mosque_info");
$halls = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية - حجز صالة جامع التركي</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="main-header">
            <h1>مرحباً بكم في نظام إدارة حجز صالة جامع التركي</h1>
            <p>كلية العلوم - جامعة طرابلس (مشروع مادة CS315)</p>
        </header>

        <nav class="nav-bar">
            <?php if (isset($_SESSION['u_no'])): ?>
                <span>مرحباً بك، <strong><?php echo htmlspecialchars($_SESSION['Name']); ?></strong></span>
                <?php if ($_SESSION['Priv'] == 1): ?>
                    <a href="admin_dashboard.php" class="btn">لوحة التحكم (المدير)</a>
                <?php else: ?>
                    <a href="user_dashboard.php" class="btn">حسابي (الزبون)</a>
                <?php endif; ?>
                <a href="logout.php" class="btn logout-btn">تسجيل الخروج</a>
            <?php else: ?>
                <a href="login.php" class="btn">تسجيل الدخول</a>
                <a href="register.php" class="btn">تسجيل حساب جديد</a>
            <?php endif; ?>
        </nav>

        <section class="halls-section">
            <h2>الصالات المتوفرة لدينا</h2>
            <div class="halls-list">
                <?php if (empty($halls)): ?>
                    <p>لا توجد صالات مضافة حالياً.</p>
                <?php else: ?>
                    <?php foreach ($halls as $hall): ?>
                        <div class="hall-card">
                            <h3>صالة رقم: <?php echo htmlspecialchars($hall['no']); ?></h3>
                            <p><?php echo htmlspecialchars($hall['description']); ?></p>
                            <span class="price">السعر: <strong><?php echo htmlspecialchars($hall['price']); ?> د.ل</strong> لليوم الواحد</span>
                            <br><br>
                            <?php if (isset($_SESSION['u_no']) && $_SESSION['Priv'] == 2): ?>
                                <a href="calendar.php?hall=<?php echo $hall['no']; ?>" class="btn">عرض تقويم الحجوزات والحجز</a>
                            <?php else: ?>
                                <p><small>يرجى تسجيل الدخول كزبون لعرض التقويم وحجز هذه الصالة.</small></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <footer class="main-footer">
            <p>جميع الحقوق محفوظة &copy; 2026 | عمل الطالب ورقم القيد</p>
        </footer>
    </div>
</body>
</html>
