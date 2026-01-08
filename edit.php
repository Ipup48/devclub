<?php 
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit();
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>แก้ไขสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h4>แก้ไขข้อมูลสมาชิก</h4>
        <form method="post">
            <input type="text" name="fullname" value="<?= $data['fullname'] ?>" class="form-control mb-2" required>
            <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control mb-2" required>
            <input type="text" name="major" value="<?= $data['major'] ?>" class="form-control mb-2" required>
            <input type="number" name="academic_year" value="<?= $data['academic_year'] ?>" class="form-control mb-3"
                required>
            <button class="btn btn-warning">อัปเดต</button>
            <a href="index.php" class="btn btn-secondary">กลับ</a>
        </form>


        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = $conn->prepare("UPDATE members SET fullname=?, email=?, major=?, academic_year=? WHERE id=?");
            $stmt->bind_param("sssii", $_POST['fullname'], $_POST['email'], $_POST['major'], $_POST['academic_year'], $id);
            
            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>อัปเดตข้อมูลเรียบร้อยแล้ว</div>";
                echo "<script>setTimeout(function(){ window.location.href='index.php'; }, 1500);</script>";
            } else {
                echo "<div class='alert alert-danger'>เกิดข้อผิดพลาด: " . $stmt->error . "</div>";
            }
            $stmt->close();
        }
        ?>
    </div>
</body>

</html>