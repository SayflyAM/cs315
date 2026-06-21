<?php
// reservation_add.php
// إضافة حجز مبدئي من قبل الزبون

require_once 'functions.php';

if (!isUser()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// جلب الصالات المتوفرة لملء القائمة المنسدلة
$db = connectDB();
$stmt = $db->query("SELECT * FROM mosque_info");
$halls = $stmt->fetchAll();

// جلب القيم الممررة عبر الرابط إن وجدت (عند الضغط من صفحة التقويم)
$selected_hall = $_GET['hall'] ?? '';
$selected_date = $_GET['date'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hall_no = $_POST['hall_no'] ?? '';
    $date    = $_POST['r_date'] ?? '';
    $paid    = $_POST['Paid'] ?? '';

    // التحقق من صحة المدخلات
    if (!validateInput($hall_no, 'text') || !validateInput($date, 'text') || !validateInput($paid, 'number')) {
        $error = 'يرجى ملء جميع الحقول بشكل صحيح (المبلغ المدفوع يجب أن يكون رقماً صحيحاً).';
    } else {
        // التحقق من أن التاريخ ليس في الماضي
        $today = date('Y-m-d');
        if ($date < $today) {
            $error = 'لا يمكن الحجز في تاريخ قديم (تاريخ مضى).';
        } else {
            // التحقق من توفر اليوم
            if (!isDateAvailable($date, $hall_no)) {
                $error = 'عذراً، هذا التاريخ محجوز بالفعل لهذه الصالة. يرجى اختيار تاريخ آخر.';
            } else {
                // إدخال الحجز بقيمة مبدئية Type=0
                $u_no = $_SESSION['u_no'];
                if (addReservation($u_no, $date, $hall_no, $paid)) {
                    $success = 'تم تسجيل حجزك المبدئي بنجاح! يرجى دفع الإيجار المتبقي وتأكيد الحجز مع الإدارة.';
                } else {
                    $error = 'حدث خطأ أثناء حفظ الحجز المبدئي، حاول مجدداً.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة حجز جديد</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>إنشاء حجز مبدئي لصالة</h2>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success">
                <?php echo $success; ?>
                <br><br>
                <a href="user_dashboard.php" class="btn">العودة للوحة التحكم الخاص بك</a>
            </div>
        <?php else: ?>
            <form action="reservation_add.php" method="POST">
                <label for="hall_no">اختر الصالة:</label>
                <select name="hall_no" id="hall_no" required>
                    <option value="">-- اختر الصالة المطلوبة --</option>
                    <?php foreach ($halls as $hall): ?>
                        <option value="<?php echo $hall['no']; ?>" <?php echo ($selected_hall == $hall['no']) ? 'selected' : ''; ?>>
                            صالة رقم <?php echo $hall['no']; ?> (سعر اليوم: <?php echo $hall['price']; ?> د.ل)
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="r_date">تاريخ الحجز المطلوب:</label>
                <input type="date" id="r_date" name="r_date" value="<?php echo htmlspecialchars($selected_date); ?>" required>

                <label for="Paid">المبلغ المدفوع كعربون (بالدينار الليبي):</label>
                <input type="number" step="0.01" id="Paid" name="Paid" required>

                <button type="submit">إرسال طلب الحجز المبدئي</button>
            </form>
            <p><a href="user_dashboard.php">إلغاء والرجوع لحسابي</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
