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

// Hàm hiển thị chuỗi an toàn
function hienThi($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// ================================
// YÊU CẦU 2: XỬ LÝ FORM
// ================================

$loi = [];
$ketQua = null;

$name = "";
$class = "";
$A11 = "";
$A12 = "";
$A2 = "";

// Kiểm tra người dùng gửi form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? "";
    $class = $_POST["class"] ?? "";
    $A11 = $_POST["A11"] ?? "";
    $A12 = $_POST["A12"] ?? "";
    $A2 = $_POST["A2"] ?? "";

    // Validate họ tên
    if (!is_string($name) || trim($name) === "") {
        $loi[] = "Họ tên không được để trống!";
    }

    // Validate lớp
    if (!is_string($class) || trim($class) === "") {
        $loi[] = "Lớp không được để trống!";
    }

    // Validate điểm A11, A12, A2
    $dsDiem = [
        "A11" => $A11,
        "A12" => $A12,
        "A2" => $A2
    ];

    foreach ($dsDiem as $tenDiem => $diem) {
        if (
            !is_string($diem) ||
            trim($diem) === "" ||
            !is_numeric($diem) ||
            !is_finite((float)$diem) ||
            (float)$diem < 0 ||
            (float)$diem > 10
        ) {
            $loi[] = "Điểm $tenDiem phải từ 0 đến 10!";
        }
    }

    // Nếu dữ liệu hợp lệ
    if (empty($loi)) {

        $tongKet = tinhDiemTongKet(
            (float)$A11,
            (float)$A12,
            (float)$A2
        );

        $xepLoai = phanLoai($tongKet);

        $ketQua = [
            "name" => trim($name),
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

<h2> Nhập thông tin sinh viên</h2>

<form method="POST">

    <label>Họ tên:</label>
    <input
        type="text"
        name="name"
        value="<?php echo hienThi(is_string($name) ? $name : ''); ?>"
        required
    >

    <label>Lớp:</label>
    <input
        type="text"
        name="class"
        value="<?php echo hienThi(is_string($class) ? $class : ''); ?>"
        required
    >

    <label>Điểm A11 (30%):</label>
    <input
        type="number"
        name="A11"
        min="0"
        max="10"
        step="any"
        value="<?php echo hienThi(is_string($A11) ? $A11 : ''); ?>"
        required
    >

    <label>Điểm A12 (30%):</label>
    <input
        type="number"
        name="A12"
        min="0"
        max="10"
        step="any"
        value="<?php echo hienThi(is_string($A12) ? $A12 : ''); ?>"
        required
    >

    <label>Điểm A2 (40%):</label>
    <input
        type="number"
        name="A2"
        min="0"
        max="10"
        step="any"
        value="<?php echo hienThi(is_string($A2) ? $A2 : ''); ?>"
        required
    >

    <button type="submit">Tính kết quả</button>

</form>

<!-- HIỂN THỊ LỖI -->

<?php if (!empty($loi)): ?>

    <div class="loi">
        <h3>Lỗi nhập dữ liệu:</h3>

        <?php foreach ($loi as $error): ?>
            <p><?php echo hienThi($error); ?></p>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<!-- HIỂN THỊ KẾT QUẢ -->

<?php if ($ketQua !== null): ?>

    <div class="ketqua">

        <h2>Kết quả sinh viên</h2>

        <p>
            <strong>Họ tên:</strong>
            <?php echo hienThi($ketQua["name"]); ?>
        </p>

        <p>
            <strong>Điểm tổng kết:</strong>
            <?php echo number_format($ketQua["tongKet"], 2); ?>
        </p>

        <p>
            <strong>Phân loại:</strong>
            <?php echo hienThi($ketQua["xepLoai"]); ?>
        </p>

    </div>

<?php endif; ?>

</body>
</html>
