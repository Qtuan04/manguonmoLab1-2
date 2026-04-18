<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhập và tính trên dãy số</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #ccd9d9; /* Xám xanh nhạt */
            border: 1px solid #3b948f;
        }
        h3 {
            background-color: #3b948f; /* Màu xanh mòng két (teal) */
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
            padding: 6px 0;
        }
        label {
            color: #333;
        }
        input[type="text"] {
            width: 230px;
            padding: 4px;
            border: 1px solid #aaa;
        }
        .readonly-input {
            background-color: #ccffcc; /* Nền xanh lá mạ nhạt */
        }
        .note {
            color: red;
            font-weight: bold;
        }
        .footer-note {
            text-align: center;
            padding-top: 15px;
            font-size: 13px;
        }
        .btn-submit {
            background-color: #ffffcc; /* Nút màu vàng nhạt */
            border: 1px solid #999;
            padding: 4px 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #ffef99;
        }
    </style>
</head>
<body>

<?php
$day_so = "";
$tong = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["day_so"])) {
        $day_so = trim($_POST["day_so"]);
        
        // Tách chuỗi thành mảng các số dựa vào dấu phẩy
        $mang_so = explode(",", $day_so);
        
        $sum = 0;
        // Duyệt mảng bằng vòng lặp For theo đúng yêu cầu đề bài
        $n = count($mang_so);
        for ($i = 0; $i < $n; $i++) {
            $gia_tri = trim($mang_so[$i]);
            // Kiểm tra xem phần tử có phải là số không trước khi cộng
            if (is_numeric($gia_tri)) {
                $sum += $gia_tri;
            }
        }
        $tong = $sum;
    }
}
?>

<div class="container">
    <h3>Nhập và tính trên dãy số</h3>
    <div class="form-body">
        <form action="bai11.php" method="post" name="formDaySo">
            <table>
                <tr>
                    <td style="width: 120px;"><label for="day_so">Nhập dãy số:</label></td>
                    <td>
                        <input type="text" name="day_so" id="day_so" value="<?php echo htmlspecialchars($day_so); ?>" required />
                        <span class="note">(*)</span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Tổng dãy số" class="btn-submit" />
                    </td>
                </tr>
                <tr>
                    <td><label for="tong">Tổng dãy số:</label></td>
                    <td><input type="text" name="tong" id="tong" value="<?php echo htmlspecialchars($tong); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="footer-note">
                        <span class="note">(*)</span> Các số được nhập cách nhau bằng dấu ","
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>
