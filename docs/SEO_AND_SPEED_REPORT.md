# Báo Cáo SEO, Google Indexing & Tối Ưu Tốc Độ (Tiêu chí 3 & 9)

**Người phụ trách chính:** Đỗ Ngọc Thanh Tâm (SEO & 20 bài viết, GSC Indexing) & Nguyễn Văn An (Site Kit, Cache/WebP, PageSpeed)  
**Website:** [https://vanan.id.vn/](https://vanan.id.vn/)

---

## 1. Vai trò của Sitemap & `robots.txt` (Kiến thức bắt buộc khi Vấn đáp)

### A. XML Sitemap (`https://vanan.id.vn/sitemap_index.xml`)
- **Định nghĩa:** Bản đồ danh sách tất cả các URL quan trọng (bài viết, sản phẩm, chuyên mục, trang tĩnh) cùng thời điểm cập nhật gần nhất (`lastmod`).
- **Vai trò:** Giúp Googlebot khám phá nhanh các trang mới/mới cập nhật, đặc biệt quan trọng với tên miền mới như `vanan.id.vn` để **20 bài viết SEO được index kịp trước ngày 23/12**.
- **Cách tạo:** Tự động sinh bởi plugin mã nguồn mở **Rank Math SEO** và đã gửi (Submit) trực tiếp trong **Google Search Console -> Sitemaps**.

### B. Tệp `robots.txt` (`https://vanan.id.vn/robots.txt`)
- **Định nghĩa:** Tệp quy tắc đặt ở thư mục gốc website để hướng dẫn công cụ tìm kiếm (bot) khu vực nào được phép thu thập dữ liệu (`Allow`) và khu vực nào nên bỏ qua (`Disallow`).
- **Vai trò:** Tiết kiệm ngân sách thu thập dữ liệu (Crawl Budget), tránh bot index các trang quản trị/giỏ hàng/thanh toán không có giá trị SEO, đồng thời khai báo đường dẫn Sitemap.
- **Cấu hình chuẩn áp dụng cho Antech:**
  ```text
  User-agent: *
  Disallow: /wp-admin/
  Disallow: /cart/
  Disallow: /checkout/
  Disallow: /my-account/
  Allow: /wp-admin/admin-ajax.php

  Sitemap: https://vanan.id.vn/sitemap_index.xml
  ```
- **Lưu ý quan trọng khi trả lời vấn đáp:** `robots.txt` **không phải công cụ bảo mật** (chỉ mang tính hướng dẫn cho bot tuân thủ chuẩn) và **không dùng để ẩn trang nhạy cảm** — muốn chặn index triệt để phải dùng thẻ `noindex` hoặc xác thực mật khẩu.

---

## 2. Kế hoạch 20 Bài Viết Chuẩn SEO & Theo Dõi Google Index (Tiêu chí 3 — 1.0đ)

> **Tiêu chuẩn bắt buộc cho cả 20 bài:**
> 1. Điểm SEO trên **Rank Math ≥ 80/100** (màu xanh lá): có từ khóa chính ở Tiêu đề H1, Meta Description, đoạn mở đầu, ít nhất 1 thẻ H2 và thuộc tính `alt` ảnh.
> 2. **Đã kiểm chứng thông tin (Fact-check):** Không copy nguyên văn AI viết sai thông số kỹ thuật, giá bán hoặc bịa nguồn.
> 3. **Hình ảnh hợp lệ:** Ảnh tự chụp hoặc ảnh miễn phí có ghi nguồn cuối bài & trong `docs/LICENSES_AND_CREDITS.md`.
> 4. **Internal Links:** Mỗi bài có ít nhất 2 liên kết nội bộ tới bài liên quan hoặc sản phẩm Antech.
> 5. **Google Index:** Kiểm tra bằng lệnh `site:vanan.id.vn/<slug>` và công cụ **URL Inspection** trong Google Search Console.

| STT | Tiêu đề bài viết & URL thực tế | Chuyên mục | Từ khóa chính | Người viết | Hạn đăng | Điểm Rank Math | Google Index |
| :-: | :--- | :--- | :--- | :--- | :-: | :-: | :-: |
| 1 | [Hướng dẫn chọn mua laptop sinh viên CNTT năm 2026 chuẩn kỹ thuật](https://vanan.id.vn/laptop-sinh-vien-cntt-2026/) | Tư vấn mua | laptop sinh viên CNTT | Nguyễn Văn An | 18/12 | ≥ 80/100 | [ ] |
| 2 | [So sánh switch bàn phím cơ Red, Brown và Blue: Chọn loại nào gõ code?](https://vanan.id.vn/so-sanh-switch-ban-phim-co/) | Kiến thức phần cứng | so sánh switch bàn phím cơ | Nguyễn Văn An | 18/12 | **84/100** | [ ] |
| 3 | [SSD NVMe Gen 4 và Gen 5 khác nhau gì? Có đáng nâng cấp năm 2026?](https://vanan.id.vn/ssd-nvme-gen-4-va-gen-5/) | Kiến thức phần cứng | SSD NVMe Gen 4 và Gen 5 | Nguyễn Văn An | 18/12 | **84/100** | [ ] |
| 4 | [USB-C, Thunderbolt 4 và USB4 khác gì nhau? Giải thích dễ hiểu](https://vanan.id.vn/thunderbolt-4-va-usb4/) | Kiến thức phần cứng | Thunderbolt 4 và USB4 | Nguyễn Văn An | 18/12 | **81/100** | [ ] |
| 5 | [Cách vệ sinh bàn phím cơ tại nhà sạch như mới trong 15 phút](https://vanan.id.vn/ve-sinh-ban-phim-co/) | Thủ thuật công nghệ | vệ sinh bàn phím cơ | Nguyễn Văn An | 18/12 | **84/100** | [ ] |
| 6 | [6 lý do nên dùng màn hình rời cho lập trình viên & cách chọn chuẩn 2026](https://vanan.id.vn/man-hinh-roi-cho-lap-trinh-vien/) | Tư vấn mua | màn hình rời cho lập trình viên | Nguyễn Văn An | 18/12 | **84/100** | [ ] |
| 7 | [Top 5 bàn phím cơ layout 75% đáng mua nhất cho góc làm việc gọn gàng](https://vanan.id.vn/top-5-ban-phim-co-layout-75-dang-mua-nhat-cho-goc-lam-viec-gon-gang/) | Đánh giá sản phẩm | bàn phím cơ layout 75% | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 8 | [Đánh giá chi tiết chuột công thái học không dây: Có giúp giảm đau cổ tay?](https://vanan.id.vn/danh-gia-chi-tiet-chuot-cong-thai-hoc-khong-day-co-giup-giam-dau-co-tay/) | Đánh giá sản phẩm | chuột công thái học không dây | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 9 | [Chọn tai nghe chống ồn chủ động (ANC) cho học tập và làm việc từ xa](https://vanan.id.vn/tai-nghe-chong-on-anc-cach-chon-tot-nhat-cho-hoc-tap/) | Tư vấn mua | tai nghe chống ồn ANC | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 10 | [Cách chọn Hub chuyển đổi Type-C không bị nóng và sụt nguồn](https://vanan.id.vn/hub-chuyen-doi-type-c-cach-chon-tranh-nong-sut-nguon/) | Tư vấn mua | hub chuyển đổi Type-C | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 11 | [Setup góc học tập tối giản (Minimalist Desk) dưới 3 triệu đồng cho sinh viên](https://vanan.id.vn/setup-goc-hoc-tap-toi-gian-minimalist-desk-duoi-3-trieu-dong-cho-sinh-vien/) | Tư vấn mua | setup góc học tập tối giản | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 12 | [So sánh sạc nhanh GaN 65W và 100W: Loại nào phù hợp với laptop?](https://vanan.id.vn/so-sanh-sac-nhanh-gan-65w-va-100w-cho-laptop/) | Đánh giá sản phẩm | sạc nhanh GaN 65W và 100W | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 13 | [Nên mua đèn treo màn hình (Lightbar) hay đèn bàn truyền thống?](https://vanan.id.vn/nen-mua-den-treo-man-hinh-hay-den-ban-truyen-thong/) | Tư vấn mua | đèn treo màn hình lightbar | Nguyễn Quỳnh Như | 18/12 | .../100 | [ ] |
| 14 | [10 phím tắt Windows 11 giúp sinh viên làm việc nhanh gấp đôi](https://vanan.id.vn/phim-tat-windows-11-cho-sinh-vien/) | Thủ thuật công nghệ | phím tắt Windows 11 | Đỗ Ngọc Thanh Tâm | 18/12 | .../100 | [ ] |
| 15 | [Cách kiểm tra pin laptop và mẹo kéo dài tuổi thọ pin chuẩn kỹ thuật](https://vanan.id.vn/cach-kiem-tra-pin-laptop-va-meo-keo-dai-tuoi-tho/) | Thủ thuật công nghệ | cách kiểm tra pin laptop | Đỗ Ngọc Thanh Tâm | 18/12 | .../100 | [ ] |
| 16 | RAM 16GB có còn đủ dùng năm 2026 hay cần nâng cấp lên 32GB? | Kiến thức phần cứng | RAM 16GB hay 32GB | Đỗ Ngọc Thanh Tâm | 14/12 | .../100 | [ ] |
| 17 | Hướng dẫn tối ưu tốc độ mạng Wi-Fi 6 tại phòng trọ và ký túc xá | Thủ thuật công nghệ | tối ưu mạng Wi-Fi 6 | Đỗ Ngọc Thanh Tâm | 15/12 | .../100 | [ ] |
| 18 | Màn hình tần số quét 60Hz, 120Hz và 144Hz: Khác biệt thực tế khi sử dụng | Kiến thức phần cứng | màn hình 60Hz 120Hz 144Hz | Đỗ Ngọc Thanh Tâm | 16/12 | .../100 | [ ] |
| 19 | Hướng dẫn sao lưu dữ liệu học tập an toàn theo quy tắc 3-2-1 | Thủ thuật công nghệ | quy tắc sao lưu 3-2-1 | Đỗ Ngọc Thanh Tâm | 16/12 | .../100 | [ ] |
| 20 | Công nghệ AI trên laptop hiện đại (NPU) giúp ích gì cho sinh viên? | Tin tức công nghệ | laptop AI NPU cho sinh viên | Đỗ Ngọc Thanh Tâm | 17/12 | .../100 | [ ] |

---

## 3. Tối Ưu Tốc Độ & Báo Cáo PageSpeed Insights (Tiêu chí 9 — 0.5đ)

- **Yêu cầu Rubric:** PageSpeed trên **điện thoại (Mobile) ≥ 50 điểm**.
- **Mục tiêu của nhóm Antech:** Mobile **≥ 75–85 điểm**, Desktop **≥ 90 điểm**.

### Các kỹ thuật tối ưu tốc độ triển khai
1. **Parent Theme nhẹ:** Sử dụng **Astra** (tối ưu sẵn với Spectra Blocks, không dùng Page Builder nặng cồng kềnh).
2. **Nén & chuyển đổi ảnh WebP:** Toàn bộ ảnh upload nén < 150KB, chuyển đổi tự động sang WebP qua **Converter for Media** + bật `loading="lazy"`.
3. **Cache & Minify:** Cấu hình **LiteSpeed Cache** (nếu hosting chạy LiteSpeed) hoặc **WP-Optimize** (nếu Apache/Nginx): bật Page Cache, Browser Cache, Minify CSS/JS, Defer JS không cản trở render.
4. **Hạn chế Plugin nặng:** Gộp tính năng nút nổi Zalo/FB + Specs + Chatbot AI gọn nhẹ (< 5KB JS) vào 1 plugin tự viết `antech-toolkit` thay vì cài 4–5 plugin rời.

### Bảng đối chiếu kết quả đo thực tế (Cập nhật ngày 20/12)

| Thiết bị | Trước tối ưu (Điểm) | Sau tối ưu (Điểm) | LCP | CLS | TBT | Kết luận |
| :--- | :-: | :-: | :-: | :-: | :-: | :--- |
| **Mobile (Điện thoại)** | `...` | `...` *(Mục tiêu ≥ 75)* | `...s` | `...` | `...ms` | Đạt chuẩn (≥ 50) |
| **Desktop (Máy tính)** | `...` | `...` *(Mục tiêu ≥ 90)* | `...s` | `...` | `...ms` | Tối ưu tốt |
