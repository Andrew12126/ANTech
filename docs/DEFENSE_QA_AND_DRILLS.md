# Sổ Tay Ôn Thi Vấn Đáp & Luyện Tập Thao Tác 10 Phút (Tiêu chí 11 & 12 — 3.0đ)

> **Cảnh báo từ Rubric:** *Phần C (3.5đ) chấm riêng từng sinh viên. "Được dùng AI ở mọi phần, nhưng phần nào SV không giải thích được thì không tính điểm phần đó."*

---

## Phần 1: Ngân Hàng Câu Hỏi Lý Thuyết OSS Bắt Buộc Nắm Vững (Tiêu chí 11 — 1.5đ)

### 1. Giấy phép Mã nguồn mở (Open Source Licenses)
- **GPL (GNU General Public License — Copyleft):** WordPress Core, Astra, WooCommerce, `antech-child`, `antech-toolkit` dùng GPLv2+/GPLv3. Điểm mấu chốt: được quyền dùng thương mại, sửa đổi, phân phối, **nhưng nếu phân phối sản phẩm phái sinh thì phải giữ giấy phép tương thích GPL và mở mã nguồn**.
- **MIT / Apache-2.0 (Permissive):** Thoáng hơn GPL (Site Kit by Google dùng Apache-2.0). Cho phép dùng lại trong cả phần mềm đóng nguồn, miễn giữ thông báo bản quyền và giấy phép; Apache-2.0 còn có điều khoản cấp quyền bằng sáng chế rõ ràng.
- **Tại sao không được dùng bản bẻ khóa (Nulled)?** Vi phạm bản quyền/giấy phép, thường bị chèn mã độc (backdoor, spam SEO, đánh cắp dữ liệu admin), không nhận được bản vá bảo mật và bị trừ thẳng 1 điểm trong Rubric.

### 2. Git & GitHub Workflow
- **Vai trò của `.gitignore`:** Chỉ định các file/thư mục Git không theo dõi (đặc biệt `wp-config.php`, `.env`, `*.sql`, `wp-content/uploads/`) để tránh lộ mật khẩu database/API key và tránh làm nặng repo.
- **Branch & Pull Request (PR):** Mỗi thành viên tạo nhánh riêng (`feat/ten-tinh-nang`), commit nhỏ có ý nghĩa, mở PR để người khác review trước khi merge vào `main` — giúp lịch sử commit minh bạch và tránh xung đột code.
- **Xử lý khi lỡ commit nhầm mật khẩu/API key:** Không chỉ xóa ở commit sau (vì lịch sử Git vẫn còn!), mà phải **thu hồi/đổi ngay mật khẩu & API key đó**, sau đó làm sạch lịch sử Git (`git filter-repo` / BFG) và thêm vào `.gitignore`.

### 3. Tên miền, DNS & HTTPS/SSL
- **DNS (Domain Name System):** Hệ thống phân giải tên miền dễ nhớ (`vanan.id.vn`) sang địa chỉ IP máy chủ hosting.
  - Bản ghi **A Record:** trỏ tên miền tới địa chỉ IPv4 của server.
  - Bản ghi **CNAME Record:** trỏ tên miền phụ (ví dụ `www.vanan.id.vn`) sang một tên miền khác (`vanan.id.vn`).
- **HTTPS & SSL/TLS:** Mã hóa dữ liệu truyền giữa trình duyệt người dùng và máy chủ (bảo vệ mật khẩu đăng nhập, form liên hệ, thông tin đơn hàng), xác thực danh tính máy chủ qua chứng chỉ số (Let's Encrypt), đồng thời là yếu tố xếp hạng SEO của Google.

### 4. Kiến trúc WordPress, Child Theme & Custom Plugin
- **Tại sao phải dùng Child Theme (`antech-child`) thay vì sửa trực tiếp Parent Theme (`Astra`)?**
  - Nếu sửa trực tiếp vào Parent Theme, toàn bộ code chỉnh sửa sẽ bị **ghi đè và mất trắng** mỗi khi Parent Theme cập nhật phiên bản mới. Child Theme kế thừa toàn bộ giao diện/tính năng của Parent Theme và chỉ ghi đè các phần tùy biến một cách an toàn.
- **WordPress Hooks (`add_action` vs `add_filter`):**
  - `add_action`: chèn thêm hành động tại một thời điểm cụ thể (ví dụ `wp_enqueue_scripts` để nạp CSS/JS, `woocommerce_after_add_to_cart_form` để in khung cam kết bảo hành).
  - `add_filter`: nhận dữ liệu, biến đổi rồi **trả về (`return`)** dữ liệu mới (ví dụ `woocommerce_sale_flash` để đổi chữ "Sale!" thành `-20%`, `the_content` để nối thêm khung bài viết liên quan).
- **Bảo mật API Key trong `antech-toolkit`:** API key Gemini được lưu trong `wp_options` ở server, frontend chỉ gọi tới endpoint nội bộ `/wp-json/antech/v1/chat` kèm `X-WP-Nonce`; phía PHP mới đọc key và gọi Google Gemini qua `wp_remote_post` -> trình duyệt người dùng và GitHub hoàn toàn không bao giờ thấy API key.

### 5. SEO (`sitemap.xml`, `robots.txt`, Indexing) & Tốc độ
- **`sitemap_index.xml`:** Bản đồ danh sách URL giúp Googlebot phát hiện và index nhanh bài viết/sản phẩm mới.
- **`robots.txt`:** Hướng dẫn bot được phép/không nên crawl đường dẫn nào (`/wp-admin/`, `/cart/`, `/checkout/`), **không phải** công cụ bảo mật.
- **Core Web Vitals / PageSpeed:** LCP (tốc độ hiện nội dung lớn nhất), CLS (độ dịch chuyển bố cục), TBT/INP (độ phản hồi). Cải thiện bằng theme nhẹ (Astra), nén ảnh (Smush/WebP) + lazy-load, Page Cache và hạn chế plugin thừa.

---

## Phần 2: Câu Hỏi Trọng Tâm Theo Vai Trò Từng Thành Viên

- **Nguyễn Văn An:** Giải thích cấu trúc `antech-toolkit` (`register_rest_route`, `wp_options`, nonce, `wp_remote_post`), cách chặn brute-force, quy trình test Backup/Restore trên UpdraftPlus, cách kéo Mobile PageSpeed lên ≥ 75 và nội dung Pull Request OSS.
- **Nguyễn Quỳnh Như:** Giải thích cách `antech-child` kế thừa Astra (`Template: astra`, `wp_enqueue_style`), giải thích 3 hook trong `functions.php`, cách cấu hình 2 phương thức thanh toán thử + Coupon trong WooCommerce, và phân biệt giấy phép GPL / Apache / Unsplash trong `LICENSES_AND_CREDITS.md`.
- **Đỗ Ngọc Thanh Tâm:** Giải thích quy trình viết & fact-check 20 bài SEO (tránh lỗi AI bịa), cách chấm điểm Rank Math, cách kiểm tra `sitemap_index.xml` / `robots.txt`, quy trình Request Indexing trên Google Search Console và kiểm chứng `site:vanan.id.vn`.

---

## Phần 3: 10 Kịch Bản Luyện Tập "Thao Tác Tại Chỗ 10 Phút" (Tiêu chí 12 — 1.5đ)

> **Cả 3 thành viên phải tự tay diễn tập tối thiểu 4 kịch bản dưới đây vào ngày 21–22/12 (bấm giờ 10 phút/bài):**

1. **Sửa màu chủ đạo thương hiệu:** Đổi biến `--antech-primary` trong `antech-child/style.css`, cập nhật lên site và commit + push lên GitHub.
2. **Sửa nội dung khung cam kết bảo hành sản phẩm:** Chỉnh hàm `antech_product_warranty_box()` trong `antech-child/functions.php` (ví dụ đổi "Đổi mới 15 ngày" thành "Đổi mới 30 ngày").
3. **Thay đổi số lượng bài viết liên quan:** Sửa `'posts_per_page' => 3` thành `4` trong hàm `antech_append_related_posts()` ở `antech-child/functions.php`.
4. **Thêm 1 mã giảm giá mới trong WooCommerce:** Tạo mã `DEMO20` giảm 20% có ngày hết hạn và test áp dụng ngay trong Giỏ hàng.
5. **Tạo nhanh 1 chuyên mục & thêm vào Menu chính:** Tạo chuyên mục mới, gắn vào Menu và kiểm tra hiển thị trên cả Desktop lẫn Mobile.
6. **Cập nhật lời chào Chatbot AI:** Vào `WP Admin -> Antech Toolkit`, sửa lời chào / System Prompt của **Antech AI Assistant** và test hỏi trực tiếp ngoài trang chủ.
7. **Chèn bảng thông số bằng Shortcode:** Dùng `[antech_specs]` vào 1 bài viết/sản phẩm và giải thích cách `add_shortcode` xử lý dữ liệu.
8. **Chỉnh sửa `robots.txt` qua Rank Math:** Thêm 1 quy tắc `Disallow` thử nghiệm (ví dụ `/search/`) và mở `https://vanan.id.vn/robots.txt` kiểm tra.
9. **Tạo nhánh Git, sửa `README.md` và mở Pull Request:** Chạy `git checkout -b fix/demo-live`, sửa 1 dòng mô tả, `git commit`, `git push` và tạo PR ngay trên GitHub.
10. **Kiểm tra & kích hoạt lại bảo mật/cache:** Xóa cache toàn site (Purge All) sau khi sửa CSS và giải thích lý do phải xóa cache để thấy thay đổi ngay.
