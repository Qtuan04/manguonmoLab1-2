<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán Tiền Điện</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #feebd6; 
        }
        h3 {
            background-color: #f7ca5e; 
            color: #d15600; 
            text-align: center;
            margin: 0;
            padding: 10px;
            font-size: 18px;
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
        input[type="text"] {
            width: 170px;
            padding: 3px;
        }
        .readonly-input {
            background-color: #ffcccc; 
        }
        .btn-submit {
            text-align: center;
            padding-top: 10px;
        }
    </style>
</head>
<body>

<?php
$ten_chu_ho = "";
$chi_so_cu = "";
$chi_so_moi = "";
$don_gia = "2000"; // Giá trị mặc định của đơn giá là 2000
$so_tien_thanh_toan = "";

// Kiểm tra form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ten_chu_ho"])) {
        $ten_chu_ho = trim($_POST["ten_chu_ho"]);
    }
    if (isset($_POST["chi_so_cu"])) {
        $chi_so_cu = $_POST["chi_so_cu"];
    }
    if (isset($_POST["chi_so_moi"])) {
        $chi_so_moi = $_POST["chi_so_moi"];
    }
    if (isset($_POST["don_gia"])) {
        $don_gia = $_POST["don_gia"];
    }

    // Kiểm tra định dạng số để tiến hành tính toán
    if (is_numeric($chi_so_cu) && is_numeric($chi_so_moi) && is_numeric($don_gia)) {
        if ($chi_so_cu < 0 || $chi_so_moi < 0 || $don_gia < 0) {
            $so_tien_thanh_toan = "Nhập số >= 0";
        } elseif ($chi_so_moi < $chi_so_cu) {
            $so_tien_thanh_toan = "Chỉ số mới phải >= chỉ số cũ";
        } else {
            // Tính số tiền: Số tiền thanh toán = (Chỉ số mới - Chỉ số cũ) * Đơn giá
            $so_tien_thanh_toan = ($chi_so_moi - $chi_so_cu) * $don_gia;
        }
    } else {
        $so_tien_thanh_toan = "";
    }
}
?>

<div class="container">
    <h3>THANH TOÁN TIỀN ĐIỆN</h3>
    <div class="form-body">
        <form action="bai4.php" method="post" name="formTienDien">
            <table>
                <tr>
                    <td style="width: 130px;"><label for="ten_chu_ho">Tên chủ hộ:</label></td>
                    <td><input type="text" name="ten_chu_ho" id="ten_chu_ho" value="<?php echo htmlspecialchars($ten_chu_ho); ?>" required /></td>
                    <td></td>
                </tr>
                <tr>
                    <td><label for="chi_so_cu">Chỉ số cũ:</label></td>
                    <td><input type="text" name="chi_so_cu" id="chi_so_cu" value="<?php echo htmlspecialchars($chi_so_cu); ?>" required /></td>
                    <td>(Kw)</td>
                </tr>
                <tr>
                    <td><label for="chi_so_moi">Chỉ số mới:</label></td>
                    <td><input type="text" name="chi_so_moi" id="chi_so_moi" value="<?php echo htmlspecialchars($chi_so_moi); ?>" required /></td>
                    <td>(Kw)</td>
                </tr>
                <tr>
                    <td><label for="don_gia">Đơn giá:</label></td>
                    <td><input type="text" name="don_gia" id="don_gia" value="<?php echo htmlspecialchars($don_gia); ?>" required /></td>
                    <td>(VNĐ)</td>
                </tr>
                <tr>
                    <td><label for="so_tien_thanh_toan">Số tiền thanh toán:</label></td>
                    <td><input type="text" name="so_tien_thanh_toan" id="so_tien_thanh_toan" value="<?php echo htmlspecialchars($so_tien_thanh_toan); ?>" class="readonly-input" readonly /></td>
                    <td>(VNĐ)</td>
                </tr>
                <tr>
                    <td colspan="3" class="btn-submit">
                        <input type="submit" name="submit" value="Tính" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
