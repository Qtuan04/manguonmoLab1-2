<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm Năm Nhuận</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 350px;
            margin: 50px auto;
            background-color: #b3e6ff; /* Nền xanh dương nhạt */
            border: 1px solid #0066cc;
        }
        h3 {
            background-color: #0066cc; /* Xanh dương đậm */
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
        .input-row {
            text-align: center;
            margin-bottom: 15px;
        }
        .input-row label {
            font-weight: bold;
            color: #333;
            margin-right: 15px;
        }
        .input-row input[type="text"] {
            width: 150px;
            padding: 3px;
        }
        .result-box {
            background-color: #ffffcc; /* Nền vàng nhạt biểu thị kết quả */
            padding: 8px;
            color: #000;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            min-height: 20px;
        }
        .btn-submit {
            text-align: center;
        }
        .btn-submit input {
            background-color: #66ccff; /* Nút màu xanh nhạt */
            border: 1px solid #0066cc;
            padding: 5px 15px;
            cursor: pointer;
            font-weight: 500;
        }
    </style>
</head>
<body>

<?php
// Định nghĩa hàm kiểm tra năm nhuận theo yêu cầu (chia hết cho 400 HOẶC chia hết cho 4 và không chia hết cho 100)
function nam_nhuan($nam) {
    if (($nam % 400 == 0) || ($nam % 4 == 0 && $nam % 100 != 0)) {
        return 1;
    }
    return 0;
}

$nam_nhap = "";
$kq = "";
$hien_thi_kq = false; // Biến cờ để kiểm soát việc hiển thị khối màu vàng

// Xử lý khi form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nam_nhap"])) {
        $nam_nhap = trim($_POST["nam_nhap"]);
        
        if (is_numeric($nam_nhap) && $nam_nhap > 0) {
            $hien_thi_kq = true;
            // Dùng hàm range sinh mảng tự động từ 2000 đến năm nhập, duyệt qua từng phần tử bằng foreach
            foreach (range(2000, $nam_nhap) as $year) {
                // Gọi hàm nam_nhuan() để kiểm tra
                if (nam_nhuan($year) == 1) {
                    $kq .= $year . " "; // Gán vào chuỗi kết quả
                }
            }
            
            // Xử lý chuỗi kết quả
            if ($kq != "") {
                $kq = trim($kq) . " là năm nhuận";
            } else {
                $kq = "Không có năm nhuận nào trong khoảng này";
            }
        } 
    }
}
?>

<div class="container">
    <h3>Tìm năm nhuận</h3>
    <div class="form-body">
        <form action="bai12.php" method="post" name="formNamNhuan">
            <div class="input-row">
                <label for="nam_nhap">Năm:</label>
                <input type="text" name="nam_nhap" id="nam_nhap" value="<?php echo htmlspecialchars($nam_nhap); ?>" required />
            </div>
            
            <?php if ($hien_thi_kq): ?>
            <div class="result-box">
                <?php echo htmlspecialchars($kq); ?>
            </div>
            <?php endif; ?>

            <div class="btn-submit">
                <input type="submit" name="submit" value="Tìm năm nhuận" />
            </div>
        </form>
    </div>
</div>

</body>
</html>
