# Nhật Ký Dùng AI Có Trách Nhiệm — Nguyễn Văn An (Tiêu chí 10 — 0.5đ)

- **Sinh viên:** Nguyễn Văn An *(Tech Lead, DevOps, Bảo mật, Tốc độ & Custom Plugin AI)*
- **Website triển khai:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Repository GitHub:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech)
- **Yêu cầu Rubric:** Ghi rõ (1) Hỏi AI việc gì, (2) AI sai hoặc thiếu chỗ nào, (3) Mình đã kiểm tra và sửa thế nào (**tối thiểu 3 lần**).
- **Tổng số tình huống thực tế đã kiểm chứng:** **5 lần** *(đều gắn trực tiếp với commit GitHub và số liệu live trên `vanan.id.vn`)*

---

## Bảng tóm tắt 5 lần kiểm chứng & sửa lỗi AI

| Lần | Ngày | Hạng mục | Commit / Bằng chứng | Kết quả sau kiểm chứng |
| :-: | :-: | :--- | :--- | :--- |
| **1** | 16/12/2026 | Kiến trúc Plugin Chatbot Gemini API | Commit `8b08ba7` | Chặn hoàn toàn lộ API Key, CSRF & Spam |
| **2** | 18/12 & 20/12/2026 | Lỗi `thinkingBudget` & ngừng hỗ trợ Gemini 2.5 | Commits `fe7a6ce`, `89c6392` | Chatbot `v1.0.1` chạy mượt trên `gemini-3.5-flash-lite` |
| **3** | 16/12 & 21/12/2026 | Cấu hình `.gitignore` chuẩn WordPress Agency | Commits `0c7e7a9`, `ca68de7` | Chặn 100% file nhạy cảm, backup & `_local/` |
| **4** | 21/12/2026 | Tối ưu LiteSpeed Cache & Spectra Blocks v3 | PageSpeed Insights live | Mobile `68 → 85/100`, Desktop `90 → 96/100` |
| **5** | 21/12/2026 | Chặn `xmlrpc.php` qua `.htaccess` trên LiteSpeed | Test `GET`/`POST` live | Trả `403 Forbidden` cho cả `GET` & `POST` |

---

## Lần 1: Thiết kế kiến trúc Plugin Chatbot Gemini API không lộ API Key

- **Ngày thực hiện:** `16/12/2026` *(Commit `8b08ba7`)*
- **Hỏi AI việc gì:** Nhờ AI viết đoạn mã JavaScript gắn widget chatbot kết nối trực tiếp tới Google Gemini API để nhúng vào website WordPress `vanan.id.vn`.
- **AI sai hoặc thiếu chỗ nào:**
  1. Đoạn mã AI gợi ý ban đầu đặt thẳng `GEMINI_API_KEY` trong file JavaScript phía client (`fetch("https://generativelanguage.googleapis.com/...?key=AIza...")`), khiến bất kỳ ai mở DevTools (`F12 -> Network`) đều đọc được khóa và dễ lỡ đẩy lên GitHub (vi phạm nghiêm trọng Rubric, bị **trừ 1 điểm**).
  2. Thiếu cơ chế chống CSRF, thiếu giới hạn tốc độ gọi API (rate-limit) và dùng `innerHTML` có nguy cơ XSS.
- **Mình kiểm tra và sửa thế nào:**
  1. Tra cứu *WordPress REST API Handbook* và chuyển toàn bộ lời gọi Gemini API sang **server-side proxy** qua `register_rest_route( 'antech/v1', '/chat', ... )` trong `wp-content/plugins/antech-toolkit/includes/class-antech-ai-chatbot.php`.
  2. Lưu API Key trong bảng `wp_options` qua Settings API (`type="password"`, luôn render `value=""` trong `class-antech-settings.php`), gửi key qua HTTP header `x-goog-api-key` thay vì query string trên URL.
  3. Bổ sung xác thực `wp_verify_nonce( $nonce, 'wp_rest' )`, lọc dữ liệu `sanitize_textarea_field()`, cắt tối đa 600 ký tự, giới hạn **15 lượt/phút/IP** bằng WordPress Transients, và ở client `antech-chatbot.js` dùng **`textContent`** thay cho `innerHTML` để chống XSS.
  4. **Kết quả kiểm chứng:** Quét toàn bộ repo (`git log -p --all`) và HTML/JS live bằng regex `AIza...` đều báo **`0` kết quả**; tab Network trình duyệt chỉ hiển thị request nội bộ tới `/wp-json/antech/v1/chat`.

---

## Lần 2: Xử lý lỗi cắt cụt token Gemini 2.5 và lỗi HTTP 404 khi Google ngừng hỗ trợ `gemini-2.5-flash`

- **Ngày thực hiện:** `18/12/2026` & `20/12/2026` *(Commits `fe7a6ce` & `89c6392`)*
- **Hỏi AI việc gì:** Sửa lỗi **Antech AI Assistant** không trả văn bản trên trang chủ và sau đó báo lỗi API khi triển khai thật trên `vanan.id.vn`.
- **AI sai hoặc thiếu chỗ nào:**
  1. Phiên bản đầu (18/12) dùng `gemini-2.5-flash` với `maxOutputTokens` thấp mà không tắt `thinkingBudget`, khiến token suy luận nội bộ (`thought`) ăn hết hạn mức trả lời, dẫn đến phản hồi bị rỗng hoặc cắt cụt.
  2. Ngày 20/12, Google chính thức ngừng cung cấp `models/gemini-2.5-flash` cho tài khoản/API Key mới (trả **`HTTP 404`**), và các tham số cũ do AI giữ lại (`thinkingBudget: 0`, `temperature: 0.6`) **không còn tương thích** với dòng model mới `gemini-3.5-flash-lite` (bị cảnh báo/lỗi `INVALID_ARGUMENT`).
- **Mình kiểm tra và sửa thế nào:**
  1. Thêm thông báo `[Admin Debug HTTP %d]` *(chỉ hiển thị cho tài khoản có quyền `manage_options`)* để bắt chính xác lỗi `HTTP 404` Google trả về mà không lộ chi tiết kỹ thuật cho khách thường.
  2. Đối chiếu trực tiếp tài liệu chính thức Google AI Studio cho dòng Gemini 3.5/3.6, nâng cấp plugin **`antech-toolkit` lên bản `1.0.1`** (`89c6392`):
     - Đổi model mặc định sang **`gemini-3.5-flash-lite`** và cập nhật fallback sang **`gemini-3.6-flash`**.
     - Đổi payload sang `thinkingConfig.thinkingLevel = "MINIMAL"` (và `"LOW"` cho `gemini-3.6-flash`), tăng `maxOutputTokens = 2048`, bỏ tham số `temperature` tùy chỉnh trên dòng Gemini 3.
     - Viết hàm `antech_toolkit_normalize_model()` tự động chuyển giá trị model cũ còn lưu trong `wp_options` sang `gemini-3.5-flash-lite` để không phát sinh lỗi 404 ngay cả trước khi quản trị viên bấm Lưu lại.
  3. **Kết quả kiểm chứng:** Đóng gói lại `antech-toolkit.zip`, tải lên WordPress và test ở cửa sổ ẩn danh — Chatbot tư vấn tiếng Việt mượt câu *"laptop văn phòng khoảng 30tr"* và không lỗi JS/HTTP.

---

## Lần 3: Cấu hình `.gitignore` chuẩn WordPress Agency chống lộ bí mật & rác nội bộ

- **Ngày thực hiện:** `16/12/2026` & `21/12/2026` *(Commits `0c7e7a9` & `ca68de7`)*
- **Hỏi AI việc gì:** Nhờ AI tạo file `.gitignore` cho dự án WordPress quản lý trên GitHub công khai `Andrew12126/ANTech`.
- **AI sai hoặc thiếu chỗ nào:**
  - Bản `.gitignore` mặc định AI gợi ý chỉ bỏ qua `wp-config.php` và `wp-content/uploads/`, nhưng **bỏ sót** các file sao lưu của plugin (`*.sql`, `*.wpress`, `*.zip`, `wp-content/updraft/`), các thư mục đóng gói/tài liệu tham chiếu cục bộ (`/dist/`, `/_local/`), và **không dùng whitelist** để lọc riêng mã nguồn tự viết (`antech-child`, `antech-toolkit`), dễ dẫn đến đẩy nhầm database hoặc plugin bên thứ ba lên GitHub.
- **Mình kiểm tra và sửa thế nào:**
  1. Đối chiếu trực tiếp danh sách thư mục phát sinh trên hosting và máy local sau khi cài UpdraftPlus, LiteSpeed Cache và xuất PDF hướng dẫn.
  2. Bổ sung tường minh các quy tắc chặn `*.sql`, `*.sql.gz`, `*.wpress`, `*.zip`, `wp-content/updraft/`, `.env.*`, `/dist/`, `/_local/`; đồng thời thiết lập whitelist `!wp-content/themes/antech-child/` và `!wp-content/plugins/antech-toolkit/`.
  3. Tách riêng thư mục sao lưu ngoại tuyến ra hẳn ngoài repo tại **`D:\OSS_Backups\`** (tuân thủ quy tắc 3-2-1).
  4. **Kết quả kiểm chứng:** Chạy lệnh `git check-ignore -v _local dist wp-config.php test.sql test.zip` — **100% file/thư mục nhạy cảm** đều khớp quy tắc chặn trong `.gitignore`, `git ls-files` chỉ còn mã nguồn tùy biến và tài liệu chuẩn.

---

## Lần 4: Tối ưu tốc độ LiteSpeed Cache & phát hiện hướng dẫn Spectra Blocks sai phiên bản

- **Ngày thực hiện:** `21/12/2026`
- **Hỏi AI việc gì:** Nhờ AI hướng dẫn cấu hình Spectra Blocks kết hợp LiteSpeed Cache để tối ưu dung lượng trang chủ và kéo điểm PageSpeed Insights Mobile vượt chuẩn Rubric (`≥ 50`).
- **AI sai hoặc thiếu chỗ nào:**
  1. AI hướng dẫn vào mục `Spectra -> Settings -> Asset Generation -> File Generation` (đường dẫn của bản **Spectra v2 cũ**). Thực tế trên `vanan.id.vn` đang chạy **Spectra Blocks v3**, không còn tùy chọn đó mà đổi thành tab **`Performance`** chỉ còn `Regenerate Styles on Every Page Load`.
  2. AI khuyến nghị bật đồng loạt chế độ *Delay JS* / *Combine CSS/JS*, dễ làm đứt chức năng động của giỏ hàng WooCommerce, form SureForms (cảnh báo nonce cũ) và nút mở Chatbot `antech-chatbot.js`.
- **Mình kiểm tra và sửa thế nào:**
  1. Kiểm tra trực tiếp giao diện WP Admin, giữ tắt `Regenerate Styles on Every Page Load` trong Spectra Blocks v3 để tận dụng bộ đệm CSS mặc định.
  2. Cấu hình **LiteSpeed Cache** an toàn theo đúng giao diện tiếng Việt: bật `Bộ nhớ đệm công khai`, `Bộ nhớ đệm di động`, `Cache trình duyệt`, `CSS/JS Minify`, `Load JS Deferred`, `Lazy Load hình ảnh` và `Thêm Kích thước bị thiếu`.
  3. Loại trừ chính xác `/cart/`, `/checkout/`, `/account/`, `/contact-us/` ở tab **`[4] Loại trừ`** (`Không cache URIs`), và bổ sung `antech-chatbot`, `wc-cart-fragments` ở tab **`[8] Tăng tốc`** (`Trì hoãn JS / Loại trừ trì hoãn`).
  4. **Kết quả kiểm chứng:**
     - Header live xác nhận **`x-litespeed-cache: hit`** trên trang chủ, còn `/cart/`, `/checkout/`, `/contact-us/` đều trả **`no-cache`**.
     - Thời gian tải HTML giảm ~2,5 lần (`2.00s – 2.86s` → **`0.80s – 1.04s`**; truyền tải nén `gzip` chỉ **`100.8 KB`**).
     - Điểm PageSpeed Insights (21/12): **Mobile `68 → 85/100`** (`+17` điểm, vượt xa yêu cầu `≥ 50`), **Desktop `90 → 96/100`** (`+6` điểm); giỏ hàng & chatbot chạy ổn định trên tab ẩn danh.

---

## Lần 5: Chặn `xmlrpc.php` trên hosting LiteSpeed/DirectAdmin bằng `.htaccess`

- **Ngày thực hiện:** `21/12/2026`
- **Hỏi AI việc gì:** Hỏi AI cách vô hiệu hóa `xmlrpc.php` ngay trong file `.htaccess` để chống tấn công brute-force khuếch đại và pingback spam mà không cần cài thêm plugin bảo mật.
- **AI sai hoặc thiếu chỗ nào:**
  - AI đưa cú pháp **Apache 2.2 cũ** (`<Files xmlrpc.php> Order Deny,Allow / Deny from all </Files>`) và hướng dẫn dán ở **cuối file `.htaccess`**. Khi triển khai thực tế trên hosting **DirectAdmin / LiteSpeed** (`sv02.secureweb.vn`), chỉ thị này không chặn được request — `POST /xmlrpc.php` vẫn trả **`HTTP 200`** (`4.272 bytes` phản hồi danh sách hàm `system.listMethods`).
- **Mình kiểm tra và sửa thế nào:**
  1. Không tin vào cảm quan mở trình duyệt bằng `GET` (vốn chỉ thấy dòng *"XML-RPC server accepts POST requests only"*), mà viết lệnh PowerShell bắn trực tiếp cả **`GET` lẫn `POST`** XML vào `https://vanan.id.vn/xmlrpc.php` để kiểm chứng thật.
  2. Chuyển sang quy tắc **`mod_rewrite`** tương thích chuẩn LiteSpeed (`RewriteRule ^xmlrpc\.php$ - [F,L]`) và **đặt lên dòng đầu tiên, ngay trước khối `# BEGIN LSCACHE`** để được thực thi trước mọi rule khác.
  3. **Kết quả kiểm chứng:** Bắn lại `GET` và `POST` vào `/xmlrpc.php` đều nhận **`403 Forbidden`**, trong khi trang chủ `https://vanan.id.vn/` vẫn trả **`HTTP 200`** và **`x-litespeed-cache: hit`**.

---

## Cam kết sử dụng AI có trách nhiệm

- Toàn bộ 5 tình huống trên đều được tự kiểm chứng trực tiếp bằng DevTools, lệnh Git/PowerShell, PageSpeed Insights và thao tác thực tế trên `https://vanan.id.vn/`.
- Không đưa mật khẩu, API Key, `wp-config.php` hay bản sao lưu vào GitHub hoặc prompt công khai; mọi đoạn mã AI gợi ý đều được rà soát bảo mật và hiểu rõ nguyên lý trước khi áp dụng.
