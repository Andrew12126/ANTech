# Nhật ký thay đổi (Changelog)

Mọi thay đổi đáng chú ý của dự án **Antech — Website Công Nghệ & Blog SEO** (`https://vanan.id.vn/`) được ghi nhận tại file này.

Định dạng tuân thủ **[Keep a Changelog](https://keepachangelog.com/en/1.1.0/)** và đánh số phiên bản theo **[Semantic Versioning](https://semver.org/)**.

---

## [1.0.2] - 2026-12-22

### Fixed
- Khắc phục triệt để lỗi **`403 rest_cookie_invalid_nonce` ("Kiểm tra cookie không thành công")** trên **Antech AI Assistant** khi **LiteSpeed Page Cache** lưu mã `X-WP-Nonce` quá hạn hoặc lệch phiên cookie giữa Admin và khách vãng lai.
- Nâng cấp **`antech-toolkit` lên phiên bản `1.0.2`**: tự động làm mới `X-WP-Nonce` qua **`admin-ajax.php?action=antech_chat_nonce`** (`credentials: 'same-origin'`, `cache: 'no-store'`, header `X-LiteSpeed-Cache-Control: no-cache`) và tự động thử lại gửi tin nhắn tối đa **1 lần** nếu gặp mã lỗi `rest_cookie_invalid_nonce` hoặc `antech_invalid_nonce`.

### Security
- Endpoint làm mới nonce kiểm tra trạng thái bật chatbot và đối chiếu **Same-Origin** qua header `Origin` khớp với `home_url()`; vẫn giữ nguyên toàn bộ cơ chế bảo mật API Key (`wp_options`), `X-WP-Nonce`, rate-limiting `15` lượt/phút/IP và `textContent` chống XSS.

---

## [1.0.1] - 2026-12-21

### Added
- Bổ sung bộ **6 tệp chuẩn sức khỏe cộng đồng mã nguồn mở (OSS Community Health Files)**: `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`, `.github/PULL_REQUEST_TEMPLATE.md`, `.github/ISSUE_TEMPLATE/bug_report.md` và `.github/ISSUE_TEMPLATE/task.md`.
- Hoàn thiện 3 tài liệu hướng dẫn cuối cùng cho từng thành viên (Nguyễn Văn An, Nguyễn Quỳnh Như, Đỗ Ngọc Thanh Tâm) trong `docs/guides/`.
- Triển khai cơ chế sao lưu **3-2-1** với **UpdraftPlus**: bản lưu tại Hosting + đồng bộ **Google Drive tự động** + bản lưu ngoại tuyến tại `D:\OSS_Backups\` (tách biệt hoàn toàn khỏi Git).

### Changed
- Nâng cấp Custom Plugin **`antech-toolkit` lên phiên bản `1.0.1`** (cập nhật ngày 2026-12-20): chuyển đổi **Antech AI Assistant** từ mô hình ngừng hỗ trợ `gemini-2.5-flash` sang **`gemini-3.5-flash-lite`** làm mô hình chính, tích hợp cơ chế fallback sang **`gemini-3.6-flash`** và cấu hình `thinkingLevel`.

### Security
- Gia cố chặn **`xmlrpc.php`** qua `mod_rewrite` trong `.htaccess` (trả về `403 Forbidden` cho cả yêu cầu **GET** và **POST**).
- Cấu hình **Limit Login Attempts Reloaded**: giới hạn tối đa **4 lần thử sai**, khóa tạm **20 phút**, nhận diện IP qua `REMOTE_ADDR`.
- Duy trì ép chuyển hướng **HTTPS 301 redirect**, bảo vệ REST API proxy `/wp-json/antech/v1/chat` bằng `wp_options` + `X-WP-Nonce` + rate-limiting 15 req/phút/IP, và kiểm soát chặt `.gitignore` (`wp-config.php`, `.env`, `*.sql`, `*.zip`, `/_local/`).

### Performance
- Tối ưu tốc độ với **LiteSpeed Cache** (`x-litespeed-cache: hit`), cấu hình loại trừ chính xác các trang động (`/cart/`, `/checkout/`, `/account/`, `/contact-us/`) và các thành phần tương tác động (`antech-chatbot`, `wc-cart-fragments`).
- Cải thiện điểm **PageSpeed Insights**:
  - **Mobile:** `68` → **`85`** (+17 điểm).
  - **Desktop:** `90` → **`96`** (+6 điểm).

---

## [1.0.0] - 2026-12-18

### Added
- Phát hành **Child Theme `antech-child` v1.0.0** kế thừa Parent Theme **Astra** (miễn phí): `style.css` và `functions.php` với bộ lọc nhãn giảm giá WooCommerce (sale badge filter), hộp thông tin bảo hành (warranty box action) và bộ lọc bài viết liên quan (related posts filter).
- Phát hành **Custom Plugin `antech-toolkit` v1.0.0**: thanh nút liên hệ nổi Zalo / Facebook Messenger / Hotline, shortcode `[antech_specs]` hiển thị bảng thông số kỹ thuật, và **Antech AI Assistant** gọi Gemini API qua server-side WordPress REST API proxy (`/wp-json/antech/v1/chat`, API key lưu trong `wp_options`, xác thực `X-WP-Nonce`, giới hạn 15 req/phút/IP).
- Thiết lập cửa hàng **WooCommerce** hoàn chỉnh với sản phẩm công nghệ, giỏ hàng, thanh toán thử nghiệm **COD / BACS** (chuyển khoản ngân hàng) và mã giảm giá.
- Hoàn thiện hệ thống **20 bài viết SEO** lĩnh vực công nghệ (phân công đều cho 3 thành viên, kiểm duyệt fact-check và nguồn ảnh).
- Tích hợp **Rank Math SEO** (`sitemap_index.xml`, `robots.txt`) và **Site Kit by Google** kết nối **Google Analytics 4 (GA4)** cùng **Google Search Console (GSC)**.
- Khởi tạo bộ tài liệu OSS cốt lõi trong `docs/`: báo cáo giấy phép & ghi nguồn, bảo mật & sao lưu, SEO & tốc độ, quy trình Pull Request OSS, hướng dẫn triển khai, bộ ôn vấn đáp & thao tác 10 phút, và 3 nhật ký sử dụng AI có trách nhiệm.

[1.0.2]: https://github.com/Andrew12126/ANTech/compare/v1.0.1...v1.0.2
[1.0.1]: https://github.com/Andrew12126/ANTech/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/Andrew12126/ANTech/releases/tag/v1.0.0
