-- BÀI CÁ NHÂN BUỔI 4
-- Đề tài: Website luyện tập trắc nghiệm theo chủ đề
-- Người thực hiện: Nguyễn Thu Thủy
-- Chức năng: F7, F8, F9

USE quiz_admin_thuy;

-- F8: Lọc tài khoản người học

SELECT
    id,
    full_name,
    email,
    role,
    status
FROM users
WHERE role = 'learner';


-- F9: Lọc chủ đề đang hiển thị

SELECT
    id,
    name,
    description
FROM topics
WHERE is_visible = 1;


-- F7: Thống kê lượt làm bài

SELECT
    qb.title AS ten_bo_cau_hoi,
    t.name AS ten_chu_de,
    COUNT(a.id) AS so_luot_lam,
    ROUND(AVG(a.score), 2) AS diem_trung_binh
FROM question_banks qb
JOIN topics t
    ON qb.topic_id = t.id
LEFT JOIN attempts a
    ON qb.id = a.question_bank_id
GROUP BY
    qb.id,
    qb.title,
    t.name;