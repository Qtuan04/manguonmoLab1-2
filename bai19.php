<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh Lam Thắng Cảnh</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            background-color: #f2f2f2;
        }
        .wrapper {
            width: 700px;
            margin: 20px auto;
            border: 1px solid #666633;
            background-color: white;
        }
        .header {
            background-color: #666633; 
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
        }
        .col-left {
            width: 35%;
            background-color: #cccc99; 
            vertical-align: top;
        }
        .col-right {
            width: 65%;
            background-color: white;
            vertical-align: top;
            padding: 20px 0;
            border-left: 2px solid white;
        }
        .menu-box {
            background-color: white;
            padding: 10px;
            margin: 10px; 
        }
        .menu-title {
            font-weight: bold;
            color: #000;
            margin-bottom: 8px;
            font-size: 15px;
        }
        .menu-link {
            display: block;
            color: #0000cc; 
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .menu-link:hover {
            color: red;
        }
        .item-box {
            text-align: center;
            margin-bottom: 40px;
        }
        .item-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 15px;
        }
        .item-img {
            max-width: 300px;
            height: auto;
            border: 1px solid #ccc;
            margin-bottom: 10px;
        }
        .item-back {
            font-size: 13px;
            color: #6600cc; 
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php
// Khai báo mảng 2 chiều có HƯỚNG DẪN KEY ASSOCIATION ("ma", "ten", "hinh")
$mang_dia_danh = array(
    array("ma" => "nt", "ten" => "Biển Nha Trang", "hinh" => "nha_trang.jpg"),
    array("ma" => "dl", "ten" => "Thành phố Đà Lạt", "hinh" => "da_lat.jpg"),
    array("ma" => "vt", "ten" => "Biển Vũng Tàu", "hinh" => "vung_tau.jpg"),
    array("ma" => "hl", "ten" => "Vịnh Hạ Long", "hinh" => "ha_long.jpg"),
    array("ma" => "pt", "ten" => "Biển Phan Thiết", "hinh" => "phan_thiet.jpg"),
    array("ma" => "ht", "ten" => "Biển Hà Tiên", "hinh" => "ha_tien.jpg"),
    array("ma" => "pq", "ten" => "Đảo Phú Quốc", "hinh" => "phu_quoc.jpg")
);

// Hiển thị danh sách các địa danh vào tạo link dựa trên cách ghép chuỗi $mang 
$mang = "";
foreach ($mang_dia_danh as $mot_dia_danh) {
    $ten = htmlspecialchars($mot_dia_danh['ten']);
    $mdd = htmlspecialchars($mot_dia_danh['ma']);
    $mang .= "<a href='#$mdd' class='menu-link'>$ten</a>\n";
}

// Xử lý tạo nội dung chi tiết dạng chuỗi $noi_dung
$noi_dung = "";
foreach ($mang_dia_danh as $mot_dia_danh) {
    $mdd = htmlspecialchars($mot_dia_danh['ma']);
    // Dùng thẻ <a name="..."> theo sát tài liệu hướng dẫn về cơ chế Anchor
    $link = "<a name='$mdd' id='$mdd'></a>"; 
    $ten = htmlspecialchars($mot_dia_danh['ten']);
    $hinh = htmlspecialchars($mot_dia_danh['hinh']);
    $hinh_anh = "<img src='hinh_anh/$hinh' class='item-img' alt='Ảnh $ten'>";
    
    $noi_dung .= "<div class='item-box'>\n";
    $noi_dung .= "  $link\n";
    $noi_dung .= "  <div class='item-title'>$ten</div>\n";
    $noi_dung .= "  $hinh_anh<br/>\n";
    $noi_dung .= "  <a href='#top' class='item-back'>Quay về đầu trang</a>\n";
    $noi_dung .= "</div>\n";
}
?>

<div class="wrapper">
    <a name="top" id="top"></a>
    
    <div class="header">Danh Lam Thắng Cảnh</div>
    
    <table class="main-table">
        <tr>
            <td class="col-left">
                <div class="menu-box">
                    <div class="menu-title">Danh sách địa danh</div>
                    <!-- In chuỗi $mang ra HTML -->
                    <?php echo $mang; ?>
                </div>
            </td>
            
            <td class="col-right">
                <!-- In chuỗi $noi_dung ra HTML -->
                <?php echo $noi_dung; ?>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
