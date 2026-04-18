<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sắp Xếp Mảng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background-color: #d1e0e0; /* Nền xám xanh nhạt */
            border: 1px solid #3b948f;
        }
        h3 {
            background-color: #3b948f; /* Xanh mòng két (Teal) */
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
            border-collapse: collapse;
        }
        td {
            padding: 6px 0;
        }
        .label-text {
            color: #333;
        }
        .label-red-bold {
            color: #cc0000;
            font-weight: bold;
        }
        input[type="text"] {
            width: 250px;
            padding: 4px;
            border: 1px solid #aaa;
        }
        .readonly-input {
            background-color: #e6ffff; /* Xanh dương nhạt cho các ô kết quả */
        }
        .btn-submit {
            background-color: #f2f2f2;
            border: 1px solid #999;
            padding: 4px 15px;
            font-weight: bold;
            cursor: pointer;
        }
        .note-red {
            color: red;
            font-weight: bold;
        }
        .footer-note {
            text-align: center;
            padding: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<?php
$chuoi_nhap = "";
$tang_dan = "";
$giam_dan = "";

// 1. Hàm hoán vị 2 số (Dùng tham chiếu &$a, &$b)
function hoan_vi(&$a, &$b) {
    $temp = $a;
    $a = $b;
    $b = $temp;
}

// 2. Hàm sắp xếp tăng
function sap_tang($mang) {
    $n = count($mang);
    // Duyệt vòng lặp lồng nhau
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] > $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }
    return $mang;
}

// 3. Hàm sắp xếp giảm
function sap_giam($mang) {
    $n = count($mang);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($mang[$i] < $mang[$j]) {
                hoan_vi($mang[$i], $mang[$j]);
            }
        }
    }
    return $mang;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["chuoi_nhap"])) {
        $chuoi_nhap = $_POST["chuoi_nhap"];
    }

    if ($chuoi_nhap != "") {
        // Tách chuỗi thành mảng
        $mang = explode(",", $chuoi_nhap);
        
        // Làm sạch khoảng trắng và lọc các phần tử không phải số để tránh lỗi nội tại của vòng lặp sắp xếp
        $mang_sach = array();
        foreach ($mang as $m) {
            $val = trim($m);
            if (is_numeric($val)) {
                $mang_sach[] = $val;
            }
        }

        // Gọi hàm sắp xếp
        $mang_tang = sap_tang($mang_sach);
        $mang_giam = sap_giam($mang_sach);

        // Xuất kết quả
        $tang_dan = implode(", ", $mang_tang);
        $giam_dan = implode(", ", $mang_giam);
    }
}
?>

<div class="container">
    <h3>Sắp Xếp Mảng</h3>
    <form action="bai18.php" method="post" name="formSapXep">
        <div class="form-body">
            <table>
                <tr>
                    <td style="width: 120px;" class="label-text">Nhập mảng:</td>
                    <td>
                        <input type="text" name="chuoi_nhap" value="<?php echo htmlspecialchars($chuoi_nhap); ?>" required />
                        <span class="note-red">(*)</span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" value="Sắp xếp tăng/giảm" class="btn-submit" />
                    </td>
                </tr>
                <tr>
                    <td colspan="2"><span class="label-red-bold">Sau khi sắp xếp:</span></td>
                </tr>
                <tr>
                    <td class="label-text">Tăng dần:</td>
                    <td><input type="text" name="tang_dan" value="<?php echo htmlspecialchars($tang_dan); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td class="label-text">Giảm dần:</td>
                    <td><input type="text" name="giam_dan" value="<?php echo htmlspecialchars($giam_dan); ?>" class="readonly-input" readonly /></td>
                </tr>
                <tr>
                    <td colspan="2" class="footer-note">
                        <span class="note-red">(*)</span> Các số được nhập cách nhau bằng dấu ","
                    </td>
                </tr>
            </table>
        </div>
    </form>
</div>

</body>
</html>
