<?php
session_start();
$check = true;
if (!isset($_SESSION['taikhoan'])) {
    header("Location: dangnhap.php");
} else {
    require("../model/ketnoi.php");
    if (isset($_GET['tt']) && isset($_GET['data'])) {
        $tt = $_GET['tt'];
        $data = $_GET['data'];
        switch ($tt) {
            case 'x':
                $check = true;
                break;

            case 's':
                $check = false;
                break;
        }
        if ($check) {
            $str = "DELETE FROM nhac WHERE id = '" . $data . "'";
            $que = mysqli_query($con, $str);
            if ($que) {
                echo "<script>alert('Xóa thành công')</script>";
            } else {
                echo "<script>alert('Xóa thất bại')</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng Điều Khiển</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/vendors/iconly/bold.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div class="zm-section zm-layout">
            <?php include('view/sidebar.php'); ?>
            <?php
            if (isset($_POST["them"])) {
                $tenbaihat = $_POST['tenbaihat'];
                $sangtac = $_POST['sangtac'];
                $trinhbai = $_POST['trinhbai'];
                $hinhanh = $_POST['hinhanh'];
                $theloainhac = $_POST['theloainhac'];
                $linknhac = $_POST['linknhac'];
                $quocgia = $_POST['quocgia'];
                $str = "INSERT INTO nhac VALUES(null,'" . $tenbaihat . "','" . $sangtac . "','" . $trinhbai . "','" . $_SESSION['taikhoan'] . "','" . date('d/m/Y') . "','" . $hinhanh . "',0," . $theloainhac . "," . $quocgia . ",'" . $linknhac . "')";

                $quee = mysqli_query($con, $str);
                if ($quee) {
                    echo "<script>alert('Thêm thành công')</script>";
                } else {
                    echo "<script>alert('Thêm thất bại')</script>";
                }
            } else if (isset($_POST["sua"])) {
                $idnhac = $_POST['idnhac'];
                $tenbaihat = $_POST['tenbaihat'];
                $sangtac = $_POST['sangtac'];
                $trinhbai = $_POST['trinhbai'];
                $hinhanh = $_POST['hinhanh'];
                $theloainhac = $_POST['theloainhac'];
                $str = "UPDATE nhac SET id = " . $idnhac . ",tenbaihat = '" . $tenbaihat . "',sangtac = '" . $sangtac . "',trinhbai = '" . $trinhbai . "',hinhanh = '" . $hinhanh . "',theloainhac = " . $theloainhac . " WHERE id = " . $idnhac;
                $quee = mysqli_query($con, $str);
                if ($quee) {
                    echo "<script>alert('Cập nhật thành công')</script>";
                } else {
                    echo "<script>alert('Cập nhật thất bại')</script>";
                }
            }
            ?>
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
                                <h3>Danh Sách Nhạc</h3>
                            </div>
                        </div>
                    </div>
                    <section id="basic-horizontal-layouts">
                        <div class="row match-height">
                            <div class="col-md-6 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <?php
                                        if (isset($_GET['tt'])) {
                                            if (isset($_GET['tt']) == "s") {
                                                echo "<h4 class='card-title'>Sửa thông tin</h4>";
                                            } else {
                                                echo "<h4 class='card-title'>Thêm nhạc mới</h4>";
                                            }
                                        } else {
                                            echo "<h4 class='card-title'>Thêm nhạc mới</h4>";
                                        }
                                        ?>

                                    </div>
                                    <div class="card-content">
                                        <div class="card-body">
                                            <form class="form form-horizontal" method="POST">
                                                <div class="form-body">
                                                    <div class="row">


                                                        <?php
                                                        if (!$check) {
                                                            $strs = "SELECT theloainhac.id as idtheloai,nhac.id as idnhac,nhac.tenbaihat,nhac.sangtac,nhac.trinhbai,taikhoan_admin.hoten,nhac.thoigiandang,nhac.hinhanh as hinhanhnhac,nhac.luotxem,quocgia.tenquocgia,theloainhac.tentheloai,nhac.linknhac FROM nhac,taikhoan_admin,theloainhac,quocgia WHERE nhac.theloainhac = theloainhac.id AND nhac.quocgia = quocgia.id AND nhac.nguoidang = taikhoan_admin.taikhoan AND nhac.id = " . $_GET['data'] . "";
                                                            $qq = mysqli_query($con, $strs);
                                                            if ($qq) {

                                                                $rows = mysqli_fetch_array($qq);
                                                                echo "<div class='col-md-4'>
                                                                                <label>Ảnh Hiện Tại</label>
                                                                            </div>
                                                                            <div class='col-md-8 form-group'>";
                                                                echo "<img style='width:100px; height:100px' src='" . $rows['hinhanhnhac'] . "'>";
                                                                echo "<input type='hidden' value='" . $rows['idnhac'] . "' name='idnhac' required>";
                                                                echo "</div>";
                                                            }
                                                        }

                                                        ?>
                                                        <div class="col-md-4">
                                                            <label>Tên bài hát</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <?php
                                                            if (!$check) {
                                                                echo "<input type='text' id='first-name' value='" . $rows['tenbaihat'] . "' class='form-control' name='tenbaihat' required>";
                                                            } else {
                                                                echo "<input type='text' id='first-name' class='form-control' name='tenbaihat' required>";
                                                            }

                                                            ?>

                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Hình Ảnh</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <?php
                                                            if (!$check) {
                                                                echo "<input type='text' id='email-id' value='" . $rows['hinhanhnhac'] . "' class='form-control' name='hinhanh' required>";
                                                            } else {
                                                                echo "<input type='text' id='email-id' class='form-control' name='hinhanh' required>";
                                                            }

                                                            ?>

                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Sáng Tác</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <?php
                                                            if (!$check) {
                                                                echo "<input type='text' id='email-id' value='" . $rows['sangtac'] . "' class='form-control' name='sangtac' required>";
                                                            } else {
                                                                echo "<input type='text' id='email-id' class='form-control' name='sangtac' required>";
                                                            }

                                                            ?>

                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Trình Bài</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <?php
                                                            if (!$check) {
                                                                echo "<input type='text' id='email-id' value='" . $rows['trinhbai'] . "' class='form-control' name='trinhbai' required>";
                                                            } else {
                                                                echo "<input type='text' id='email-id' class='form-control' name='trinhbai' required>";
                                                            }

                                                            ?>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Thể Loại Nhạc</label>
                                                        </div>
                                                        <div class="col-md-8 form-group">
                                                            <select name="theloainhac" class="choices form-select">

                                                                <?php
                                                                $str = "SELECT * FROM theloainhac";
                                                                $que = mysqli_query($con, $str);
                                                                if ($que) {
                                                                    while ($row = mysqli_fetch_array($que)) {
                                                                        echo "<option value='" . $row['id'] . "'>" . $row['tentheloai'] . "</option>";
                                                                    }
                                                                }

                                                                ?>
                                                            </select>
                                                        </div>
                                                        <?php
                                                        if ($check) {
                                                            echo "<div class='col-md-4'>
                                                                <label>Quốc Gia</label>
                                                            </div>
                                                            <div class='col-md-8 form-group'>
                                                                    <select name='quocgia' class='choices form-select'>";
                                                            $strs = "SELECT * FROM quocgia";
                                                            $ques = mysqli_query($con, $strs);
                                                            if ($ques) {
                                                                while ($rows = mysqli_fetch_array($ques)) {
                                                                    echo "<option value='" . $rows['id'] . "'>" . $rows['tenquocgia'] . "</option>";
                                                                }
                                                            }
                                                            echo "
                                                                    </select>
                                                            </div>
                                                            <div class='col-md-4'>
                                                                <label>Link Nhạc</label>
                                                            </div>
                                                            <div class='col-md-8 form-group'>
                                                                  <input type='text' id='email-id' class='form-control' name='linknhac' required>
                                                            </div>
                                                            ";
                                                        }
                                                        ?>
                                                        <div class="col-sm-12 d-flex justify-content-end">
                                                            <?php
                                                            if (!$check) {
                                                                echo "<button type='submit' name='sua' class='badge bg-warning'>Cập nhật</button>";
                                                            } else {
                                                                echo "<button type='submit' name='them' class='btn btn-primary me-1 mb-1'>Thêm</button>";
                                                            }
                                                            ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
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
                                            <th>Hình Ảnh</th>
                                            <th>Tên Bài Hát</th>
                                            <th>Sáng Tác</th>
                                            <th>Trình Bài</th>
                                            <th>Người Đăng</th>
                                            <th>Thời Gian</th>
                                            <th>Lượt Xem</th>
                                            <th>Quốc Gia</th>
                                            <th>Thể Loại</th>
                                            <th>Nghe</th>
                                            <th>Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $str = "SELECT nhac.id AS idnhac,
                                                        nhac.tenbaihat,
                                                        nhac.sangtac,
                                                        nhac.trinhbai,
                                                        taikhoan_admin.hoten,
                                                        nhac.thoigiandang,
                                                        nhac.hinhanh AS hinhanhnhac,
                                                        nhac.luotxem,
                                                        quocgia.tenquocgia,
                                                        theloainhac.tentheloai,
                                                        nhac.linknhac 
                                                    FROM 
                                                        nhac, taikhoan_admin, theloainhac, quocgia 
                                                    WHERE 
                                                        nhac.theloainhac = theloainhac.id 
                                                        AND nhac.quocgia = quocgia.id 
                                                        AND nhac.nguoidang = taikhoan_admin.taikhoan;";
                                        $que = mysqli_query($con, $str);
                                        if ($que) {
                                            while ($row = mysqli_fetch_array($que)) {
                                                # code...
                                                echo "<tr>";
                                                echo "<td><img src='" . $row['hinhanhnhac'] . "' style='width: 70px; height: 70px;' /></td>";
                                                echo "<td>" . $row['tenbaihat'] . "</td>";
                                                echo "<td>" . $row['sangtac'] . "</td>";
                                                echo "<td>" . $row['trinhbai'] . "</td>";
                                                echo "<td>" . $row['hoten'] . "</td>";
                                                echo "<td>" . $row['thoigiandang'] . "</td>";
                                                echo "<td>" . $row['luotxem'] . "</td>";
                                                echo "<td>" . $row['tenquocgia'] . "</td>";
                                                echo "<td>" . $row['tentheloai'] . "</td>";
                                                echo "<td><a href='../nghenhac.php?data=" . $row['idnhac'] . "' target='_block'>Truy cập</a></td>";
                                                $thaot = "<a href='.?tt=s&data=" . $row['idnhac'] . "'><button class='badge bg-warning'>Sửa</button></a>
                                                            <br><br>
                                                            <a href='.?tt=x&data=" . $row['idnhac'] . "'><button class='badge bg-danger'>Xóa</button></a>";
                                                echo "<td>" . $thaot . "</td>";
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