<?php
// reservation_cancel.php
// إلغاء الحجوزات والبحث حسب الشهر ونوع الحجز من قبل المدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

$db = connectDB();
$message = '';

// معالجة إلغاء الحجز
if (isset($_GET['cancel_no'])) {
    $r_no = $_GET['cancel_no'];
    if (cancelReservation($r_no)) {
        $message = 'تم إلغاء الحجز بنجاح!';
    } else {
        $message = 'حدث خطأ أثناء محاولة إلغاء الحجز.';
    }
}

// قراءة معايير البحث
$filter_month = $_GET['month'] ?? date('m');
$filter_type  = $_GET['type'] ?? 'all'; // 'all', '0' (pending), '1' (confirmed)

// بناء الاستعلام الديناميكي بناءً على البحث
$query = "SELECT r.*, u.Name as customer_name, m.description as hall_desc 
          FROM resv_Info r 
          JOIN user_info u ON r.u_no = u.u_no
          JOIN mosque_info m ON r.no = m.no
          WHERE MONTH(r.r_date) = :month";

$params = [':month' => $filter_month];

if ($filter_type !== 'all') {
    $query .= " AND r.Type = :type";
    $params[':type'] = $filter_type;
}

$query .= " ORDER BY r.r_date ASC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إلغاء وإدارة الحجوزات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>إلغاء وإدارة الحجوزات</h2>

        <div class="actions" style="margin-bottom: 20px;">
            <a href="admin_dashboard.php" class="btn">الرجوع للوحة التحكم</a>
        </div>

        <?php if ($message): ?>
            <div class="message info"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- نموذج البحث والفلترة -->
        <form action="reservation_cancel.php" method="GET" class="filter-form">
            <div class="form-row">
                <div>
                    <label for="month">اختر الشهر:</label>
                    <select name="month" id="month">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($filter_month == $i) ? 'selected' : ''; ?>>
                                شهر <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div>
                    <label for="type">حالة الحجز:</label>
                    <select name="type" id="type">
                        <option value="all" <?php echo ($filter_type == 'all') ? 'selected' : ''; ?>>الكل</option>
                        <option value="0" <?php echo ($filter_type === '0') ? 'selected' : ''; ?>>مبدئي</option>
                        <option value="1" <?php echo ($filter_type === '1') ? 'selected' : ''; ?>>مؤكد</option>
                    </select>
                </div>

                <div style="align-self: flex-end;">
                    <button type="submit">بحث وتصفية</button>
                </div>
            </div>
        </form>

        <h3>نتائج البحث لـ (الشهر: <?php echo htmlspecialchars($filter_month); ?> | الحالة: <?php echo ($filter_type == 'all') ? 'الكل' : (($filter_type == '1') ? 'مؤكد' : 'مبدئي'); ?>)</h3>

        <?php if (empty($reservations)): ?>
            <p class="message info">لا توجد حجوزات تطابق معايير البحث المحددة.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم الحجز</th>
                        <th>اسم الزبون</th>
                        <th>الصالة</th>
                        <th>التاريخ</th>
                        <th>المبلغ المدفوع</th>
                        <th>الحالة</th>
                        <th>العمليات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($res['r_no']); ?></td>
                            <td><?php echo htmlspecialchars($res['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($res['hall_desc']); ?></td>
                            <td><?php echo htmlspecialchars($res['r_date']); ?></td>
                            <td><?php echo htmlspecialchars($res['Paid']); ?> د.ل</td>
                            <td>
                                <?php if ($res['Type'] == 1): ?>
                                    <span class="status confirmed">مؤكد</span>
                                <?php else: ?>
                                    <span class="status pending">مبدئي</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="reservation_cancel.php?cancel_no=<?php echo $res['r_no']; ?>&month=<?php echo $filter_month; ?>&type=<?php echo $filter_type; ?>" 
                                   class="btn-action delete" 
                                   onclick="return confirm('هل أنت متأكد من رغبتك في إلغاء وحذف هذا الحجز نهائياً؟');">
                                   إلغاء وحذف
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
