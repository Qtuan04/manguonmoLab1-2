<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm Số Lớn Hơn</title>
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
            width: 180px;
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
$so_a = "";
$so_b = "";
$so_lon_hon = "";

// Xử lý Form khi nhấn nút Tìm
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["so_a"])) {
        $so_a = $_POST["so_a"];
    }
    if (isset($_POST["so_b"])) {
        $so_b = $_POST["so_b"];
    }

    // Kiểm tra đầu vào phải là số thì mới so sánh
    if (is_numeric($so_a) && is_numeric($so_b)) {
        // So sánh 2 số và lấy ra số lớn hơn
        if ($so_a > $so_b) {
            $so_lon_hon = $so_a;
        } else {
            $so_lon_hon = $so_b;
        }
    } else {
        $so_lon_hon = "";
    }
}
?>

<div class="container">
    <h3>Tìm Số Lớn Hơn</h3>
    <div class="form-body">
        <form action="bai6.php" method="post" name="formTimSo">
            <table>
                <tr>
                    <td style="width: 100px;"><label for="so_a">Số A:</label></td>
                    <td><input type="text" name="so_a" id="so_a" value="<?php echo htmlspecialchars($so_a); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="so_b">Số B:</label></td>
                    <td><input type="text" name="so_b" id="so_b" value="<?php echo htmlspecialchars($so_b); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="so_lon_hon">Số lớn hơn:</label></td>
                    <td><input type="text" name="so_lon_hon" id="so_lon_hon" value="<?php echo htmlspecialchars($so_lon_hon); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-submit">
                        <input type="submit" name="submit" value="Tìm" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
