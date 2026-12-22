<?php
// ================================
// YÊU CẦU 1: DANH SÁCH 5 SINH VIÊN
// ================================

// Tạo mảng 5 sinh viên
$sinhViens = [
    [
        "name" => "Nguyễn Văn Nam",
        "class" => "CNTT01",
        "A11" => 8,
        "A12" => 8,
        "A2" => 9
    ],
    [
        "name" => "Trần Thu Hương",
        "class" => "CNTT02",
        "A11" => 7,
        "A12" => 6,
        "A2" => 9
    ],
    [
        "name" => "Lê Văn Tuấn",
        "class" => "CNTT01",
        "A11" => 6,
        "A12" => 6,
        "A2" => 5
    ],
    [
        "name" => "Phạm Thị Dung",
        "class" => "CNTT01",
        "A11" => 9,
        "A12" => 9,
        "A2" => 8
    ],
    [
        "name" => "Hoàng Văn Khánh",
        "class" => "CNTT02",
        "A11" => 10,
        "A12" => 9,
        "A2" => 9
    ]
];

// Hàm tính điểm tổng kết
function tinhDiemTongKet($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Hàm phân loại sinh viên
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Chưa đạt";
    }
}

// Hàm hiển thị dữ liệu an toàn
function hienThi($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
// ================================
// YÊU CẦU 2: XỬ LÝ FORM AN TOÀN
// ================================

// Mảng lưu lỗi theo từng trường
$loi = [];

// Biến lưu kết quả
$ketQua = null;

// Khởi tạo dữ liệu
$name = "";
$class = "";
$A11 = "";
$A12 = "";
$A2 = "";

// Chỉ xử lý khi người dùng gửi form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Lấy dữ liệu từ form và kiểm tra kiểu chuỗi
    $name = $_POST["name"] ?? "";
    $class = $_POST["class"] ?? "";
    $A11 = $_POST["A11"] ?? "";
    $A12 = $_POST["A12"] ?? "";
    $A2 = $_POST["A2"] ?? "";

    // Chuẩn hóa dữ liệu chuỗi
    $name = is_string($name) ? trim($name) : "";
    $class = is_string($class) ? trim($class) : "";

    $A11 = is_string($A11) ? trim($A11) : "";
    $A12 = is_string($A12) ? trim($A12) : "";
    $A2 = is_string($A2) ? trim($A2) : "";

    // ================================
    // 1. VALIDATE HỌ TÊN
    // ================================

    if ($name === "") {

        $loi["name"] = "Họ tên không được để trống!";

    } elseif (strlen($name) > 200) {

        $loi["name"] = "Họ tên quá dài!";

    }

    // ================================
    // 2. VALIDATE LỚP
    // ================================

    if ($class === "") {

        $loi["class"] = "Lớp không được để trống!";

    } elseif (strlen($class) > 60) {

        $loi["class"] = "Tên lớp quá dài!";

    }

    // ================================
    // 3. VALIDATE ĐIỂM
    // ================================

    $dsDiem = [
        "A11" => $A11,
        "A12" => $A12,
        "A2" => $A2
    ];

    foreach ($dsDiem as $tenDiem => $diem) {

        // Kiểm tra bỏ trống
        if ($diem === "") {

            $loi[$tenDiem] = "Vui lòng nhập điểm $tenDiem!";

        }

        // Kiểm tra có phải số hay không
        elseif (!is_numeric($diem)) {

            $loi[$tenDiem] = "Điểm $tenDiem phải là số!";

        }

        // Kiểm tra số hữu hạn
        elseif (!is_finite((float)$diem)) {

            $loi[$tenDiem] = "Điểm $tenDiem không hợp lệ!";

        }

        // Kiểm tra khoảng giá trị
        elseif ((float)$diem < 0 || (float)$diem > 10) {

            $loi[$tenDiem] = "Điểm $tenDiem phải từ 0 đến 10!";

        }
    }

    // ================================
    // 4. XỬ LÝ NẾU KHÔNG CÓ LỖI
    // ================================

    if (empty($loi)) {

        // Tính điểm tổng kết
        $tongKet = tinhDiemTongKet(
            (float)$A11,
            (float)$A12,
            (float)$A2
        );

        // Phân loại kết quả
        $xepLoai = phanLoai($tongKet);

        // Lưu kết quả
        $ketQua = [
            "name" => $name,
            "class" => $class,
            "tongKet" => $tongKet,
            "xepLoai" => $xepLoai
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP sinh viên</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f5f5f5;
        }

        h1, h2 {
            color: #1565c0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #1976d2;
            color: white;
        }

        form {
            background: white;
            padding: 20px;
            max-width: 450px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background: #1976d2;
            color: white;
            border: none;
            cursor: pointer;
        }
       .loi {
            color: red;
            font-size: 13px;
            margin-top: -8px;
             margin-bottom: 12px;
            }

        input:focus {
             outline: 2px solid #1976d2;
             border-color: #1976d2;
            }

        button:hover {
             background-color: #0d47a1;
}

        .ketqua {
            background: #e8f5e9;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<h1>QUẢN LÝ ĐIỂM VÀ PHÂN LOẠI SINH VIÊN</h1>

<!-- YÊU CẦU 1 -->

<h2> Danh sách 5 sinh viên</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Họ tên</th>
        <th>Lớp</th>
        <th>A11</th>
        <th>A12</th>
        <th>A2</th>
        <th>Điểm tổng kết</th>
        <th>Phân loại</th>
    </tr>

    <?php foreach ($sinhViens as $stt => $sv): ?>

        <?php
        $tongKet = tinhDiemTongKet(
            $sv["A11"],
            $sv["A12"],
            $sv["A2"]
        );

        $xepLoai = phanLoai($tongKet);
        ?>

        <tr>
            <td><?php echo $stt + 1; ?></td>

            <td><?php echo hienThi($sv["name"]); ?></td>

            <td><?php echo hienThi($sv["class"]); ?></td>

            <td><?php echo $sv["A11"]; ?></td>

            <td><?php echo $sv["A12"]; ?></td>

            <td><?php echo $sv["A2"]; ?></td>

            <td>
                <?php echo number_format($tongKet, 2); ?>
            </td>

            <td><?php echo hienThi($xepLoai); ?></td>
        </tr>

    <?php endforeach; ?>

</table>

<hr>

<!-- YÊU CẦU 2 -->

<h2>Nhập thông tin sinh viên</h2>

<form method="POST" novalidate>

    <!-- HỌ TÊN -->

    <label for="name">Họ tên:</label>

    <input
        type="text"
        id="name"
        name="name"
        maxlength="200"
        value="<?php echo hienThi($name); ?>"
    >

    <?php if (isset($loi["name"])): ?>

        <p class="loi">
            <?php echo hienThi($loi["name"]); ?>
        </p>

    <?php endif; ?>


    <!-- LỚP -->

    <label for="class">Lớp:</label>

    <input
        type="text"
        id="class"
        name="class"
        maxlength="60"
        value="<?php echo hienThi($class); ?>"
    >

    <?php if (isset($loi["class"])): ?>

        <p class="loi">
            <?php echo hienThi($loi["class"]); ?>
        </p>

    <?php endif; ?>


    <!-- ĐIỂM A11 -->

    <label for="A11">Điểm A11 (30%):</label>

    <input
        type="text"
        inputmode="decimal"
        id="A11"
        name="A11"
        value="<?php echo hienThi($A11); ?>"
    >

    <?php if (isset($loi["A11"])): ?>

        <p class="loi">
            <?php echo hienThi($loi["A11"]); ?>
        </p>

    <?php endif; ?>


    <!-- ĐIỂM A12 -->

    <label for="A12">Điểm A12 (30%):</label>

    <input
        type="text"
        inputmode="decimal"
        id="A12"
        name="A12"
        value="<?php echo hienThi($A12); ?>"
    >

    <?php if (isset($loi["A12"])): ?>

        <p class="loi">
            <?php echo hienThi($loi["A12"]); ?>
        </p>

    <?php endif; ?>


    <!-- ĐIỂM A2 -->

    <label for="A2">Điểm A2 (40%):</label>

    <input
        type="text"
        inputmode="decimal"
        id="A2"
        name="A2"
        value="<?php echo hienThi($A2); ?>"
    >

    <?php if (isset($loi["A2"])): ?>

        <p class="loi">
            <?php echo hienThi($loi["A2"]); ?>
        </p>

    <?php endif; ?>


    <button type="submit">
        Tính kết quả
    </button>

</form>


<!-- HIỂN THỊ KẾT QUẢ -->

<?php if ($ketQua !== null): ?>

    <div class="ketqua">

        <h2>Kết quả sinh viên</h2>

        <p>
            <strong>Họ tên:</strong>
            <?php echo hienThi($ketQua["name"]); ?>
        </p>

        <p>
            <strong>Lớp:</strong>
            <?php echo hienThi($ketQua["class"]); ?>
        </p>

        <p>
            <strong>Điểm tổng kết:</strong>
            <?php
                echo number_format(
                    $ketQua["tongKet"],
                    2
                );
            ?>
        </p>

        <p>
            <strong>Phân loại:</strong>
            <?php echo hienThi($ketQua["xepLoai"]); ?>
        </p>

    </div>

<?php endif; ?>

</body>
</html>
