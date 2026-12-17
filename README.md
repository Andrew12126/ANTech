# Antech — Website Công Nghệ & Blog SEO (Môn Phần Mềm Mã Nguồn Mở)

Dự án website WordPress thương hiệu **Antech** triển khai tại tên miền **[https://vanan.id.vn/](https://vanan.id.vn/)**, xây dựng theo tiêu chuẩn mã nguồn mở (100% Free/Open-Source, không sử dụng bản bẻ khóa/nulled), bám sát toàn bộ 12 tiêu chí và điểm cộng trong Rubric môn học Phần mềm Mã nguồn mở (OSS).

## 1. Thông tin nhóm thực hiện

- **Tên nhóm:** Antech OSS Team
- **Website triển khai:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Thời gian thực hiện:** 09/12 – 22/12 | **Ngày báo cáo:** 23/12

| STT | Họ và tên | Vai trò | Phần phụ trách chính (Vấn đáp) |
| :-: | :--- | :--- | :--- |
| 1 | **Nguyễn Văn An** *(Leader)* | Tech Lead, DevOps & Plugin AI | Tên miền `vanan.id.vn`, DNS/HTTPS, quản trị GitHub/PR, Custom Plugin `antech-toolkit` (bao gồm Gemini AI Chatbot), Site Kit (GSC + GA4), Bảo mật & Backup/Restore, PageSpeed, Pull Request OSS, 6 bài SEO. |
| 2 | **Nguyễn Quỳnh Như** | UI/UX Lead, Child Theme & E-commerce | Hệ thống nhận diện Antech, Astra + Child Theme `antech-child` (Responsive, WooCommerce hooks), cấu hình WooCommerce (sản phẩm, giỏ hàng, ≥2 thanh toán thử, mã giảm giá), Form liên hệ (SureForms), Zalo/Facebook, Bảng giấy phép & ghi nguồn, 7 bài SEO. |
| 3 | **Đỗ Ngọc Thanh Tâm** | SEO & Content Lead, QA & Presentation | Kế hoạch & kiểm duyệt 20 bài SEO (Fact-check, nguồn ảnh), Rank Math SEO (`sitemap_index.xml`, `robots.txt`), Google Search Console Indexing 20/20 bài, kiểm thử QA & PageSpeed, Slide báo cáo & luyện tập Vấn đáp / Thao tác 10 phút, 7 bài SEO. |

---

## 2. Kiến trúc mã nguồn trong Repository

Repository áp dụng mô hình **WordPress Agency Best Practice**: chỉ quản lý mã nguồn tùy biến (`antech-child`, `antech-toolkit`) và tài liệu vận hành OSS (`docs/`). Tuyệt đối **không đưa WordPress Core, `wp-config.php`, mật khẩu, API key hay file backup** lên GitHub.

```text
.
├── README.md                          # Tổng quan dự án, cài đặt và phân công
├── LICENSE                            # Giấy phép GPL-2.0-or-later chuẩn WordPress
├── .gitignore                         # Chặn wp-config.php, .env, *.sql, backups, secrets
├── wp-content/
│   ├── themes/
│   │   └── antech-child/              # Child Theme tùy biến từ Astra (TC 1 & TC 4)
│   └── plugins/
│       └── antech-toolkit/            # Custom Plugin: Zalo/FB + Specs Shortcode + Gemini AI Chatbot (TC 2, TC 4 & Điểm cộng)
└── docs/
    ├── ACTION_PLAN_TONIGHT_17-12.md   # Kế hoạch công việc tối 17/12 cho Nhóm trưởng
    ├── TEAMMATE_GUIDE_NHU_TAM.md      # Hướng dẫn chi tiết tối 17/12 cho Như & Tâm
    ├── WORDPRESS_DEPLOYMENT_GUIDE.md  # Hướng dẫn cài đặt & vận hành lên vanan.id.vn
    ├── LICENSES_AND_CREDITS.md        # Bảng kê Theme, Plugin, Ảnh, Font kèm giấy phép (TC 7)
    ├── SECURITY_AND_BACKUP.md         # Checklist bảo mật & biên bản test Restore (TC 8)
    ├── SEO_AND_SPEED_REPORT.md        # Sitemap, robots.txt, 20 bài SEO & PageSpeed (TC 3 & TC 9)
    ├── OSS_CONTRIBUTION_PR.md         # Quy trình & minh chứng Pull Request OSS (Điểm cộng)
    ├── DEFENSE_QA_AND_DRILLS.md       # Bộ câu hỏi Vấn đáp & 10 bài tập thao tác 10 phút (TC 11 & TC 12)
    └── AI_USAGE_LOGS/                 # Nhật ký dùng AI có trách nhiệm từng thành viên (TC 10)
        ├── ai-log-nguyen-van-an.md
        ├── ai-log-nguyen-quynh-nhu.md
        └── ai-log-do-ngoc-thanh-tam.md
```

---

## 3. Cài đặt nhanh lên WordPress (`vanan.id.vn`)

1. Cài đặt và kích hoạt Parent Theme **Astra** miễn phí từ WordPress.org (`Giao diện -> Thêm mới -> Astra`).
2. Nén thư mục `wp-content/themes/antech-child/` thành `antech-child.zip`, tải lên `Giao diện -> Thêm mới -> Tải giao diện lên` và nhấn **Kích hoạt**.
3. Nén thư mục `wp-content/plugins/antech-toolkit/` thành `antech-toolkit.zip`, tải lên `Plugin -> Cài mới -> Tải plugin lên` và nhấn **Kích hoạt**.
4. Truy cập `WP Admin -> Antech Toolkit` để cấu hình:
   - Link Zalo, link Facebook Messenger, số Hotline.
   - Bật **Antech AI Assistant** và nhập **Gemini API Key** (được lưu an toàn trong bảng `wp_options`, chỉ gọi qua máy chủ WordPress REST API).
5. Xem hướng dẫn chi tiết đầy đủ tại [docs/WORDPRESS_DEPLOYMENT_GUIDE.md](docs/WORDPRESS_DEPLOYMENT_GUIDE.md).

---

## 4. Đối chiếu Rubric chấm điểm OSS (Mục tiêu 10/10 — A+)

| STT | Tiêu chí | Điểm | Giải pháp của nhóm Antech | Tài liệu / Minh chứng |
| :-: | :--- | :-: | :--- | :--- |
| 1 | Giao diện & đáp ứng | 0.5 | Astra + `antech-child`, menu rõ ràng, responsive Mobile/Desktop | `wp-content/themes/antech-child/` |
| 2 | Chức năng theo chủ đề | 1.0 | WooCommerce (sản phẩm, giỏ hàng, ≥2 thanh toán thử, mã giảm giá) + Blog (chuyên mục, tìm kiếm, bài liên quan) + SureForms + Zalo/FB | `antech-child` & `antech-toolkit` |
| 3 | Nội dung (20 bài SEO & Index) | 1.0 | 20 bài SEO công nghệ đã fact-check, ảnh có nguồn, 100% index Google | `docs/SEO_AND_SPEED_REPORT.md` |
| 4 | Theme/Plugin tùy biến + GSC/GA4 | 1.0 | Tự code `antech-child` + `antech-toolkit`; kết nối Site Kit (GSC + GA4) | `wp-content/` & Site Kit Dashboard |
| 5 | Tên miền & HTTPS | 0.5 | Tên miền riêng `vanan.id.vn` chạy HTTPS khóa xanh, force SSL | `https://vanan.id.vn/` |
| 6 | Git & GitHub | 0.5 | Có `README.md`, `LICENSE`, `.gitignore`; 3 thành viên commit đều; không lộ `wp-config.php`/secret | Lịch sử Commit GitHub |
| 7 | Giấy phép & ghi nguồn | 0.5 | Liệt kê 100% theme, plugin, ảnh, font kèm giấy phép; 0% bản nulled | `docs/LICENSES_AND_CREDITS.md` |
| 8 | Bảo mật & sao lưu | 0.5 | Mật khẩu mạnh, Limit Login + Cloudflare Turnstile, cập nhật đầy đủ, UpdraftPlus Backup + Restore thành công | `docs/SECURITY_AND_BACKUP.md` |
| 9 | SEO & tốc độ | 0.5 | `sitemap_index.xml`, `robots.txt` chuẩn; PageSpeed Mobile ≥ 75 (yêu cầu ≥ 50) | `docs/SEO_AND_SPEED_REPORT.md` |
| 10 | Dùng AI có trách nhiệm | 0.5 | 3 file nhật ký dùng AI riêng (≥ 3 tình huống kiểm chứng & sửa lỗi AI/người) | `docs/AI_USAGE_LOGS/` |
| 11 | Vấn đáp cá nhân | 1.5 | Slide ghi rõ phần phụ trách + bộ ôn lý thuyết OSS | `docs/DEFENSE_QA_AND_DRILLS.md` |
| 12 | Thao tác tại chỗ 10 phút | 1.5 | Thực hành 10 kịch bản sửa UI/hook/commit trực tiếp trong 10 phút | `docs/DEFENSE_QA_AND_DRILLS.md` |
| + | **Điểm cộng (+1.0đ)** | +1.0 | Tích hợp **Antech AI Assistant (Gemini API)** trong `antech-toolkit` + gửi **Pull Request** cho dự án OSS | `docs/OSS_CONTRIBUTION_PR.md` |

---

## 5. Quy tắc bảo mật Git của nhóm

- Không bao giờ chạy `git add -A` khi thư mục chứa file cấu hình nhạy cảm.
- Luôn kiểm tra `git status` và `git diff --staged` trước khi commit.
- Mọi thay đổi đều thực hiện trên nhánh riêng (`feat/an-...`, `feat/nhu-...`, `feat/tam-...`) và tạo Pull Request để thành viên khác review.

## 6. Giấy phép

Mã nguồn tùy biến của dự án được phát hành theo giấy phép **GPL-2.0-or-later** — xem file [LICENSE](LICENSE).
