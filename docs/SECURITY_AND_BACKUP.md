# Báo Cáo Bảo Mật & Sao Lưu / Khôi Phục (Tiêu chí 8 — 0.5đ)

**Người phụ trách chính:** Nguyễn Văn An  
**Người kiểm thử chéo (QA):** Đỗ Ngọc Thanh Tâm  
**Website:** [https://vanan.id.vn/](https://vanan.id.vn/)

---

## 1. Checklist tăng cường bảo mật WordPress (Hardening)

| STT | Hạng mục bảo mật | Giải pháp áp dụng | Trạng thái | Minh chứng |
| :-: | :--- | :--- | :---: | :--- |
| 1 | **Mật khẩu mạnh** | Toàn bộ tài khoản WP Admin (An, Như, Tâm), Hosting, Database dùng mật khẩu ≥ 16 ký tự (chữ hoa, chữ thường, số, ký tự đặc biệt); không dùng username `admin`. | [ ] | Xác nhận trong WP Users |
| 2 | **HTTPS / SSL bắt buộc** | Cài chứng chỉ SSL (Let's Encrypt / Cloudflare), cấu hình chuyển hướng 301 HTTP -> HTTPS, không có lỗi Mixed Content. | [ ] | Ảnh khóa xanh trên trình duyệt |
| 3 | **Chặn đăng nhập sai nhiều lần** | Cài **Limit Login Attempts Reloaded**: khóa IP 20 phút sau 4 lần đăng nhập sai liên tiếp, gửi log cảnh báo. | [ ] | Ảnh cấu hình & ảnh test khóa IP |
| 4 | **Bảo vệ Captcha** | Cài **Simple Cloudflare Turnstile** bảo vệ trang `/wp-login.php`, form quên mật khẩu và SureForms / Contact Form. | [ ] | Ảnh màn hình Login có Turnstile |
| 5 | **Cập nhật đầy đủ** | WordPress Core, Astra Theme và toàn bộ Plugin cập nhật lên phiên bản ổn định mới nhất trước ngày 22/12. | [ ] | Ảnh màn hình `Dashboard -> Updates` |
| 6 | **Bảo vệ bí mật & Git** | `wp-config.php`, `.env`, API key Gemini không đưa lên GitHub (đã khóa trong `.gitignore`); tắt `DISALLOW_FILE_EDIT` nếu cần hoặc giữ quyền chặt chẽ; API key chỉ lưu ở `wp_options`. | [ ] | Kiểm tra repo GitHub công khai |
| 7 | **Tắt XML-RPC không cần thiết** | Vô hiệu hóa XML-RPC để tránh tấn công khuếch đại brute-force (nếu không dùng Jetpack/App). | [ ] | Cấu hình hosting / `.htaccess` |

---

## 2. Quy trình Sao lưu (Backup) & Kiểm thử Khôi phục (Restore)

> **Lưu ý Rubric:** Không chỉ tạo bản backup mà **phải chứng minh khôi phục được (Restore thành công)**. Nhóm thực hiện 1 chu kỳ Test Restore đầy đủ vào ngày **19/12** và lưu ảnh chụp minh chứng.

### A. Cấu hình sao lưu tự động (UpdraftPlus / WPvivid)
- **Công cụ:** UpdraftPlus (GPL-3.0) kết nối lưu trữ ngoài (Google Drive).
- **Lịch sao lưu:** Database hàng ngày (giữ 7 bản gần nhất), Files hàng tuần (giữ 3 bản gần nhất).
- **Thành phần sao lưu:** Database (`wp_*`), `themes`, `plugins`, `uploads`, `others`.
- **Lưu trữ an toàn:** Tuyệt đối **không commit file backup (`.zip`, `.sql`) lên GitHub**.

### B. Biên bản kiểm thử Khôi phục (Restore Verification Log)

Điền thông tin thực tế sau khi thực hiện vào ngày **19/12**:

- **Thời điểm tạo bản Backup trước test:** `19/12/2026 — HH:MM`
- **Mã / Tên bản Backup:** `backup_2026-12-19-...`
- **Kịch bản mô phỏng sự cố (An toàn, dễ quan sát):**
  1. Tạo 1 bản Backup đầy đủ (DB + Plugins + Themes + Uploads) trên UpdraftPlus và tải 1 bản dự phòng về máy.
  2. Thay đổi tiêu đề 1 bài nháp / xóa thử 1 trang nháp test (`Trang-Test-Restore`) và đổi thử 1 dòng tiêu đề widget.
  3. Mở UpdraftPlus -> chọn bản Backup vừa tạo -> nhấn **Restore** -> chọn thành phần cần khôi phục -> hoàn tất quy trình.
- **Kết quả kiểm tra sau Restore:**
  - [ ] UpdraftPlus báo `Restore successful!` không có lỗi PHP/SQL.
  - [ ] Trang nháp `Trang-Test-Restore` và dữ liệu cũ quay trở lại nguyên vẹn.
  - [ ] Trang chủ, WooCommerce, 20 bài SEO và Chatbot AI hoạt động bình thường.
- **Ảnh chụp minh chứng (lưu link Google Drive hoặc nhúng vào Slide báo cáo):**
  - Ảnh 1: Danh sách bản sao lưu trên UpdraftPlus + Google Drive.
  - Ảnh 2: Thông báo `Restore successful!` sau khi khôi phục.
