<?php
session_start();
include 'databaseconnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $sql = "INSERT INTO categories (name) VALUES (?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $message = "✅ تم إضافة الفئة بنجاح";
        } else {
            $message = "❌ خطأ: " . $stmt->error;
        }
    } else {
        $message = "⚠️ الرجاء إدخال اسم الفئة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <title>إضافة فئة</title>
    <style>
        body { font-family: Tahoma, Arial; background: #f5f5f5; text-align: center; }
        .container {
            margin: 50px auto; width: 40%; background: #fff;
            padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px #aaa;
        }
        input[type="text"] {
            padding: 10px; width: 80%; border: 1px solid #ccc; border-radius: 6px;
        }
        button {
            padding: 10px 20px; margin-top: 15px;
            background: #28a745; color: #fff; border: none; border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #218838; }
        .back {
            display: inline-block; margin-top: 20px; padding: 8px 15px;
            background: #007bff; color: #fff; text-decoration: none; border-radius: 6px;
        }
        .back:hover { background: #0056b3; }
        p { color: green; }
    </style>
</head>
<body>
    <center>
         <div class="container">
        <h2>➕ إضافة فئة جديدة</h2>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="اسم الفئة" required><br><br>
            <button type="submit">إضافة</button>
        </form>
        <p><?php echo $message; ?></p>
        <a href="dashboard.php" class="back">⬅ العودة للوحة التحكم</a>
    </div>
    </center>
</body>
</html>