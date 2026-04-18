<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính Năm Âm Lịch</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #b3e6ff; /* Nền xanh lam nhạt */
            border: 1px solid #0066cc;
        }
        h3 {
            background-color: #0066cc; /* Nền xanh đậm */
            color: white; 
            text-align: center;
            margin: 0;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
        }
        .form-body {
            padding: 15px;
        }
        table {
            width: 100%;
            text-align: center;
        }
        td {
            padding: 5px;
        }
        .label-text {
            color: #333;
        }
        .input-year {
            width: 100%;
            box-sizing: border-box;
            padding: 4px;
            border: 1px solid #aaa;
        }
        .btn-submit {
            background-color: #ffffcc; /* Nền vàng nhạt cho nút */
            border: 1px solid #999;
            padding: 3px 15px;
            font-weight: bold;
            color: red;
            cursor: pointer;
        }
        .result-box {
            width: 100%;
            box-sizing: border-box;
            padding: 4px;
            background-color: #ffffcc; /* Nền vàng nhạt giống nút */
            color: red; /* Chữ đỏ */
            font-weight: bold;
            border: 1px solid #aaa;
        }
        .img-container {
            text-align: center;
            margin-top: 15px;
            min-height: 100px; /* Duy trì khoảng trống nếu ảnh bị thiếu */
        }
        .img-container img {
            max-width: 150px;
        }
    </style>
</head>
<body>

<?php
$nam_duong = "";
$nam_am = "";
$hinh_anh = "";

// Định nghĩa 3 mảng theo hướng dẫn
$mang_can = array("Quý", "Giáp", "Ất", "Bính", "Đinh", "Mậu", "Kỷ", "Canh", "Tân", "Nhâm");
$mang_chi = array("Hợi", "Tý", "Sửu", "Dần", "Mão", "Thìn", "Tỵ", "Ngọ", "Mùi", "Thân", "Dậu", "Tuất");
$mang_hinh = array("hoi.jpg", "ty.jpg", "suu.jpg", "dan.png", "mao.png", "thin.jpg", "ran.jpg", "ngo.jpg", "mui.jpg", "than.jpg", "dau.jpg", "tuat.jpg");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nam_duong"])) {
        $nam_duong = trim($_POST["nam_duong"]);
        
        // Cần là số và lớn hơn 0
        if (is_numeric($nam_duong) && $nam_duong > 0) {
            // Tính toán Can và Chi theo công thức của bài học
            $nam = $nam_duong - 3;
            $can = $nam % 10;
            $chi = $nam % 12;
            
            // Xây dựng biến kết quả
            $nam_am = $mang_can[$can] . " " . $mang_chi[$chi];
            
            // Lấy tên ảnh tĩnh
            $hinh = $mang_hinh[$chi];
            $hinh_anh = "ảnh 12 con giáp/" . $hinh;
        } else {
            $nam_am = "Lỗi năm";
        }
    }
}
?>

<div class="container">
    <h3>Tính Năm Âm Lịch</h3>
    <div class="form-body">
        <form action="bai13.php" method="post" name="formNamAmLich">
            <table>
                <tr>
                    <td style="width: 40%;" class="label-text">Năm dương lịch</td>
                    <td style="width: 20%;"></td>
                    <td style="width: 40%;" class="label-text">Năm âm lịch</td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="nam_duong" id="nam_duong" value="<?php echo htmlspecialchars($nam_duong); ?>" class="input-year" required />
                    </td>
                    <td>
                        <input type="submit" name="submit" value="=>" class="btn-submit" />
                    </td>
                    <td>
                        <input type="text" name="nam_am" id="nam_am" value="<?php echo htmlspecialchars($nam_am); ?>" class="result-box" readonly />
                    </td>
                </tr>
            </table>
            
            <!-- Vùng biểu diễn hình ảnh (Chỉ hiển thị nếu đã submit và tính toán thành công) -->
            <div class="img-container">
                <?php if ($hinh_anh != ""): ?>
                    <img src="<?php echo htmlspecialchars($hinh_anh); ?>" alt="Hình con giáp: <?php echo htmlspecialchars($nam_am); ?>" title="Hình con giáp: <?php echo htmlspecialchars($nam_am); ?>" />
                <?php endif; ?>
            </div>
            
        </form>
    </div>
</div>

</body>
</html>
