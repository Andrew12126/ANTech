## Mô tả thay đổi (Summary)

<!-- Tóm tắt ngắn gọn thay đổi này làm gì và vì sao cần thực hiện. -->

## Liên kết tiêu chí Rubric / Issue

- **Issue liên quan:** Closes #<!-- số Issue, nếu có -->
- **Tiêu chí Rubric:** <!-- Ví dụ: TC 1 (Giao diện), TC 4 (Child Theme/Plugin), TC 8 (Bảo mật), Điểm cộng (AI/PR) -->
- **Phạm vi file chỉnh sửa:** <!-- Ví dụ: wp-content/plugins/antech-toolkit/, docs/SECURITY_AND_BACKUP.md -->

## Loại thay đổi

<!-- Đánh dấu [x] vào mục phù hợp -->

- [ ] `feat`: Tính năng mới (Child Theme, Plugin, Shortcode, chức năng mới)
- [ ] `fix`: Sửa lỗi giao diện, logic PHP/JS, REST API, bảo mật hoặc SEO
- [ ] `docs`: Cập nhật tài liệu, báo cáo, nhật ký AI, hướng dẫn OSS
- [ ] `chore`: Bảo trì, cấu hình repository, `.gitignore`, `.editorconfig`, template

## Checklist bắt buộc trước khi gửi Review

### Bảo mật & vệ sinh Git
- [ ] **0% dữ liệu nhạy cảm:** Không chứa mật khẩu, API key (ví dụ khóa dạng `AIza...`), token, `wp-config.php`, `.env`, file backup (`.zip`, `.sql`), hoặc thư mục `/_local/`.
- [ ] Đã kiểm tra kỹ `git status` và `git diff --staged` (không dùng `git add -A` thiếu kiểm soát).
- [ ] Tuân thủ **WordPress Coding Standards**: escape dữ liệu đầu ra (`esc_html`, `esc_url`, `esc_attr`), sanitize dữ liệu đầu vào, dùng tab cho PHP/CSS/JS, mã hóa UTF-8 + LF.

### Phạm vi & kiểm thử
- [ ] **Chỉ sửa đúng file thuộc phạm vi phụ trách** (không chỉnh sửa chồng chéo file của thành viên khác nếu chưa trao đổi trước).
- [ ] Đã kiểm tra hiển thị và chức năng thực tế trên [https://vanan.id.vn/](https://vanan.id.vn/) (cả **Desktop** và **Mobile**, nếu thay đổi ảnh hưởng frontend/plugin/cache).
- [ ] Nếu thay đổi liên quan đến giao diện/cache/giỏ hàng: đã xóa cache LiteSpeed phù hợp và kiểm tra các trang động (`/cart/`, `/checkout/`, `/account/`, `/contact-us/`).
- [ ] Đã gắn **Reviewer** (mặc định: `@Andrew12126` — Nguyễn Văn An hoặc thành viên liên quan).

## Ảnh chụp màn hình / Minh chứng (nếu có)

<!-- Đính kèm ảnh Trước / Sau, kết quả test API/REST, PageSpeed hoặc console log đã che thông tin nhạy cảm. -->
