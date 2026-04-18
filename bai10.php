<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giải Phương Trình Bậc Nhất</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background-color: #feebd6; /* Màu nền cam nhạt/beige như mẫu trước */
        }
        h3 {
            background-color: #f7ca5e; /* Màu cam vàng */
            color: #d15600; 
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
            padding: 8px 0;
        }
        .input-small {
            width: 50px;
            padding: 3px;
        }
        .input-result {
            width: 200px;
            padding: 4px;
            background-color: #ffffcc; /* Vàng nhạt giống điểm kết quả các bài trước */
            border: 1px solid #aaa;
        }
        .btn-submit {
            text-align: center;
            padding-top: 15px;
        }
        .btn-submit input {
            padding: 3px 10px;
        }
    </style>
</head>
<body>

<?php
$a = "";
$b = "";
$nghiem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy giá trị a và b
    if (isset($_POST["a"])) $a = $_POST["a"];
    if (isset($_POST["b"])) $b = $_POST["b"];

    // Kiểm tra tính hợp lệ là số
    if (is_numeric($a) && is_numeric($b)) {
        // Thuật toán giải phương trình bậc 1 (ax + b = 0)
        if ($a == 0) {
            if ($b == 0) {
                $nghiem = "Phương trình có vô số nghiệm";
            } else {
                $nghiem = "Phương trình vô nghiệm";
            }
        } else { // $a != 0
            $x = -$b / $a;
            $x = round($x, 2); // Làm tròn cho gọn nếu có số lẻ
            $nghiem = "x = " . $x;
        }
    } else {
        $nghiem = "Vui lòng nhập a và b là số!";
    }
}
?>

<div class="container">
    <h3>Giải Phương Trình Bậc Nhất</h3>
    <div class="form-body">
        <form action="bai10.php" method="post" name="formGiaiPT">
            <table>
                <tr>
                    <td style="width: 110px;"><label>Phương trình:</label></td>
                    <td>
                        <input type="text" name="a" id="a" value="<?php echo htmlspecialchars($a); ?>" class="input-small" required />
                        x + 
                        <input type="text" name="b" id="b" value="<?php echo htmlspecialchars($b); ?>" class="input-small" required />
                        = 0
                    </td>
                </tr>
                <tr>
                    <td><label for="nghiem">Nghiệm:</label></td>
                    <td><input type="text" name="nghiem" id="nghiem" value="<?php echo htmlspecialchars($nghiem); ?>" class="input-result" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-submit">
                        <input type="submit" name="submit" value="Giải phương trình" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
