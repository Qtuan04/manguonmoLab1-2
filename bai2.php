<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính Diện Tích Hình Chữ Nhật</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 350px;
            margin: 50px auto;
            background-color: #feebd6; 
        }
        h3 {
            background-color: #ffcc66; 
            color: #cc3300; 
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
            padding: 8px 0;
        }
        input[type="text"] {
            width: 180px;
            padding: 3px;
        }
        /* Style cho TextField Diện tích không được phép nhập liệu */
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
$chieu_dai = "";
$chieu_rong = "";
$dien_tich = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["chieu_dai"])) {
        $chieu_dai = $_POST["chieu_dai"];
    }
    if (isset($_POST["chieu_rong"])) {
        $chieu_rong = $_POST["chieu_rong"];
    }

    // Kiểm tra xem dữ liệu nhập vào có phải là số không rồi mới tính toán
    if (is_numeric($chieu_dai) && is_numeric($chieu_rong)) {
        $dien_tich = $chieu_dai * $chieu_rong;
    } else {
        $dien_tich = "";
    }
}
?>

<div class="container">
    <h3>Diện Tích Hình Chữ Nhật</h3>
    <div class="form-body">
        <form action="bai2.php" method="post" name="formDienTich">
            <table>
                <tr>
                    <td style="width: 100px;"><label for="chieu_dai">Chiều dài:</label></td>
                    <td><input type="text" name="chieu_dai" id="chieu_dai" value="<?php echo htmlspecialchars($chieu_dai); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="chieu_rong">Chiều rộng:</label></td>
                    <td><input type="text" name="chieu_rong" id="chieu_rong" value="<?php echo htmlspecialchars($chieu_rong); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="dien_tich">Diện tích:</label></td>
                    <td><input type="text" name="dien_tich" id="dien_tich" value="<?php echo htmlspecialchars($dien_tich); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-submit">
                        <input type="submit" name="submit" value="Tính" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
