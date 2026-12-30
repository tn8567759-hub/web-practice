# BÀI CÁ NHÂN BUỔI 3

## 1. Thông tin

Họ tên: Nguyễn Thu Thủy

Đề tài: Website luyện tập trắc nghiệm theo chủ đề

Phần phụ trách:
- F7: Lọc thống kê bộ câu hỏi
- F8: Quản lý tài khoản
- F9: Quản lý chủ đề

## 2. Cơ sở dữ liệu

Hệ quản trị: MySQL

Tên database: quiz_admin_thuy

Các bảng:
- users
- topics
- question_banks
- attempts

## 3. ERD

Sơ đồ gồm 4 bảng với các khóa chính,
khóa ngoại và quan hệ một-nhiều.

File:
- erd-admin-thuy.png
- erd-admin-thuy.mwb

## 4. Truy vấn SQL

File queries.sql chứa 3 truy vấn:

1. Lọc tài khoản người học.
2. Lọc chủ đề đang hiển thị.
3. Thống kê lượt làm và điểm trung bình.

## 5. Kiểm thử

Sử dụng dữ liệu mẫu tiếng Việt.

Các truy vấn được thực hiện trong
phpMyAdmin hoặc MySQL Workbench.
