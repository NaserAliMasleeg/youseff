<?php
session_start();

// إعدادات قاعدة البيانات
define('DB_HOST', 'sql100.infinityfree.com');
define('DB_USER', 'if0_40949961');
define('DB_PASS', '(Your vPanel Password)'); // استبدل بكلمة المرور
define('DB_NAME', 'if0_40949961_yousefcloud');

// إنشاء اتصال
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// فحص الاتصال
if (!$conn) {
    die("خطأ في الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// دالة للحماية
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

// معالجة إضافة منتج جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = clean_input($_POST['name']);
    $price = clean_input($_POST['price']);
    
    if (!empty($name) && !empty($price) && is_numeric($price)) {
        $sql = "INSERT INTO products (name, price) VALUES ('$name', '$price')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "تم إضافة المنتج بنجاح!";
            $_SESSION['message_type'] = "success";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $_SESSION['message'] = "خطأ في إضافة المنتج: " . mysqli_error($conn);
            $_SESSION['message_type'] = "error";
        }
    } else {
        $_SESSION['message'] = "يرجى ملء جميع الحقول بشكل صحيح";
        $_SESSION['message_type'] = "error";
    }
}

// معالجة حذف منتج
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM products WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "تم حذف المنتج بنجاح!";
        $_SESSION['message_type'] = "success";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
?>