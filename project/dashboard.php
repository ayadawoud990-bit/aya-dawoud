<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            background-color: #f5f5f5;
            text-align: center;
        }
        .container {
            margin: 50px auto;
            width: 50%;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #aaa;
        }
        h2 {
            color: #333;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            margin: 15px 0;
        }
        a {
            display: inline-block;
            padding: 10px 20px;
            background: #a5c0edff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }
        a:hover {
            background: #0056b3;
        }
        .logout {
            margin-top: 20px;
            display: inline-block;
            padding: 8px 15px;
            background: #dc3545;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
        }
        .logout:hover {
            background: #a71d2a;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <center>
         <div class="container">
        <h2>مرحباً، <?php echo $_SESSION['user_name']; ?> 👋</h2>
        <p>اختر من القائمة:</p>
        <ul>
            <li><a href="addcategories.php">➕ إضافة فئة</a></li>
            <li><a href="viewcategories.php">📂 عرض الفئات</a></li>
            <li><a href="addnews.php">📰 إضافة خبر</a></li>
            <li><a href="viewnews.php">📋 عرض الأخبار</a></li>
            <li><a href="deletednews.php">🗑️ عرض الأخبار المحذوفة</a></li>
        </ul>
        <a href="logout.php" class="logout">🚪 تسجيل الخروج</a>
    </div>
    </center>
</body>
</html>