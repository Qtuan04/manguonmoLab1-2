<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mua Hoa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #ffcccc; /* Màu nền hồng nhạt */
            border: 1px solid #ff6666;
            padding-bottom: 15px;
        }
        h3 {
            background-color: #ffb366; /* Màu cam nhạt dải tiêu đề */
            color: #cc0000; /* Màu đỏ đậm */
            text-align: center;
            margin: 0 0 15px 0;
            padding: 8px;
            font-size: 18px;
            font-weight: bold;
            font-style: italic;
            text-transform: uppercase;
        }
        .form-body {
            padding: 0 15px;
        }
        .row {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        .label-text {
            color: #cc0000;
            font-weight: bold;
            width: 140px;
        }
        .input-text {
            flex: 1;
            padding: 4px;
            border: 1px solid #999;
            margin-right: 10px;
        }
        .btn-submit {
            background-color: #e6e6e6;
            border: 1px solid #999;
            padding: 4px 10px;
            cursor: pointer;
        }
        .basket-label {
            color: #cc0000;
            font-weight: bold;
            margin-bottom: 5px;
        }
        textarea {
            width: 100%;
            height: 80px;
            box-sizing: border-box;
            padding: 8px;
            border: 1px solid #999;
            resize: none; /* tắt kéo giãn textarea */
        }
        .message {
            color: red;
            font-style: italic;
            font-weight: bold;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php
$ten_hoa = "";
$gio_hoa = "";
$thong_bao = "";

// Hàm kiểm tra hoa đã có trong giỏ hay chưa theo yêu cầu bài học
function tim_hoa($ten_hoa, $mang_hoa) {
    $kq = 0;
    // Duyệt mảng từ đầu đến hết mảng hoa
    foreach ($mang_hoa as $hoa) {
        $hoa = trim($hoa);
        // Ở mỗi phần tử kiểm tra xem hoa này có trùng không (dùng hàm strcasecmp để không phân biệt hoa thường)
        if ($hoa != "" && strcasecmp($hoa, trim($ten_hoa)) == 0) {
            $kq = 1; // Đã có
            break;
        }
    }
    return $kq;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ten_hoa"])) $ten_hoa = trim($_POST["ten_hoa"]);
    if (isset($_POST["gio_hoa"])) $gio_hoa = $_POST["gio_hoa"];

    if ($ten_hoa != "") {
        // Tách các hoa có trong TextArea thành các phần tử gán vào mảng, dùng " --- " làm ký tự phân cách
        $mang_hoa = explode("---", $gio_hoa);

        // Gọi hàm tìm hoa
        if (tim_hoa($ten_hoa, $mang_hoa) == 1) {
            // Đã có hoa này trong giỏ -> hiện thông báo
            $thong_bao = "Hoa " . $ten_hoa . " đã có trong giỏ!";
        } else {
            // Chưa có -> thêm vào giỏ
            if (trim($gio_hoa) == "") {
                $gio_hoa = "--- " . $ten_hoa . " ---";
            } else {
                $gio_hoa .= " " . $ten_hoa . " ---";
            }
        }
    }
}
?>

<div class="container">
    <h3>Mua Hoa</h3>
    <div class="form-body">
        <form action="bai14.php" method="post" name="formMuaHoa">
            <div class="row">
                <div class="label-text">Loại hoa bạn chọn:</div>
                <input type="text" name="ten_hoa" id="ten_hoa" value="" class="input-text" autofocus />
                <input type="submit" name="submit" value="Thêm vào giỏ hoa" class="btn-submit" />
            </div>
            
            <div class="basket-label">Giỏ hoa của bạn có:</div>
            <div>
                <!-- TextArea đểreadonly để người dùng không được gõ trực tiếp -->
                <textarea name="gio_hoa" readonly><?php echo htmlspecialchars($gio_hoa); ?></textarea>
            </div>
            
            <?php if ($thong_bao != ""): ?>
                <div class="message"><?php echo $thong_bao; ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
