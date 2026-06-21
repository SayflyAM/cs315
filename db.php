<?php
// db.php
// ملف الاتصال بقاعدة البيانات باستخدام PDO

function connectDB() {
    $host = 'localhost';
    $db   = 'mosque_turkey';
    $user = 'root';
    $pass = ''; // كلمة المرور الافتراضية في XAMPP
    $charset = 'utf8mb4';

    // DSN (Data Source Name) يحدد نوع قاعدة البيانات والعنوان والترميز
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    
    // خيارات الاتصال لـ PDO لضمان الحماية والتعامل الجيد مع الأخطاء
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // رمي أخطاء SQL كـ Exceptions لتسهيل اكتشافها
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // إرجاع نتائج الاستعلامات كمصفوفات associative
        PDO::ATTR_EMULATE_PREPARES   => false,                  // استخدام الاستعلامات المحضرة الحقيقية (أكثر أماناً)
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        // طباعة رسالة خطأ وإيقاف التشغيل في حال فشل الاتصال
        die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
    }
}
?>
