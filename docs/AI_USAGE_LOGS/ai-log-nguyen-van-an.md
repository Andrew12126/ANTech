# Nhật Ký Dùng AI Có Trách Nhiệm — Nguyễn Văn An (Tiêu chí 10 — 0.5đ)

- **Sinh viên:** Nguyễn Văn An
- **Vai trò:** Tech Lead, DevOps, Custom Plugin & AI Chatbot
- **Yêu cầu Rubric:** Ghi rõ (1) Hỏi AI việc gì, (2) AI sai hoặc thiếu chỗ nào, (3) Mình đã kiểm tra và sửa thế nào (**tối thiểu 3 lần**).

> **Lưu ý khi hoàn thiện trước ngày 21/12:** Cập nhật thêm ảnh chụp màn hình / đoạn code diff thực tế mà bạn đã kiểm chứng trực tiếp trên website `vanan.id.vn`.

---

## Lần 1: Xây dựng Plugin tích hợp Chatbot Gemini API cho WordPress
- **Ngày thực hiện:** `14/12`
- **Hỏi AI việc gì:** Nhờ AI viết đoạn code JavaScript gắn widget chatbot kết nối trực tiếp tới Google Gemini API để nhúng vào website WordPress.
- **AI sai hoặc thiếu chỗ nào:**
  1. Đoạn mã AI gợi ý ban đầu đặt thẳng `GEMINI_API_KEY` trong file JavaScript phía client (`fetch("https://generativelanguage.googleapis.com/...?key=AIza...")`), khiến bất kỳ ai mở DevTools (F12) đều đọc được API key và có nguy cơ lộ key lên GitHub (vi phạm nghiêm trọng Rubric bị trừ 1 điểm!).
  2. Không có cơ chế chống spam (rate-limit) và thiếu xác thực `wp_rest` Nonce.
- **Mình kiểm tra và sửa thế nào:**
  1. Kiểm tra tài liệu WordPress REST API Handbook và chuyển toàn bộ lời gọi Gemini API sang phía máy chủ PHP qua `register_rest_route('antech/v1', '/chat', ...)` trong `class-antech-ai-chatbot.php`.
  2. Lưu API key trong `wp_options` qua Settings API, thêm kiểm tra `wp_verify_nonce`, `sanitize_text_field` và giới hạn tốc độ gọi bằng `get_transient`/`set_transient` (tối đa 12 lượt/phút/IP).
  3. Kiểm thử bằng DevTools tab Network: xác nhận trình duyệt chỉ thấy request tới `/wp-json/antech/v1/chat`, không hề lộ API key.

---

## Lần 2: Cấu hình file `.gitignore` cho dự án WordPress trên GitHub
- **Ngày thực hiện:** `10/12`
- **Hỏi AI việc gì:** Nhờ AI tạo file `.gitignore` cơ bản cho một repository WordPress.
- **AI sai hoặc thiếu chỗ nào:**
  - Bản gợi ý mặc định chỉ bỏ qua `wp-config.php` và `wp-content/uploads/`, nhưng **bỏ sót** các thư mục backup của plugin (`wp-content/updraft/`, `*.wpress`, `*.sql`, `*.zip`) và không lọc chỉ giữ lại `antech-child` / `antech-toolkit`, dễ dẫn tới đẩy nhầm plugin thương mại/bản backup DB lên GitHub.
- **Mình kiểm tra và sửa thế nào:**
  - Đối chiếu danh sách thư mục thực tế trên hosting sau khi cài UpdraftPlus và LiteSpeed Cache.
  - Bổ sung tường minh các quy tắc chặn `*.sql`, `*.zip`, `*.wpress`, `wp-content/updraft/`, `.env*`, và dùng whitelist `!wp-content/themes/antech-child/`, `!wp-content/plugins/antech-toolkit/`.
  - Kiểm chứng bằng lệnh `git check-ignore -v wp-config.php` để chắc chắn 100% file nhạy cảm bị chặn.

---

## Lần 3: Tối ưu PageSpeed Mobile với plugin Cache trên hosting
- **Ngày thực hiện:** `19/12` *(cập nhật số liệu thực tế sau khi đo)*
- **Hỏi AI việc gì:** Hỏi AI cách bật toàn bộ tùy chọn tối ưu JS/CSS trong plugin cache để kéo điểm PageSpeed Mobile cao nhất.
- **AI sai hoặc thiếu chỗ nào:**
  - AI khuyến nghị bật đồng loạt **Combine JS + Defer All JS + Delay JS** cho mọi script, khiến script giỏ hàng AJAX của WooCommerce và nút mở widget `antech-chatbot.js` bị lỗi không bấm được trong vài giây đầu trên điện thoại.
- **Mình kiểm tra và sửa thế nào:**
  - Test trực tiếp trên chế độ ẩn danh di động sau mỗi tùy chọn bật lên.
  - Loại trừ (`Exclude`) các đường dẫn giỏ hàng/thanh toán (`/cart/`, `/checkout/`) và script cốt lõi của WooCommerce/Antech Chatbot khỏi Delay JS, thay vào đó tập trung nén ảnh sang WebP và bật Page Cache.
  - Kết quả kiểm tra lại: giỏ hàng + chatbot chạy mượt 100% và điểm Mobile PageSpeed vẫn đạt mục tiêu (≥ 75/100).

---

## Lần 4 *(Bổ sung thực tế trong quá trình viết 6 bài SEO kỹ thuật)*:
- **Ngày thực hiện:** `...`
- **Hỏi AI việc gì:** `...`
- **AI sai hoặc thiếu chỗ nào:** `...`
- **Mình kiểm tra và sửa thế nào:** `...`
