# Kế Hoạch & Hướng Dẫn Công Việc Tối Nay (17/12) — Nhóm Trưởng (Nguyễn Văn An)

- **Thời điểm cập nhật:** `17:00 ngày 17/12` (Còn 5,5 ngày tới buổi báo cáo `23/12`)
- **Website:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **GitHub Repo:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech) *(đã mời Như & Tâm vào Collaborators)*
- **Tài liệu hướng dẫn cho 2 thành viên:** [TEAMMATE_GUIDE_NHU_TAM.md](TEAMMATE_GUIDE_NHU_TAM.md)

---

## 1. Đánh giá hiện trạng dự án tại 17:00 ngày 17/12 (~40% tổng tiến độ)

- **Đã hoàn thành tốt (~70% hạ tầng):** Tên miền `vanan.id.vn` chạy HTTPS, đã tắt Coming Soon, nối xong Site Kit (Search Console + GA4), bật Rank Math SEO (`sitemap_index.xml` & `robots.txt` HTTP 200), kích hoạt `antech-child` (Astra) + `antech-toolkit` (0 lỗi JS), thêm mục `TIN TỨC` (`/tin-tuc/`) lên Menu chính, đã có 6 sản phẩm Laptop thật và đã mời Như + Tâm vào GitHub.
- **Điểm nghẽn cần xử lý ngay tối nay:**
  1. `post-sitemap.xml` mới có **1 bài mặc định** (`chao-moi-nguoi`), chưa có 20 bài SEO thật và `site:vanan.id.vn` chưa có kết quả index.
  2. Ảnh nền **Mobile Hero Banner** (`Cyber deal!`) vẫn còn ảnh người đeo kính râm của mẫu Astra gốc *(Nguyễn Văn An trực tiếp sửa tối nay)*.
  3. Link nút nổi **Zalo** (`https://zalo.me/`) & **Facebook** (`https://m.me/`) vẫn đang là link mặc định trống.
  4. Trang `/tin-tuc/` chưa có ô Tìm kiếm và trang `/about/` còn 6 ảnh mẫu `team1..team6` của Astra *(Nguyễn Quỳnh Như xử lý tối nay)*.
  5. GitHub mới chỉ có commit của Nguyễn Văn An -> Như và Tâm cần đẩy commit đợt đầu ngay tối nay.

---

## 2. Thứ tự công việc bắt buộc của Nguyễn Văn An tối nay (17/12)

### Việc 1 (10 phút) — Kiểm tra quyền truy cập & bàn giao file hướng dẫn
1. **Kiểm tra tài khoản WP Admin cho Tâm:** Đảm bảo cả Như và Tâm đều đã có tài khoản `Quản lý (Administrator)` mật khẩu mạnh ≥ 16 ký tự và đăng nhập được vào `https://vanan.id.vn/wp-admin/`.
2. **Chia sẻ bảng tiến độ Google Sheets:** Tải `Antech_OSS_TienDo_PhanCong_09-23_12.xlsx` lên Google Drive -> chuột phải **Mở bằng Google Trang tính** -> chia sẻ quyền *Người chỉnh sửa* cho Như và Tâm.
3. **Gửi file PDF hướng dẫn riêng:** Gửi riêng file PDF của Như và file PDF của Tâm trên Zalo (đã xuất sẵn trong `d:\OSS\dist\`). *(GitHub đã mời xong — nhắc 2 bạn mở email bấm Accept invitation.)*

---

### Việc 2 (15 phút) — Sửa Mobile Hero Banner `Cyber deal!` cho khớp với bản Desktop
*Vấn đề:* Trên máy tính banner hiển thị 6 laptop tối rất đẹp, nhưng ở kích thước điện thoại (`390px`) góc dưới phải vẫn hiện ảnh cô gái đeo kính râm của mẫu cũ.

**Các bước sửa nhanh (5 phút):**
1. Vào `WP Admin -> Trang -> Tất cả trang -> Home (Trang chủ) -> Sửa`.
2. Bấm chọn khối **Container** bọc ngoài dòng tiêu đề `Cyber deal!`.
3. Ở thanh công cụ hoặc cột bên phải của **Spectra Blocks**, bấm chuyển sang biểu tượng **Điện thoại (Mobile)**.
4. Vào mục **Kiểu (Style) -> Nền (Background)**:
   * Xóa ảnh nền cũ (ảnh cô gái đeo kính) trên chế độ Mobile.
   * Chọn lại **đúng ảnh 6 chiếc laptop tối** đang dùng ở Desktop (hoặc đặt nền màu tối `#0f172a` với vị trí ảnh căn giữa `Center Center`, kích thước `Cover`).
5. Bấm **Cập nhật (Update)**, sau đó mở `https://vanan.id.vn/` trên điện thoại (hoặc bấm `F12` chuyển sang chế độ Mobile `390x844`) kiểm tra lại chữ `Cyber deal!` đọc rõ, hết ảnh cũ và không tràn ngang.

---

### Việc 3 (10 phút) — Hoàn thiện `Antech Toolkit`, Nộp Sitemap & Dọn bài mặc định
1. **Cập nhật link thật & Gemini API Key:**
   * Vào `WP Admin -> Antech Toolkit`.
   * Thay link mặc định bằng **Link Zalo thật** (`https://zalo.me/09xxxxxxxx`), **Link Facebook/Messenger thật**, **Số Hotline**.
   * Lấy **Gemini API Key** miễn phí tại [Google AI Studio](https://aistudio.google.com/apikey), dán vào ô **Google Gemini API Key** -> bấm **Lưu cấu hình Antech Toolkit**.
   * Mở tab ẩn danh vào `https://vanan.id.vn/` -> bấm nút **Hỏi AI Antech** góc phải hỏi thử 1 câu về laptop để xác nhận chatbot phản hồi thật (không lỗi).
2. **Xác nhận đã nộp Sitemap trên Google Search Console:** Mở [Google Search Console](https://search.google.com/search-console) -> **Sơ đồ trang web (Sitemaps)** -> nộp `sitemap_index.xml` nếu chưa nộp.
3. **Dọn bài viết mặc định:** Vào `Bài viết -> Tất cả bài viết` -> chuyển bài **`Chào mọi người!`** (`chao-moi-nguoi`) vào Thùng rác.

---

### Việc 4 (60 – 90 phút) — Viết & đăng 6 bài chuẩn SEO phần của An (#01 – #06)

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 1 | Hướng dẫn chọn mua laptop cho sinh viên CNTT năm 2026 | Tư vấn mua | `laptop sinh viên CNTT` |
| 2 | So sánh switch cơ Red, Brown và Blue: Nên chọn loại nào để gõ code? | Kiến thức phần cứng | `so sánh switch bàn phím cơ` |
| 3 | SSD NVMe Gen 4 và Gen 5 khác nhau gì? Có đáng nâng cấp không? | Kiến thức phần cứng | `SSD NVMe Gen 4 và Gen 5` |
| 4 | Chuẩn kết nối USB-C, Thunderbolt 4 và USB4: Giải thích dễ hiểu | Kiến thức phần cứng | `Thunderbolt 4 và USB4` |
| 5 | Hướng dẫn vệ sinh và bảo dưỡng bàn phím cơ đúng cách tại nhà | Thủ thuật công nghệ | `vệ sinh bàn phím cơ` |
| 6 | Tại sao lập trình viên nên dùng màn hình rời? Cách chọn độ phân giải chuẩn | Tư vấn mua | `màn hình rời cho lập trình viên` |

**Checklist bắt buộc cho mỗi bài:**
* Điểm **Rank Math ≥ 80/100 (xanh lá)**: Focus Keyword có ở Tiêu đề, URL không dấu, Meta Description, đoạn mở đầu, thẻ H2 và `alt` ảnh.
* **Fact-check thông số kỹ thuật** (không để nguyên văn AI viết sai/bịa); ghi nhận lỗi AI đã sửa vào `docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md`.
* Có **Ảnh đại diện** + ít nhất 1 ảnh minh họa hợp lệ (tự chụp / Unsplash / Pexels), ghi nguồn ở cuối bài; chèn 1–2 internal link tới sản phẩm laptop của Antech và dùng `[antech_specs]...[/antech_specs]` ở các bài so sánh.
* Gửi link bài đã đăng cho Tâm (hoặc tự dán vào Search Console) để bấm **Request Indexing** ngay.

---

### Việc 5 (15 phút cuối buổi) — Review & Merge Pull Request trên GitHub
1. Vào `https://github.com/Andrew12126/ANTech` kiểm tra và duyệt **Pull Request** của Như (`feat/nhu-1712`) và Tâm (`feat/tam-1712`), chắc chắn không lộ mật khẩu/API key trước khi bấm **Merge**.
2. Kiểm tra lại `https://vanan.id.vn/post-sitemap.xml` xác nhận toàn bộ các bài SEO tối nay đã xuất hiện đầy đủ.

