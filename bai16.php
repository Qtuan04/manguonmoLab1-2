<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm Kiếm</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #d1e0e0; /* Nền xám xanh nhạt */
            border: 1px solid #3b948f;
            padding-bottom: 0;
        }
        h3 {
            background-color: #3b948f; /* Xanh mòng két (Teal) */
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
        .input-small {
            width: 80px !important;
        }
        .readonly-input {
            background-color: #e6ffe6; /* Xanh lá nhạt (để hiển thị mảng đã xử lý) */
        }
        .readonly-result {
            background-color: #e6ffff; /* Xanh dương nhạt (để hiển thị kết quả tìm kiếm) */
            color: red;
            font-weight: bold;
        }
        .btn-submit {
            background-color: #99ccff; /* Nút màu xanh lơ */
            border: 1px solid #6699cc;
            padding: 4px 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .footer-note {
            background-color: #66cccc; /* Dải phụ màu Teal nhạt ở dưới cùng */
            color: #000;
            text-align: center;
            padding: 8px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<?php
$chuoi_nhap = "";
$so_tim = "";
$chuoi_mang = "";
$ket_qua = "";

// Hàm Tìm Kiếm Trả Về Vị Trí (Index)
function tim_kiem($mang, $gia_tri) {
    for ($i = 0; $i < count($mang); $i++) {
        // Cần dùng hàm trim() để gỡ các khoảng trắng khi người dùng nhập "1, 2, 3" có dấu cách
        if (trim($mang[$i]) == trim($gia_tri) && trim($mang[$i]) != "") {
            return $i; // Trả về index khi tìm thấy (bắt đầu từ 0)
        }
    }
    return -1; // Không tìm thấy
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["chuoi_nhap"])) {
        $chuoi_nhap = $_POST["chuoi_nhap"];
    }
    if (isset($_POST["so_tim"])) {
        $so_tim = $_POST["so_tim"];
    }

    // Nếu các input không trống sẽ tiến hành thuật toán
    if ($chuoi_nhap != "" && $so_tim != "") {
        // 1. Tách chuỗi ra làm mảng theo đúng yêu cầu đề bài bằng explode
        $mang = explode(",", $chuoi_nhap);
        
        // 2. Định dạng lại thành 1 chuỗi mảng đẹp dùng implode để hiển thị ở readonly TextField
        $chuoi_mang_tam = array_map('trim', $mang); // Xóa sạch khoảng trắng dư thừa
        $chuoi_mang = implode(", ", $chuoi_mang_tam);
        
        // 3. Tìm kiếm vị trí
        $vitri = tim_kiem($mang, $so_tim);
        
        // 4. Tuỳ biến kết quả ra TextField
        if ($vitri != -1) {
            $vitri_thuc = $vitri + 1; // +1 vì vị trí đếm thực tế bắt đầu từ 1, không phải 0 như Array Coder
            $ket_qua = "Tìm thấy $so_tim tại vị trí thứ $vitri_thuc của mảng";
        } else {
            $ket_qua = "Không tìm thấy $so_tim trong mảng";
        }
    }
}
?>

<div class="container">
    <h3>Tìm Kiếm</h3>
    <form action="bai16.php" method="post" name="formTimKiem">
        <div class="form-body">
            <table>
                <tr>
                    <td style="width: 140px;" class="label-text">Nhập mảng:</td>
                    <td><input type="text" name="chuoi_nhap" value="<?php echo htmlspecialchars($chuoi_nhap); ?>" required /></td>
                </tr>
                <tr>
                    <td class="label-text">Nhập số cần tìm:</td>
                    <td><input type="text" name="so_tim" value="<?php echo htmlspecialchars($so_tim); ?>" class="input-small" required /></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Tìm kiếm" class="btn-submit" />
                    </td>
                </tr>
                <tr>
                    <td class="label-text">Mảng:</td>
                    <td><input type="text" name="chuoi_mang" value="<?php echo htmlspecialchars($chuoi_mang); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">Kết quả tìm kiếm:</td>
                    <td><input type="text" name="ket_qua" value="<?php echo htmlspecialchars($ket_qua); ?>" class="readonly-result" readonly /></td>
                </tr>
            </table>
        </div>
        <div class="footer-note">
            (Các phần tử trong mảng sẽ cách nhau bằng dấu ",")
        </div>
    </form>
</div>

</body>
</html>
