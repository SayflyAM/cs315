<?php
// hall_edit.php
// تعديل بيانات صالة من قبل المدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';
$hall = null;

// التحقق من وجود رقم الصالة في الرابط
if (isset($_GET['no'])) {
    $no = $_GET['no'];
    $db = connectDB();
    $stmt = $db->prepare("SELECT * FROM mosque_info WHERE no = :no");
    $stmt->execute([':no' => $no]);
    $hall = $stmt->fetch();
}

// إذا لم يتم العثور على الصالة
if (!$hall) {
    die("الصالة غير موجودة في النظام.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $desc  = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';

    // التحقق من صحة البيانات المدخلة
    if (!validateInput($desc, 'text') || !validateInput($price, 'number')) {
        $error = 'يرجى إدخال مواصفات الصالة وسعر حجز يومي صحيح.';
    } else {
        if (updateHall($hall['no'], $desc, $price)) {
            $success = 'تم تعديل بيانات الصالة بنجاح!';
            header("Refresh: 1; url=halls.php");
        } else {
            $error = 'حدث خطأ أثناء حفظ التعديلات، حاول مجدداً.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات صالة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>تعديل بيانات الصالة رقم: <?php echo htmlspecialchars($hall['no']); ?></h2>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?php echo $success; ?> سيتم توجيهك لصفحة الصالات...</div>
        <?php endif; ?>

        <form action="hall_edit.php?no=<?php echo htmlspecialchars($hall['no']); ?>" method="POST">
            <label for="description">مواصفات الصالة الكلية:</label>
            <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($hall['description']); ?></textarea>

            <label for="price">سعر الحجز اليومي (بالدينار الليبي):</label>
            <input type="number" step="0.01" id="price" name="price" value="<?php echo htmlspecialchars($hall['price']); ?>" required>

            <button type="submit">حفظ التغييرات</button>
        </form>
        <p><a href="halls.php">إلغاء والعودة لصفحة الصالات</a></p>
    </div>
</body>
</html>
