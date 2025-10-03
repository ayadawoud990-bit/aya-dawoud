<?php
session_start();
include 'databaseconnection.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM user WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("خطأ في الاستعلام: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "❌ كلمة المرور غير صحيحة";
        }
    } else {
        $message = "❌ البريد الإلكتروني غير مسجل";
    }
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <center> <h2>تسجيل الدخول</h2>
     <form method="POST" action="">
        <label>البريد الإلكتروني:</label><br>
        <input type="email" name="email" required><br><br>

        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">دخول</button>
    </form>

     <p style="color:red;"><?php echo $message; ?></p>
     <p>ليس لديك حساب؟ <a href="creataccount.php">سجل من هنا</a></p>
    </center>
</body>

   
</html>