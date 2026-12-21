# Chính sách bảo mật (Security Policy)

Dự án **Antech — Website Công Nghệ & Blog SEO** (`https://vanan.id.vn/`, repository `https://github.com/Andrew12126/ANTech`) coi trọng bảo mật mã nguồn, khóa API và dữ liệu người dùng. Tài liệu này công bố phạm vi phiên bản được hỗ trợ, kiến trúc phòng thủ đang vận hành, cách báo cáo lỗ hổng có trách nhiệm và quy trình xử lý sự cố lộ thông tin nhạy cảm.

---

## 1. Phiên bản được hỗ trợ (Supported Versions)

| Phiên bản | Trạng thái hỗ trợ bản vá bảo mật |
| :--- | :--- |
| `1.0.x` (hiện tại: `1.0.1`) | :white_check_mark: **Được hỗ trợ** |
| `< 1.0.0` | :x: **Không được hỗ trợ** |

Khuyến nghị luôn triển khai bản mới nhất trên nhánh `main` (phiên bản `antech-toolkit` `1.0.1` và `antech-child` `1.0.0`) cùng đầy đủ bản cập nhật WordPress Core, Astra, WooCommerce và các plugin chính thức từ WordPress.org.

---

## 2. Kiến trúc bảo mật đã triển khai trên `vanan.id.vn`

Hệ thống vận hành theo nguyên tắc phòng thủ nhiều lớp (*Defense in Depth*) và kiểm soát rò rỉ dữ liệu:

- **Bảo vệ API Key & Antech AI Assistant (Server-side Proxy):**
  - Toàn bộ yêu cầu AI đi qua WordPress REST API endpoint nội bộ `/wp-json/antech/v1/chat`; trình duyệt người dùng không bao giờ nhìn thấy khóa API.
  - Gemini API Key chỉ được lưu trong bảng `wp_options` của WordPress (không hard-code trong PHP/JS, không commit vào Git).
  - Xác thực chống CSRF bằng **`X-WP-Nonce`**.
  - Giới hạn tần suất gọi bằng transient rate-limiting: **15 request / phút / IP**.
  - Vận hành ổn định trên `gemini-3.5-flash-lite` (đã di chuyển từ `gemini-2.5-flash` ngừng hỗ trợ ngày 2026-12-20) kèm cơ chế fallback sang `gemini-3.6-flash` và cấu hình `thinkingLevel`.
- **Mã hóa đường truyền (HTTPS):**
  - Chuyển hướng **HTTPS 301 redirect** toàn bộ lưu lượng HTTP sang `https://vanan.id.vn/` (chứng chỉ SSL/TLS hợp lệ).
- **Chống tấn công Brute-force & xác thực:**
  - **Limit Login Attempts Reloaded**: cho phép tối đa **4 lần thử sai**, khóa tạm **20 phút**, nhận diện địa chỉ IP theo `REMOTE_ADDR`.
- **Vô hiệu hóa XML-RPC:**
  - Chặn hoàn toàn `xmlrpc.php` bằng `mod_rewrite` trong `.htaccess`, trả về **`403 Forbidden`** cho cả yêu cầu **GET** và **POST**.
- **Sao lưu theo quy tắc 3-2-1 (Backup & Disaster Recovery):**
  - **UpdraftPlus** với 3 bản sao trên các vị trí lưu trữ độc lập: Hosting máy chủ + **Google Drive tự động** + bản sao lưu ngoại tuyến tại **`D:\OSS_Backups\`** (nằm hoàn toàn ngoài Git repository).
- **Bảo vệ Repository Git:**
  - Cấu hình `.gitignore` nghiêm ngặt chặn: `wp-config.php`, `.env`, `*.sql`, `*.zip`, `/_local/` và các file cấu hình/backup nhạy cảm.
  - Bắt buộc review Pull Request trước khi merge vào `main` (xem [CONTRIBUTING.md](CONTRIBUTING.md)).

> Chi tiết kiểm thử và biên bản khôi phục dữ liệu (Restore) xem tại `docs/SECURITY_AND_BACKUP.md`.

---

## 3. Báo cáo lỗ hổng bảo mật có trách nhiệm (Responsible Disclosure)

Nếu bạn phát hiện lỗ hổng bảo mật trên `https://vanan.id.vn/` hoặc trong mã nguồn `Andrew12126/ANTech` (ví dụ: rò rỉ khóa bí mật, XSS, CSRF, bỏ qua rate-limit, SQL injection, lỗi phân quyền REST API):

- **KHÔNG mở Public Issue** trên GitHub và không đăng chi tiết cách khai thác lên mạng xã hội/diễn đàn công khai trước khi lỗ hổng được khắc phục.
- **Kênh báo cáo ưu tiên:**
  1. Sử dụng tính năng **GitHub Private Vulnerability Reporting** tại mục **Security → Advisories → Report a vulnerability** trên repository [Andrew12126/ANTech](https://github.com/Andrew12126/ANTech/security).
  2. Nếu tính năng Private Reporting chưa bật hoặc bạn là thành viên nội bộ môn học, liên hệ trực tiếp Maintainer / Tech Lead (**Nguyễn Văn An** — `@Andrew12126`) qua kênh liên lạc riêng của nhóm hoặc giảng viên phụ trách môn học.
- **Thông tin nên gửi kèm (không đính kèm dữ liệu nhạy cảm thật của người khác):**
  - Mô tả ngắn gọn loại lỗ hổng và mức độ ảnh hưởng ước tính.
  - Đường dẫn URL / file / endpoint bị ảnh hưởng (ví dụ: `/wp-json/antech/v1/chat`).
  - Các bước tái hiện tối thiểu (PoC an toàn, không phá hoại dữ liệu).
  - Đề xuất hướng khắc phục (nếu có).

Nhóm cam kết tiếp nhận, xác minh và phản hồi nhanh nhất có thể trong quá trình duy trì dự án, đồng thời ghi nhận đóng góp nếu người báo cáo mong muốn sau khi bản vá được phát hành.

---

## 4. Quy trình xử lý sự cố nếu lỡ lộ API Key / mật khẩu

Khi phát hiện khóa API (ví dụ Gemini API key dạng `AIza...`), mật khẩu, file `.env`, `wp-config.php` hoặc bản sao lưu (`.sql`, `.zip`) bị commit/đẩy nhầm lên Git hoặc lộ ra ngoài, **việc chỉ xóa file ở commit mới là KHÔNG đủ** vì dữ liệu vẫn tồn tại trong lịch sử Git. Phải thực hiện ngay các bước sau:

1. **Thu hồi & xoay vòng khóa ngay lập tức (`Revoke / Rotate`):**
   - Vô hiệu hóa khóa cũ trên bảng điều khiển dịch vụ tương ứng (Google AI Studio / Hosting / Database / WordPress / Google Drive).
   - Tạo khóa/mật khẩu mới và cập nhật trực tiếp vào `wp_options` hoặc `wp-config.php` trên máy chủ thật.
2. **Xóa vĩnh viễn khỏi toàn bộ lịch sử Git:**
   - Phối hợp tạm dừng push của các thành viên trong nhóm.
   - Sử dụng **`git filter-repo`** (khuyến nghị) hoặc **BFG Repo-Cleaner** để loại bỏ chuỗi bí mật hoặc đường dẫn file nhạy cảm khỏi tất cả các commit/branch/tag.
   - Ví dụ kiểm tra nhanh và xóa file bị commit nhầm bằng `git filter-repo`:
     ```bash
     git filter-repo --invert-paths --path wp-config.php
     ```
   - Thực hiện force-push lại lịch sử sạch sau khi rà soát toàn bộ diff và yêu cầu mọi thành viên **clone lại** (hoặc đồng bộ cứng) repo cục bộ.
3. **Cập nhật `.gitignore` và kiểm tra lại toàn bộ repo:**
   - Bổ sung quy tắc chặn tương ứng vào `.gitignore` để ngăn tái diễn.
   - Xác minh `git log -S "<chuỗi-cần-kiểm-tra>"` không còn kết quả và quét lại file đang được theo dõi (`git ls-files`).
4. **Rà soát nhật ký truy cập & ghi nhận sự cố:**
   - Kiểm tra nhật ký sử dụng API / Limit Login / access log máy chủ để phát hiện truy cập bất thường.
   - Ghi nhận nguyên nhân, biện pháp khắc phục và bài học rút kinh nghiệm (không ghi lại khóa thật) vào `docs/SECURITY_AND_BACKUP.md`.
