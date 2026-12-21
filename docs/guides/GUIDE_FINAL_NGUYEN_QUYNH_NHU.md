# Hướng Dẫn Hoàn Thành Toàn Bộ Môn OSS — Nguyễn Quỳnh Như (Mục Tiêu A–A+)

> **File độc lập dành riêng cho Nguyễn Quỳnh Như *(UI/UX Lead, Child Theme `antech-child`, WooCommerce, 7 bài SEO #07–#13 & Giấy phép/Ghi nguồn)*.**
> Bạn chỉ cần mở đúng file này và làm lần lượt từ **Chiều/Tối 19/12/2026** đến **Sáng 23/12/2026** là hoàn thành trọn vẹn phần nhóm lẫn điểm cá nhân theo `Rubric-OSS-40%.pdf`.

- **Website nhóm:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Trang quản trị WordPress:** `https://vanan.id.vn/wp-admin/`
- **GitHub Repo nhóm:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech) *(nhớ mở email bấm **Accept invitation** nếu chưa nhận!)*
- **File Git bạn toàn quyền cập nhật (không đụng file của An & Tâm):**
  - `docs/LICENSES_AND_CREDITS.md`
  - `docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md`
- **Cảnh báo đỏ từ Rubric:**
  - *Mỗi thành viên **bắt buộc phải có commit** trên GitHub (hiện GitHub chưa có commit nào của bạn!).*
  - *Dùng ảnh/plugin không rõ nguồn hoặc bản nulled -> **trừ 1.0 điểm**. Phần nào không giải thích được -> **không tính điểm**.*

---

## 1. Hồ Sơ Vai Trò & Điểm Rubric Phụ Trách

| Phần | STT | Tiêu chí Rubric | Điểm | Trạng thái 19/12 *(Audit live 18/12)* | Việc còn lại của Như |
| :---: | :-: | :--- | :---: | :--- | :--- |
| **A (Nhóm)** | 1 | Giao diện & đáp ứng | `0.5` | `/about/` đã thay ảnh mẫu bằng 3 thành viên thật. **NHƯNG Trang chủ còn 2 ảnh mẫu thời trang (`women-fashion-free-img.jpg`, `men-fashion-free-img.jpg`) ở Tablet/Mobile, và menu `Macbook` đang trống 0 sản phẩm.** | Sửa 2 ảnh nền Tablet/Mobile + xử lý menu `Macbook` chiều 19/12. |
| **A (Nhóm)** | 2 | Chức năng theo chủ đề | `1.0` | `/tin-tuc/` có **Tìm kiếm + Chuyên mục**; WC có **2 thanh toán thử (`cod`, `bacs`)**; khung bảo hành chạy tốt. **NHƯNG trùng 2 bộ trang WC, chưa xác nhận 2 Coupon và nhãn `-XX%` chưa hiện.** | Dọn bộ trang WC trùng, test `ANTECH10` + `OSS2026`, kiểm tra nhãn `-XX%` với An. |
| **A (Nhóm)** | 3 | Nội dung (7 bài #07–#13) | `1.0` | Đã đăng đủ 7 bài (#07–#13). **NHƯNG bài #7 còn ở `Chưa phân loại` (1 H2, thiếu nguồn ảnh), 7 bài bị trùng lặp 2 ảnh đại diện (`3304`/`3289`), bài #12 & #13 thiếu nguồn ảnh, bài #8 mới có 1 internal link.** | Sửa trọn vẹn 7 bài vào ngày 20/12. |
| **A (Nhóm)** | 4 | Theme tùy biến (`antech-child`) | `1.0` | Child theme hoạt động tốt, không lỗi. | Nắm vững để giải thích `style.css`, `functions.php` và 3 hooks. |
| **B (Nhóm)** | 6 | Git & GitHub | `0.5` | **NGHIÊM TRỌNG:** Như đang có **0 commit** trên GitHub! | Đẩy **3–4 PR rải đều** từ 19/12 đến 22/12! |
| **B (Nhóm)** | 7 | Giấy phép & ghi nguồn | `0.5` | `LICENSES_AND_CREDITS.md` còn dòng mẫu `*(cập nhật)*`, chưa điền nguồn ảnh #07–#20 và 6 laptop, chưa chốt tên/phiên bản plugin thật. | Hoàn thiện 100% `LICENSES_AND_CREDITS.md`. |
| **C (Riêng)** | 10 | Dùng AI có trách nhiệm | `0.5` | `ai-log-nguyen-quynh-nhu.md` còn chỗ `*(cập nhật tên bài viết thực tế)*`. | Bổ sung thông tin & ảnh minh chứng thật của mình. |
| **C (Riêng)** | 11 | Vấn đáp cá nhân | `1.5` | Chưa có PowerPoint chung & chưa ôn kỹ. | Làm Slide UI/UX–WC–Giấy phép + học Mục 5. |
| **C (Riêng)** | 12 | Thao tác tại chỗ 10 phút | `1.5` | Chưa bấm giờ diễn tập. | Tự tay luyện 4 kịch bản ở Mục 6. |

**Những phần Như ĐÃ LÀM TỐT (giữ nguyên):**
- Trang `/about/` đã xóa 6 ảnh mẫu Astra và hiển thị thông tin thật của An, Như, Tâm.
- Trang `/tin-tuc/` đã có ô **Tìm kiếm (Search)** và danh sách **Chuyên mục**.
- WooCommerce đã bật đủ **2 phương thức thanh toán thử (`cod` & `bacs`)**.
- Đã đăng đủ 7 bài SEO (#07–#13) đúng hạn.

---

## 2. Lịch Trình Hành Động Chi Tiết (Chiều 19/12 -> Sáng 23/12)

### 📅 CHIỀU / TỐI 19/12 — Ưu Tiên Số 1: Sửa Giao Diện Mobile, WooCommerce & Đẩy Commit Git Đợt 1 (~1.5 giờ)

#### Việc 1 (15 phút) — Thay 2 ảnh mẫu thời trang còn sót trên Trang chủ (Tablet & Mobile)
*Phát hiện từ Audit 18/12:* Trên trang chủ vẫn đang gọi 2 ảnh nền cũ `women-fashion-free-img.jpg` và `men-fashion-free-img.jpg` ở kích thước màn hình nhỏ.
1. Vào `WP Admin -> Trang -> Tất cả trang -> Home (Trang chủ) -> Sửa`.
2. Lần lượt bấm chọn các khối **Container** danh mục/banner sản phẩm trên trang chủ.
3. Ở cột cài đặt **Spectra Blocks** bên phải, bấm biểu tượng **Máy tính bảng (Tablet)** rồi **Điện thoại (Mobile)** -> vào mục **Kiểu (Style) -> Nền (Background)**.
4. Nếu thấy ảnh cô gái/chàng trai thời trang cũ (`women-fashion-free-img` hoặc `men-fashion-free-img`), **xóa ngay** và thay bằng **đúng ảnh laptop/công nghệ** đang dùng trên Desktop (căn giữa `Center Center`, kích thước `Cover`).
5. Bấm **Cập nhật (Update)**.
- **Done khi nào?** Mở `https://vanan.id.vn/` trên điện thoại (hoặc `F12 -> 390x844` và `768x1024`) **không còn bất kỳ ảnh quần áo/thời trang nào**.

#### Việc 2 (20 phút) — Xử lý danh mục `Macbook` đang trống & dọn trang WooCommerce trùng
1. **Menu `Macbook` đang 0 sản phẩm (`/danh-muc-san-pham/macbook/`):**
   - *Cách 1 (khuyên dùng nếu nhóm đồng ý giữ mục Macbook):* Vào `Sản phẩm -> Thêm mới`, đăng **1–2 sản phẩm Macbook** (có ảnh nguồn hợp lệ, giá thường + giá khuyến mãi, tích chọn danh mục `Macbook`, chèn bảng `[antech_specs]...[/antech_specs]`).
   - *Cách 2 (nhanh nhất):* Vào `Giao diện -> Menu` -> xóa hoặc đổi tên mục `Macbook` sang danh mục đã có sản phẩm (ví dụ `Tất cả` hoặc `Phụ kiện`) -> bấm **Lưu Menu**.
2. **Dọn 2 bộ trang WooCommerce bị trùng (làm rối Sitemap):**
   - Vào `WooCommerce -> Cài đặt -> Nâng cao` xem hệ thống đang gán bộ nào (`store / cart / checkout / account` **hay** `cua-hang / gio-hang / thanh-toan / tai-khoan`).
   - Vào `Trang -> Tất cả trang` -> chuyển **4 trang thuộc bộ KHÔNG dùng** về trạng thái **Bản nháp (Draft)** *(không xóa hẳn để dự phòng)*.
- **Done khi nào?** Bấm vào tất cả các mục trên Menu chính đều có nội dung đẹp (0 trang trống) và chỉ còn đúng 1 bộ trang WooCommerce hoạt động.

#### Việc 3 (15 phút) — Xác nhận 2 mã giảm giá, 2 cổng thanh toán & test đặt hàng thử
1. Vào `Tiếp thị -> Mã ưu đãi` kiểm tra đã có đủ 2 mã chưa (nếu thiếu thì tạo mới):
   - **`ANTECH10`**: Giảm theo phần trăm `10%` giỏ hàng.
   - **`OSS2026`**: Giảm số tiền cố định `50000`₫, chi tiêu tối thiểu `300000`₫.
2. Vào `WooCommerce -> Cài đặt -> Thanh toán` xác nhận đang bật **COD** (Trả tiền mặt khi nhận hàng) và **BACS** (Chuyển khoản ngân hàng — có ghi rõ *"Chế độ thử nghiệm học thuật — không chuyển tiền thật"*).
3. **Test thực tế từ đầu đến cuối:** Mở tab ẩn danh -> chọn 1 laptop -> vào Giỏ hàng nhập thử `ANTECH10` rồi `OSS2026` -> xác nhận số tiền giảm đúng -> đi tới trang Thanh toán thấy đủ 2 phương thức thanh toán -> chụp **2 ảnh minh chứng** để đưa vào Slide!
4. Nhắc **An** kiểm tra cùng xem nhãn **`-XX%`** (`.antech-sale-badge`) trên trang `/store/` và trang sản phẩm đã hiện chưa.

#### Việc 4 (15 phút) — **Đẩy Commit & Pull Request Đợt 1 Lên GitHub (BẮT BUỘC TỐI 19/12!)**
> Làm theo đúng hướng dẫn cài đặt Git lần đầu & lệnh PR Đợt 1 ở **Mục 3** bên dưới.

---

### 📅 NGÀY 20/12 — Chuẩn Hóa 7 Bài SEO (#07–#13) & Chốt 100% Bảng Giấy Phép/Nguồn Ảnh (~2 giờ)

#### Việc 1 (60 phút) — Sửa đúng từng lỗi Audit live của 7 bài (#07–#13)

| Bài | ID | URL / Slug | Lỗi Audit 18/12 cần sửa ngay | Việc cần làm |
| :-: | :-: | :--- | :--- | :--- |
| **#7** | `3286` | `top-5-ban-phim-co-layout-75-dang-mua-nhat-cho-goc-lam-viec-gon-gang` | Đang ở **`Chưa phân loại`**, chỉ **1 thẻ H2**, **9 ảnh chưa ghi nguồn**, trùng ảnh đại diện `3289` | Chuyển chuyên mục sang **`Đánh giá sản phẩm`**; chia lại thành **4–5 thẻ H2**; ghi rõ nguồn cuối bài cho cả 9 ảnh (hoặc thay bằng ảnh Unsplash/Pexels/Wikimedia có nguồn); thay **ảnh đại diện riêng**; thêm Focus Keyword `bàn phím cơ layout 75%` đạt Rank Math ≥ 80. |
| **#8** | `3296` | `danh-gia-chi-tiet-chuot-cong-thai-hoc-khong-day-co-giup-giam-dau-co-tay` | Mới có **1 internal link**, trùng ảnh đại diện `3289` | Thêm ít nhất **1–2 liên kết nội bộ** (tới bài #11 setup hoặc sản phẩm laptop); thay **ảnh đại diện riêng** đúng hình chuột công thái học. |
| **#9** | `3301` | `tai-nghe-chong-on-anc-cach-chon-tot-nhat-cho-hoc-tap` | Trùng ảnh đại diện `3289` | Thay **ảnh đại diện riêng** đúng hình tai nghe chống ồn ANC; kiểm tra Rank Math ≥ 80. |
| **#10** | `3306` | `hub-chuyen-doi-type-c-cach-chon-tranh-nong-sut-nguon` | Trùng ảnh đại diện `3304` | Thay **ảnh đại diện riêng** đúng hình Hub Type-C; kiểm tra Rank Math ≥ 80. |
| **#11** | `3310` | `setup-goc-hoc-tap-toi-gian-minimalist-desk-duoi-3-trieu-dong-cho-sinh-vien` | Trùng ảnh đại diện `3304` | Thay **ảnh đại diện riêng** đúng hình bàn học tối giản; kiểm tra Rank Math ≥ 80. |
| **#12** | `3314` | `so-sanh-sac-nhanh-gan-65w-va-100w-cho-laptop` | Tiêu đề thiếu dấu cách (`100W:Loại`), gắn 3 chuyên mục (`74,75,76`), **chưa ghi nguồn ảnh**, trùng ảnh đại diện `3304` | Sửa tiêu đề thành `...100W: Loại nào...`; giữ 1 chuyên mục chính **`Đánh giá sản phẩm`**; thêm **nguồn ảnh cuối bài**; thay **ảnh đại diện riêng** hình sạc GaN; kiểm tra Rank Math ≥ 80. |
| **#13** | `3326` | `nen-mua-den-treo-man-hinh-hay-den-ban-truyen-thong` | **Chưa ghi nguồn ảnh**, trùng ảnh đại diện `3304` | Thêm **nguồn ảnh cuối bài**; thay **ảnh đại diện riêng** hình đèn treo màn hình; kiểm tra Rank Math ≥ 80. |

*Mẹo ảnh nhẹ & chuẩn SEO:* Tải ảnh miễn phí từ **Unsplash / Pexels / Wikimedia Commons**, resize chiều rộng ~1000px (< 150KB), điền thuộc tính `alt` chứa từ khóa tiếng Việt không nhồi nhét, ghi dòng `Nguồn ảnh: Tác giả / Nền tảng (Link + Giấy phép)` ngay cuối bài.

#### Việc 2 (35 phút) — Hoàn thiện 100% file `docs/LICENSES_AND_CREDITS.md` (TC 7 — 0.5đ)
1. **Mục 2 (Bảng Plugin):** Vào `WP Admin -> Plugin -> Plugin đã cài đặt` -> ghi **chính xác tên & phiên bản** đang cài thật (ví dụ bỏ dòng chữ `(hoặc WPvivid)` / `(hoặc WP-Optimize)` -> chốt đúng `UpdraftPlus` hay `LiteSpeed Cache` phiên bản bao nhiêu).
2. **Mục 4 (Bảng ghi nguồn hình ảnh):**
   - Xóa hết chữ `*(cập nhật tên tác giả)*` và link giả `https://unsplash.com/photos/...` ở các dòng **Trang chủ** & **sản phẩm**.
   - Điền đủ nguồn ảnh cho **6 laptop** (hoặc 7–8 nếu thêm Macbook) và **7 bài viết #07–#13** của Như.
   - Nhận danh sách nguồn ảnh **7 bài #14–#20** từ Tâm (gửi trong ngày 20/12) và ghép đầy đủ vào bảng.
3. Gửi An điểm Rank Math & danh sách 7 URL đã chuẩn hóa nếu có chỉnh tiêu đề/chuyên mục.
4. **Hỗ trợ GSC (nếu An đã thêm Gmail của Như):** Bấm **Request Indexing** cho 5–6 URL bài của mình để phụ Tâm về đích 20/20 nhanh nhất!
5. **Đẩy Commit & Pull Request Đợt 2 (`docs/nhu-2012-credits`).**

---

### 📅 NGÀY 21/12 — Nhật Ký AI Thật, Slide UI/UX–WC–Giấy Phép & PR Đợt 3 (~1.5 giờ)

1. **Hoàn thiện `docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md` (TC 10 — 0.5đ):** Xóa hết ghi chú mẫu (xem hướng dẫn Mục 4) -> **Đẩy PR Đợt 3 (`docs/nhu-2112-ai-log`).**
2. **Làm phần Slide của Như** trên file PowerPoint chung Tâm tạo (xem dàn ý chi tiết ở Mục 5).
3. Chụp màn hình giao diện Desktop + Mobile đẹp của Trang chủ, `/store/`, trang sản phẩm (có khung bảo hành & `[antech_specs]`), Giỏ hàng có `ANTECH10`, Checkout có COD + BACS.

---

### 📅 NGÀY 22/12 — Test Điện Thoại Thật, PR Đợt 4 & Tổng Duyệt (~1.5 giờ)

1. Mở **điện thoại thật** duyệt qua đủ 8 trang: Trang chủ, Cửa hàng, 1 sản phẩm, Giỏ hàng (test Coupon), Thanh toán, Tin tức (test Tìm kiếm), Giới thiệu, Liên hệ — xác nhận **0 ảnh lỗi/mẫu, 0 tràn ngang**.
2. Kiểm tra lại toàn bộ bảng `docs/LICENSES_AND_CREDITS.md` không còn ô nào ghi `...` hay `(cập nhật)` -> **Đẩy PR Đợt 4 (`docs/nhu-2212-final-credits`)** để lịch sử commit GitHub trải đều `19/12 -> 20/12 -> 21/12 -> 22/12`!
3. Ngồi cùng An & Tâm **diễn tập Vấn đáp & bấm giờ 4 bài thao tác 10 phút** ở Mục 6.

---

### 📅 SÁNG 23/12 — Checklist 15 Phút Trước Giờ Bảo Vệ

- [ ] Mở sẵn tab: `https://vanan.id.vn/`, `/store/`, `/gio-hang/`, `/about/`, `/tin-tuc/`, file `docs/LICENSES_AND_CREDITS.md` và `wp-content/themes/antech-child/functions.php` trên GitHub.
- [ ] Nhớ sẵn 2 mã giảm giá demo (`ANTECH10`, `OSS2026`).
- [ ] Tự tin nắm chắc 3 hooks trong `antech-child` và 4 loại giấy phép (`GPL`, `Apache-2.0`, `MIT`, `SIL OFL 1.1` / `Unsplash/CC0`).

---

## 3. Hướng Dẫn Git & Pull Request Cực Dễ Cho Như (0 Xung Đột)

### Bước 0: Cài đặt lần đầu (chỉ làm 1 lần ngày 19/12)
1. Mở email Gmail của Như -> tìm thư mời từ GitHub vào repo `Andrew12126/ANTech` -> bấm **Accept invitation**.
2. Mở **Git Bash** (hoặc Terminal VS Code) tại ổ đĩa làm việc và chạy:
   ```bash
   git clone https://github.com/Andrew12126/ANTech.git
   cd ANTech
   git config user.name "Nguyen Quynh Nhu"
   git config user.email "EMAIL-DANG-KY-GITHUB-CUA-NHU@gmail.com"
   ```
   *(Quan trọng: `user.email` **phải trùng đúng email tài khoản GitHub** thì commit mới hiện tên Như ở tab Contributors!)*

### Các đợt Push & Mở Pull Request (Copy–Paste từng đợt)

**Đợt 1 (Tối 19/12) — Cập nhật bước đầu danh sách plugin/nguồn ảnh:**
```bash
git pull origin main
git checkout -b docs/nhu-1912-licenses
# -> Sửa file docs/LICENSES_AND_CREDITS.md (Mục 2: tên/phiên bản plugin thật đang cài)
git add docs/LICENSES_AND_CREDITS.md
git status
git commit -m "docs(licenses): update installed plugin list and exact versions"
git push -u origin docs/nhu-1912-licenses
```
*(Lên `https://github.com/Andrew12126/ANTech` -> bấm nút xanh **Compare & pull request** -> **Create pull request** -> nhắn An duyệt!)*

**Đợt 2 (Ngày 20/12) — Đầy đủ nguồn ảnh Trang chủ, 6 Laptop & bài #07–#20:**
```bash
git checkout main
git pull origin main
git checkout -b docs/nhu-2012-credits
# -> Hoàn thiện Mục 4 file docs/LICENSES_AND_CREDITS.md
git add docs/LICENSES_AND_CREDITS.md
git commit -m "docs(licenses): complete image source credits for homepage, products and SEO posts"
git push -u origin docs/nhu-2012-credits
```

**Đợt 3 (Ngày 21/12) — Nhật ký dùng AI thật của Như:**
```bash
git checkout main
git pull origin main
git checkout -b docs/nhu-2112-ai-log
# -> Sửa file docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md
git add docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md
git commit -m "docs(ai-log): finalize Nguyen Quynh Nhu real AI verification log"
git push -u origin docs/nhu-2112-ai-log
```

**Đợt 4 (Ngày 22/12) — Rà soát lần cuối trước bảo vệ:**
```bash
git checkout main
git pull origin main
git checkout -b docs/nhu-2212-final-credits
# -> Kiểm tra & chỉnh lại nếu có thay đổi ảnh Macbook/trang chủ cuối
git add docs/LICENSES_AND_CREDITS.md
git commit -m "docs(licenses): final audit of credits and zero-nulled compliance"
git push -u origin docs/nhu-2212-final-credits
```

> **Quy tắc vàng:** KHÔNG chạy `git add -A`, KHÔNG đụng file của An/Tâm, KHÔNG bao giờ dán mật khẩu hay API key vào file.

---

## 4. Checklist Hoàn Thiện Nhật Ký Dùng AI Cá Nhân (TC 10 — 0.5đ)

Mở `docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md` và hoàn thiện **≥ 3 tình huống THẬT**:
- **Lần 1 (`antech-child` enqueue CSS thay vì `@import`):** Đọc kỹ đoạn giải thích trong file để khi giảng viên hỏi bạn chỉ đúng dòng `array( 'astra-theme-css' )` và `filemtime()` trong `functions.php`.
- **Lần 2 (Hook `woocommerce_sale_flash` kiểm tra chia cho 0 & Variable Product):** Đính kèm ảnh chụp thực tế sản phẩm laptop đang giảm giá trên `vanan.id.vn`.
- **Lần 3 (Thay chữ `15/12 *(cập nhật tên bài viết thực tế)*`):** Ghi đúng **tên bài viết thật của Như** (ví dụ bài #12 `so-sanh-sac-nhanh-gan-65w-va-100w-cho-laptop` hoặc #7 bàn phím cơ layout 75%): AI sai chỗ nào (thông số USB-PD / gợi ý link ảnh 404 / trùng ảnh) -> Như đã đối chiếu nguồn hãng nào và tự tải ảnh có giấy phép bổ sung vào `LICENSES_AND_CREDITS.md` ra sao.
- **Lần 4 *(khuyến khích thêm cho chắc điểm tối đa)*:** Tình huống dùng AI kiểm tra lại trang `/about/` hoặc tối ưu responsive Mobile.

---

## 5. Dàn Ý Slide Phần Của Như & Bộ Câu Hỏi Vấn Đáp Tủ (TC 11 — 1.5đ)

### A. Slide Như phụ trách trong file PowerPoint chung
- **Slide Giao diện Responsive & Nhận diện Antech:** Ảnh đối chiếu Desktop vs Mobile (`Trang chủ`, `/about/` 3 thành viên thật, `/tin-tuc/` có Search + Chuyên mục).
- **Slide Child Theme `antech-child`:** Giải thích kế thừa Astra (`Template: astra`) + tóm tắt 3 hooks (`woocommerce_sale_flash`, `woocommerce_after_add_to_cart_form`, `the_content`).
- **Slide Chức năng E-commerce WooCommerce:** Ảnh sản phẩm laptop, khung cam kết bảo hành, Giỏ hàng áp mã `ANTECH10`/`OSS2026`, Checkout đủ **COD & BACS (chế độ thử)**, form SureForms.
- **Slide Giấy phép & Ghi nguồn (TC 7):** Bảng tổng hợp `GPL-2.0/3.0`, `Apache-2.0`, `SIL OFL 1.1`, `Unsplash/Pexels/Wikimedia CC`, cam kết **0% bản nulled**.

### B. Câu hỏi Vấn đáp tủ & ý trả lời chuẩn
1. **Tại sao phải dùng Child Theme (`antech-child`) thay vì sửa thẳng Parent Theme (`Astra`)?**
   - Sửa thẳng Astra sẽ bị **mất sạch code khi Astra cập nhật**. Child theme khai báo `Template: astra` trong `style.css` để kế thừa toàn bộ giao diện/tính năng và chỉ ghi đè các phần tùy biến an toàn.
2. **Tại sao không dùng `@import` mà dùng `wp_enqueue_style()`?**
   - `@import` tải tuần tự gây chậm Mobile. `wp_enqueue_style()` khai báo dependency `array( 'astra-theme-css' )` để CSS của Antech nạp đúng thứ tự **sau** Astra, kèm `filemtime()` làm version giúp trình duyệt tự cập nhật cache khi sửa CSS.
3. **Phân biệt `add_action` và `add_filter`? Lấy ví dụ ngay trong `antech-child/functions.php`!**
   - `add_action`: chèn thêm hành động/HTML tại vị trí cố định — ví dụ `antech_product_warranty_box()` móc vào `woocommerce_after_add_to_cart_form`.
   - `add_filter`: nhận dữ liệu, biến đổi rồi **`return`** dữ liệu mới — ví dụ `antech_custom_sale_percentage_badge()` móc vào `woocommerce_sale_flash`, và `antech_append_related_posts()` móc vào `the_content`.
4. **Hàm `antech_append_related_posts()` tránh lỗi truy vấn chậm/lặp ra sao?**
   - Chỉ chạy ở `is_singular( 'post' ) && in_the_loop() && is_main_query()`, loại trừ chính bài hiện tại bằng `'post__not_in'`, bật `'no_found_rows' => true` để MySQL không đếm tổng dòng thừa, và luôn gọi `wp_reset_postdata()` sau vòng lặp.
5. **Câu hỏi lý thuyết OSS: Tại sao tuyệt đối không dùng theme/plugin bẻ khóa (nulled)? Phân biệt GPL, Apache-2.0 và Unsplash/CC0?**
   - Nulled vi phạm bản quyền, thường bị chèn mã độc (backdoor, spam SEO, đánh cắp admin), không có bản vá bảo mật và bị trừ 1đ Rubric.
   - `GPL-2.0/3.0` (Copyleft): sản phẩm phái sinh phân phối ra phải mở nguồn tương thích GPL; `Apache-2.0` (Permissive): thoáng hơn, có điều khoản cấp quyền bằng sáng chế (dùng cho Site Kit); `Unsplash/Pexels/CC0`: ảnh miễn phí được dùng thương mại, nhưng nhóm vẫn ghi nguồn rõ để minh bạch theo chuẩn OSS.

---

## 6. Bốn Bài Diễn Tập Thao Tác Tại Chỗ 10 Phút Của Như (TC 12 — 1.5đ)

> *Tự bấm giờ 10 phút/bài tối 21–22/12 để tự tin thao tác trực tiếp trước mặt giảng viên!*

1. **Đổi màu thương hiệu & Commit lên GitHub (5 phút):**
   - Mở `wp-content/themes/antech-child/style.css` -> đổi biến `--antech-primary: #2563eb;` sang màu khác (vd `#0d9488`) -> tạo nhánh `fix/demo-color-nhu` -> `git commit` & `git push` -> giải thích biến CSS `:root` và `filemtime()` tự xóa cache trình duyệt.
2. **Sửa khung cam kết bảo hành sản phẩm (3 phút):**
   - Mở `wp-content/themes/antech-child/functions.php` -> tìm hàm `antech_product_warranty_box()` -> đổi `"Lỗi 1 đổi 1 trong 15 ngày đầu"` thành `"30 ngày đầu"` -> tải lại trang chi tiết sản phẩm xác nhận đổi ngay -> giải thích `add_action` + `esc_html()`.
3. **Đổi số lượng bài viết liên quan từ 3 thành 4 (3 phút):**
   - Trong `antech-child/functions.php` -> tìm `antech_append_related_posts()` -> sửa `'posts_per_page' => 3` thành `4` -> giải thích `WP_Query` và `add_filter('the_content', ...)`.
4. **Tạo mã giảm giá mới trong WooCommerce & test Giỏ hàng (4 phút):**
   - `Tiếp thị -> Mã ưu đãi -> Thêm mới` -> tạo mã `DEMO20` giảm `20%` (gắn ngày hết hạn) -> **Đăng** -> vào Giỏ hàng áp dụng `DEMO20` xác nhận tổng tiền giảm đúng 20% -> giải thích.
   *(Bài tập phụ thêm 2 phút: Vào `Giao diện -> Menu` thêm 1 chuyên mục bài viết mới lên Menu chính và kiểm tra trên Mobile.)*
