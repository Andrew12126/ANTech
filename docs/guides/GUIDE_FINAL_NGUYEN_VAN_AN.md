# Hướng Dẫn Hoàn Thành Toàn Bộ Môn OSS — Nguyễn Văn An (Mục Tiêu A–A+)

> **File độc lập dành riêng cho Nguyễn Văn An *(Tech Lead, DevOps, Bảo mật, Tốc độ, Plugin AI & Review PR)*.**
> Bạn chỉ cần mở đúng file này và làm lần lượt từ **Chiều/Tối 19/12/2026** đến **Sáng 23/12/2026** là hoàn thành trọn vẹn phần nhóm lẫn điểm cá nhân theo `Rubric-OSS-40%.pdf`.

- **Website nhóm:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Trang quản trị WordPress:** `https://vanan.id.vn/wp-admin/`
- **GitHub Repo nhóm:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech)
- **Google Search Console:** [https://search.google.com/search-console](https://search.google.com/search-console)
- **File Git bạn toàn quyền cập nhật (không đụng file của Như & Tâm):**
  - `docs/SECURITY_AND_BACKUP.md`
  - `docs/OSS_CONTRIBUTION_PR.md`
  - `docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md`
- **Cảnh báo đỏ từ Rubric:**
  - *Lộ mật khẩu, API key, `wp-config.php` hoặc dùng bản nulled -> **trừ thẳng 1.0 điểm**.*
  - *Phần nào sinh viên không giải thích được -> **không tính điểm phần đó**.*

---

## 1. Hồ Sơ Vai Trò & Điểm Rubric Phụ Trách

| Phần | STT | Tiêu chí Rubric | Điểm | Trạng thái 19/12 *(Audit live 18/12)* | Việc còn lại của An |
| :---: | :-: | :--- | :---: | :--- | :--- |
| **A (Nhóm)** | 2 | Chức năng theo chủ đề | `1.0` | Zalo/FB/Hotline thật đã lên (`0336554428`, Facebook An). **Nhãn `-XX%` (`antech-sale-badge`) chưa hiện** do Astra ghi đè hook. | Phối hợp Như kiểm tra/sửa ưu tiên hook `woocommerce_sale_flash`. |
| **A (Nhóm)** | 4 | Theme & Plugin tùy biến + GSC/GA4 | `1.0` | `antech-toolkit` sạch, Site Kit (GA4 + GSC) đã nối. | Cấp quyền Full User GSC cho Tâm & Như để cùng bấm Index. |
| **B (Nhóm)** | 5 | Tên miền & HTTPS | `0.5` | **ĐÃ ĐẠT 0.5/0.5:** `vanan.id.vn` HTTPS khóa xanh, HTTP/3, redirect `301`. | Giữ ổn định + ôn lý thuyết DNS/SSL. |
| **B (Nhóm)** | 6 | Git & GitHub | `0.5` | Có `README.md`, `LICENSE`, `.gitignore`; 0% lộ secret. **Nhưng 10/10 commit đều của An** (`3522f05`). | Review & Merge PR hàng ngày cho Như và Tâm (19/12–22/12). |
| **B (Nhóm)** | 8 | Bảo mật & sao lưu | `0.5` | `/contact-us/` có Turnstile. **NHƯNG `/wp-login.php` chưa có Turnstile/Limit Login, `xmlrpc.php` trả HTTP 200, chưa test Restore.** | **Làm trọn chiều/tối 19/12 & ngày 20/12.** |
| **B (Nhóm)** | 9 | SEO & tốc độ | `0.5` | `sitemap_index.xml` & `robots.txt` HTTP 200. **NHƯNG HTML trang chủ nặng `884 KB` (`674 KB` inline CSS), chưa bật LiteSpeed Cache, `robots.txt` thiếu chặn trang giỏ/thanh toán.** | Bật Spectra File Generation + LiteSpeed Cache + sửa `robots.txt` + đo PageSpeed Mobile ≥ 75. |
| **C (Riêng)** | 10 | Dùng AI có trách nhiệm | `0.5` | Đã có khung `ai-log-nguyen-van-an.md` nhưng Lần 3–4 còn dòng mẫu. | Điền 100% minh chứng thật (gồm fix `thinkingBudget` `fe7a6ce`). |
| **C (Riêng)** | 11 | Vấn đáp cá nhân | `1.5` | Chưa có PowerPoint chung & chưa tập dượt. | Làm phần Slide kỹ thuật + thuộc bộ câu hỏi Mục 5. |
| **C (Riêng)** | 12 | Thao tác tại chỗ 10 phút | `1.5` | Chưa bấm giờ diễn tập. | Tự tay luyện 5 kịch bản ở Mục 6. |
| **Điểm cộng** | + | Chatbot AI + PR mã nguồn mở | `+1.0` | Code Gemini Proxy đã xong (`fe7a6ce`). **Chưa có PR OSS bên ngoài.** | Test live Chatbot AI + gửi 1 PR OSS thực chất trên GitHub. |

**Những phần An ĐÃ LÀM XONG (giữ nguyên, không làm lại):**
- Tên miền `https://vanan.id.vn/` HTTPS + redirect `301` chuẩn.
- Kết nối Site Kit by Google (GA4 + GSC), Rank Math SEO (`sitemap_index.xml`, `robots.txt`).
- Mobile Hero Banner đã sửa khỏi ảnh mẫu cũ.
- 6 bài SEO #01–#06 đã đăng chuẩn cấu trúc, Rank Math **81–84/100**, đủ nguồn ảnh và internal link.
- Link liên hệ nổi thật (`zalo.me/0336554428`, Facebook, Hotline).
- Commit `fe7a6ce` fix lỗi Gemini 2.5 `thinkingBudget` overflow + fallback model `gemini-2.5-flash-lite` + admin debug.

---

## 2. Lịch Trình Hành Động Chi Tiết (Chiều 19/12 -> Sáng 23/12)

### 📅 CHIỀU / TỐI 19/12 — Ưu Tiên Số 1: GSC, Chatbot AI, Bảo Mật, Tốc Độ & `robots.txt` (~2 giờ)

#### Việc 1 (10 phút) — Cấp quyền Google Search Console cho Tâm & Như
- Mở [Google Search Console](https://search.google.com/search-console) -> chọn tài sản `https://vanan.id.vn/`.
- Vào **Cài đặt (Settings) -> Người dùng và quyền (Users and permissions) -> Thêm người dùng (Add user)**.
- Nhập Gmail của **Tâm** (và **Như**) -> chọn quyền **Đầy đủ (Full)** -> **Thêm**.
- *Lý do:* Google giới hạn mỗi tài khoản chỉ bấm **Request Indexing** khoảng 10–12 URL/ngày. Chia 3 tài khoản giúp toàn bộ **20 bài SEO** được yêu cầu lập chỉ mục xong ngay trong 19–20/12.
- **Done khi nào?** Cả 3 thành viên đều mở được GSC của `vanan.id.vn`.

#### Việc 2 (10 phút) — Xác nhận Chatbot AI Antech chạy mượt & không lộ API Key
- Vào `WP Admin -> Antech Toolkit`:
  - Nếu ô **Google Gemini API Key** còn trống: lấy key miễn phí tại [Google AI Studio](https://aistudio.google.com/apikey), dán vào và bấm **Lưu cấu hình Antech Toolkit**.
  - Đảm bảo **Bật Antech AI Assistant** đang tích chọn.
- Mở **cửa sổ ẩn danh (Incognito)** -> `https://vanan.id.vn/` -> bấm `F12` chuyển sang tab **Network** -> lọc `chat`.
- Bấm nút **Hỏi AI Antech** góc phải -> gửi thử: `"Gợi ý laptop cho sinh viên CNTT dưới 25 triệu"`.
- **Kiểm tra bắt buộc:**
  1. Chatbot trả lời đầy đủ, mượt, không báo lỗi `HTTP 400/404/429` hay bị cắt cụt câu.
  2. Trong tab Network chỉ thấy request POST tới `/wp-json/antech/v1/chat`, **hoàn toàn không thấy chuỗi `AIza...` (API key)** trong request/response hay mã nguồn trang.
- Chụp **2 ảnh minh chứng** (1 ảnh chat thành công, 1 ảnh tab Network không lộ key) để đưa vào Slide Điểm cộng.
- **Done khi nào?** Chatbot trả lời chuẩn trên tab ẩn danh và đã có 2 ảnh chụp.

#### Việc 3 (30 phút) — Tăng cường bảo mật WordPress (TC 8 — Hardening)
1. **Kiểm tra mật khẩu mạnh & tài khoản:** Vào `WP Admin -> Thành viên -> Tất cả thành viên` -> xác nhận cả 3 tài khoản (An, Như, Tâm) đều không dùng username `admin` và dùng mật khẩu ≥ 16 ký tự (chữ hoa, chữ thường, số, ký tự đặc biệt).
2. **Chặn đăng nhập sai nhiều lần:**
   - Vào `Plugin -> Cài mới` -> tìm **Limit Login Attempts Reloaded** -> Cài đặt & Kích hoạt.
   - Cấu hình: Khóa IP **20 phút** sau **4 lần** đăng nhập sai liên tiếp (`Settings -> Limit Login Attempts -> Settings`).
   - *Minh chứng:* Mở tab ẩn danh thử gõ sai mật khẩu 1 lần -> chụp ảnh dòng cảnh báo còn `3 attempts remaining`.
3. **Bật Cloudflare Turnstile cho trang `/wp-login.php`:**
   - *(Lưu ý: Audit 18/12 thấy `/contact-us/` đã có Turnstile nhưng `/wp-login.php` chưa có.)*
   - Vào `Cài đặt -> Cloudflare Turnstile` (plugin **Simple Cloudflare Turnstile**) -> tích bật cho **WordPress Login Form** (và Lost Password Form) -> Lưu.
   - Mở tab ẩn danh `https://vanan.id.vn/wp-login.php` xác nhận ô xác minh Cloudflare Turnstile hiển thị rõ.
   - *(Chụp ảnh màn hình `/wp-login.php` có Turnstile!)*
4. **Tắt `xmlrpc.php`:**
   - *(Audit 18/12: `https://vanan.id.vn/xmlrpc.php` đang trả `HTTP 200`.)*
   - Chặn qua File Manager trên hosting (file `.htaccess` thư mục gốc) thêm khối:
     ```apache
     # Chan XML-RPC chong tan cong Brute-Force & Pingback
     <Files xmlrpc.php>
         Order Deny,Allow
         Deny from all
     </Files>
     ```
   - *(Hoặc dùng plugin tắt XML-RPC / quy tắc bảo mật của LiteSpeed.)*
   - Test lại bằng mở `https://vanan.id.vn/xmlrpc.php` phải trả `403 Forbidden`.
5. **Cập nhật đầy đủ:** Vào `Bảng tin -> Cập nhật (Dashboard -> Updates)` -> cập nhật WordPress Core, Astra Theme và toàn bộ Plugin lên bản mới nhất (trước 22/12 cũng kiểm tra lại 1 lần nữa).
- **Done khi nào?** `/wp-login.php` có Turnstile + Limit Login, `xmlrpc.php` bị chặn `403`, Core/Theme/Plugin đã cập nhật.

#### Việc 4 (35 phút) — Tối ưu tốc độ (xử lý HTML `884 KB` & kéo PageSpeed Mobile ≥ 75 — TC 9)
*Nguyên nhân thực tế phát hiện từ Audit 18/12:* Máy chủ chạy **LiteSpeed**, nhưng chưa bật **LiteSpeed Cache** và **Spectra** đang nhúng thẳng **555 KB CSS inline** + **Astra 119 KB inline** khiến trang chủ nặng `884 KB`!

1. **Đo mốc "TRƯỚC tối ưu" (2 phút):** Mở [PageSpeed Insights](https://pagespeed.web.dev/) -> nhập `https://vanan.id.vn/` -> ghi lại điểm **Mobile** & **Desktop** (`LCP`, `CLS`, `TBT`) + chụp ảnh màn hình gửi Tâm.
2. **Giảm ngay 555 KB inline CSS của Spectra:**
   - Vào `WP Admin -> Spectra -> Settings -> Asset Generation`.
   - Bật **File Generation = ON** -> bấm **Regenerate Assets** để Spectra tách CSS ra file tĩnh (được trình duyệt cache) thay vì nhét vào HTML mỗi lần tải.
3. **Cài & cấu hình LiteSpeed Cache (server của bạn đã là LiteSpeed!):**
   - `Plugin -> Cài mới` -> **LiteSpeed Cache** -> Cài đặt & Kích hoạt.
   - `LiteSpeed Cache -> Cache -> Cache`: bật **Enable Cache = ON**, **Cache Mobile = ON**.
   - `LiteSpeed Cache -> Page Optimization`:
     - **CSS Settings:** bật `CSS Minify = ON`, `Load CSS Asynchronously = OFF` *(tránh nhấp nháy giao diện CLS)*.
     - **JS Settings:** bật `JS Minify = ON`, `JS Defer = Deferred` *(KHÔNG bật Delay All JS tràn lan — nếu bật thì phải vào tab **Tuning -> JS Deferred/Delayed Excludes** thêm `antech-chatbot`, `wc-cart-fragments`, `jquery`)*.
     - **Tuning -> URI Excludes:** thêm `/cart/`, `/checkout/`, `/gio-hang/`, `/thanh-toan/`, `/account/`, `/tai-khoan/`.
     - **Media Settings:** bật `Lazy Load Images = ON`.
   - `LiteSpeed Cache -> Image Optimization`: bấm gửi tối ưu / chuyển sang **WebP** (hoặc kiểm tra plugin **Converter for Media** đã nén & đổi ảnh `Gemini_Generated_Image_esqdnyesqdnyesqd-scaled.png` sang WebP chưa).
4. **Xóa Cache & Test chức năng ngay sau khi bật:**
   - Bấm **LiteSpeed -> Purge All**.
   - Mở tab ẩn danh test trên điện thoại (hoặc F12 `390x844`): Giỏ hàng AJAX, nút `+`/`-`, Chatbot AI **Hỏi AI Antech**, menu Mobile đều bấm nhạy 100%, không lỗi Console JS.
- **Done khi nào?** Spectra bật File Generation, LiteSpeed Cache đang chạy (`x-litespeed-cache` hoạt động), ảnh WebP/lazy-load chạy, giỏ hàng + chatbot không lỗi.

#### Việc 5 (10 phút) — Cập nhật `robots.txt` & phối hợp sửa nhãn `-XX%`
1. **Sửa `robots.txt` qua Rank Math:**
   - Vào `WP Admin -> Rank Math SEO -> Cài đặt chung (General Settings) -> Chỉnh sửa robots.txt`.
   - Đảm bảo nội dung chuẩn:
     ```text
     User-agent: *
     Disallow: /wp-content/uploads/wc-logs/
     Disallow: /wp-content/uploads/woocommerce_transient_files/
     Disallow: /wp-content/uploads/woocommerce_uploads/
     Disallow: /*?add-to-cart=
     Disallow: /*?*add-to-cart=
     Disallow: /wp-admin/
     Disallow: /cart/
     Disallow: /checkout/
     Disallow: /account/
     Disallow: /gio-hang/
     Disallow: /thanh-toan/
     Disallow: /tai-khoan/
     Allow: /wp-admin/admin-ajax.php

     Sitemap: https://vanan.id.vn/sitemap_index.xml
     ```
   - Lưu -> mở `https://vanan.id.vn/robots.txt` xác nhận đã cập nhật.
2. **Kiểm tra hook nhãn giảm giá `-XX%` (`antech-sale-badge`):**
   - Audit 18/12 phát hiện trên `/store/` và trang chi tiết sản phẩm chưa thấy class `.antech-sale-badge` dù có 5/6 sản phẩm đang sale (Astra có thể ghi đè filter `woocommerce_sale_flash`).
   - Vào `Giao diện -> Tùy biến -> WooCommerce -> Danh mục sản phẩm (Product Catalog) -> Sale Badge` kiểm tra Astra đang chọn kiểu gì; hoặc tăng priority trong `antech-child/functions.php` từ `10` lên `99` (`add_filter( 'woocommerce_sale_flash', 'antech_custom_sale_percentage_badge', 99, 3 );`) rồi purge cache kiểm tra lại cùng Như.
3. **Review & Merge PR tối 19/12** của Như (`feat/nhu-1912-licenses`) và Tâm (`feat/tam-1912-seo-report`) trước khi đi ngủ.

---

### 📅 NGÀY 20/12 — Backup/Test Restore, Pull Request Mã Nguồn Mở & Đo PageSpeed (~2 giờ)

#### Việc 1 (30 phút) — Sao lưu UpdraftPlus & Kiểm thử Khôi phục THẬT (TC 8)
> **Bắt buộc theo Rubric:** *"có bản sao lưu và **khôi phục được**."* Phải chứng minh **Restore thành công** có ảnh chụp!

1. Cài & kích hoạt **UpdraftPlus** (`Plugin -> Cài mới -> UpdraftPlus WordPress Backup Plugin`).
2. Vào `Cài đặt -> UpdraftPlus Backups -> Settings`:
   - Lịch sao lưu: Database **Hàng ngày** (giữ 7 bản), Files **Hàng tuần** (giữ 3 bản).
   - Lưu trữ từ xa: chọn **Google Drive** -> xác thực tài khoản Drive của An -> Lưu.
3. Bấm **Backup Now** (tích cả Database + Files) -> chờ hoàn tất + xác nhận file backup đã lên Google Drive. Tải 1 bản DB dự phòng về máy cá nhân (**tuyệt đối KHÔNG đưa vào thư mục Git `d:\OSS\`!**).
4. **Kịch bản Test Restore an toàn:**
   - Tạo 1 trang nháp test tên `Trang-Test-Restore` (chỉ ở trạng thái Nháp).
   - Bấm **Backup Now** riêng Database để lưu lại mốc có `Trang-Test-Restore`.
   - Xóa hẳn trang nháp `Trang-Test-Restore` (đưa vào thùng rác và xóa vĩnh viễn).
   - Mở `UpdraftPlus -> Existing Backups` -> chọn bản backup vừa tạo -> bấm **Restore** -> tích **Database** -> xác nhận -> chờ thông báo **`Restore successful!`**.
   - **Chụp 2 ảnh minh chứng:** (1) Danh sách backup trên UpdraftPlus/Google Drive, (2) Thông báo **`Restore successful!`** và xác nhận `Trang-Test-Restore` đã quay lại!
5. Nhờ **Tâm** kiểm tra chéo (QA) xác nhận trang chủ, giỏ hàng, 20 bài SEO, Chatbot AI vẫn chạy bình thường sau Restore.
6. Điền đầy đủ thời điểm, mã bản backup, tick `[x]` và link ảnh vào **`docs/SECURITY_AND_BACKUP.md`** -> đẩy PR (xem Mục 3).

#### Việc 2 (45 phút) — Gửi 1 Pull Request Đóng Góp Thực Chất Cho Dự Án OSS (Điểm Cộng +1.0đ)
> Xem quy trình chi tiết tại `docs/OSS_CONTRIBUTION_PR.md`. **Tuyệt đối không spam typo vô nghĩa.**

1. Tìm 1 repo mã nguồn mở đang hoạt động (nhãn `good first issue`, `documentation`, `help wanted`) thuộc chủ đề WordPress / WooCommerce / Astra / Web Dev / tài liệu tiếng Việt mở.
2. Quy trình chuẩn: **Fork** repo -> `git clone` -> `git checkout -b docs/fix-...` -> sửa thực chất (sửa link hỏng, cải thiện hướng dẫn cài đặt, bổ sung bản dịch chuẩn...) -> commit chuẩn Conventional Commits -> push -> mở **Pull Request** tới repo gốc.
3. Mô tả PR rõ ràng: *Vấn đề -> Cách sửa -> Cách đã kiểm tra*.
4. Điền tên repo, **link PR công khai**, nội dung đóng góp và trạng thái (`Open` / `Merged`) vào **`docs/OSS_CONTRIBUTION_PR.md`** -> đẩy PR vào repo nhóm (xem Mục 3).

#### Việc 3 (15 phút) — Đo lại PageSpeed "SAU tối ưu" & Chốt số liệu
- Mở [PageSpeed Insights](https://pagespeed.web.dev/) đo lại `https://vanan.id.vn/` cả **Mobile** lẫn **Desktop**.
- **Mục tiêu:** Mobile **≥ 75 điểm** *(Rubric bắt buộc ≥ 50)*, Desktop **≥ 90 điểm**.
- *(Nếu Mobile vẫn < 65: kiểm tra ảnh lớn nhất LCP đã chuyển WebP chưa, giới hạn preload font Google, xem lại CSS/JS chặn render trên báo cáo Lighthouse và Purge Cache rồi đo lại.)*
- Gửi ảnh chụp + chỉ số (`Điểm`, `LCP`, `CLS`, `TBT`) trước & sau cho **Tâm** điền vào `docs/SEO_AND_SPEED_REPORT.md`.

#### Việc 4 (10 phút) — Review & Merge PR ngày 20/12
- Review & Merge PR của **Như** (`docs/nhu-2012-credits`) và **Tâm** (`docs/tam-2012-index-status`).
- Xác nhận cả 2 bạn đã xuất hiện trên tab **Insights -> Contributors** của GitHub!

---

### 📅 NGÀY 21/12 — Nhật Ký AI Thật, Slide Kỹ Thuật & Kiểm Tra Chéo 20/20 Index (~1.5 giờ)

1. **Hoàn thiện `docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md` (TC 10 — 0.5đ):** Xóa toàn bộ dòng mẫu/dự kiến, điền đủ 4 tình huống thật (xem Mục 4) -> đẩy PR (xem Mục 3).
2. **Hoàn thiện phần Slide của An** trên bộ PowerPoint/Canva/Google Slides do Tâm tạo khung (xem dàn ý chi tiết ở Mục 5).
3. **Kiểm tra chéo Google Index 20/20 bài** cùng Tâm: vào GSC `Sitemaps -> sitemap_index.xml`, kiểm tra `post-sitemap.xml` đủ 20 URL, hỗ trợ bấm **Request Indexing** nốt bài nào còn kẹt quota.

---

### 📅 NGÀY 22/12 — Chốt An Toàn Repo, Final Backup & Tổng Duyệt (~1.5 giờ)

1. **Audit lần cuối GitHub `Andrew12126/ANTech`:**
   - Kiểm tra 100% file trên GitHub **không chứa** `wp-config.php`, `.env`, `*.sql`, `*.zip`, mật khẩu, chuỗi `AIza` (API key Gemini).
   - Kiểm tra **Insights -> Contributors**: đủ mặt **3 thành viên** với commit rải đều nhiều ngày (16–22/12).
2. **Cập nhật cuối & Backup chốt:** Vào `Bảng tin -> Cập nhật` đảm bảo không còn plugin/theme chờ cập nhật; chạy **1 bản UpdraftPlus Backup chốt** trước ngày bảo vệ.
3. **Tổng duyệt cả nhóm (bấm giờ thật!):**
   - Mỗi người chạy **2–3 bài thao tác 10 phút** ở Mục 6.
   - Đọc thử toàn bộ slide và hỏi đáp chéo lẫn nhau như giảng viên chấm.
4. **Merge PR cuối cùng** của Như và Tâm; xác nhận nhánh `main` sạch sẽ, không lỗi.

---

### 📅 SÁNG 23/12 — Checklist 15 Phút Trước Giờ Bảo Vệ

- [ ] Mở sẵn các tab trình duyệt: `https://vanan.id.vn/`, `/wp-admin/`, `/sitemap_index.xml`, `/robots.txt`, GitHub repo, GSC (`site:vanan.id.vn`), GA4/Site Kit, trang Pull Request OSS, ảnh minh chứng `Restore successful!` & PageSpeed.
- [ ] Gửi 1 câu test nhanh cho **Antech AI Assistant** để chắc chắn Gemini API còn quota và phản hồi nhanh.
- [ ] Mở sẵn Terminal/VS Code trỏ vào thư mục `d:\OSS` để sẵn sàng làm bài **Thao tác 10 phút** và commit Git ngay tại chỗ.
- [ ] Chuẩn bị file PowerPoint (+ bản PDF dự phòng) ghi rõ phần phụ trách của An – Như – Tâm.

---

## 3. Quy Trình Git & Review PR Của An (0 Xung Đột, 0 Lộ Secret)

### A. Đẩy tài liệu phần của An (3 đợt PR riêng)
Mỗi đợt tạo nhánh mới từ `main`, chỉ `git add` đúng file của An:

```bash
# Đợt 1 (20/12) — Bảo mật & Test Restore
git pull origin main
git checkout -b docs/an-2012-security-backup
git add docs/SECURITY_AND_BACKUP.md
git status
git commit -m "docs(security): record login hardening, XML-RPC block and UpdraftPlus restore test"
git push -u origin docs/an-2012-security-backup
```

```bash
# Đợt 2 (20/12) — Pull Request mã nguồn mở (Điểm cộng)
git checkout main
git pull origin main
git checkout -b docs/an-2012-oss-pr
git add docs/OSS_CONTRIBUTION_PR.md
git commit -m "docs(oss): add external open source pull request link and evidence"
git push -u origin docs/an-2012-oss-pr
```

```bash
# Đợt 3 (21/12) — Nhật ký dùng AI thật
git checkout main
git pull origin main
git checkout -b docs/an-2112-ai-log
git add docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md
git commit -m "docs(ai-log): finalize Nguyen Van An real verification logs and evidence"
git push -u origin docs/an-2112-ai-log
```

*(Lưu ý: Nếu có sửa priority hook `woocommerce_sale_flash` trong `wp-content/themes/antech-child/functions.php`, đẩy trên nhánh riêng `fix/an-sale-badge` và nhớ nhắc/kiểm tra plugin zip mới trên WP Admin.)*

### B. Checklist bắt buộc trước khi bấm Merge PR của Như & Tâm
- [ ] Mở tab **Files changed** trên GitHub PR: chắc chắn **chỉ sửa đúng file phụ trách** (Như sửa `LICENSES_AND_CREDITS.md` + `ai-log-nguyen-quynh-nhu.md`; Tâm sửa `SEO_AND_SPEED_REPORT.md` + `ai-log-do-ngoc-thanh-tam.md`).
- [ ] Kiểm tra nhanh không có chuỗi `AIza`, mật khẩu, email riêng nhạy cảm, `wp-config.php`, file `.zip`/`.sql`.
- [ ] Ghi 1 dòng comment review ngắn (ví dụ: `"Đã kiểm tra nội dung & bảo mật OK, tiến hành merge."`) -> bấm **Merge pull request**.

---

## 4. Checklist Hoàn Thiện Nhật Ký Dùng AI Cá Nhân (TC 10 — 0.5đ)

Mở file `docs/AI_USAGE_LOGS/ai-log-nguyen-van-an.md` và hoàn thiện **4 lần kiểm chứng THẬT**:
- **Lần 1 (Chatbot Gemini Proxy — đã có):** Bổ sung thêm tình huống thật từ **commit `fe7a6ce` (18/12)**: ban đầu Gemini 2.5 bật *thinking budget* mặc định nên ngốn hết `maxOutputTokens`, làm câu trả lời bị rỗng/cụt -> bạn đã kiểm tra response JSON, set `'thinkingConfig' => array( 'thinkingBudget' => 0 )`, thêm fallback `gemini-2.5-flash-lite` và chế độ debug riêng cho Admin (`manage_options`).
- **Lần 2 (`.gitignore` WordPress — đã có):** Dán kèm kết quả thật của lệnh `git check-ignore -v wp-config.php` (chụp màn hình Terminal).
- **Lần 3 (Tối ưu LiteSpeed Cache — thay chữ `19/12 *(cập nhật)*`):** Cập nhật **ngày thật, điểm PageSpeed trước/sau thật**, và tên chính xác các tùy chọn/exclude bạn đã chỉnh để giỏ hàng WooCommerce và `antech-chatbot.js` không bị lỗi JS.
- **Lần 4 (thay toàn bộ `...`):** Ghi 1 lỗi AI gặp phải khi viết 1 trong 6 bài SEO kỹ thuật (#01–#06: laptop CNTT, switch cơ, SSD Gen 4/5, Thunderbolt 4/USB4, vệ sinh phím, màn hình rời) hoặc khi làm Pull Request OSS — ví dụ AI nhầm băng thông Thunderbolt 4 vs USB4 hoặc nhầm giá laptop Việt Nam — kèm cách bạn kiểm tra nguồn chính hãng và sửa lại.

---

## 5. Dàn Ý Slide Phần Của An & Bộ Câu Hỏi Vấn Đáp Tủ (TC 11 — 1.5đ)

### A. Slide An phụ trách trong file PowerPoint chung
- **Slide Kiến trúc & Custom Plugin `antech-toolkit`:** Sơ đồ 3 module (`class-antech-settings.php`, `class-antech-frontend.php`, `class-antech-ai-chatbot.php`) + luồng bảo mật REST API Proxy (`Browser -> X-WP-Nonce -> wp-json/antech/v1/chat -> wp_options -> Gemini API`).
- **Slide Hạ tầng Tên miền, DNS, HTTPS & Bảo mật/Sao lưu:** Sơ đồ bản ghi A/CNAME -> Let's Encrypt HTTPS 301 -> Limit Login + Turnstile + chặn XML-RPC -> **Ảnh chụp `Restore successful!` của UpdraftPlus**.
- **Slide Tối ưu Tốc độ & PageSpeed Insights:** So sánh **Trước vs Sau** (HTML giảm từ `884 KB`, Spectra File Generation + LiteSpeed Cache + WebP) + ảnh chụp Mobile ≥ 75 / Desktop ≥ 90.
- **Slide Điểm cộng (+1.0đ):** Demo Antech AI Assistant (ảnh chat + DevTools không lộ API key) + **ảnh Pull Request OSS trên GitHub**.

### B. Câu hỏi Vấn đáp tủ & ý trả lời ngắn gọn, chắc điểm
1. **Giải thích cách bảo mật Gemini API Key trong `antech-toolkit`?**
   - Key lưu ở server trong bảng `wp_options` qua Settings API; trình duyệt chỉ gửi POST tới endpoint nội bộ `/wp-json/antech/v1/chat` kèm header `X-WP-Nonce` (chống CSRF). Phía PHP kiểm tra nonce (`verify_chat_nonce`), làm sạch input (`sanitize_textarea_field`), giới hạn tốc độ bằng WordPress Transients (15 lượt/phút/IP) rồi mới gọi Google Gemini qua `wp_remote_post` -> client và GitHub không bao giờ thấy API key.
2. **Lỗi `thinkingBudget` bạn mới fix ở commit `fe7a6ce` là gì?**
   - Trên dòng `gemini-2.5-flash`, token suy luận nội bộ (`thought`) ăn chung hạn mức `maxOutputTokens`, dẫn tới hết token trước khi trả văn bản. Mình tắt `thinkingBudget = 0`, lọc bỏ part `thought`, tăng `maxOutputTokens = 1200`, thêm fallback model `gemini-2.5-flash-lite` và chỉ hiện `[Admin Debug]` khi tài khoản có quyền `manage_options`.
3. **Phân biệt bản ghi DNS `A` và `CNAME`, vai trò HTTPS/SSL?**
   - `A Record` trỏ tên miền (`vanan.id.vn`) về địa chỉ IPv4 của server hosting; `CNAME` trỏ tên miền phụ (`www`) sang tên miền khác. HTTPS (TLS/SSL) mã hóa dữ liệu truyền tải (mật khẩu, form, đơn hàng), xác thực danh tính máy chủ và giúp tăng điểm tin cậy SEO.
4. **Sao lưu và Khôi phục khác nhau gì? Tại sao tắt `xmlrpc.php`?**
   - Backup chỉ là tạo bản sao dự phòng (DB + Files lưu ngoài Google Drive); phải **test Restore** mới chắc chắn file không hỏng và khôi phục được thật khi sập web. Tắt `xmlrpc.php` giúp chặn tấn công brute-force khuếch đại (thử hàng trăm mật khẩu trong 1 request) và spam pingback.
5. **Tại sao không bật "Delay All JS" cho mọi script khi tối ưu PageSpeed?**
   - Delay JS trì hoãn chạy script cho tới khi người dùng tương tác, dễ làm đứt chức năng động như giỏ hàng AJAX của WooCommerce hoặc nút mở chatbot `antech-chatbot.js`. Cần **exclude** trang giỏ/thanh toán và script quan trọng, đồng thời ưu tiên giảm CSS inline (Spectra File Generation), bật Page Cache (LiteSpeed) và nén WebP.
6. **Câu hỏi lý thuyết OSS: Giấy phép GPL khác MIT/Apache-2.0 ra sao?**
   - **GPL (Copyleft mạnh):** dùng thương mại/sửa/phân phối thoải mái, nhưng nếu phân phối bản phái sinh (như theme/plugin WordPress) thì bắt buộc mở mã nguồn theo giấy phép tương thích GPL. **MIT/Apache-2.0 (Permissive):** cho phép dùng lại cả trong phần mềm đóng nguồn, chỉ cần giữ thông báo bản quyền; riêng Apache-2.0 (như Site Kit) có điều khoản cấp quyền bằng sáng chế rõ ràng.
7. **Lỡ commit API key hoặc `wp-config.php` lên GitHub thì xử lý sao?**
   - Xóa file ở commit mới là **KHÔNG đủ** vì lịch sử Git vẫn lưu! Phải: (1) thu hồi/đổi ngay API key & mật khẩu DB, (2) xóa khỏi lịch sử Git bằng `git filter-repo`/BFG và force-push, (3) đưa vào `.gitignore`.

---

## 6. Năm Bài Diễn Tập Thao Tác Tại Chỗ 10 Phút Của An (TC 12 — 1.5đ)

> *Tự bấm giờ 10 phút/bài trên máy cá nhân tối 21–22/12. Làm xong tập nói giải thích từng bước trong 1 phút!*

1. **Đổi lời chào & System Prompt của Chatbot AI (2 phút):**
   - `WP Admin -> Antech Toolkit` -> sửa ô **Lời chào mặc định** (ví dụ thêm câu *"Mình hỗ trợ cả mã giảm giá ANTECH10!"*) -> Lưu -> mở tab ẩn danh test widget + giải thích `wp_localize_script` truyền `welcome` từ `wp_options` xuống JS.
2. **Thêm/sửa 1 quy tắc trong `robots.txt` và kiểm chứng (3 phút):**
   - `Rank Math -> General Settings -> Edit robots.txt` -> thêm `Disallow: /search/` -> Lưu -> mở `https://vanan.id.vn/robots.txt` kiểm tra + giải thích `robots.txt` chỉ hướng dẫn bot, không phải bảo mật.
3. **Chèn bảng thông số kỹ thuật bằng Shortcode `[antech_specs]` (4 phút):**
   - Sửa 1 bài viết/sản phẩm -> dán:
     ```text
     [antech_specs title="Thông số nổi bật"]
     CPU | AMD Ryzen AI 7
     RAM | 32GB DDR5
     SSD | 512GB NVMe Gen 4
     [/antech_specs]
     ```
   - Lưu & xem trước ngoài trang + mở `class-antech-frontend.php` giải thích cách `add_shortcode`, `explode('|', $line, 2)` và `esc_html()` chống XSS hoạt động.
4. **Sửa nhanh 1 dòng trên GitHub bằng nhánh riêng & mở Pull Request (5 phút):**
   - Terminal: `git checkout main && git pull origin main && git checkout -b fix/demo-live-an` -> sửa 1 dòng trong `README.md` -> `git add README.md && git commit -m "docs: live demo update" && git push -u origin fix/demo-live-an` -> mở PR trên GitHub & giải thích luồng Branch -> PR -> Merge.
5. **Purge Cache LiteSpeed + Kiểm tra Network không lộ API key (3 phút):**
   - Thay 1 thông số hiển thị (hoặc CSS) -> giải thích vì sao phải bấm **Purge All** trên LiteSpeed Cache -> mở tab ẩn danh `F12 -> Network`, gửi 1 câu hỏi cho Chatbot AI và chỉ ra request tới `/wp-json/antech/v1/chat` không hề lộ API key.
