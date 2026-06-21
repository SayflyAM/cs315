<?php
// reservation_confirm.php
// تأكيد الحجوزات المبدئية بواسطة المدير

require_once 'functions.php';

if (!isAdmin()) {
    header("Location: login.php");
    exit();
}

$db = connectDB();
$message = '';

// معالجة الضغط على زر التأكيد
if (isset($_GET['confirm_no'])) {
    $r_no = $_GET['confirm_no'];
    if (confirmReservation($r_no)) {
        $message = 'تم تأكيد الحجز بنجاح!';
    } else {
        $message = 'حدث خطأ، لم نتمكن من تأكيد الحجز.';
    }
}

// جلب كافة الحجوزات المبدئية المعلقة (Type = 0)
$stmt = $db->query("SELECT r.*, u.Name as customer_name, u.Telphone, m.description as hall_desc, m.price as hall_price 
                    FROM resv_Info r 
                    JOIN user_info u ON r.u_no = u.u_no
                    JOIN mosque_info m ON r.no = m.no
                    WHERE r.Type = 0
                    ORDER BY r.r_date ASC");
$pending_reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تأكيد الحجوزات المعلقة</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>تأكيد الحجوزات المبدئية المعلقة</h2>

        <div class="actions" style="margin-bottom: 20px;">
            <a href="admin_dashboard.php" class="btn">الرجوع للوحة التحكم</a>
        </div>

        <?php if ($message): ?>
            <div class="message info"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (empty($pending_reservations)): ?>
            <p class="message success">لا توجد حجوزات مبدئية معلقة حالياً في الانتظار.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رقم الحجز</th>
                        <th>اسم الزبون</th>
                        <th>رقم الهاتف</th>
                        <th>تفاصيل الصالة</th>
                        <th>تاريخ الحجز</th>
                        <th>سعر الصالة</th>
                        <th>العربون المدفوع</th>
                        <th>العملية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_reservations as $res): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($res['r_no']); ?></td>
                            <td><?php echo htmlspecialchars($res['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($res['Telphone']); ?></td>
                            <td><?php echo htmlspecialchars($res['hall_desc']); ?></td>
                            <td><?php echo htmlspecialchars($res['r_date']); ?></td>
                            <td><?php echo htmlspecialchars($res['hall_price']); ?> د.ل</td>
                            <td><?php echo htmlspecialchars($res['Paid']); ?> د.ل</td>
                            <td>
                                <a href="reservation_confirm.php?confirm_no=<?php echo $res['r_no']; ?>" 
                                   class="btn-action edit" 
                                   onclick="return confirm('هل تريد تأكيد هذا الحجز فعلاً وتحويله لحجز نهائي؟');">
                                   تأكيد واستلام العربون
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
