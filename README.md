# Library Management System — MVC starter

PHP 8+, MySQL, XAMPP. Đây là khung phát triển, chưa có nghiệp vụ, xác thực hay phân quyền. Không triển khai công khai.

## Chạy local
1. Đặt LibraryManagement trong htdocs, bật Apache.
2. Mở http://localhost/LibraryManagement/index.php. Các trang mẫu chạy không cần DB.
3. Khi làm Model: bật MySQL, import library.sql (chỉ tạo database), sao chép config/database.example.php thành config/database.local.php và chỉnh thông tin local. File local không commit.
4. Nhóm thống nhất ERD và bổ sung bảng trước khi viết truy vấn.

## MVC
index.php điều hướng theo danh sách config/routes.php. Controller xử lý request, Model truy vấn PDO, View hiển thị HTML. StaffController/UserController là khung theo vai trò; khi làm nghiệp vụ có thể tách BookController, BorrowController và cập nhật routes. Các view giữ tên file cũ. Không truy cập view trực tiếp. Cần thêm kiểm tra quyền, CSRF và validation khi triển khai nghiệp vụ.

## Git + Jira
Giữ repository hiện tại. Tạo branch setup-mvc, thay source (không xóa .git), git add -A, commit và push. Tạo Pull Request rồi merge main. Leader kết nối GitHub for Jira một lần và mời collaborators. Thành viên clone repository, pull main, tạo branch feature/LIB-12-books (thay LIB-12 bằng mã Jira thật), commit có mã Jira, push branch và tạo PR. Không push thẳng main.
