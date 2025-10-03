<?php
session_start();
include 'databaseconnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

$sql = "SELECT * FROM categories ORDER BY name ASC";
$categories = $conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = trim($_POST['title']);
    $category_id = $_POST['category_id'];
    $details = trim($_POST['details']);
    $user_id = $_SESSION['user_id'];

    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    if (!empty($title) && !empty($category_id) && !empty($details)) {
        $sql = "INSERT INTO new (title, category_id, details, image, user_id) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sissi", $title, $category_id, $details, $image, $user_id);

        if ($stmt->execute()) {
            $message = "✅ تم إضافة الخبر بنجاح";
        } else {
            $message = "❌ خطأ: " . $stmt->error;
        }
    } else {
        $message = "⚠️ الرجاء إدخال جميع البيانات المطلوبة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <title>إضافة خبر</title>
    <style>
        body { font-family: Tahoma, Arial; background: #f5f5f5; text-align: center; }
        .container {
            margin: 50px auto; width: 50%; background: #fff;
            padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px #aaa;
        }
        input, select, textarea {
            width: 80%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 6px;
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
        <h2>📰 إضافة خبر جديد</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="عنوان الخبر" required><br>
            
            <select name="category_id" required>
                <option value="">-- اختر الفئة --</option>
                <?php while($row = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                <?php endwhile; ?>
            </select><br>
            
            <textarea name="details" placeholder="تفاصيل الخبر" rows="5" required></textarea><br>
            
            <input type="file" name="image" accept="image/*"><br>
            
            <button type="submit">➕ إضافة الخبر</button>
        </form>
        <p><?php echo $message; ?></p>
        <a href="dashboard.php" class="back">⬅ العودة للوحة التحكم</a>
    </div>
    </center>
</body>
</html>