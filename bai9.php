<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính Điểm Thi Đại Học</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #d19bb0; /* Màu nền tím nhạt giống bài trước */
            border: 1px solid #a65b77;
        }
        h3 {
            background-color: #bd235a; /* Màu hồng đậm/đỏ tía */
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
            padding: 5px 0;
        }
        label {
            color: #333;
            font-weight: 500;
        }
        input[type="text"] {
            width: 200px;
            padding: 4px;
            border: 1px solid #aaa;
        }
        .readonly-input {
            background-color: #ffffcc; /* Nền vàng nhạt giống trong hình */
        }
        .btn-submit {
            text-align: center;
            padding-top: 15px;
        }
        .btn-submit input {
            padding: 4px 15px;
        }
    </style>
</head>
<body>

<?php
$toan = "";
$ly = "";
$hoa = "";
$diem_chuan = "20"; // Giá trị mặc định theo mẫu ảnh
$tong_diem = "";
$ket_qua = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["toan"])) $toan = $_POST["toan"];
    if (isset($_POST["ly"])) $ly = $_POST["ly"];
    if (isset($_POST["hoa"])) $hoa = $_POST["hoa"];
    if (isset($_POST["diem_chuan"])) $diem_chuan = $_POST["diem_chuan"];

    // Kiểm tra định dạng số cho tất cả các trường nhập liệu
    if (is_numeric($toan) && is_numeric($ly) && is_numeric($hoa) && is_numeric($diem_chuan)) {
        // Kiểm tra điểm số hợp lệ (0 - 10)
        if ($toan >= 0 && $toan <= 10 && $ly >= 0 && $ly <= 10 && $hoa >= 0 && $hoa <= 10) {
            
            // Tính tổng điểm
            $tong_diem = $toan + $ly + $hoa;
            
            // Đậu khi không có môn nào 0 và tổng điểm >= Điểm chuẩn. Ngược lại là rớt.
            if ($toan > 0 && $ly > 0 && $hoa > 0 && $tong_diem >= $diem_chuan) {
                $ket_qua = "Đậu";
            } else {
                $ket_qua = "Rớt";
            }
        } else {
            $tong_diem = "";
            $ket_qua = "Điểm trị từ 0 đến 10";
        }
    } else {
        $tong_diem = "";
        $ket_qua = "Giá trị không hợp lệ";
    }
}
?>

<div class="container">
    <h3>Kết Quả Thi Đại Học</h3>
    <div class="form-body">
        <form action="bai9.php" method="post" name="formDiemThiDH">
            <table>
                <tr>
                    <td style="width: 130px;"><label for="toan">Toán:</label></td>
                    <td><input type="text" name="toan" id="toan" value="<?php echo htmlspecialchars($toan); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="ly">Lý:</label></td>
                    <td><input type="text" name="ly" id="ly" value="<?php echo htmlspecialchars($ly); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="hoa">Hoá:</label></td>
                    <td><input type="text" name="hoa" id="hoa" value="<?php echo htmlspecialchars($hoa); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="diem_chuan">Điểm chuẩn:</label></td>
                    <td><input type="text" name="diem_chuan" id="diem_chuan" value="<?php echo htmlspecialchars($diem_chuan); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="tong_diem">Tổng điểm:</label></td>
                    <td><input type="text" name="tong_diem" id="tong_diem" value="<?php echo htmlspecialchars($tong_diem); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td><label for="ket_qua">Kết quả thi:</label></td>
                    <td><input type="text" name="ket_qua" id="ket_qua" value="<?php echo htmlspecialchars($ket_qua); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-submit">
                        <input type="submit" name="submit" value="Xem kết quả" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
