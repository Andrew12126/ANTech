# Hướng Dẫn Công Việc Tối Nay (17/12) — Nguyễn Quỳnh Như & Đỗ Ngọc Thanh Tâm

- **Website nhóm:** [https://vanan.id.vn/](https://vanan.id.vn/)
- **Trang quản trị WordPress:** `https://vanan.id.vn/wp-admin/`
- **GitHub Repo nhóm:** [https://github.com/Andrew12126/ANTech](https://github.com/Andrew12126/ANTech)
- **Mục tiêu tối nay:** Hoàn tất giao diện Mobile, chức năng bán hàng WooCommerce, xuất bản bài SEO đúng chuẩn Rank Math (≥ 80đ), gửi Google Index và mỗi bạn có ít nhất 1 commit sạch trên GitHub.

---

## PHẦN 1: THIẾT LẬP CHUNG CHO CẢ 2 BẠN (LÀM TRONG 5 PHÚT ĐẦU)

1. **Đăng nhập WordPress:**
   * Mở link `https://vanan.id.vn/wp-admin/` trên trình duyệt máy tính (Chrome hoặc Edge), đăng nhập bằng tài khoản riêng anh An đã gửi.
2. **Tham gia GitHub Repo & lấy code về máy (nếu chưa làm):**
   * Mở email kiểm tra thư mời vào repo `Andrew12126/ANTech` -> bấm **Accept invitation**.
   * Mở Terminal / Git Bash tại thư mục làm việc trên máy (ví dụ `D:\`) và chạy:
     ```bash
     git clone https://github.com/Andrew12126/ANTech.git
     cd ANTech
     git config user.name "Ho Ten Cua Ban"
     git config user.email "email-github-cua-ban@gmail.com"
     ```
   * **Quy tắc tránh xung đột Git (BẮT BUỘC):** Trước khi sửa file tài liệu trên máy, luôn chạy `git pull origin main`, tạo nhánh riêng (`git checkout -b feat/nhu-1712` hoặc `feat/tam-1712`), **chỉ sửa đúng file mình phụ trách**, tuyệt đối không tự ý đưa mật khẩu hay file `.zip`/`.sql` lên Git.
3. **Mở bảng Google Sheets tiến độ:** Cập nhật trạng thái sang `Đang làm` / `Hoàn thành` ngay khi làm xong từng đầu việc.

---

## PHẦN 2: HƯỚNG DẪN CHI TIẾT CHO NGUYỄN QUỲNH NHƯ
*(Phụ trách: UI/UX Mobile, WooCommerce, Form liên hệ, 7 bài SEO #07–#13 & Bảng Giấy phép/Nguồn ảnh)*

### Bước 1: Sửa 3 điểm giao diện & chức năng trên `vanan.id.vn` (25–30 phút)

1. **Sửa lỗi ảnh nền Mobile ở Banner đầu trang chủ (`Cyber deal!`):**
   * *Vấn đề:* Hiện trên máy tính hiển thị 6 laptop tối rất đẹp, nhưng khi xem trên điện thoại (`390px`) vẫn còn dính **ảnh người đeo kính râm** của mẫu cũ ở góc dưới phải.
   * *Cách sửa:* Vào `Trang -> Tất cả trang -> Home (Trang chủ) -> Sửa` -> chọn khối Container chứa tiêu đề `Cyber deal!` -> chuyển chế độ xem sang biểu tượng **Điện thoại (Mobile)** ở thanh công cụ phía trên -> vào phần **Kiểu (Style) -> Nền (Background)** đổi sang dùng đúng ảnh laptop tối (hoặc chọn nền màu tối `#0f172a`) -> bấm **Cập nhật (Update)**.
   * *Kiểm tra lại:* Mở `https://vanan.id.vn/` trên điện thoại (hoặc bấm `F12` chế độ Mobile) xác nhận hết ảnh cũ, chữ đọc rõ, không bị tràn ngang.

2. **Dọn trang mẫu thừa để Sitemap sạch:**
   * Vào `Trang -> Tất cả trang`: tìm trang **`Trang mẫu`** (`trang-mau`) chuyển vào Thùng rác.
   * Kiểm tra xem cửa hàng đang dùng bộ trang tiếng Việt (`cua-hang`, `gio-hang`, `thanh-toan`, `tai-khoan`) hay bộ trang tiếng Anh (`store`, `cart`, `checkout`, `account`) tại `WooCommerce -> Cài đặt -> Nâng cao (Advanced)`. Bộ nào **không dùng** thì chuyển về **Bản nháp (Draft)** để tránh bị trùng trang trên Google.
   * Vào trang **`Liên hệ`** (`contact-us`): kiểm tra biểu mẫu **SureForms** đã hiển thị và thử gửi 1 tin nhắn test thành công.

3. **Thiết lập WooCommerce đạt trọn Tiêu chí 2 (1.0đ):**
   * **Bật ≥ 2 phương thức thanh toán chế độ thử:** Vào `WooCommerce -> Cài đặt -> Thanh toán (Payments)`:
     1. Bật **Trả tiền mặt khi nhận hàng (COD)**.
     2. Bật **Chuyển khoản ngân hàng (BACS)** — điền thông tin tài khoản giả lập và ghi chú rõ *"Chế độ thử nghiệm học thuật — không chuyển tiền thật"*.
     3. *(Khuyên làm thêm)* Nếu dùng **WooPayments**, vào mục cài đặt bật **Test Mode (Chế độ thử nghiệm)**.
   * **Tạo 2 mã giảm giá (Coupons):** Vào `Tiếp thị -> Mã ưu đãi -> Thêm mã ưu đãi`:
     * Mã 1: `ANTECH10` — Giảm theo phần trăm (`10%`) cho giỏ hàng.
     * Mã 2: `OSS2026` — Giảm cố định (`50000`₫) cho đơn từ `300000`₫.
   * **Tạo hiệu ứng `-XX%` & Bảng thông số sản phẩm:** Vào sửa 2–3 sản phẩm laptop đang có (`Sản phẩm -> Tất cả sản phẩm`), điền thêm **Giá khuyến mãi** nhỏ hơn Giá thường (plugin `antech-child` sẽ tự động hiện huy hiệu `-10%`, `-15%` ngoài trang chủ), và chèn thêm bảng thông số chuẩn bằng shortcode ở phần mô tả sản phẩm:
     ```text
     [antech_specs title="Thông số kỹ thuật nổi bật"]
     CPU | AMD Ryzen AI 7 / Intel Core Ultra
     RAM | 16GB LPDDR5x
     Ổ cứng | 512GB SSD NVMe PCIe Gen 4
     Màn hình | 15.3" 2.5K OLED 165Hz
     Bảo hành | 12 tháng chính hãng tại Antech
     [/antech_specs]
     ```
   * **Test đặt hàng thử:** Tự thêm 1 laptop vào giỏ, nhập mã `ANTECH10` và đặt thử 1 đơn bằng COD xem có chạy mượt tới trang cảm ơn không.

### Bước 2: Viết & đăng 7 bài viết SEO phần của Như (#07 – #13) (60–75 phút)

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 7 | Top 5 bàn phím cơ layout 75% đáng mua nhất cho góc làm việc gọn gàng | Đánh giá sản phẩm | `bàn phím cơ layout 75%` |
| 8 | Đánh giá chi tiết chuột công thái học không dây: Có giúp giảm đau cổ tay? | Đánh giá sản phẩm | `chuột công thái học không dây` |
| 9 | Chọn tai nghe chống ồn chủ động (ANC) cho học tập và làm việc từ xa | Tư vấn mua | `tai nghe chống ồn ANC` |
| 10 | Cách chọn Hub chuyển đổi Type-C không bị nóng và sụt nguồn | Tư vấn mua | `hub chuyển đổi Type-C` |
| 11 | Setup góc học tập tối giản (Minimalist Desk) dưới 3 triệu đồng cho sinh viên | Góc Setup | `setup góc học tập tối giản` |
| 12 | So sánh sạc nhanh GaN 65W và 100W: Loại nào phù hợp với laptop? | Đánh giá sản phẩm | `sạc nhanh GaN 65W và 100W` |
| 13 | Nên mua đèn treo màn hình (Lightbar) hay đèn bàn truyền thống? | Góc Setup | `đèn treo màn hình lightbar` |

*(Ghi chú: Nếu chưa có danh mục `Góc Setup`, bạn vào `Bài viết -> Danh mục` tạo thêm `Góc Setup` hoặc chọn `Tư vấn mua` / `Đánh giá sản phẩm` đều được.)*

### Bước 3: Cập nhật nguồn ảnh & Commit GitHub cuối buổi (10 phút)
1. Ghi lại link nguồn ảnh bạn dùng trong sản phẩm và 7 bài viết vào bảng ở file `docs/LICENSES_AND_CREDITS.md`.
2. Nếu lúc viết bài hoặc làm giao diện bạn nhờ AI hỗ trợ và phát hiện AI nói sai/thiếu chỗ nào -> ghi thêm vào file `docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md`.
3. Đẩy commit lên nhánh riêng của Như:
   ```bash
   git checkout -b feat/nhu-1712
   git add docs/LICENSES_AND_CREDITS.md docs/AI_USAGE_LOGS/ai-log-nguyen-quynh-nhu.md
   git commit -m "docs(nhu): update image credits and AI usage log for 17/12"
   git push -u origin feat/nhu-1712
   ```
   Sau đó lên GitHub bấm **Compare & pull request** gửi anh An duyệt.

---

## PHẦN 3: HƯỚNG DẪN CHI TIẾT CHO ĐỖ NGỌC THANH TÂM
*(Phụ trách: 7 bài SEO #14–#20, Chuẩn hóa SEO 20 bài, Google Search Console Indexing & QA)*

### Bước 1: Viết & đăng 7 bài viết SEO phần của Tâm (#14 – #20) (60–75 phút)

| STT | Tiêu đề bài viết | Danh mục | Từ khóa chính (Focus Keyword) |
| :-: | :--- | :--- | :--- |
| 14 | 10 phím tắt Windows 11 giúp sinh viên làm việc nhanh gấp đôi | Thủ thuật công nghệ | `phím tắt Windows 11` |
| 15 | Cách kiểm tra pin laptop và mẹo kéo dài tuổi thọ pin chuẩn kỹ thuật | Thủ thuật công nghệ | `cách kiểm tra pin laptop` |
| 16 | RAM 16GB có còn đủ dùng năm 2026 hay cần nâng cấp lên 32GB? | Kiến thức phần cứng | `RAM 16GB hay 32GB` |
| 17 | Hướng dẫn tối ưu tốc độ mạng Wi-Fi 6 tại phòng trọ và ký túc xá | Thủ thuật công nghệ | `tối ưu mạng Wi-Fi 6` |
| 18 | Màn hình tần số quét 60Hz, 120Hz và 144Hz: Khác biệt thực tế khi sử dụng | Kiến thức phần cứng | `màn hình 60Hz 120Hz 144Hz` |
| 19 | Hướng dẫn sao lưu dữ liệu học tập an toàn theo quy tắc 3-2-1 | Thủ thuật công nghệ | `quy tắc sao lưu 3-2-1` |
| 20 | Công nghệ AI trên laptop hiện đại (NPU) giúp ích gì cho sinh viên? | Tin tức công nghệ | `laptop AI NPU cho sinh viên` |

### Bước 2: Kiểm duyệt chất lượng toàn bộ 20 bài của nhóm (15 phút)
Vào `Bài viết -> Tất cả bài viết` trên WP Admin kiểm tra lần lượt các bài của An, Như và Tâm đã đăng:
* Đảm bảo bài mẫu **`Chào mọi người!`** (`chao-moi-nguoi`) đã bị xóa.
* Cột điểm **Rank Math SEO** của từng bài phải đạt **≥ 80/100 (màu xanh lá)**. Nếu bài nào đang vàng/đỏ -> bấm vào sửa lại phần Focus Keyword / Meta Description / thêm thẻ H2 hoặc `alt` ảnh cho lên xanh.
* Mở xem thử 1 bài bất kỳ ngoài trang web: kiểm tra đã hiện khối **"Bài viết liên quan từ Antech"** ở cuối bài chưa, và thử gõ từ khóa vào thanh tìm kiếm trên web xem có tìm ra bài viết không.

### Bước 3: Bấm "Yêu cầu lập chỉ mục" trên Google Search Console (15 phút — CỰC KỲ QUAN TRỌNG)
*Để 100% bài viết kịp Index lên Google trước ngày báo cáo 23/12:*
1. Mở [Google Search Console](https://search.google.com/search-console) (đăng nhập tài khoản Google được chia sẻ quyền hoặc tài khoản chung đã nối Site Kit) -> chọn `https://vanan.id.vn/`.
2. Copy **URL của từng bài viết** đã đăng (từ bài #01 đến #20).
3. Dán vào ô **Kiểm tra mọi URL trong "https://vanan.id.vn/"** trên thanh tìm kiếm trên cùng -> nhấn `Enter`.
4. Bấm nút **Yêu cầu lập chỉ mục (Request Indexing)** -> chờ 30–60 giây báo *"Đã gửi yêu cầu lập chỉ mục"* -> chuyển sang bài tiếp theo.
   *(Lưu ý: Search Console có giới hạn số lần bấm Request Indexing mỗi ngày/tài khoản, nếu bấm tới ngưỡng thì ưu tiên các bài đăng trước hôm nay, phần còn lại bấm tiếp vào sáng 18/12 — kết hợp `sitemap_index.xml` Google vẫn tự vào crawl dần.)*

### Bước 4: Cập nhật tiến độ SEO & Commit GitHub cuối buổi (10 phút)
1. Điền đường link thực tế, điểm Rank Math và trạng thái Index của các bài đã đăng vào bảng trong `docs/SEO_AND_SPEED_REPORT.md` (và trên Google Sheets).
2. Ghi lại tối thiểu 1–2 lần tự kiểm tra & sửa lỗi khi dùng AI viết bài vào `docs/AI_USAGE_LOGS/ai-log-do-ngoc-thanh-tam.md`.
3. Đẩy commit lên nhánh riêng của Tâm:
   ```bash
   git checkout -b feat/tam-1712
   git add docs/SEO_AND_SPEED_REPORT.md docs/AI_USAGE_LOGS/ai-log-do-ngoc-thanh-tam.md
   git commit -m "docs(tam): update 20 SEO articles status and GSC indexing progress"
   git push -u origin feat/tam-1712
   ```
   Sau đó lên GitHub bấm **Compare & pull request** gửi anh An duyệt.

---

## PHẦN 4: CHECKLIST VIẾT BÀI CHUẨN SEO (DÙNG CHUNG CHO CẢ 3 BẠN)

Để bài nào cũng **xanh Rank Math ≥ 80/100** và **không bị trừ điểm Rubric**:
1. **Tiêu đề & URL (Permalink):** Đều chứa **Từ khóa chính**; URL viết ngắn gọn không dấu (ví dụ: `/ram-16gb-hay-32gb/`).
2. **Mô tả ngắn (Meta Description trong Rank Math -> Edit Snippet):** Dài khoảng 140–155 ký tự, có chứa Từ khóa chính.
3. **Bố cục bài viết:** Dài tối thiểu **600–900 chữ**, chia thành 3–5 thẻ tiêu đề **H2** rõ ràng (trong đó có ít nhất 1 thẻ H2 chứa từ khóa chính). Từ khóa chính xuất hiện tự nhiên ngay trong đoạn mở đầu.
4. **Hình ảnh:** Ảnh đại diện + 1–2 ảnh trong bài lấy từ nguồn hợp lệ (**tự chụp, Unsplash, Pexels, Pixabay**), nén dung lượng nhỏ (< 150KB), điền **Văn bản thay thế (`alt`)** có từ khóa, và **ghi dòng nguồn ảnh ở cuối bài**.
5. **Kiểm chứng thực tế (Fact-check):** Nếu nhờ AI lên dàn ý/viết nháp, **bắt buộc đọc lại từng con số, giá bán, tên linh kiện**, sửa lại chỗ sai — **không copy nguyên văn AI bịa thông số**.
6. **Liên kết nội bộ:** Gắn ít nhất **2 link** trỏ về sản phẩm hoặc bài viết liên quan trên `vanan.id.vn`.
