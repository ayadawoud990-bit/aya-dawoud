<?php
session_start();
include 'databaseconnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض الفئات</title>
    <style>
        body { font-family: Tahoma, Arial; background: #f5f5f5; text-align: center; }
        .container {
            margin: 50px auto; width: 70%; background: #fff;
            padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px #aaa;
        }
        table {
            width: 100%; border-collapse: collapse; margin-top: 20px;
        }
        th, td {
            padding: 12px; border: 1px solid #ddd; text-align: center;
        }
        th {
            background: #007bff; color: white;
        }
        tr:nth-child(even) { background: #f2f2f2; }
        .back {
            display: inline-block; margin-top: 20px; padding: 8px 15px;
            background: #007bff; color: #fff; text-decoration: none; border-radius: 6px;
        }
        .back:hover { background: #0056b3; }
    </style>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <center>
        <div class="container">
        <h2>📂 قائمة الفئات</h2>

        <table>
            <tr>
                <th>رقم الفئة</th>
                <th>اسم الفئة</th>
                <th>تاريخ الإنشاء</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['craeted_at']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">⚠️ لا توجد فئات بعد</td></tr>
            <?php endif; ?>
        </table>

        <a href="dashboard.php" class="back">⬅ العودة للوحة التحكم</a>
    </div>
    </center>
</body>
</html>