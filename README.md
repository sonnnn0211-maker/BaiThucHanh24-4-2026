# 🎓 Student Manager Plugin

## 📌 Thông tin sinh viên

* **Họ tên:** Sơn Nguyễn Ngọc
* **MSSV:** 23810310424
* **Môn học:** Lập trình hệ thống / WordPress Plugin

---

## 🚀 Giới thiệu

**Student Manager** là một plugin WordPress giúp quản lý thông tin sinh viên thông qua:

* Custom Post Type (Sinh viên)
* Custom Meta Box (nhập MSSV, lớp, ngày sinh)
* Shortcode hiển thị danh sách sinh viên
* Giao diện bảng đẹp (CSS)

---

## ⚙️ Chức năng chính

### 🔹 1. Backend (Quản trị)

* Tạo menu **Sinh viên** trong WordPress Admin

* Thêm mới / sửa / xóa sinh viên

* Nhập thông tin:

  * MSSV (text)
  * Lớp (dropdown)
  * Ngày sinh (date)

* Bảo mật:

  * Sử dụng **Nonce**
  * Sanitize dữ liệu trước khi lưu

---

### 🔹 2. Frontend (Hiển thị)

* Shortcode:

```
[danh_sach_sinh_vien]
```

* Hiển thị:

  * Bảng danh sách sinh viên gồm:

    * STT
    * MSSV
    * Họ tên
    * Lớp
    * Ngày sinh

* Giao diện:

  * Màu sắc hiện đại
  * Hover hiệu ứng
  * Responsive

---

## 📁 Cấu trúc thư mục

```
student-manager/
│── student-manager.php
│
├── assets/
│   └── style.css
│
└── README.md
```

---

## 🛠️ Hướng dẫn cài đặt

### Bước 1: Copy plugin

Copy thư mục `student-manager` vào:

```
wp-content/plugins/
```

---

### Bước 2: Kích hoạt plugin

* Vào **WordPress Admin**
* Chọn **Plugins → Installed Plugins**
* Nhấn **Activate** tại plugin **Student Manager**

---

### Bước 3: Sử dụng plugin

#### ➤ Thêm sinh viên

* Vào menu **Sinh viên**
* Chọn **Add New**
* Nhập:

  * Họ tên
  * MSSV
  * Lớp
  * Ngày sinh

#### ➤ Hiển thị danh sách

* Tạo Page mới
* Thêm shortcode:

```
[danh_sach_sinh_vien]
```

* Publish

---

## 📸 Demo kết quả

### Ảnh 1: Ảnh cấu trúc plugin
![Cấu trúc plugin](images/1.png)
### Ảnh 2: Ảnh plugin đã Activate
![Plugin Active](images/2.png)
### Ảnh 3: Ảnh menu Sinh viên
![Menu Sinh viên](images/3.png)
### Ảnh 4: Ảnh form nhập dữ liệu
![Form nhập](images/4.png)
### Ảnh 5: Ảnh dữ liệu đã lưu
![Dữ liệu](images/5.png)
### Ảnh 6: Ảnh giao diện ngoài web
![Frontend](images/6.png)

---

## 🧪 Kiểm thử

* Thêm nhiều sinh viên
* Kiểm tra dữ liệu hiển thị đúng
* Kiểm tra giao diện responsive

---

## 🛡️ Bảo mật

Plugin đảm bảo an toàn dữ liệu:

* ✔ Sử dụng `wp_nonce_field`
* ✔ Kiểm tra `wp_verify_nonce`
* ✔ Sử dụng `sanitize_text_field`

---

## 💎 Ưu điểm

* Dễ sử dụng
* Code rõ ràng
* Có thể mở rộng
* Giao diện đẹp

---

## 🚀 Hướng phát triển

* Thêm tìm kiếm sinh viên 🔍
* Thêm phân trang 📄
* Xuất Excel 📥
* API REST 📡

---

## 🔗 GitHub

👉 (Dán link GitHub của bạn vào đây)

---

## 📦 File nộp

* ✔ File `.zip` plugin
* ✔ Link GitHub
* ✔ Ảnh demo

---

## 👨‍💻 Tác giả

**Sơn Nguyễn Ngọc**
MSSV: 23810310424

---
