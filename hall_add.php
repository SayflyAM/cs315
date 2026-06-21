<?php
// hall_add.php
// إضافة صالة جديدة من قبل المدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $desc  = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';

    // التحقق من صحة البيانات
    if (!validateInput($desc, 'text') || !validateInput($price, 'number')) {
        $error = 'يرجى إدخال مواصفات الصالة وسعر حجز يومي صحيح (أكبر من الصفر).';
    } else {
        if (addHall($desc, $price)) {
            $success = 'تم إضافة الصالة بنجاح!';
            header("Refresh: 1; url=halls.php");
        } else {
            $error = 'حدث خطأ أثناء إضافة الصالة، حاول مجدداً.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة صالة جديدة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>إضافة صالة جديدة للمسجد</h2>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?php echo $success; ?> سيتم توجيهك لصفحة الصالات...</div>
        <?php endif; ?>

        <form action="hall_add.php" method="POST">
            <label for="description">مواصفات وميزات الصالة:</label>
            <textarea id="description" name="description" rows="5" required></textarea>

            <label for="price">سعر الحجز اليومي (بالدينار الليبي):</label>
            <input type="number" step="0.01" id="price" name="price" required>

            <button type="submit">إضافة الصالة</button>
        </form>
        <p><a href="halls.php">إلغاء والعودة لصفحة الصالات</a></p>
    </div>
</body>
</html>
