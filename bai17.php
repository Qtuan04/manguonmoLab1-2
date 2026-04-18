<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thay Thế</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #ffcccc; /* Màu nền hồng nhạt */
            border: 1px solid #b30059;
            padding-bottom: 0;
        }
        h3 {
            background-color: #b30059; /* Màu đỏ tím tươi */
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
            border-collapse: collapse;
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
        .input-short {
            width: 100px !important;
        }
        .readonly-input {
            background-color: #ff9999; /* Màu hồng đạm cho textfield kết quả */
            color: #000;
        }
        .btn-submit {
            background-color: #ffffcc; /* Nút nhấn vàng nhạt */
            border: 1px solid #999;
            padding: 4px 20px;
            font-weight: bold;
            cursor: pointer;
        }
        .note {
            color: red;
            text-align: center;
            padding: 10px 0;
            font-size: 13px;
        }
    </style>
</head>
<body>

<?php
$chuoi_nhap = "";
$gia_tri_cu = "";
$gia_tri_moi = "";
$mang_cu_str = "";
$mang_moi_str = "";

// Hàm thay thế phần tử trong mảng (Theo như lưu đồ)
function thay_the($mang, $cu, $moi) {
    for ($i = 0; $i < count($mang); $i++) {
        // So sánh chính xác cần bọc thêm hàm trim() để bỏ qua khoảng trắng.
        if (trim($mang[$i]) === trim($cu) && trim($mang[$i]) !== "") {
            $mang[$i] = trim($moi);
        }
    }
    return $mang;
}

// Hàm xuất mảng ra định dạng chuỗi cách nhau bằng khoảng trắng
function xuat_mang($mang) {
    // Làm sạch khoảng trắng bằng trim
    $mang_sach = array_map('trim', $mang);
    // Ghép các phần tử bằng khoảng trắng
    return implode(" ", $mang_sach);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["chuoi_nhap"])) $chuoi_nhap = $_POST["chuoi_nhap"];
    if (isset($_POST["gia_tri_cu"])) $gia_tri_cu = $_POST["gia_tri_cu"];
    if (isset($_POST["gia_tri_moi"])) $gia_tri_moi = $_POST["gia_tri_moi"];

    if ($chuoi_nhap != "" && $gia_tri_cu != "" && $gia_tri_moi != "") {
        // Cắt chuỗi thành mảng
        $mang = explode(",", $chuoi_nhap);
        
        // Cất ghi lại mảng hiện tại trước khi thay thế
        $mang_cu_str = xuat_mang($mang);
        
        // Tiến hành thay thế tạo mảng mới
        $mang_moi = thay_the($mang, $gia_tri_cu, $gia_tri_moi);
        
        // Ghi ra chuỗi kết quả
        $mang_moi_str = xuat_mang($mang_moi);
    }
}
?>

<div class="container">
    <h3>Thay Thế</h3>
    <form action="bai17.php" method="post" name="formThayThe">
        <div class="form-body">
            <table>
                <tr>
                    <td style="width: 150px;" class="label-text">Nhập các phần tử:</td>
                    <td><input type="text" name="chuoi_nhap" value="<?php echo htmlspecialchars($chuoi_nhap); ?>" required /></td>
                </tr>
                <tr>
                    <td class="label-text">Giá trị cần thay thế:</td>
                    <td><input type="text" name="gia_tri_cu" value="<?php echo htmlspecialchars($gia_tri_cu); ?>" class="input-short" required /></td>
                </tr>
                <tr>
                    <td class="label-text">Giá trị thay thế:</td>
                    <td><input type="text" name="gia_tri_moi" value="<?php echo htmlspecialchars($gia_tri_moi); ?>" class="input-short" required /></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Thay thế" class="btn-submit" />
                    </td>
                </tr>
                <tr>
                    <td class="label-text">Mảng cũ:</td>
                    <td><input type="text" name="mang_cu_str" value="<?php echo htmlspecialchars($mang_cu_str); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">Mảng sau khi thay thế:</td>
                    <td><input type="text" name="mang_moi_str" value="<?php echo htmlspecialchars($mang_moi_str); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="note">
                        (<b>Ghi chú:</b> Các phần tử trong mảng sẽ cách nhau bằng dấu ",")
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>
