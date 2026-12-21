# Hướng Dẫn Công Việc Tối Nay (17/12) — Nguyễn Quỳnh Như & Đỗ Ngọc Thanh Tâm

- **Website nhóm:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Trang quản trị WordPress:** `https://vanan.id.vn/wp-admin/`
- **GitHub Repo nhóm:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech) *(anh An đã gửi lời mời Collaborator — nhớ mở email bấm Accept)*
- **Lưu ý phân công mới:** Phần sửa ảnh nền **Mobile Hero Banner** anh An đã nhận trực tiếp làm; Như thay bằng 2 đầu việc ngắn cực sát Rubric là **thêm ô Tìm kiếm cho trang Tin tức** và **thay ảnh mẫu trang Giới thiệu (`/about/`)**.

---

## PHẦN 1: THIẾT LẬP CHUNG CHO CẢ 2 BẠN (5 PHÚT ĐẦU)

1. **Đăng nhập WordPress:** Mở `https://vanan.id.vn/wp-admin/` bằng tài khoản riêng anh An đã gửi.
2. **Chấp nhận lời mời GitHub & clone repo về máy:**
   * Mở email tìm thư mời vào repo `Andrew12126/ANTech` -> bấm **Accept invitation**.
   * Mở Terminal / Git Bash tại ổ đĩa làm việc và chạy:
     ```bash
     git clone https://github.com/Andrew12126/ANTech.git
     cd ANTech
     git config user.name "Ho Ten Cua Ban"
     git config user.email "email-github-cua-ban@gmail.com"
     ```
   * **Quy tắc không xung đột Git:** Luôn chạy `git pull origin main` trước khi làm, tạo nhánh riêng (`feat/nhu-1712` hoặc `feat/tam-1712`), chỉ sửa đúng file mình phụ trách, **tuyệt đối không commit mật khẩu hay API key**.
3. **Cập nhật tiến độ trên Google Sheets** mỗi khi hoàn thành từng đầu việc.

---

## PHẦN 2: HƯỚNG DẪN CHI TIẾT CHO NGUYỄN QUỲNH NHƯ
*(Phụ trách tối nay: Ô tìm kiếm trang Tin tức, sửa trang Giới thiệu, dọn trang thừa, WooCommerce ≥ 2 thanh toán thử + Coupon, 7 bài SEO #07–#13 & Bảng Giấy phép/Nguồn ảnh)*

### Bước 1: Hoàn thiện Blog Search, Trang Giới thiệu & Dọn trang thừa (20 phút)
1. **Thêm ô Tìm kiếm cho trang `/tin-tuc/` (Đạt trọn Tiêu chí 2 — "Tin tức/blog: chuyên mục, tìm kiếm, bài liên quan"):**
   * *Lý do:* Kiểm tra thực tế cho thấy trang `/tin-tuc/` hiện chưa có ô tìm kiếm (`hasSearch: False`).
   * *Cách làm:* Vào `Giao diện -> Tùy biến (Customize) -> Blog -> Blog / Archive` hoặc `Giao diện -> Widget` (thanh bên Sidebar / Header Builder) -> bật **Thanh tìm kiếm (Search)** và/hoặc thêm widget **Tìm kiếm (Search)** + **Danh mục (Categories)** vào Sidebar trang Blog -> bấm **Đăng (Publish)**.
   * *Kiểm tra lại:* Mở `https://vanan.id.vn/tin-tuc/`, gõ thử 1 từ khóa vào ô tìm kiếm xem có lọc ra bài viết đúng không.
2. **Cập nhật trang Giới thiệu (`/about/`) bỏ ảnh mẫu Astra:**
   * *Lý do:* Hiện trang `/about/` vẫn đang dùng 6 ảnh mẫu `team1-free-img.png` đến `team6-free-img.png` của template gốc.
   * *Cách làm:* Vào `Trang -> Tất cả trang -> About (Giới thiệu) -> Sửa` -> xóa 6 khung nhân sự mẫu cũ, thay bằng đoạn giới thiệu thương hiệu **Antech** và thông tin 3 thành viên thật của nhóm (**Nguyễn Văn An**, **Nguyễn Quỳnh Như**, **Đỗ Ngọc Thanh Tâm**) -> bấm **Cập nhật**.
3. **Dọn trang mẫu thừa & kiểm tra trang Liên hệ:**
   * Vào `Trang -> Tất cả trang`: chuyển `Trang mẫu` (`trang-mau`) vào Thùng rác.
   * Vào `WooCommerce -> Cài đặt -> Nâng cao` xem web đang gán bộ trang nào (`store/cart/checkout/account` hay `cua-hang/gio-hang/thanh-toan/tai-khoan`); bộ nào **không dùng** thì chuyển về **Bản nháp (Draft)** để Sitemap sạch.
   * Mở `https://vanan.id.vn/contact-us/` test điền và gửi thử 1 biểu mẫu liên hệ **SureForms**.

### Bước 2: Chốt chức năng WooCommerce đạt trọn Tiêu chí 2 (15 phút)
1. **Bật ≥ 2 phương thức thanh toán chế độ thử:** Vào `WooCommerce -> Cài đặt -> Thanh toán`:
   * Bật **Trả tiền mặt khi nhận hàng (COD)**.
   * Bật **Chuyển khoản ngân hàng (BACS)** — điền thông tin tài khoản mô phỏng, ghi rõ *"Chế độ thử nghiệm học thuật — không chuyển tiền thật"*.
   * *(Nếu dùng thêm WooPayments)* Vào cài đặt **WooPayments** bật **Test Mode (Chế độ thử nghiệm)**.
2. **Tạo 2 mã giảm giá (Coupons):** Vào `Tiếp thị -> Mã ưu đãi -> Thêm mã ưu đãi`:
   * `ANTECH10` — Giảm `10%` giỏ hàng.
   * `OSS2026` — Giảm cố định `50000`₫ cho đơn hàng từ `300000`₫.
3. **Kích hoạt nhãn giảm giá `-XX%` & bảng thông số `[antech_specs]`:**
   * Vào `Sản phẩm -> Tất cả sản phẩm`, sửa 2–3 mẫu laptop thêm **Giá khuyến mãi** thấp hơn Giá thường (Child Theme `antech-child` sẽ tự hiện nhãn `-10%`, `-15%`) và dán thêm bảng thông số chuẩn bằng shortcode `[antech_specs]...[/antech_specs]`.
4. **Test đặt hàng thử:** Thêm 1 laptop vào giỏ, nhập mã `ANTECH10`, chọn COD và đặt thử 1 đơn xác nhận chạy tới trang hoàn tất đơn hàng.

### Bước 3: Viết & đăng 7 bài viết SEO phần của Như (#07 – #13) (60–75 phút)

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 7 | Top 5 bàn phím cơ layout 75% đáng mua nhất cho góc làm việc gọn gàng | Đánh giá sản phẩm | `bàn phím cơ layout 75%` |
| 8 | Đánh giá chi tiết chuột công thái học không dây: Có giúp giảm đau cổ tay? | Đánh giá sản phẩm | `chuột công thái học không dây` |
| 9 | Chọn tai nghe chống ồn chủ động (ANC) cho học tập và làm việc từ xa | Tư vấn mua | `tai nghe chống ồn ANC` |
| 10 | Cách chọn Hub chuyển đổi Type-C không bị nóng và sụt nguồn | Tư vấn mua | `hub chuyển đổi Type-C` |
| 11 | Setup góc học tập tối giản (Minimalist Desk) dưới 3 triệu đồng cho sinh viên | Tư vấn mua | `setup góc học tập tối giản` |
| 12 | So sánh sạc nhanh GaN 65W và 100W: Loại nào phù hợp với laptop? | Đánh giá sản phẩm | `sạc nhanh GaN 65W và 100W` |
| 13 | Nên mua đèn treo màn hình (Lightbar) hay đèn bàn truyền thống? | Tư vấn mua | `đèn treo màn hình lightbar` |

### Bước 4: Cập nhật nguồn ảnh & tạo Pull Request đầu tiên trên GitHub (10 phút)
1. Điền nguồn ảnh của 6 sản phẩm laptop + 7 bài viết vào bảng ở `docs/LICENSES_AND_CREDITS.md`.
2. Bổ sung 1–2 tình huống tự kiểm chứng/sửa lỗi AI vào `docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md`.
3. Chạy lệnh đẩy nhánh riêng và tạo Pull Request gửi anh An duyệt:
   ```bash
   git pull origin main
   git checkout -b feat/nhu-1712
   git add docs/LICENSES_AND_CREDITS.md docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md
   git commit -m "docs(nhu): update image credits and AI usage log on 17/12"
   git push -u origin feat/nhu-1712
   ```

---

## PHẦN 3: HƯỚNG DẪN CHI TIẾT CHO ĐỖ NGỌC THANH TÂM
*(Phụ trách tối nay: 7 bài SEO #14–#20, Kiểm duyệt Rank Math ≥ 80đ cho cả 20 bài, Google Search Console Request Indexing & PR đầu tiên)*

### Bước 1: Viết & đăng 7 bài viết SEO phần của Tâm (#14 – #20) (60–75 phút)

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 14 | 10 phím tắt Windows 11 giúp sinh viên làm việc nhanh gấp đôi | Thủ thuật công nghệ | `phím tắt Windows 11` |
| 15 | Cách kiểm tra pin laptop và mẹo kéo dài tuổi thọ pin chuẩn kỹ thuật | Thủ thuật công nghệ | `cách kiểm tra pin laptop` |
| 16 | RAM 16GB có còn đủ dùng năm 2026 hay cần nâng cấp lên 32GB? | Kiến thức phần cứng | `RAM 16GB hay 32GB` |
| 17 | Hướng dẫn tối ưu tốc độ mạng Wi-Fi 6 tại phòng trọ và ký túc xá | Thủ thuật công nghệ | `tối ưu mạng Wi-Fi 6` |
| 18 | Màn hình tần số quét 60Hz, 120Hz và 144Hz: Khác biệt thực tế khi sử dụng | Kiến thức phần cứng | `màn hình 60Hz 120Hz 144Hz` |
| 19 | Hướng dẫn sao lưu dữ liệu học tập an toàn theo quy tắc 3-2-1 | Thủ thuật công nghệ | `quy tắc sao lưu 3-2-1` |
| 20 | Công nghệ AI trên laptop hiện đại (NPU) giúp ích gì cho sinh viên? | Tin tức công nghệ | `laptop AI NPU cho sinh viên` |

### Bước 2: Kiểm duyệt chất lượng toàn bộ bài viết đã đăng tối nay (15 phút)
* Vào `Bài viết -> Tất cả bài viết`: xác nhận đã xóa bài mặc định **`Chào mọi người!`** (`chao-moi-nguoi`).
* Kiểm tra cột điểm **Rank Math SEO** của từng bài (của An, Như, Tâm) phải đạt **≥ 80/100 (xanh lá)**. Bài nào vàng/đỏ thì hỗ trợ bổ sung Meta Description, H2 hoặc `alt` ảnh cho lên xanh.
* Mở 1 bài bất kỳ ngoài trang web xác nhận khối **"Bài viết liên quan từ Antech"** hiển thị tốt ở cuối bài và các ảnh đều có ghi nguồn.

### Bước 3: Bấm "Yêu cầu lập chỉ mục" trên Google Search Console (15 phút — QUAN TRỌNG NHẤT)
1. Mở [Google Search Console](https://search.google.com/search-console) -> chọn `https://vanan.id.vn/`.
2. Copy từng URL bài viết mới đã đăng trong tối nay -> dán vào ô **Kiểm tra URL** trên cùng -> nhấn `Enter`.
3. Bấm **Yêu cầu lập chỉ mục (Request Indexing)** -> chờ báo thành công -> tiếp tục các bài kế tiếp.
   *(Nếu đạt giới hạn số lượt bấm Request Indexing trong ngày, tiếp tục bấm nốt số bài còn lại vào sáng 18/12.)*

### Bước 4: Cập nhật báo cáo SEO & tạo Pull Request đầu tiên trên GitHub (10 phút)
1. Điền URL thực tế, điểm Rank Math và trạng thái Request Indexing vào bảng trong `docs/SEO_AND_SPEED_REPORT.md` (và trên Google Sheets).
2. Ghi lại 1–2 tình huống kiểm chứng & sửa lỗi AI vào `docs/AI_USAGE_LOGS/ai-log-do-ngoc-thanh-tam.md`.
3. Chạy lệnh đẩy nhánh riêng và tạo Pull Request gửi anh An duyệt:
   ```bash
   git pull origin main
   git checkout -b feat/tam-1712
   git add docs/SEO_AND_SPEED_REPORT.md docs/AI_USAGE_LOGS/ai-log-do-ngoc-thanh-tam.md
   git commit -m "docs(tam): update SEO articles report and GSC indexing status on 17/12"
   git push -u origin feat/tam-1712
   ```

---

## PHẦN 4: CHECKLIST VIẾT BÀI CHUẨN SEO (DÙNG CHUNG CHO CẢ 3 BẠN)
1. **Tiêu đề, URL & Meta Description:** Đều chứa Focus Keyword; URL ngắn gọn không dấu; mô tả 140–155 ký tự.
2. **Nội dung:** Tối thiểu 600–900 chữ, 3–5 thẻ **H2** (ít nhất 1 H2 chứa từ khóa), từ khóa xuất hiện ở đoạn mở đầu.
3. **Ảnh & bản quyền:** Ảnh đại diện + 1–2 ảnh minh họa < 150KB, điền `alt` có từ khóa, dùng ảnh tự chụp hoặc Unsplash/Pexels và **ghi rõ nguồn ở cuối bài**.
4. **Fact-check chống AI bịa:** Kiểm tra lại số liệu, giá bán, thông số phần cứng thực tế — không copy nguyên văn AI sai.
5. **Internal Link:** Chèn ít nhất 2 liên kết nội bộ trỏ về sản phẩm laptop hoặc bài viết liên quan trên `vanan.id.vn`.

