<?php
// login.php
// صفحة تسجيل الدخول للمستخدم والمدير

require_once 'functions.php';

$error = '';

// التحقق من إرسال النموذج (Form Submission)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['u_name'] ?? '';
    $password = $_POST['Password'] ?? '';

    // التحقق من المدخلات
    if (empty($username) || empty($password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور.';
    } else {
        // محاولة جلب المستخدم من قاعدة البيانات
        $user = loginUser($username, $password);

        if ($user) {
            // حفظ بيانات المستخدم في الجلسة (Session)
            $_SESSION['u_no']   = $user['u_no'];
            $_SESSION['u_name'] = $user['u_name'];
            $_SESSION['Priv']   = $user['Priv'];
            $_SESSION['Name']   = $user['Name'];

            // التوجيه بحسب الصلاحيات (1 = مدير، 2 = زبون)
            if ($user['Priv'] == 1) {
                header("Location: admin_dashboard.php");
                exit();
            } else if ($user['Priv'] == 2) {
                header("Location: user_dashboard.php");
                exit();
            }
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>تسجيل الدخول - نظام حجز صالة جامع التركي</h2>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="u_name">اسم المستخدم:</label>
            <input type="text" id="u_name" name="u_name" required autocomplete="username">

            <label for="Password">كلمة المرور:</label>
            <input type="password" id="Password" name="Password" required autocomplete="current-password">

            <button type="submit">دخول</button>
        </form>
        <p>ليس لديك حساب؟ <a href="register.php">سجل حساباً جديداً هنا</a></p>
    </div>
</body>
</html>
