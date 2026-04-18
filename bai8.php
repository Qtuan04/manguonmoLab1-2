<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết Quả Học Tập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #d19bb0; /* Màu tím hồng nhạt */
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
$diem_hk1 = "";
$diem_hk2 = "";
$diem_tb = "";
$ket_qua = "";
$xep_loai = "";

// Xử lý khi ấn nút "Xem kết quả"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["diem_hk1"])) {
        $diem_hk1 = $_POST["diem_hk1"];
    }
    if (isset($_POST["diem_hk2"])) {
        $diem_hk2 = $_POST["diem_hk2"];
    }

    // Kiểm tra tính hợp lệ của điểm (là số và từ 0 đến 10)
    if (is_numeric($diem_hk1) && is_numeric($diem_hk2)) {
        if ($diem_hk1 >= 0 && $diem_hk1 <= 10 && $diem_hk2 >= 0 && $diem_hk2 <= 10) {
            
            // Tính điểm trung bình
            $diem_tb = ($diem_hk1 + $diem_hk2 * 2) / 3;
            $diem_tb = round($diem_tb, 1); // Làm tròn 1 chữ số thập phân

            // Xét kết quả
            if ($diem_tb >= 5) {
                $ket_qua = "Được lên lớp";
            } else {
                $ket_qua = "Ở lại lớp";
            }

            // Xếp loại học lực theo đúng điều kiện trong khung ảnh
            if ($diem_tb >= 8) {
                $xep_loai = "Giỏi";
            } elseif ($diem_tb > 6.5) { // 6.5 < ĐTB < 8
                $xep_loai = "Khá";
            } elseif ($diem_tb >= 5) { // 5 <= ĐTB <= 6.5
                $xep_loai = "Trung bình";
            } else { // ĐTB < 5
                $xep_loai = "Yếu";
            }

        } else {
            $ket_qua = "Điểm phải từ 0 đến 10";
        }
    } else {
        $ket_qua = "Vui lòng nhập số!";
    }
}
?>

<div class="container">
    <h3>Kết Quả Học Tập</h3>
    <div class="form-body">
        <form action="bai8.php" method="post" name="formKetQuaHT">
            <table>
                <tr>
                    <td style="width: 130px;"><label for="diem_hk1">Điểm HK1:</label></td>
                    <td><input type="text" name="diem_hk1" id="diem_hk1" value="<?php echo htmlspecialchars($diem_hk1); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="diem_hk2">Điểm HK2:</label></td>
                    <td><input type="text" name="diem_hk2" id="diem_hk2" value="<?php echo htmlspecialchars($diem_hk2); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="diem_tb">Điểm trung bình:</label></td>
                    <td><input type="text" name="diem_tb" id="diem_tb" value="<?php echo htmlspecialchars($diem_tb); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td><label for="ket_qua">Kết quả:</label></td>
                    <td><input type="text" name="ket_qua" id="ket_qua" value="<?php echo htmlspecialchars($ket_qua); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td><label for="xep_loai">Xếp loại học lực:</label></td>
                    <td><input type="text" name="xep_loai" id="xep_loai" value="<?php echo htmlspecialchars($xep_loai); ?>" class="readonly-input" readonly /></td>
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
