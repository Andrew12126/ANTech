# Kế Hoạch & Hướng Dẫn Công Việc Tối Nay (17/12) — Nhóm Trưởng (Nguyễn Văn An)

- **Ngày thực hiện:** Tối Thứ Năm, `17/12` (Mốc chốt nội dung để kịp Google Index trước ngày báo cáo `23/12`)
- **Website:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **GitHub Repo:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech)
- **Tài liệu đi kèm cho 2 thành viên:** [TEAMMATE_GUIDE_NHU_TAM.md](TEAMMATE_GUIDE_NHU_TAM.md)

---

## Tổng quan mục tiêu cuối buổi tối 17/12

Kết thúc tối nay, cả nhóm cần đạt được 4 cột mốc sau để sang ngày 18–22/12 làm phần Bảo mật, Backup/Restore, Tốc độ và Slide cực kỳ nhàn:
1. Chatbot **Antech AI Assistant** + nút **Zalo/Facebook** hoạt động thật với dữ liệu liên hệ & Gemini API Key của nhóm.
2. Như và Tâm có đủ quyền **WP Admin + GitHub Collaborator + Google Sheets** và nắm rõ danh sách việc tối nay.
3. Giao diện Mobile Hero Banner, trang **Liên hệ**, và **≥ 2 thanh toán thử + Mã giảm giá WooCommerce** hoàn chỉnh.
4. Xuất bản xong **tối thiểu 15–20/20 bài viết chuẩn SEO** (Rank Math ≥ 80/100) và **bấm Request Indexing trên Google Search Console** cho toàn bộ các bài đã đăng.

---

## Lịch trình chi tiết theo thứ tự ưu tiên cho Nguyễn Văn An (Tối 17/12)

### Việc 1 (15 phút) — Bàn giao quyền & phát động công việc cho Như và Tâm
*Làm ngay đầu buổi tối để 2 bạn có tài khoản làm song song với bạn.*

1. **Tài khoản WordPress (`https://vanan.id.vn/wp-admin/`):**
   * Kiểm tra tài khoản cho **Đỗ Ngọc Thanh Tâm** đã tạo chưa (`Thành viên -> Thêm thành viên mới`, vai trò **Quản lý / Administrator**, mật khẩu mạnh ≥ 16 ký tự từ nút *Tạo mật khẩu*).
   * Gửi riêng tin nhắn tài khoản + mật khẩu WP Admin cho từng bạn (tuyệt đối không ghi mật khẩu vào file hay đẩy lên GitHub).
2. **Mời vào GitHub Repo (`Andrew12126/ANTech`):**
   * Vào GitHub Repo -> **Settings -> Collaborators -> Add people** -> thêm tài khoản GitHub của **Nguyễn Quỳnh Như** và **Đỗ Ngọc Thanh Tâm**.
3. **Mở bảng tiến độ Google Sheets:**
   * Tải file `Antech_OSS_TienDo_PhanCong_09-23_12.xlsx` lên Google Drive -> chuột phải chọn **Mở bằng Google Trang tính (Google Sheets)** -> bấm **Chia sẻ (Share)** quyền *Người chỉnh sửa* cho Như và Tâm.
4. **Gửi file hướng dẫn cho 2 bạn:**
   * Gửi link file `docs/TEAMMATE_GUIDE_NHU_TAM.md` trên GitHub để Như và Tâm làm theo từng bước.

---

### Việc 2 (10 phút) — Hoàn thiện cấu hình Plugin `Antech Toolkit` & Nộp Sitemap
1. **Kiểm tra nộp Sitemap lên Google Search Console (nếu chưa nộp ban chiều):**
   * Mở [Google Search Console](https://search.google.com/search-console) (tài khoản `nguyenvanan722006@gmail.com`) -> chọn tài sản `https://vanan.id.vn/` -> menu **Sơ đồ trang web (Sitemaps)** -> gõ `sitemap_index.xml` -> bấm **Gửi (Submit)** -> xác nhận hiện trạng thái **Thành công**.
2. **Cấu hình nút Zalo/FB & Gemini AI Chatbot:**
   * Vào `WP Admin -> Antech Toolkit`.
   * Điền **Link Zalo** thật (`https://zalo.me/...`), **Link Facebook Messenger** thật (`https://m.me/...`), **Số Hotline**.
   * Tạo/copy API Key miễn phí từ [Google AI Studio](https://aistudio.google.com/apikey) dán vào ô **Google Gemini API Key** -> bấm **Lưu cấu hình Antech Toolkit**.
   * Mở trang chủ `https://vanan.id.vn/` bằng tab ẩn danh -> bấm nút **Hỏi AI Antech** ở góc phải, hỏi thử: *"Gợi ý giúp mình 1 mẫu laptop gaming giá tốt trên Antech"* để kiểm tra AI trả lời mượt mà.
3. **Dọn gọn WP Admin:**
   * Kiểm tra trong `Plugin -> Plugin đã cài đặt`: chắc chắn **Yoast SEO** đã được xóa hoàn toàn để không xung đột với Rank Math SEO.
   * Vào `Bài viết -> Tất cả bài viết`: xóa (chuyển vào Thùng rác) bài mẫu mặc định **`Chào mọi người!`** (`chao-moi-nguoi`).

---

### Việc 3 (60 – 90 phút) — Viết & đăng 6 bài chuẩn SEO phần của An (#01 – #06)
*Làm theo đúng bảng `KeHoach_20Bai_SEO` để đồng bộ với Như và Tâm:*

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 1 | Hướng dẫn chọn mua laptop cho sinh viên CNTT năm 2026 | Tư vấn mua | `laptop sinh viên CNTT` |
| 2 | So sánh switch cơ Red, Brown và Blue: Nên chọn loại nào để gõ code? | Kiến thức phần cứng | `so sánh switch bàn phím cơ` |
| 3 | SSD NVMe Gen 4 và Gen 5 khác nhau gì? Có đáng nâng cấp không? | Kiến thức phần cứng | `SSD NVMe Gen 4 và Gen 5` |
| 4 | Chuẩn kết nối USB-C, Thunderbolt 4 và USB4: Giải thích dễ hiểu | Kiến thức phần cứng | `Thunderbolt 4 và USB4` |
| 5 | Hướng dẫn vệ sinh và bảo dưỡng bàn phím cơ đúng cách tại nhà | Thủ thuật công nghệ | `vệ sinh bàn phím cơ` |
| 6 | Tại sao lập trình viên nên dùng màn hình rời? Cách chọn độ phân giải chuẩn | Tư vấn mua | `màn hình rời cho lập trình viên` |

**Tiêu chuẩn bắt buộc cho mỗi bài (Tiêu chí 3 & 10):**
* Điểm **Rank Math ≥ 80/100** (màu xanh lá): từ khóa chính nằm ở Tiêu đề, URL, Meta Description, đoạn mở đầu, thẻ H2 và thuộc tính `alt` của ảnh.
* **Fact-check kỹ thông số:** Không để nguyên văn AI viết sai thông số kỹ thuật (ví dụ tốc độ đọc/ghi SSD Gen 4 vs Gen 5, băng thông Thunderbolt 4 = 40Gbps, thông số RAM/CPU thực tế). **Mỗi lần phát hiện AI sai/thiếu gì -> ghi ngay lại 1 đoạn vào file `docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md` để lấy 0.5đ Tiêu chí 10.**
* **Ảnh đại diện + nguồn ảnh:** Mỗi bài có ảnh đại diện + ít nhất 1 ảnh minh họa (Unsplash/Pexels hoặc tự chụp), ghi nguồn dưới cuối bài.
* **Liên kết nội bộ + Shortcode:** Chèn ít nhất 1–2 link trỏ tới sản phẩm laptop đang bán trên `vanan.id.vn` (ví dụ Asus Zenbook 14 OLED, Lenovo Legion, Acer Go Air...) và dùng `[antech_specs]...[/antech_specs]` trong các bài so sánh phần cứng.
* **Gửi link cho Tâm (hoặc tự bấm) Request Indexing** trên Google Search Console ngay sau khi bấm Đăng.

---

### Việc 4 (15 phút cuối buổi) — Kiểm tra chéo, Review Pull Request & Chốt ngày
1. Kiểm tra lại cùng Như phần **Giao diện Mobile Banner** và **WooCommerce (≥ 2 thanh toán thử + Coupon)**.
2. Vào GitHub `https://github.com/Andrew12126/ANTech` -> kiểm tra và bấm **Merge Pull Request** cho các commit tối nay của Như (`docs/LICENSES_AND_CREDITS.md`) và Tâm (`docs/SEO_AND_SPEED_REPORT.md`), xác nhận **không lộ bất kỳ mật khẩu hay API Key nào**.
3. Chốt trên Google Sheets xem đã đạt tối thiểu bao nhiêu/20 bài để sáng **18/12** hoàn tất 100% số bài còn lại.
