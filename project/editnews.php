<?php
session_start();
include 'databaseconnection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$news_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM new WHERE id = ?");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();
$news = $result->fetch_assoc();

if (!$news) {
    echo "الخبر غير موجود!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    $image = $news['image'];
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = 'uploads/' . time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    $update_stmt = $conn->prepare("UPDATE new SET title=?, category_id=?, details=?, image=? WHERE id=?");
    $update_stmt->bind_param("sisis", $title, $category_id, $details, $image, $news_id);
    $update_stmt->execute();

    header('Location: view_news.php');
    exit();
}

$categories_result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل الخبر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header text-center bg-primary text-white">
            <h2>تعديل الخبر</h2>
        </div>
        <div class="card-body">
            <a href="dashboard.php" class="btn btn-secondary mb-4">العودة للوحة التحكم</a>
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">العنوان:</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($news['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفئة:</label>
                    <select name="category_id" class="form-select" required>
                        <?php while($cat = $categories_result->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php if($cat['id'] == $news['category_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">تفاصيل الخبر:</label>
                    <textarea name="details" class="form-control" rows="5"><?php echo htmlspecialchars($news['details']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">صورة الخبر:</label><br>
                    <?php if($news['image']): ?>
                        <img src="<?php echo $news['image']; ?>" class="img-thumbnail mb-2" width="150"><br>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">تحديث الخبر</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
