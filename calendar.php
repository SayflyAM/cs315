<?php
// calendar.php
// عرض الحجوزات في شكل تقويم شهري

require_once 'functions.php';

// يفضل أن يكون المستخدم مسجلاً لعرض التقويم والحجز
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$db = connectDB();

// جلب الصالات المتوفرة لملء الاختيارات
$stmt = $db->query("SELECT * FROM mosque_info");
$halls = $stmt->fetchAll();

$hall_no = $_GET['hall'] ?? '';

// أسماء الأشهر بالعربية
$arabic_months = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
    5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
    9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];

// أيام الأسبوع بالترتيب العربي (السبت إلى الجمعة)
$week_days = ['السبت', 'الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقويم الحجوزات</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container calendar-page">
        <h2>تقويم حجوزات الصالات</h2>

        <div class="actions" style="margin-bottom: 20px;">
            <a href="index.php" class="btn">الرئيسية</a>
            <?php if (isset($_SESSION['u_no'])): ?>
                <?php if ($_SESSION['Priv'] == 1): ?>
                    <a href="admin_dashboard.php" class="btn">لوحة التحكم</a>
                <?php else: ?>
                    <a href="user_dashboard.php" class="btn">حسابي</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- اختيار الصالة المراد عرض تقويمها -->
        <form action="calendar.php" method="GET" class="filter-form">
            <label for="hall">اختر الصالة لعرض الحجوزات:</label>
            <select name="hall" id="hall" onchange="this.form.submit()" required>
                <option value="">-- اختر صالة --</option>
                <?php foreach ($halls as $h): ?>
                    <option value="<?php echo $h['no']; ?>" <?php echo ($hall_no == $h['no']) ? 'selected' : ''; ?>>
                        صالة رقم <?php echo $h['no']; ?> (<?php echo htmlspecialchars($h['description']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit">عرض التقويم</button></noscript>
        </form>

        <?php if ($hall_no): ?>
            <div class="legend" style="margin: 20px 0; padding: 10px; border: 1px solid #ddd; background: #fafafa; display: flex; gap: 20px;">
                <strong>دليل الألوان:</strong>
                <div><span style="display:inline-block; width:15px; height:15px; background:green; vertical-align:middle;"></span> حجز مؤكد (نهائي)</div>
                <div><span style="display:inline-block; width:15px; height:15px; background:orange; vertical-align:middle;"></span> حجز مبدئي (معلق)</div>
                <div><span style="display:inline-block; width:15px; height:15px; background:white; border:1px solid #ccc; vertical-align:middle;"></span> متاح للحجز</div>
                <div><span style="display:inline-block; width:15px; height:15px; background:#ddd; vertical-align:middle;"></span> تاريخ مضى (غير متاح)</div>
            </div>

            <?php
            $start_month = (int)date('m');
            $current_year = (int)date('Y');
            $today = date('Y-m-d');

            // عرض التقويم من الشهر الحالي حتى ديسمبر
            for ($month = $start_month; $month <= 12; $month++):
                // جلب حجوزات هذا الشهر
                $monthly_bookings = getReservationsByMonth($month, $current_year, $hall_no);
                
                // ترتيب الحجوزات بمفتاح اليوم لتسهيل الفحص
                $bookings_by_day = [];
                foreach ($monthly_bookings as $b) {
                    $day_num = (int)date('d', strtotime($b['r_date']));
                    $bookings_by_day[$day_num] = $b;
                }

                // حساب أول يوم في الشهر
                $first_day = mktime(0, 0, 0, $month, 1, $current_year);
                $days_in_month = date('t', $first_day);
                
                // رقم يوم الأسبوع لأول يوم بالملف (0=أحد، 6=سبت)
                $first_wday = date('w', $first_day);
                
                // تحويل لترتيبنا (0=السبت، 6=الجمعة)
                $start_index = ($first_wday + 1) % 7;
            ?>
                <div class="month-container" style="margin-bottom: 40px;">
                    <h3><?php echo $arabic_months[$month] . ' ' . $current_year; ?></h3>
                    <table class="calendar-table">
                        <thead>
                            <tr>
                                <?php foreach ($week_days as $wd): ?>
                                    <th><?php echo $wd; ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                // طباعة المربعات الفارغة قبل بداية الشهر
                                for ($i = 0; $i < $start_index; $i++) {
                                    echo '<td class="empty-day"></td>';
                                }

                                // طباعة أيام الشهر
                                $current_col = $start_index;
                                for ($day = 1; $day <= $days_in_month; $day++):
                                    // صياغة التاريخ بصيغة YYYY-MM-DD
                                    $formatted_date = sprintf('%04d-%02d-%02d', $current_year, $month, $day);
                                    
                                    $cell_class = 'free';
                                    $cell_text = '';
                                    $link = '';

                                    // فحص الحجز
                                    if (isset($bookings_by_day[$day])) {
                                        $booking = $bookings_by_day[$day];
                                        if ($booking['Type'] == 1) {
                                            $cell_class = 'confirmed';
                                            $cell_text = '<br><span class="label">مؤكد</span>';
                                        } else {
                                            $cell_class = 'pending';
                                            $cell_text = '<br><span class="label">مبدئي</span>';
                                        }
                                    } elseif ($formatted_date < $today) {
                                        $cell_class = 'past';
                                        $cell_text = '';
                                    } else {
                                        // متاح للحجز
                                        if (isset($_SESSION['u_no']) && $_SESSION['Priv'] == 2) {
                                            $link = "reservation_add.php?date=$formatted_date&hall=$hall_no";
                                        }
                                    }

                                    // طباعة الخلية
                                    echo "<td class='$cell_class'>";
                                    if ($link) {
                                        echo "<a href='$link' title='اضغط للحجز'>$day</a>";
                                    } else {
                                        echo "<span>$day</span>";
                                    }
                                    echo $cell_text;
                                    echo "</td>";

                                    $current_col++;
                                    // إذا وصلنا لنهاية الأسبوع (الجمعة) ننتقل لسطر جديد
                                    if ($current_col == 7) {
                                        echo '</tr>';
                                        if ($day < $days_in_month) {
                                            echo '<tr>';
                                        }
                                        $current_col = 0;
                                    }
                                endfor;

                                // طباعة المربعات الفارغة بعد نهاية الشهر
                                if ($current_col > 0 && $current_col < 7) {
                                    for ($i = $current_col; $i < 7; $i++) {
                                        echo '<td class="empty-day"></td>';
                                    }
                                    echo '</tr>';
                                }
                                ?>
                        </tbody>
                    </table>
                </div>
            <?php endfor; ?>
        <?php else: ?>
            <p class="message info">يرجى تحديد إحدى الصالات من القائمة أعلاه لعرض جدول التقويم الخاص بها.</p>
        <?php endif; ?>
    </div>
</body>
</html>
