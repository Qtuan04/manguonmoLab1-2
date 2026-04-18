<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>In Lời Chào</title>
    <style>
        body {
            font-family: Tahoma, Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 350px;
            margin: 50px auto;
            background-color: #d1eeee;
        }
        h3 {
            background-color: #008080;
            color: #ffffff;
            text-align: center;
            margin: 0;
            padding: 8px;
            font-size: 16px;
            font-weight: bold;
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
            padding: 5px 0;
        }
        label.title {
            width: 100px;
            display: inline-block;
        }
        input[type="text"] {
            width: 200px;
            padding: 3px;
        }
        .greeting {
            text-align: center;
            color: #000;
        }
        .btn-submit {
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php
$ten = "";
$loi_chao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ten"])) {
        $ten = $_POST["ten"];
        if ($ten !== "") {
            $loi_chao = "Chào bạn, " . htmlspecialchars($ten);
        }
    }
}
?>

<div class="container">
    <h3>In Lời Chào</h3>
    <div class="form-body">
        <form action="bai1.php" method="post">
            <table>
                <tr>
                    <td style="width: 110px;"><label for="ten">Họ tên của bạn</label></td>
                    <td><input type="text" name="ten" id="ten" value="<?php echo htmlspecialchars($ten); ?>" /></td>
                </tr>
                <tr>
                    <td colspan="2" class="greeting">
                        <label><?php echo $loi_chao; ?></label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="btn-submit">
                        <input type="submit" name="submit" value="Chào" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

</body>
</html>