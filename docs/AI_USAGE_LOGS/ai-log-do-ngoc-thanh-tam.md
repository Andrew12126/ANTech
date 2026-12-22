# Nhật Ký Dùng AI Có Trách Nhiệm — Đỗ Ngọc Thanh Tâm (Tiêu chí 10 — 0.5đ)

- **Sinh viên:** Đỗ Ngọc Thanh Tâm
- **Tài khoản GitHub:** `ymy2742008-ui`
- **Vai trò:** SEO & Content Lead (20 bài SEO & Google Index), QA Testing & Presentation Manager
- **Yêu cầu Rubric:** Ghi rõ (1) Hỏi AI việc gì, (2) AI sai hoặc thiếu chỗ nào, (3) Mình đã kiểm tra và sửa thế nào (**tối thiểu 3 lần**).

---

## Lần 1: Tạo cấu hình tệp `robots.txt` cho website WordPress bán hàng
- **Ngày thực hiện:** `13/12`
- **Hỏi AI việc gì:** Nhờ AI viết nội dung tệp `robots.txt` tối ưu SEO cho website WordPress + WooCommerce.
- **AI sai hoặc thiếu chỗ nào:**
  - AI thêm dòng `Disallow: /wp-content/` và `Disallow: /wp-includes/` theo mẫu cũ từ nhiều năm trước. Điều này làm Googlebot **không tải được file CSS và JavaScript** của website, khiến Google đánh giá sai khả năng hiển thị trên di động (Mobile Usability) và ảnh hưởng xấu đến xếp hạng SEO.
  - Ngoài ra AI quên khai báo dòng `Sitemap: https://vanan.id.vn/sitemap_index.xml`.
- **Mình kiểm tra và sửa thế nào:**
  - Tham khảo hướng dẫn chính thức của Google Search Central về `robots.txt` cho WordPress.
  - Gỡ bỏ `Disallow: /wp-content/` và `/wp-includes/`, chỉ chặn các trang không cần index (`/wp-admin/`, `/cart/`, `/checkout/`, `/account/` — khớp đường dẫn thật của `vanan.id.vn` thay vì `/my-account/`), giữ `Allow: /wp-admin/admin-ajax.php`, và thêm đúng đường dẫn `Sitemap: https://vanan.id.vn/sitemap_index.xml`.
  - Xác nhận trang `/account/` hoạt động đúng và kiểm tra lại bằng công cụ **URL Inspection -> Live Test** trong Google Search Console để đảm bảo Googlebot render đủ CSS/JS.

---

## Lần 2: Biên tập & Fact-check bài viết SEO về RAM 16GB vs 32GB và Laptop AI NPU
- **Ngày thực hiện:** `16/12`
- **Hỏi AI việc gì:** Nhờ AI viết bản nháp so sánh hiệu năng RAM 16GB vs 32GB và tiêu chuẩn laptop AI (NPU TOPS) cho sinh viên.
- **AI sai hoặc thiếu chỗ nào:**
  1. AI đưa ra số liệu giá thị trường RAM và cấu hình máy không khớp thực tế tại Việt Nam, đồng thời gộp nhầm khái niệm tốc độ truyền băng thông (MT/s) với dung lượng RAM.
  2. Bài viết AI bị lặp từ khóa gượng gạo (keyword stuffing) và thiếu liên kết nội bộ (internal links) tới các sản phẩm/bài viết khác trên Antech.
- **Mình kiểm tra và sửa thế nào:**
  1. Kiểm tra lại yêu cầu phần cứng chính thức của Microsoft Copilot+ PC (NPU ≥ 40 TOPS) và tham khảo bảng giá linh kiện thực tế tại các đại lý uy tín ở Việt Nam để chỉnh lại số liệu chính xác.
  2. Viết lại mở bài và kết luận theo giọng văn tự nhiên, bổ sung bảng so sánh trực quan, thêm 3 internal link tới bài viết & sản phẩm liên quan trên `vanan.id.vn`, tối ưu điểm Rank Math đạt **82–85/100**.
- **URL bài viết đã đăng & kiểm chứng:**
  - `https://vanan.id.vn/ram-16gb-hay-32gb/`
  - `https://vanan.id.vn/laptop-ai-npu-cho-sinh-vien/`

---

## Lần 3: Xử lý bài viết mới chưa được Google Index trên Search Console
- **Ngày thực hiện:** `17/12` – `22/12`
- **Hỏi AI việc gì:** Hỏi AI cách để toàn bộ 20 bài viết mới trên tên miền `.id.vn` được Google index ngay lập tức trong 1 giờ.
- **AI sai hoặc thiếu chỗ nào:**
  - AI gợi ý dùng các trang "auto ping / bulk index generator" trôi nổi trên mạng hoặc cài plugin Google Indexing API dành cho JobPosting/BroadcastEvent áp dụng cho bài blog thường — đây là hướng dẫn sai chính sách Google, không hiệu quả và tiềm ẩn rủi ro spam.
  - AI không cảnh báo trước giới hạn **Quota Request Indexing** thực tế của Google Search Console (**khoảng 10–12 URL / 24h trên mỗi trang web / property**).
- **Mình kiểm tra và sửa thế nào:**
  - Áp dụng đúng quy trình chuẩn Google Search Central: kiểm tra bài không bị gắn thẻ `noindex`, không bị chặn bởi `robots.txt`, nộp `sitemap_index.xml` trên GSC, thực hiện **Request Indexing** thủ công cho từng URL ưu tiên (như `https://vanan.id.vn/ram-16gb-hay-32gb/`, `https://vanan.id.vn/laptop-ai-npu-cho-sinh-vien/`) và **chia đợt gửi theo ngày** khi chạm ngưỡng **10–12 URL / 24h** trên mỗi property.
  - Xây dựng liên kết nội bộ từ Trang chủ & bài liên quan để Googlebot thu thập tự nhiên, đồng thời theo dõi trạng thái bằng lệnh `site:vanan.id.vn`.
