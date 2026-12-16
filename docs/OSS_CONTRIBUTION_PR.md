# Minh Chứng Đóng Góp Mã Nguồn Mở — Open Source Pull Request (Điểm Cộng +1đ)

Theo Rubric môn OSS (Phần Điểm cộng — tối đa +1.0đ, tổng điểm không vượt quá 10):
> *"Gắn tính năng AI vào website (chatbot Gemini/Claude qua plugin, hoặc AI mã nguồn mở chạy bằng Ollama) (buổi 11); **gửi pull request cho dự án mã nguồn mở (buổi 8)**."*

Nhóm Antech thực hiện **CẢ HAI** hạng mục điểm cộng:
1. **Tính năng AI trên website:** Module **Antech AI Assistant** (tích hợp Google Gemini API qua WordPress REST API proxy bảo mật trong `wp-content/plugins/antech-toolkit/`).
2. **Pull Request đóng góp thực tế cho dự án mã nguồn mở trên GitHub.**

---

## 1. Hướng dẫn gửi Pull Request chất lượng (Không spam, dễ được maintainer chấp nhận)

### Bước 1: Chọn dự án phù hợp trên GitHub
Tìm dự án mã nguồn mở có nhãn `good first issue`, `documentation`, `translation` hoặc `typo` thuộc các nhóm:
- Tài liệu WordPress / WooCommerce / Blocksy / Rank Math docs.
- Các dự án học tập, danh sách tài nguyên (awesome-lists), hoặc thư viện Việt hóa / tài liệu tiếng Việt mở.
- Công cụ CLI/Web mã nguồn mở có lỗi nhỏ về tài liệu hướng dẫn cài đặt, liên kết hỏng (broken links), hoặc bug CSS/JS nhỏ.

### Bước 2: Quy trình chuẩn Fork -> Branch -> Commit -> PR
1. Nhấn **Fork** repository gốc về tài khoản GitHub cá nhân.
2. Clone bản Fork về máy:
   ```bash
   git clone https://github.com/<username>/<repo-name>.git
   cd <repo-name>
   ```
3. Tạo nhánh mới có tên rõ ràng:
   ```bash
   git checkout -b docs/fix-broken-link-readme
   ```
4. Thực hiện chỉnh sửa thực chất, kiểm tra kỹ không gây lỗi định dạng/test.
5. Commit với thông điệp rõ ràng chuẩn Conventional Commits:
   ```bash
   git add .
   git commit -m "docs: fix broken installation link and typo in README"
   git push origin docs/fix-broken-link-readme
   ```
6. Mở **Pull Request** tới repository gốc, mô tả rõ: *Vấn đề gặp phải -> Cách sửa -> Cách đã kiểm tra*.

---

## 2. Bảng ghi nhận Pull Request của nhóm (Cập nhật ngày 18/12)

| Thành viên | Dự án mã nguồn mở | Link Pull Request | Nội dung đóng góp | Trạng thái (`Open` / `Merged`) |
| :--- | :--- | :--- | :--- | :---: |
| **Nguyễn Văn An** | *(Điền tên repo)* | `https://github.com/.../pull/...` | *(Ví dụ: Sửa lỗi link tài liệu / cải thiện hướng dẫn cài đặt)* | `[ ]` |
| **Nguyễn Quỳnh Như** *(khuyến khích)* | *(Điền tên repo)* | `https://github.com/.../pull/...` | *(Ví dụ: Bổ sung bản dịch tiếng Việt / sửa typo)* | `[ ]` |
| **Đỗ Ngọc Thanh Tâm** *(khuyến khích)* | *(Điền tên repo)* | `https://github.com/.../pull/...` | *(Ví dụ: Cập nhật tài liệu SEO/Markdown)* | `[ ]` |
