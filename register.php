<?php
// register.php
// صفحة تسجيل حساب جديد للزبائن

require_once 'functions.php';

$error = '';
$success = '';

// التحقق من إرسال النموذج (Form Submission)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['u_name'] ?? '';
    $password = $_POST['Password'] ?? '';
    $name     = $_POST['Name'] ?? '';
    $address  = $_POST['Address'] ?? '';
    $phone    = $_POST['Telphone'] ?? '';
    $email    = $_POST['email'] ?? '';

    // التحقق من صحة البيانات باستخدام الدالة validateInput
    if (!validateInput($username, 'text') || 
        !validateInput($password, 'text') || 
        !validateInput($name, 'text') ||
        !validateInput($address, 'text') || 
        !validateInput($phone, 'phone') || 
        !validateInput($email, 'email')) {
        $error = 'الرجاء إدخال جميع الحقول بشكل صحيح (رقم الهاتف يحتوي على أرقام فقط والبريد الإلكتروني بصيغة صحيحة).';
    } else {
        // التحقق من أن اسم المستخدم غير محجوز مسبقاً
        $db = connectDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_info WHERE u_name = :uname");
        $stmt->execute([':uname' => $username]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'اسم المستخدم هذا محجوز مسبقاً، اختر اسماً آخر.';
        } else {
            // إدخال المستخدم الجديد في قاعدة البيانات (بصلاحية 2 تعني زبون عادي)
            $stmt = $db->prepare("INSERT INTO user_info (u_name, Password, Priv, Name, Address, Telphone, email) 
                                  VALUES (:uname, :pass, 2, :name, :addr, :phone, :email)");
            $result = $stmt->execute([
                ':uname' => $username,
                ':pass'  => $password,
                ':name'  => $name,
                ':addr'  => $address,
                ':phone' => $phone,
                ':email' => $email
            ]);

            if ($result) {
                $success = 'تم تسجيل الحساب بنجاح! يمكنك الآن تسجيل الدخول.';
            } else {
                $error = 'حدث خطأ أثناء التسجيل، حاول مرة أخرى.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب جديد</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h2>إنشاء حساب زبون جديد</h2>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success">
                <?php echo $success; ?>
                <br><br>
                <a href="login.php" class="btn">اضغط هنا لتسجيل الدخول</a>
            </div>
        <?php else: ?>
            <form action="register.php" method="POST">
                <label for="u_name">اسم المستخدم:</label>
                <input type="text" id="u_name" name="u_name" required>

                <label for="Password">كلمة المرور:</label>
                <input type="password" id="Password" name="Password" required>

                <label for="Name">الاسم الكامل:</label>
                <input type="text" id="Name" name="Name" required>

                <label for="Address">العنوان:</label>
                <input type="text" id="Address" name="Address" required>

                <label for="Telphone">رقم الهاتف:</label>
                <input type="text" id="Telphone" name="Telphone" required>

                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>

                <button type="submit">تسجيل الحساب</button>
            </form>
            <p>لديك حساب بالفعل؟ <a href="login.php">سجل الدخول من هنا</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
