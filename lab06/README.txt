Cấu trúc thư mục:
lab06/
│
├── Bai1/
│   ├── register_member.php
│   └── member_result.php
│
├── Bai2/
│   ├── add_book.php
│   ├── add_book_process.php
│   └── list_books.php
│
├── Bai3/
│   ├── borrow_form.php
│   ├── borrow_process.php
│   ├── return_form.php
│   └── return_process.php
│
├── Bai4/
│   ├── data/
│   │   └── invoices/
│   │       ├── invoice_1768144595.json
│   │       └── invoice_1768146326.json
│   ├── invoice_form.php
│   └── invoice_process.php
│
├── Bai5/
│   └── search.php
│
└── data/
    ├── books.json
    ├── borrows.json
    └── members.csv

1. Cách chạy trên localhost

Bước 1: Chép thư mục lab06 vào thư mục:

C:\xampp\htdocs\

Bước 2: Truy cập theo URL:

http://localhost/lab06/

BÀI 1 – Đăng ký thành viên
Form đăng ký: http://localhost/lab06/Bai1/register_member.php
Xử lý và hiển thị kết quả: http://localhost/lab06/Bai1/member_result.php

BÀI 2 – Thêm sách & Danh sách sách
Form thêm sách: http://localhost/lab06/Bai2/add_book.php
Xử lý thêm sách: http://localhost/lab06/Bai2/add_book_process.php
Danh sách sách: http://localhost/lab06/Bai2/list_books.php
Dữ liệu lưu tại:lab06/data/books.json

BÀI 3 – Mượn và Trả sách (không dùng CSDL)
Form mượn sách: http://localhost/lab06/Bai3/borrow_form.php
Xử lý mượn sách: http://localhost/lab06/Bai3/borrow_process.php
Form trả sách: http://localhost/lab06/Bai3/return_form.php
Xử lý trả sách: http://localhost/lab06/Bai3/return_process.php
Dữ liệu liên quan:
lab06/data/books.json      (giảm/tăng số lượng)
lab06/data/borrows.json    (danh sách phiếu mượn)
lab06/data/members.csv     (danh sách thành viên)

BÀI 4 – Tạo hóa đơn (Invoice)
Form tạo hóa đơn: http://localhost/lab06/Bai4/invoice_form.php
Xử lý hóa đơn: http://localhost/lab06/Bai4/invoice_process.php
Hóa đơn tạo sẽ được lưu tại: lab06/Bai4/data/invoices/

BÀI 5 – Tìm kiếm & lọc dữ liệu sách (GET)
Trang tìm kiếm: http://localhost/lab06/Bai5/search.php
Trang này đọc dữ liệu từ: lab06/data/books.json