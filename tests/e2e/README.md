# Kiểm thử AngelChoir bằng Playwright

Chạy trong PowerShell từ thư mục gốc của dự án. Dùng Node.js 22 LTS hoặc 24 LTS kèm npm.

| Lệnh | Tác dụng |
| --- | --- |
| `npm.cmd ci` | Cài các gói đúng phiên bản trong package-lock.json. |
| `npx.cmd playwright install chromium` | Cài Chromium cho Playwright. |
| `npm.cmd run typecheck` | Kiểm tra TypeScript. |
| `npm.cmd test` | Chạy toàn bộ trên Chromium desktop 1440×900 và mobile 375×812. |
| `npm.cmd run test:report` | Mở báo cáo HTML gần nhất. Dùng Ctrl+C để dừng máy chủ báo cáo. |

## Chạy riêng

- `npm.cmd test -- --project=mobile` chạy riêng màn hình điện thoại.
- `npm.cmd test -- crawl` kiểm tra liên kết, tải lại, ảnh, độ rộng trang và các trường nhập liệu.
- `npm.cmd test -- forms` kiểm tra biểu mẫu và các nút hiện mật khẩu.
- `npm.cmd test -- features` kiểm tra các luồng chức năng, bao gồm nghe bốn bè, lịch, tải tệp .ics, hộp thư và chuyển hướng đăng nhập.
- `npm.cmd run test:headed -- --project=desktop` mở trình duyệt để quan sát.
- `npm.cmd test -- -g "verify-otp"` chạy riêng kiểm thử biểu mẫu OTP.

Mặc định chạy trên https://angelchoir.onrender.com/ với một worker. Dùng `$env:BASE_URL = 'http://localhost:8080'` để chuyển sang máy chủ thử nghiệm đã khởi động, sau đó chạy `npm.cmd test`. Xóa giá trị bằng `Remove-Item Env:BASE_URL`.

## Đọc kết quả

- `playwright-report/index.html` hiển thị kết quả mỗi test. Mở bằng lệnh báo cáo để xem ảnh và tệp đính kèm.
- `test-results/<test>/audit.jsonl` lưu mỗi sự kiện trên một dòng JSON, có thời gian, viewport theo tên dự án, URL, bước kiểm tra, loại và chi tiết. Các loại lỗi gồm `console.error`, `pageerror`, `http` (từ 400 kể cả tài nguyên ngoài trang), `network`, `soft-404`, `overflow`, `broken-image` và `validation`.
- `test-results/<test>/*.png` chứa ảnh khi gặp lỗi. Khi quét, mỗi lượt mở hoặc tải lại có lỗi được chụp trước khi chuyển trang. Test tiếp tục thu thập lỗi và trả mã thoát khác 0 nếu có lỗi.
- Playwright làm mới kết quả ở lần chạy tiếp theo. Sao chép các thư mục trên trước khi chạy lại nếu cần đối chiếu.
- Lọc nhanh lỗi trong PowerShell bằng lệnh dưới đây.

```powershell
Get-ChildItem test-results -Recurse -Filter audit.jsonl |
  ForEach-Object { Get-Content -Encoding utf8 $_.FullName | ConvertFrom-Json } |
  Where-Object type -in 'console.error','pageerror','http','network','navigation','soft-404','overflow','broken-image','validation','anchor','limit' |
  Format-Table project,type,url,detail -Wrap
```

## Phạm vi

Mỗi lần điều hướng, tải lại hoặc thao tác được chờ tối đa 60 giây để Render có thời gian khởi động. Mỗi bài kiểm thử có ngân sách 120 giây, riêng quét nhiều trang có 30 phút mỗi viewport. Không tự chạy lại để che lỗi.

Bộ quét thu thập liên kết cùng nguồn từ cả menu thu gọn và nội dung, giữ tham số lọc, kiểm tra điểm neo, bỏ qua tải tệp và các đường dẫn thay đổi trạng thái. Lịch có vô hạn tháng nên chỉ quét tháng hiện tại theo giờ Việt Nam và hai tháng liền kề. Nhật ký ghi URL bị loại. Vượt 150 URL mỗi viewport sẽ báo lỗi thay vì báo quét thành công.

Bộ kiểm thử dùng phiên khách mới. Các trường hiện trên trang được thử với dữ liệu trống và sai định dạng theo kiểu trường. Kiểm thử biểu mẫu dùng dữ liệu giả, chặn gửi tới máy chủ, kiểm tra ràng buộc HTML và JavaScript. Kết quả này không xác nhận máy chủ có chấp nhận dữ liệu sai hay không. Bộ lọc lịch chỉ gửi GET. Hộp thư có dữ liệu mới kiểm tra tìm kiếm, lọc ghim và mở chi tiết. Khi trống, kiểm tra thông báo trạng thái trống.

Không đăng nhập, gửi OTP, tạo tài khoản hay sửa dữ liệu. Các chức năng riêng của ca viên và quản trị viên cần môi trường thử có dữ liệu mẫu và phiên phù hợp để kiểm thử sau đăng nhập.
