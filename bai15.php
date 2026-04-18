<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phát Sinh Mảng Và Tính Toán</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #ffd6e6; /* Màu hồng nhạt */
            border: 1px solid #a31448;
        }
        h3 {
            background-color: #a31448; /* Màu đỏ tím / mận */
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
        }
        td {
            padding: 6px 0;
        }
        .label-text {
            color: #333;
        }
        input[type="text"] {
            width: 250px;
            padding: 4px;
            border: 1px solid #aaa;
        }
        .input-n {
            width: 150px !important;
        }
        .readonly-input {
            background-color: #ff9999; /* Màu hồng cam / salmon cho kết quả */
        }
        .btn-submit {
            background-color: #ffffcc; /* Nền vàng nhạt giống hình */
            border: 1px solid #999;
            padding: 5px 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .note {
            color: red;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php
// Xây dựng 5 hàm theo đúng yêu cầu đề bài
function tao_mang($n) {
    $mang = array();
    for ($i = 0; $i < $n; $i++) {
        $mang[$i] = rand(0, 20); // phát sinh giá trị ngẫu nhiên từ 0 đến 20
    }
    return $mang;
}

function xuat_mang($mang) {
    return implode(" ", $mang);
    // Hoặc có thể duyệt vòng lặp để nối chuỗi:
    // $chuoi = "";
    // foreach($mang as $pt) { $chuoi .= $pt . " "; }
    // return trim($chuoi);
}

function tinh_tong($mang) {
    $tong = 0;
    foreach ($mang as $pt) {
        $tong += $pt;
    }
    return $tong;
}

function tim_max($mang) {
    if (count($mang) == 0) return "";
    $max = $mang[0];
    foreach ($mang as $pt) {
        if ($pt > $max) {
            $max = $pt;
        }
    }
    return $max;
}

function tim_min($mang) {
    if (count($mang) == 0) return "";
    $min = $mang[0];
    foreach ($mang as $pt) {
        if ($pt < $min) {
            $min = $pt;
        }
    }
    return $min;
}

$n = "";
$mang_kq = "";
$tong = "";
$max = "";
$min = "";

// Xử lý khi bấm nút "Phát sinh và tính toán"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["n"])) {
        $n = trim($_POST["n"]);
    }
    if (is_numeric($n) && $n > 0) {
        // Gọi các hàm đã xây dựng
        $mang = tao_mang($n);
        $mang_kq = xuat_mang($mang);
        $tong = tinh_tong($mang);
        $max = tim_max($mang);
        $min = tim_min($mang);
    } else {
        $mang_kq = "Vui lòng nhập n > 0";
    }
}
?>

<div class="container">
    <h3>Phát sinh mảng và tính toán</h3>
    <div class="form-body">
        <form action="bai15.php" method="post" name="formMangTinhToan">
            <table>
                <tr>
                    <td style="width: 170px;" class="label-text">Nhập số phần tử:</td>
                    <td>
                        <input type="text" name="n" id="n" value="<?php echo htmlspecialchars($n); ?>" class="input-n" required />
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Phát sinh và tính toán" class="btn-submit" />
                    </td>
                </tr>
                <tr>
                    <td class="label-text">Mảng:</td>
                    <td><input type="text" name="mang_kq" value="<?php echo htmlspecialchars($mang_kq); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">GTLN (MAX) trong mảng:</td>
                    <td><input type="text" name="max" value="<?php echo htmlspecialchars($max); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">GTNN (MIN) trong mảng:</td>
                    <td><input type="text" name="min" value="<?php echo htmlspecialchars($min); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">Tổng mảng:</td>
                    <td><input type="text" name="tong" value="<?php echo htmlspecialchars($tong); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="note">
                        (<b>Ghi chú:</b> Các phần tử trong mảng sẽ có giá trị từ 0 đến 20)
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
