<?php
session_start();
include 'databaseconnection.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$result = $conn->query("SELECT new.*, categories.name AS category_name, user.name AS user_name 
                        FROM new 
                        JOIN categories ON new.category_id = categories.id
                        JOIN user ON new.user_id = user.id
                        WHERE new.deleted = 0 
                        ORDER BY new.created_at DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            <h2>الأخبار</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-end align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>العنوان</th>
                            <th>الفئة</th>
                            <th>المستخدم</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo ($row['title']); ?></td>
                            <td><?php echo ($row['category_name']); ?></td>
                            <td><?php echo ($row['user_name']); ?></td>
                            <td>
                                <a href="editnews.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm mb-1">تعديل</a>

                                <a href="deletenews.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('هل أنت متأكد من حذف هذا الخبر؟');">حذف</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
