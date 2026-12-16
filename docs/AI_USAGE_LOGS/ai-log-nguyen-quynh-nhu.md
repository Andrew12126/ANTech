# Nhật Ký Dùng AI Có Trách Nhiệm — Nguyễn Quỳnh Như (Tiêu chí 10 — 0.5đ)

- **Sinh viên:** Nguyễn Quỳnh Như
- **Vai trò:** UI/UX Lead, Child Theme `antech-child`, WooCommerce & Giấy phép/Ghi nguồn
- **Yêu cầu Rubric:** Ghi rõ (1) Hỏi AI việc gì, (2) AI sai hoặc thiếu chỗ nào, (3) Mình đã kiểm tra và sửa thế nào (**tối thiểu 3 lần**).

> **Lưu ý khi hoàn thiện trước ngày 21/12:** Bổ sung thêm ảnh chụp thực tế từ website `vanan.id.vn` và các chi tiết đã tự sửa trong quá trình làm Child Theme, WooCommerce và 7 bài SEO.

---

## Lần 1: Tạo Child Theme `antech-child` kế thừa từ Parent Theme Blocksy
- **Ngày thực hiện:** `11/12`
- **Hỏi AI việc gì:** Nhờ AI viết file `style.css` và `functions.php` cho Child Theme kế thừa Blocksy để nạp CSS tùy biến.
- **AI sai hoặc thiếu chỗ nào:**
  - AI dùng `@import url("../blocksy/style.css");` trong `style.css` (cách cũ gây chậm tải trang trên Mobile) và đặt sai handle dependency khi enqueue nên CSS của Child Theme bị nạp **trước** CSS của Parent Theme, làm các quy tắc màu sắc Antech không ghi đè được.
- **Mình kiểm tra và sửa thế nào:**
  - Tra cứu WordPress Theme Handbook về chuẩn Child Theme hiện đại.
  - Xóa `@import`, dùng `wp_enqueue_style` trong `functions.php` với `array( 'ct-style' )` (handle của Blocksy) và truyền `filemtime()` làm version để tự động xóa cache trình duyệt khi sửa CSS.
  - Kiểm tra bằng Inspect Element trên Mobile và Desktop: toàn bộ màu thương hiệu Antech áp dụng chính xác và không tải trùng file CSS.

---

## Lần 2: Viết Hook WooCommerce hiển thị % giảm giá tự động cho sản phẩm
- **Ngày thực hiện:** `13/12`
- **Hỏi AI việc gì:** Nhờ AI viết hàm lọc `woocommerce_sale_flash` để đổi nhãn "Giảm giá!" thành phần trăm giảm giá (ví dụ `-20%`).
- **AI sai hoặc thiếu chỗ nào:**
  - Code AI viết chỉ lấy `$product->get_regular_price()` và `$product->get_sale_price()` trực tiếp mà **không kiểm tra chia cho 0** và **không xử lý sản phẩm biến thể (Variable Product)**, dẫn đến PHP Warning `DivisionByZeroError` khi có sản phẩm biến thể (ví dụ bàn phím chọn màu/switch) được giảm giá.
- **Mình kiểm tra và sửa thế nào:**
  - Test thử với cả Simple Product lẫn Variable Product trên WooCommerce.
  - Bổ sung kiểm tra `$product->is_type('variable')` để tính % giảm lớn nhất giữa các biến thể, đồng thời kiểm tra `$regular > 0 && $sale > 0 && $sale < $regular` trước khi chia, và escape đầu ra bằng `esc_html()`.

---

## Lần 3: Kiểm chứng thông số & nguồn ảnh cho bài SEO đánh giá phụ kiện công nghệ
- **Ngày thực hiện:** `15/12` *(cập nhật tên bài viết thực tế)*
- **Hỏi AI việc gì:** Nhờ AI gợi ý dàn ý và so sánh thông số sạc nhanh GaN 65W vs 100W cùng gợi ý nguồn hình ảnh minh họa.
- **AI sai hoặc thiếu chỗ nào:**
  1. AI viết nhầm rằng cổng USB-A truyền thống hỗ trợ chuẩn USB Power Delivery (PD) 100W (thực tế chuẩn USB-PD 100W yêu cầu cổng **USB-C** và dây cáp có chip E-Marker hỗ trợ 5A).
  2. AI tự tạo ra 2 đường link ảnh Unsplash không tồn tại (404).
- **Mình kiểm tra và sửa thế nào:**
  1. Đối chiếu lại tài liệu chuẩn USB-IF và thông số kỹ thuật thực tế từ hãng sạc GaN (Anker/Ugreen), sửa lại đoạn giải thích về chuẩn USB-C PD và cáp E-Marker.
  2. Tự lên Unsplash/Pexels tải ảnh thực tế còn hoạt động, nén nhẹ kích thước, thêm mô tả `alt` chuẩn SEO và ghi rõ tên tác giả + link gốc + giấy phép vào `docs/LICENSES_AND_CREDITS.md`.
