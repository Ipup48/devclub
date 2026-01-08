<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h4>เพิ่มสมาชิกใหม่</h4>
        <form method="post">
            <div class="mb-2">
                <label>ชื่อ-นามสกุล</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>อีเมล</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>สาขาที่ศึกษา</label>
                <input type="text" name="major" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>ปีการศึกษา (พ.ศ.)</label>
                <input type="number" name="academic_year" class="form-control" required>
            </div>
            <button class="btn btn-success">บันทึก</button>
            <a href="index.php" class="btn btn-secondary">กลับ</a>
        </form>


        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = $conn->prepare("INSERT INTO members (fullname, email, major, academic_year) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $_POST['fullname'], $_POST['email'], $_POST['major'], $_POST['academic_year']);
            
            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>เพิ่มสมาชิกเรียบร้อยแล้ว</div>";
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