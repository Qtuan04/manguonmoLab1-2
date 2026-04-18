<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính Cạnh Huyền Tam Giác Vuông</title>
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
$canh_a = "";
$canh_b = "";
$canh_huyen = "";

// Xử lý khi nhấn nút Tính
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["canh_a"])) {
        $canh_a = $_POST["canh_a"];
    }
    if (isset($_POST["canh_b"])) {
        $canh_b = $_POST["canh_b"];
    }

    // Kiểm tra dữ liệu nhập phải là số
    if (is_numeric($canh_a) && is_numeric($canh_b)) {
        if ($canh_a > 0 && $canh_b > 0) {
            // Tính cạnh huyền theo định lý Pytago: sqrt(a^2 + b^2)
            $canh_huyen = sqrt(pow($canh_a, 2) + pow($canh_b, 2));
            
            // Làm tròn 2 chữ số thập phân cho đẹp (nếu kết quả bị lẻ)
            $canh_huyen = round($canh_huyen, 2);
        } else {
            $canh_huyen = "Nhập số lớn hơn 0";
        }
    } else {
        $canh_huyen = "";
    }
}
?>

<div class="container">
    <h3>Cạnh Huyền Tam Giác Vuông</h3>
    <div class="form-body">
        <form action="bai5.php" method="post" name="formPytago">
            <table>
                <tr>
                    <td style="width: 100px;"><label for="canh_a">Cạnh A:</label></td>
                    <td><input type="text" name="canh_a" id="canh_a" value="<?php echo htmlspecialchars($canh_a); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="canh_b">Cạnh B:</label></td>
                    <td><input type="text" name="canh_b" id="canh_b" value="<?php echo htmlspecialchars($canh_b); ?>" required /></td>
                </tr>
                <tr>
                    <td><label for="canh_huyen">Cạnh huyền:</label></td>
                    <td><input type="text" name="canh_huyen" id="canh_huyen" value="<?php echo htmlspecialchars($canh_huyen); ?>" class="readonly-input" readonly /></td>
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
