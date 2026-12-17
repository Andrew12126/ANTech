# Hướng Dẫn Triển Khai Website Antech Lên `vanan.id.vn` (Chuẩn WordPress Agency)

Tài liệu hướng dẫn chi tiết từng bước triển khai website **Antech** từ trang chờ *"Antech is coming soon"* lên thành website hoàn chỉnh đạt **A+ (10/10)** môn OSS.

---

## Bước 1: Kiểm tra tên miền, HTTPS & Cài đặt cơ bản (Nguyễn Văn An — 09/12–10/12)

1. Kiểm tra DNS trỏ về hosting (bản ghi `A` cho `@` và `CNAME` cho `www` -> `vanan.id.vn`).
2. Kích hoạt chứng chỉ **SSL/HTTPS** (Let's Encrypt trên cPanel/DirectAdmin hoặc Cloudflare SSL chế độ `Full (strict)`).
3. Trong `WP Admin -> Cài đặt -> Tổng quan (Settings -> General)`:
   - **WordPress Address (URL):** `https://vanan.id.vn`
   - **Site Address (URL):** `https://vanan.id.vn`
   - **Site Title:** `Antech`
   - **Tagline:** `Thiết Bị Công Nghệ & Kiến Thức Tech Chuẩn Hiện Đại`
   - **Site Language:** `Tiếng Việt` | **Timezone:** `UTC+7` (`Asia/Ho_Chi_Minh`).
4. Trong `Cài đặt -> Đường dẫn tĩnh (Permalinks)`: chọn **Tiêu đề bài viết (`/%postname%/`)** để URL chuẩn SEO.
5. Tạo **3 tài khoản riêng** (`An`, `Như`, `Tâm`) với mật khẩu mạnh ≥ 16 ký tự (tuyệt đối không đặt tên đăng nhập `admin`).
6. Tắt chế độ *Coming Soon / Maintenance Mode* khi bắt đầu xuất bản nội dung để Googlebot có thể crawl.

---

## Bước 2: Cài đặt Parent Theme, Child Theme & Custom Plugin (An & Như — 10/12–12/12)

1. Vào `Giao diện -> Thêm mới`, tìm và cài đặt **Astra** (miễn phí từ WordPress.org, GPLv2+). Không cần giữ kích hoạt Astra trực tiếp sau khi kích hoạt Child Theme.
2. Nén thư mục `wp-content/themes/antech-child/` thành `antech-child.zip` (hoặc dùng file đã đóng gói trong `d:\OSS\dist\antech-child.zip`).
   - Vào `Giao diện -> Thêm mới -> Tải giao diện lên` -> Chọn `antech-child.zip` -> **Cài đặt** -> **Kích hoạt**.
3. Nén thư mục `wp-content/plugins/antech-toolkit/` thành `antech-toolkit.zip` (hoặc dùng `d:\OSS\dist\antech-toolkit.zip`).
   - Vào `Plugin -> Cài mới -> Tải plugin lên` -> Chọn `antech-toolkit.zip` -> **Cài đặt** -> **Kích hoạt**.
4. Vào `WP Admin -> Antech Toolkit`:
   - Điền **Zalo URL** (ví dụ: `https://zalo.me/09xxxxxxxx`), **Facebook Messenger URL**, **Số Hotline**.
   - Bật **Antech AI Assistant**, lấy **Google Gemini API Key** miễn phí tại [Google AI Studio](https://aistudio.google.com/apikey), dán vào ô `Gemini API Key` và lưu lại. *(Key được mã hóa/lưu nội bộ trong WP Database, hoàn toàn không xuất hiện trong mã nguồn GitHub.)*

---

## Bước 3: Thiết lập Giao diện, Menu & WooCommerce (Nguyễn Quỳnh Như — 11/12–14/12)

1. **Menu điều hướng rõ ràng** (`Giao diện -> Menu`):
   - `Trang chủ` | `Sản phẩm` (dropdown: Laptop, Bàn phím cơ, Chuột & Tai nghe, Phụ kiện Setup) | `Blog Công Nghệ` (dropdown: Đánh giá, Tư vấn mua, Thủ thuật, Kiến thức phần cứng) | `Giới thiệu` | `Liên hệ`.
2. **Cài đặt WooCommerce** (`Plugin -> Cài mới -> WooCommerce`):
   - Đơn vị tiền tệ: `VNĐ (₫)`.
   - Tạo **12–15 sản phẩm mẫu** có ảnh rõ nét (ghi nguồn vào `docs/LICENSES_AND_CREDITS.md`), giá gốc + giá khuyến mãi (để `antech-child` tự hiện badge `-XX%`), và dùng shortcode `[antech_specs]` trong mô tả sản phẩm:
     ```text
     [antech_specs title="Thông số kỹ thuật nổi bật"]
     Kết nối | Bluetooth 5.1 / Wireless 2.4GHz / USB-C
     Switch | Linear Red Hot-swap 5-pin
     Pin | 4000mAh (lên tới 120 giờ sử dụng)
     Bảo hành | 12 tháng chính hãng tại Antech
     [/antech_specs]
     ```
   - **Thiết lập ≥ 2 phương thức thanh toán chế độ thử (`WooCommerce -> Cài đặt -> Thanh toán`):**
     1. **Trả tiền mặt khi nhận hàng (COD)** — Bật.
     2. **Chuyển khoản ngân hàng (BACS — Chế độ thử)** — Bật, ghi rõ thông tin tài khoản mô phỏng *(Lưu ý ghi rõ "Chế độ thử nghiệm học thuật — không chuyển tiền thật")*.
     3. *(Tùy chọn tăng điểm ấn tượng)* **Stripe / PayPal Sandbox (Test Mode)** hoặc cổng giả lập test thanh toán.
   - **Tạo Mã giảm giá (`Tiếp thị -> Mã ưu đãi`):**
     - `ANTECH10` — Giảm 10% toàn bộ giỏ hàng.
     - `OSS2026` — Giảm thẳng 50.000₫ cho đơn từ 300.000₫.
3. **Form liên hệ:** Sử dụng **SureForms** (hoặc Contact Form 7), tạo form liên hệ chuẩn (Họ tên, Email, Chủ đề, Nội dung) và gắn vào trang `Liên hệ` (`contact-us`).

---

## Bước 4: Kết nối Google Search Console, GA4, SEO & Indexing (An & Tâm — 12/12–17/12)

1. Cài **Site Kit by Google** -> Đăng nhập tài khoản Google của nhóm -> Kết nối đồng thời **Search Console** và **Analytics (GA4)**.
2. Cài **Rank Math SEO**:
   - Bật module **Sitemap** -> kiểm tra `https://vanan.id.vn/sitemap_index.xml` hiển thị bình thường.
   - Nộp `sitemap_index.xml` vào **Google Search Console -> Sitemaps**.
   - Vào `Rank Math -> General Settings -> Edit robots.txt` -> dán cấu hình chuẩn trong `docs/SEO_AND_SPEED_REPORT.md`.
3. Xuất bản đủ **20 bài viết chuẩn SEO** (từ 12/12 đến chậm nhất 17/12), đảm bảo điểm Rank Math ≥ 80/100, đã fact-check, có nguồn ảnh và bài liên quan tự động hiển thị ở cuối bài.
4. Với mỗi bài viết ngay sau khi đăng, vào **Google Search Console -> Kiểm tra URL (URL Inspection)** -> nhấn **Yêu cầu lập chỉ mục (Request Indexing)** để đẩy nhanh quá trình Google Index trước ngày 23/12.

---

## Bước 5: Bảo mật, Sao lưu/Khôi phục & Tối ưu tốc độ (An & Tâm — 19/12–20/12)

1. Cài **Limit Login Attempts Reloaded** + **Simple Cloudflare Turnstile** -> kiểm thử khóa đăng nhập sai và hiển thị Captcha.
2. Cài **UpdraftPlus** -> kết nối Google Drive -> chạy **Backup Now** -> thực hiện 1 bài test **Restore** thành công và chụp ảnh lưu vào `docs/SECURITY_AND_BACKUP.md`.
3. Cài **LiteSpeed Cache** (nếu hosting dùng LiteSpeed) hoặc **WP-Optimize** + **Converter for Media (WebP)**.
4. Đo tốc độ tại [PageSpeed Insights](https://pagespeed.web.dev/) cho `https://vanan.id.vn/` -> tinh chỉnh cho tới khi **Mobile ≥ 75 điểm** (vượt xa yêu cầu tối thiểu ≥ 50 điểm).
