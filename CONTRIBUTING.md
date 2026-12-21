# Hướng dẫn đóng góp (Contributing Guide)

Cảm ơn bạn đã quan tâm và đóng góp cho dự án **Antech — Website Công Nghệ & Blog SEO** (`https://github.com/Andrew12126/ANTech`), triển khai tại **[https://vanan.id.vn/](https://vanan.id.vn/)** theo giấy phép mã nguồn mở **GPL-2.0-or-later**.

Tài liệu này quy định quy trình làm việc, phân quyền file, chuẩn mã nguồn và nguyên tắc bảo mật để toàn bộ thành viên nhóm và người đóng góp bên ngoài phối hợp an toàn, không xung đột.

---

## 1. Quy trình Git Flow chuẩn

Repository bảo vệ nhánh `main` là nhánh ổn định luôn sẵn sàng triển khai. Mọi thay đổi (mã nguồn lẫn tài liệu) đều thực hiện qua nhánh phụ và Pull Request (PR):

1. **Fork** (nếu bạn là người đóng góp bên ngoài) hoặc **Clone** repository:
   ```bash
   git clone https://github.com/Andrew12126/ANTech.git
   cd ANTech
   ```
2. **Đồng bộ nhánh `main` mới nhất** trước khi bắt đầu công việc:
   ```bash
   git checkout main
   git pull origin main
   ```
3. **Tạo nhánh làm việc riêng** theo đúng tiền tố:
   - `feat/<ten>-<mo-ta-ngan>` — Tính năng mới (ví dụ: `feat/an-gemini-fallback`, `feat/nhu-warranty-box`).
   - `fix/<ten>-<mo-ta-ngan>` — Sửa lỗi (ví dụ: `fix/an-chat-rate-limit`, `fix/tam-robots-sitemap`).
   - `docs/<ten>-<mo-ta-ngan>` — Cập nhật tài liệu, báo cáo, nhật ký AI (ví dụ: `docs/tam-seo-report`).
   - `chore/<ten>-<mo-ta-ngan>` — Bảo trì, cấu hình repo, template GitHub (ví dụ: `chore/oss-community-files`).
   ```bash
   git checkout -b feat/an-example-change
   ```
4. **Kiểm tra thay đổi và commit** (xem mục 2 và mục 5 bên dưới):
   ```bash
   git status
   git diff
   git add <duong-dan-file-cu-the>
   git diff --staged
   git commit -m "feat(plugin): mô tả ngắn gọn thay đổi"
   ```
5. **Đẩy nhánh lên GitHub và mở Pull Request**:
   ```bash
   git push -u origin feat/an-example-change
   ```
   - Điền đầy đủ biểu mẫu [Pull Request Template](.github/PULL_REQUEST_TEMPLATE.md).
   - Gắn Reviewer (mặc định: **Nguyễn Văn An** — `@Andrew12126`).
6. **Review & Merge**:
   - Chỉ merge vào `main` sau khi đã được review và vượt qua toàn bộ checklist bảo mật & kiểm thử.
   - Sau khi merge, đồng bộ lại `main` ở máy cục bộ và xóa nhánh tạm nếu không còn dùng.

---

## 2. Quy ước thông điệp Commit (Conventional Commits)

Mọi commit tuân theo định dạng [Conventional Commits](https://www.conventionalcommits.org/):

```text
<type>(<scope>): <mô tả ngắn gọn, rõ nghĩa>
```

| Loại (`type`) | Mục đích sử dụng | Ví dụ thực tế của nhóm Antech |
| :--- | :--- | :--- |
| `feat` | Thêm tính năng, shortcode, hook hoặc chức năng mới | `feat(plugin): migrate Antech AI Assistant to gemini-3.5-flash-lite with 3.6 fallback` |
| `fix` | Sửa lỗi code, bảo mật, CSS responsive hoặc REST API | `fix(security): block xmlrpc.php GET and POST via .htaccess` |
| `docs` | Tạo/cập nhật tài liệu, báo cáo SEO/bảo mật, nhật ký AI | `docs(seo): update PageSpeed Mobile 85 and Desktop 96 report` |
| `refactor` | Tái cấu trúc mã nguồn không đổi hành vi người dùng | `refactor(theme): simplify WooCommerce sale badge filter in functions.php` |
| `chore` | Cấu hình repo, `.gitignore`, `.editorconfig`, template GitHub | `chore(github): add PR and issue templates for OSS workflow` |

---

## 3. Ma trận phân quyền file (Tránh xung đột Git)

Để đảm bảo nguyên tắc *zero-conflict*, mỗi thành viên chỉ chỉnh sửa trực tiếp các file thuộc phạm vi phụ trách. Nếu cần sửa file của thành viên khác, hãy mở **Issue** hoặc trao đổi trước với người phụ trách và Tech Lead.

| Thành viên | Vai trò chính | Đường dẫn file phụ trách |
| :--- | :--- | :--- |
| **Nguyễn Văn An** | Tech Lead, DevOps, Security, Custom Plugin AI, PR Reviewer | `wp-content/plugins/antech-toolkit/`<br>`docs/SECURITY_AND_BACKUP.md`<br>`docs/OSS_CONTRIBUTION_PR.md`<br>`docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md` |
| **Nguyễn Quỳnh Như** | UI/UX Lead, Child Theme, WooCommerce, Licenses | `wp-content/themes/antech-child/`<br>`docs/LICENSES_AND_CREDITS.md`<br>`docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md` |
| **Đỗ Ngọc Thanh Tâm** | SEO & Content Lead, 20 bài SEO & Google Index, QA, Presentation | `docs/SEO_AND_SPEED_REPORT.md`<br>`docs/AI_USAGE_LOGS/ai-log-do-ngoc-thanh-tam.md` |

> **Lưu ý:** Các file dùng chung ở thư mục gốc (`README.md`, `CONTRIBUTING.md`, `SECURITY.md`, `CHANGELOG.md`, `.gitignore`, `.editorconfig`, `.github/*`) chỉ được cập nhật thông qua PR có Tech Lead review.

---

## 4. Chuẩn mã nguồn (WordPress Coding Standards)

Mã nguồn trong `wp-content/themes/antech-child/` và `wp-content/plugins/antech-toolkit/` tuân thủ **WordPress Coding Standards** và `.editorconfig`:

- **Thụt lề & định dạng:**
  - Dùng **tabs** cho PHP, CSS và JavaScript theo chuẩn WordPress.
  - Mã hóa **UTF-8**, ký tự xuống dòng **LF** (Unix), xóa khoảng trắng thừa cuối dòng và có dòng trống cuối file (tuân theo `.editorconfig`).
- **Bảo mật đầu vào & đầu ra (PHP):**
  - **Escape output** trước khi in ra HTML/thuộc tính/URL: sử dụng `esc_html()`, `esc_url()`, `esc_attr()`, `wp_kses_post()` phù hợp ngữ cảnh.
  - **Sanitize input** ngay khi nhận dữ liệu từ request/options: sử dụng `sanitize_text_field()`, `esc_url_raw()`, `absint()`, `wp_unslash()`.
  - **Xác thực CSRF & phân quyền:** Mọi endpoint ghi dữ liệu hoặc proxy AI (như `/wp-json/antech/v1/chat`) phải kiểm tra `X-WP-Nonce` / capability phù hợp và áp dụng rate-limiting.
- **Khả năng tương thích & giấy phép:**
  - Không sửa trực tiếp mã nguồn Parent Theme **Astra** hoặc WordPress Core; luôn dùng Child Theme `antech-child` và Custom Plugin `antech-toolkit`.
  - Mọi thư viện, ảnh, font, icon sử dụng phải là Free/Open-Source hoặc có giấy phép rõ ràng, ghi nhận đầy đủ tại `docs/LICENSES_AND_CREDITS.md`.

---

## 5. Quy tắc bảo mật tuyệt đối

1. **Không bao giờ dùng `git add -A` hoặc `git add .` một cách mù quáng** khi thư mục cục bộ có thể chứa file cấu hình hoặc bản sao lưu.
2. **Luôn chạy `git status` và `git diff --staged`** trước mỗi lệnh `git commit` để rà soát từng dòng thay đổi.
3. **Nghiêm cấm đẩy lên GitHub:**
   - Mật khẩu quản trị WordPress/Hosting/Database/Google Drive.
   - API key (ví dụ Gemini API key dạng `AIza...`), token xác thực, khóa bí mật.
   - `wp-config.php`, `.env`, file backup (`*.sql`, `*.zip`, `D:\OSS_Backups\`), hoặc thư mục `/_local/`.
   - Mã nguồn bẻ khóa, *nulled*, hoặc plugin/theme không rõ bản quyền.
4. **Cấu hình nhạy cảm trên môi trường chạy thật** (như Gemini API key của Antech AI Assistant) chỉ được lưu trong bảng `wp_options` của WordPress và gọi qua server-side REST API proxy `/wp-json/antech/v1/chat`.

---

## 6. Báo cáo lỗi & đề xuất tính năng

- **Lỗi thông thường (giao diện, SEO, nội dung, trải nghiệm):** Tạo Issue bằng mẫu [Bug Report](.github/ISSUE_TEMPLATE/bug_report.md).
- **Đầu mục công việc / Rubric mới:** Tạo Issue bằng mẫu [Task](.github/ISSUE_TEMPLATE/task.md).
- **Lỗ hổng bảo mật nhạy cảm:** **Không** mở Public Issue — xem hướng dẫn báo cáo có trách nhiệm tại [SECURITY.md](SECURITY.md).
