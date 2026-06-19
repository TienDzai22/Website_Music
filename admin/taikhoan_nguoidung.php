<?php
session_start();
if (!isset($_SESSION['taikhoan'])) {
    header("Location: dangnhap.php");
    exit();
}

require("../model/ketnoi.php");

// Kiểm tra kết nối
if ($con->connect_error) {
    die("Kết nối thất bại: " . $con->connect_error);
}

// Xử lý thêm tài khoản mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $taikhoan = $_POST['taikhoan'] ?? '';
    $matkhau = $_POST['matkhau'] ?? '';
    $hoten = $_POST['hoten'] ?? '';

    // Sử dụng câu lệnh đã chuẩn bị để bảo vệ chống SQL Injection
    $stmt = $con->prepare("INSERT INTO taikhoan_nguoidung (taikhoan, matkhau, hoten) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $taikhoan, $matkhau, $hoten);
    if ($stmt->execute()) {
        echo "<script>alert('Thêm thành công')</script>";
    } else {
        echo "<script>alert('Thêm thất bại')</script>";
    }
    $stmt->close();
}

// Xử lý xóa tài khoản
if (isset($_GET['x'])) {
    $x = $_GET['x'];
    $stmt = $con->prepare("DELETE FROM taikhoan_nguoidung WHERE taikhoan = ?");
    $stmt->bind_param("s", $x);
    if ($stmt->execute()) {
        echo "<script>alert('Xóa thành công')</script>";
    } else {
        echo "<script>alert('Xóa thất bại')</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/vendors/iconly/bold.css">
    <link rel="stylesheet" href="assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div class="zm-section zm-layout">
            <?php include('view/sidebar.php'); ?>
            <div id="main">
                <header class="mb-3">
                    <a href="#" class="burger-btn d-block d-xl-none">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                </header>

                <div class="page-heading">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-12 col-md-6 order-md-1 order-last">
                                <h3>Tài Khoản</h3>
                            </div>
                        </div>
                    </div>
                    <section id="basic-horizontal-layouts">
                        <div class="row match-height">
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Thêm tài khoản mới</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form class="form form-horizontal" method="POST">
                                                <div class="form-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="taikhoan">Tài Khoản</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <input type="text" id="taikhoan" class="form-control" name="taikhoan" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="matkhau">Mật Khẩu</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <input type="password" id="matkhau" class="form-control" name="matkhau" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="hoten">Họ Tên</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <input type="text" id="hoten" class="form-control" name="hoten" required>
                                                        </div>
                                                        <div class="col-sm-12 d-flex justify-content-end">
                                                            <button type="submit" name="submit" class="btn btn-primary me-1 mb-1">Thêm</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="section">
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-striped" id="table1">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tài Khoản</th>
                                            <th>Họ Tên</th>
                                            <th>Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $dem = 1;
                                        $str = "SELECT * FROM taikhoan_nguoidung";
                                        $que = mysqli_query($con, $str);
                                        if ($que) {
                                            while ($row = mysqli_fetch_array($que)) {
                                                echo "<tr>";
                                                echo "<td>" . $dem++ . "</td>";
                                                echo "<td>" . htmlspecialchars($row['taikhoan']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['hoten']) . "</td>";
                                                echo "<td><a href='taikhoan_nguoidung.php?x=" . htmlspecialchars($row['taikhoan']) . "'><button class='badge bg-danger'>Xóa</button></a></td>";
                                                echo "</tr>";
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <script src="assets/vendors/apexcharts/apexcharts.js"></script>
        <script src="assets/js/pages/dashboard.js"></script>
        <script src="assets/js/main.js"></script>
</body>

</html>