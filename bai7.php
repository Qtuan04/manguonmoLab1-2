<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chào Theo Giờ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 350px;
            margin: 50px auto;
            border: 1px solid #85c2ff;
        }
        h3 {
            background-color: #85c2ff; 
            color: #0000cc; 
            text-align: center;
            margin: 0;
            padding: 8px;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .form-body {
            padding: 15px;
            background-color: #e0fafa; /* Màu xanh ngọc nhạt */
        }
        table {
            width: 100%;
        }
        td {
            padding: 5px 0;
        }
        input[type="text"] {
            width: 150px;
            padding: 3px;
        }
        .greeting {
            text-align: center;
            color: #333;
            height: 20px; /* Dành sẵn không gian cho câu chào để form không bị giật khi xuất hiện text */
        }
        .footer {
            background-color: #85c2ff; /* Màu xanh nước biển nhạt giống header */
            text-align: center;
            padding: 8px;
        }
    </style>
</head>
<body>

<?php
$gio = "";
$loi_chao = "";

// Xử lý khi người dùng nhấn nút Chào
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["gio"])) {
        $gio = $_POST["gio"];
    }

    // Kiểm tra giờ phải là số và nằm trong khoảng 0-24
    if (is_numeric($gio)) {
        if ($gio >= 0 && $gio <= 24) {
            if ($gio >= 0 && $gio < 13) {
                $loi_chao = "Chào buổi sáng!";
            } elseif ($gio >= 13 && $gio <= 18) {
                $loi_chao = "Chào buổi chiều!";
            } elseif ($gio >= 19 && $gio <= 24) {
                $loi_chao = "Chào buổi tối!";
            }
        } else {
            $loi_chao = "Vui lòng nhập giờ từ 0 đến 24!";
        }
    } else {
        $loi_chao = "Giá trị nhập không hợp lệ!";
    }
}
?>

<div class="container">
    <form action="bai7.php" method="post" name="formChaoTheoGio">
        <h3>Chào Theo Giờ</h3>
        <div class="form-body">
            <table>
                <tr>
                    <td style="width: 80px;"><label for="gio">Nhập giờ:</label></td>
                    <td><input type="text" name="gio" id="gio" value="<?php echo htmlspecialchars($gio); ?>" required /></td>
                </tr>
                <tr>
                    <td colspan="2" class="greeting">
                        <?php echo $loi_chao; ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <input type="submit" name="submit" value="Chào" />
        </div>
    </form>
</div>

</body>
</html>
