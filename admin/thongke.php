<?php
session_start();
if (!isset($_SESSION['taikhoan'])) {
    header("Location: dangnhap.php");
} else {
    require('../model/ketnoi.php');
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
            <div style="position: relative; overflow: hidden; width: 100%; height: 100%;">
                <main class="zm-section" id="body-scroll" style="position: absolute; inset: 0px; overflow: hidden scroll; margin-right: -6px; margin-bottom: 0px;">
                    <div class="container">
                        <!-- Nội dung -->
                        <div class="container new-release-chart-container">
                            <div class="new-release-chart-header">
                                <div class="title">
                                    <h3 class="mar-0 title">Bảng Xếp Hạng</h3>
                                    <button class="zm-btn button" tabindex="0"><i class="icon ic-play"></i></button>
                                </div>
                            </div>
                            <div id="zmp3_Top"></div>
                            <div class="list mar-b-20">
                                <?php
                                require('../model/ketnoi.php');
                                $str = "SELECT * FROM nhac ORDER BY luotxem DESC LIMIT 50";
                                $que = mysqli_query($con, $str);

                                if (!$que) {
                                    echo "<p>Error fetching data</p>";
                                } else {
                                    $stt = 1;
                                    while ($row = mysqli_fetch_array($que)) {
                                        echo "
                                    <div class='chart-song-item'>
                                       <div class='list-item bor-b-1 media-item'>
                                          <div class='media'>
                                             <div class='media-left'>
                                                <div class='song-prefix mar-r-15'>
                                                   <span class='number is-top-" . $stt . " is-center mar-r-5'>" . $stt . "</span>
                                                   <div class='sort'><i class='icon is-18x18 is-center grey ic-balance'></i></div>
                                                </div>
                                                <a href='nghenhac.php?data=" . $row['id'] . "'>
                                                <div class='song-thumb'>
                                                   <figure class='image is-40x40' title='" . htmlspecialchars($row['tenbaihat'], ENT_QUOTES) . "'>
                                                       <img style='height: 40px; width: 40px' src='" . htmlspecialchars($row['hinhanh'], ENT_QUOTES) . "' alt='Album image for " . htmlspecialchars($row['tenbaihat'], ENT_QUOTES) . "'>
                                                   </figure>
                                                   <div class='opacity '></div>
                                                   <div class='zm-actions-container'>
                                                      <div class='zm-box zm-actions'>
                                                         <span class='is-hidden'>
                                                             <button class='zm-btn zm-tooltip-btn is-hidden is-hover-circle button' tabindex='0'><i class='icon ic-like'></i></button>
                                                         </span>
                                                         <a href='nghenhac.php?data=" . $row['id'] . "' class='zm-btn action-play button' tabindex='0'><i class='icon action-play ic-play'></i></a>
                                                         <button class='zm-btn zm-tooltip-btn is-hidden is-hover-circle button' tabindex='0'><i class='icon ic-more'></i></button>
                                                      </div>
                                                   </div>
                                                </div>
                                                </a>
                                                <div class='card-info'>
                                                   <div class='title-wrapper'>
                                                       <a href='nghenhac.php?data=" . $row['id'] . "' class='item-title title' title='" . htmlspecialchars($row['tenbaihat'], ENT_QUOTES) . "'>" . htmlspecialchars($row['tenbaihat'], ENT_QUOTES) . "</a>
                                                   </div>
                                                   <h3 class='is-one-line subtitle'>
                                                       <a href='top100.php?tb=true&data=" . $row['trinhbai'] . "'>Trình bài: " . htmlspecialchars($row['trinhbai'], ENT_QUOTES) . "</a>
                                                   </h3>
                                                </div>
                                             </div>
                                             <div class='media-content'>
                                                <div class='song-duration'>" . htmlspecialchars($row['luotxem'], ENT_QUOTES) . " lượt xem</div>
                                             </div>
                                             <div class='media-right'>
                                                <div class='level'>
                                                   <div class='is-one-line subtitle'>
                                                       <span class='item-title title' title='" . htmlspecialchars($row['sangtac'], ENT_QUOTES) . "'>Sáng tác: " . htmlspecialchars($row['sangtac'], ENT_QUOTES) . "</span>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    ";
                                        $stt++;
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script src="assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
        <script src="assets/js/bootstrap.bundle.min.js"></script>

        <script src="assets/vendors/apexcharts/apexcharts.js"></script>
        <script src="assets/js/pages/dashboard.js"></script>

        <script src="assets/js/main.js"></script>
</body>

</html>