<?php
// =======================================
// BÀI 3.8 - FORM LIÊN HỆ HỖ TRỢ SINH VIÊN
// =======================================

// Khai báo biến
$name = "";
$email = "";
$subject = "";
$content = "";

$errors = [];
$success = "";

// Danh sách 10 chủ đề
$subjects = [
    "Hỗ trợ đăng ký học phần",
    "Thắc mắc về lịch học, lịch thi",
    "Tư vấn học phí và học bổng",
    "Phúc khảo điểm thi",
    "Hỗ trợ tài khoản sinh viên",
    "Phản ánh cơ sở vật chất",
    "Tư vấn ký túc xá",
    "Tư vấn thực tập và việc làm",
    "Xin giấy xác nhận sinh viên",
    "Góp ý chất lượng giảng dạy"
];

// Hàm chống lỗi hiển thị HTML
function hienThi($text) {
    return htmlspecialchars(
        (string)$text,
        ENT_QUOTES,
        "UTF-8"
    );
}

// =======================================
// XỬ LÝ KHI GỬI FORM
// =======================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = $_POST["subject"] ?? "";
    $content = trim($_POST["content"] ?? "");

    // 1. KIỂM TRA HỌ TÊN
    if ($name === "") {
        $errors["name"] = "Vui lòng nhập họ tên!";
    }

    // 2. KIỂM TRA EMAIL
    if ($email === "") {
        $errors["email"] = "Vui lòng nhập email!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email không đúng định dạng!";
    }

    // 3. KIỂM TRA CHỦ ĐỀ
    if (!in_array($subject, $subjects, true)) {
        $errors["subject"] = "Vui lòng chọn chủ đề hỗ trợ!";
    }

    // 4. KIỂM TRA NỘI DUNG
    $length = preg_match_all('/./us', $content);

    if ($content === "") {
        $errors["content"] = "Vui lòng nhập nội dung!";
    }
    elseif ($length < 10) {
        $errors["content"] =
            "Nội dung phải có ít nhất 10 ký tự!";
    }
    elseif ($length > 500) {
        $errors["content"] =
            "Nội dung không được vượt quá 500 ký tự!";
    }

    // ===================================
    // 5. BA KIỂM TRA BẮT BUỘC CHO ẢNH
    // ===================================

    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png"
    ];

    $extension = "";

    // Kiểm tra 1: Bắt buộc chọn ảnh
    if (
        !isset($_FILES["avatar"]) ||
        $_FILES["avatar"]["error"] == UPLOAD_ERR_NO_FILE
    ) {
        $errors["avatar"] =
            "Vui lòng chọn ảnh đại diện!";
    }
    elseif ($_FILES["avatar"]["error"] != UPLOAD_ERR_OK) {

        $errors["avatar"] =
            "Có lỗi xảy ra khi tải ảnh lên!";

    } else {

        $file = $_FILES["avatar"];

        // Kiểm tra 2: Dung lượng không quá 2MB
        if (
            $file["size"] <= 0 ||
            $file["size"] > 2 * 1024 * 1024
        ) {
            $errors["avatar"] =
                "Ảnh phải có dung lượng lớn hơn 0 và tối đa 2MB!";
        }

        // Kiểm tra 3: Định dạng JPG, JPEG, PNG
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file($file["tmp_name"]);

        if (!isset($allowed[$mime])) {
            $errors["avatar"] =
                "Chỉ được chọn ảnh JPG, JPEG hoặc PNG!";
        } else {
            $extension = $allowed[$mime];
        }
    }

    // ===================================
    // 6. XỬ LÝ KHI DỮ LIỆU HỢP LỆ
    // ===================================

    if (empty($errors)) {

        $folder = __DIR__ . "/uploads/";

        // Tạo thư mục nếu chưa tồn tại
        if (!is_dir($folder)) {
            if (!mkdir($folder, 0755, true)) {
                $errors["avatar"] =
                    "Không thể tạo thư mục lưu ảnh!";
            }
        }

        if (empty($errors)) {

            // Đặt tên file ngẫu nhiên
            $filename =
                bin2hex(random_bytes(16))
                . "." . $extension;

            $destination = $folder . $filename;

            // Lưu ảnh
            if (move_uploaded_file(
                $_FILES["avatar"]["tmp_name"],
                $destination
            )) {

                $success =
                    "Gửi liên hệ thành công! "
                    . "Thông tin của bạn đã được tiếp nhận.";

                // Làm trống form
                $name = "";
                $email = "";
                $subject = "";
                $content = "";

            } else {

                $errors["avatar"] =
                    "Không thể lưu ảnh đại diện!";
            }
        }
    }
}

// =======================================
// GIAO DIỆN FORM
// =======================================

// CSS được đặt trong PHP
echo <<<'HTML'
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liên hệ và hỗ trợ sinh viên</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    font-family: Arial, sans-serif;
    background: #eef3f8;
    color: #243b53;
}

.container {
    max-width: 720px;
    margin: 20px auto;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #1769aa;
    font-size: 28px;
    margin-bottom: 12px;
}

.header p {
    color: #718096;
    font-size: 15px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 9px;
    font-size: 15px;
}

.required {
    color: #e3342f;
}

input,
select,
textarea {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #cbd5e0;
    border-radius: 8px;
    font-size: 15px;
    font-family: Arial, sans-serif;
    background: white;
    transition: 0.2s;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 3px rgba(49,130,206,0.1);
}

textarea {
    min-height: 150px;
    resize: vertical;
}

input[type="file"] {
    background: #f7fafc;
    padding: 15px;
}

.error {
    color: #e3342f;
    font-size: 13px;
    margin-top: 7px;
}

.input-error {
    border-color: #e3342f;
    background: #fff5f5;
}

.note {
    font-size: 13px;
    color: #718096;
    margin-top: 8px;
}

.success {
    background: #e6ffed;
    border: 1px solid #38a169;
    color: #276749;
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 25px;
    text-align: center;
    font-weight: bold;
}

button {
    width: 100%;
    background: #287bb8;
    color: white;
    border: none;
    padding: 16px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    background: #165e96;
}

.footer {
    text-align: center;
    margin-top: 25px;
    font-size: 13px;
    color: #718096;
    line-height: 1.6;
}

@media (max-width: 600px) {
    .container {
        padding: 22px;
    }

    .header h1 {
        font-size: 23px;
    }
}

</style>
</head>
<body>

<div class="container">

<div class="header">
    <h1>LIÊN HỆ & HỖ TRỢ SINH VIÊN</h1>
    <p>
        Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn.
        <br>
        Vui lòng điền đầy đủ thông tin bên dưới.
    </p>
</div>
HTML;

// Thông báo thành công
if ($success !== "") {
    echo "<div class='success'>"
       . hienThi($success)
       . "</div>";
}

// Bắt đầu form
echo "<form method='POST' enctype='multipart/form-data' novalidate>";

// =======================================
// HỌ TÊN
// =======================================

echo "<div class='form-group'>";

echo "<label for='name'>Họ và tên <span class='required'>*</span></label>";

$class = isset($errors["name"]) ? "input-error" : "";

echo "<input
    type='text'
    id='name'
    name='name'
    class='$class'
    placeholder='Nhập họ và tên của bạn'
    value='" . hienThi($name) . "'
>";

if (isset($errors["name"])) {
    echo "<div class='error'>"
       . hienThi($errors["name"])
       . "</div>";
}

echo "</div>";

// =======================================
// EMAIL
// =======================================

echo "<div class='form-group'>";

echo "<label for='email'>Email <span class='required'>*</span></label>";

$class = isset($errors["email"]) ? "input-error" : "";

echo "<input
    type='email'
    id='email'
    name='email'
    class='$class'
    placeholder='example@gmail.com'
    value='" . hienThi($email) . "'
>";

if (isset($errors["email"])) {
    echo "<div class='error'>"
       . hienThi($errors["email"])
       . "</div>";
}

echo "</div>";

// =======================================
// CHỦ ĐỀ - 10 LỰA CHỌN
// =======================================

echo "<div class='form-group'>";

echo "<label for='subject'>Chủ đề hỗ trợ <span class='required'>*</span></label>";

$class = isset($errors["subject"]) ? "input-error" : "";

echo "<select id='subject' name='subject' class='$class'>";

echo "<option value=''>-- Vui lòng chọn chủ đề --</option>";

foreach ($subjects as $item) {

    $selected = ($subject === $item) ? "selected" : "";

    echo "<option value='"
       . hienThi($item)
       . "' $selected>"
       . hienThi($item)
       . "</option>";
}

echo "</select>";

if (isset($errors["subject"])) {
    echo "<div class='error'>"
       . hienThi($errors["subject"])
       . "</div>";
}

echo "</div>";

// =======================================
// NỘI DUNG
// =======================================

echo "<div class='form-group'>";

echo "<label for='content'>Nội dung liên hệ <span class='required'>*</span></label>";

$class = isset($errors["content"]) ? "input-error" : "";

echo "<textarea
    id='content'
    name='content'
    class='$class'
    placeholder='Hãy mô tả chi tiết vấn đề mà bạn cần được hỗ trợ...'
>" . hienThi($content) . "</textarea>";

if (isset($errors["content"])) {
    echo "<div class='error'>"
       . hienThi($errors["content"])
       . "</div>";
}

echo "<div class='note'>Nội dung yêu cầu từ 10 đến 500 ký tự.</div>";

echo "</div>";

// =======================================
// UPLOAD ẢNH
// =======================================

echo "<div class='form-group'>";

echo "<label for='avatar'>Ảnh đại diện <span class='required'>*</span></label>";

$class = isset($errors["avatar"]) ? "input-error" : "";

echo "<input
    type='file'
    id='avatar'
    name='avatar'
    class='$class'
    accept='.jpg,.jpeg,.png'
>";

echo "<div class='note'>
    Định dạng: JPG, JPEG, PNG.
    Dung lượng tối đa: 2MB.
</div>";

if (isset($errors["avatar"])) {
    echo "<div class='error'>"
       . hienThi($errors["avatar"])
       . "</div>";
}

echo "</div>";

// =======================================
// NÚT GỬI
// =======================================

echo "<button type='submit'>Gửi liên hệ</button>";

echo "</form>";

// Phần cuối trang
echo <<<'HTML'
<div class="footer">
    Hệ thống hỗ trợ sinh viên
    <br>
    Trường đại học Thủ Đô
</div>

</div>

</body>
</html>
HTML;

?>
