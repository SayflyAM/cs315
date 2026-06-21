<?php
// functions.php
// ملف الدوال العامة للمشروع

require_once 'db.php';

// بدء الجلسة (Session) إذا لم تكن قد بدأت بعد، لنتمكن من حفظ بيانات المستخدم المسجل وصلاحياته
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * 1. دالة التحقق من تسجيل دخول المستخدم
 * تبحث عن اسم المستخدم وكلمة المرور في جدول user_info
 */
function loginUser($username, $password) {
    $db = connectDB();
    // استخدام استعلام محضّر لحماية الكود من الاختراق
    $stmt = $db->prepare("SELECT * FROM user_info WHERE u_name = :uname AND Password = :pass");
    $stmt->execute([
        ':uname' => $username,
        ':pass'  => $password // كلمة المرور نص عادي كما هو مطلوب للمشروع
    ]);
    return $stmt->fetch(); // يرجع بيانات المستخدم كـ array في حال صحتها، أو false إذا كانت خاطئة
}

/**
 * 2. دالة للتحقق هل المستخدم المسجل حالياً هو مدير (Admin)
 */
function isAdmin() {
    return (isset($_SESSION['Priv']) && $_SESSION['Priv'] == 1);
}

/**
 * 3. دالة للتحقق هل المستخدم المسجل حالياً هو زبون (User)
 */
function isUser() {
    return (isset($_SESSION['Priv']) && $_SESSION['Priv'] == 2);
}

/**
 * 4. دالة لإضافة صالة جديدة (خاص بالمدير)
 */
function addHall($desc, $price) {
    $db = connectDB();
    $stmt = $db->prepare("INSERT INTO mosque_info (description, price) VALUES (:descr, :price)");
    return $stmt->execute([
        ':descr' => $desc,
        ':price' => $price
    ]);
}

/**
 * 5. دالة لتعديل بيانات صالة موجودة (خاص بالمدير)
 */
function updateHall($no, $desc, $price) {
    $db = connectDB();
    $stmt = $db->prepare("UPDATE mosque_info SET description = :descr, price = :price WHERE no = :no");
    return $stmt->execute([
        ':no'    => $no,
        ':descr' => $desc,
        ':price' => $price
    ]);
}

/**
 * 6. دالة لحذف صالة (خاص بالمدير)
 */
function deleteHall($no) {
    $db = connectDB();
    $stmt = $db->prepare("DELETE FROM mosque_info WHERE no = :no");
    return $stmt->execute([':no' => $no]);
}

/**
 * 7. دالة للتحقق من توفر تاريخ حجز معين لصالة معينة
 */
function isDateAvailable($date, $hall_no) {
    $db = connectDB();
    // نبحث في جدول الحجوزات هل هناك حجز لهذه الصالة في هذا التاريخ
    $stmt = $db->prepare("SELECT COUNT(*) FROM resv_Info WHERE r_date = :rdate AND no = :hall_no");
    $stmt->execute([
        ':rdate'   => $date,
        ':hall_no' => $hall_no
    ]);
    $count = $stmt->fetchColumn();
    return ($count == 0); // إذا كان العدد 0، فالتاريخ متاح (true)، وإلا غير متاح (false)
}

/**
 * 8. دالة لإضافة حجز مبدئي للزبون (Type = 0)
 */
function addReservation($u_no, $date, $hall_no, $paid) {
    $db = connectDB();
    $stmt = $db->prepare("INSERT INTO resv_Info (u_no, Paid, r_date, Type, no) VALUES (:uno, :paid, :rdate, 0, :no)");
    return $stmt->execute([
        ':uno'   => $u_no,
        ':paid'  => $paid,
        ':rdate' => $date,
        ':no'    => $hall_no
    ]);
}

/**
 * 9. دالة لتأكيد الحجز المبدئي وتحويله إلى حجز نهائي (Type = 1)
 */
function confirmReservation($r_no) {
    $db = connectDB();
    $stmt = $db->prepare("UPDATE resv_Info SET Type = 1 WHERE r_no = :rno");
    return $stmt->execute([':rno' => $r_no]);
}

/**
 * 10. دالة لإلغاء/حذف حجز
 */
function cancelReservation($r_no) {
    $db = connectDB();
    $stmt = $db->prepare("DELETE FROM resv_Info WHERE r_no = :rno");
    return $stmt->execute([':rno' => $r_no]);
}

/**
 * 11. دالة لجلب الحجوزات لصالة معينة في شهر وسنة محددين لعرضها في التقويم
 */
function getReservationsByMonth($month, $year, $hall_no) {
    $db = connectDB();
    // جلب الحجوزات التي تقع في الشهر والسنة المحددين مع اسم الزبون
    $stmt = $db->prepare("SELECT r.*, u.Name as customer_name 
                          FROM resv_Info r 
                          JOIN user_info u ON r.u_no = u.u_no
                          WHERE MONTH(r.r_date) = :m AND YEAR(r.r_date) = :y AND r.no = :hall_no");
    $stmt->execute([
        ':m'       => $month,
        ':y'       => $year,
        ':hall_no' => $hall_no
    ]);
    return $stmt->fetchAll();
}

/**
 * 12. دالة للتحقق من صحة البيانات المدخلة في جهة الخادم (PHP Validation)
 */
function validateInput($val, $type) {
    $val = trim($val);
    if ($val === '') {
        return false; // الحقل فارغ تماماً
    }
    
    switch ($type) {
        case 'email':
            // التحقق من صيغة البريد الإلكتروني
            return filter_var($val, FILTER_VALIDATE_EMAIL) !== false;
        case 'phone':
            // التحقق من أن الهاتف يحتوي على أرقام فقط
            return preg_match('/^[0-9]+$/', $val) === 1;
        case 'number':
            // التحقق من أنه رقم موجب (مثل الأسعار والمبالغ)
            return is_numeric($val) && $val >= 0;
        case 'text':
        default:
            return true; // النص العادي غير الفارغ مقبول
    }
}
?>
