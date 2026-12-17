# AngelChoir · Đặc tả nâng cấp trải nghiệm

## Mục tiêu

Người đến lần đầu nhận ra Ca Đoàn Thiên Thần của Giáo xứ Bắc Hòa, nghe thử hòa âm và tìm được đường gia nhập. Ca viên tra lịch và thông báo ngay từ đầu trang. Ban Điều Hành đi thẳng từ số liệu tổng quan đến công việc tương ứng.

## Ngôn ngữ thị giác

- Trang công khai dùng nền trắng, màu đỏ rượu của ca đoàn và tiêu đề Cambria hoặc Georgia. Trang quản trị dùng nền xám nhạt, thanh bên xám đậm và chữ không chân. Biểu mẫu ưu tiên Segoe UI, sau đó đến Arial và phông mặc định của máy.
- Cỡ chữ nội dung khoảng 16 px, nhãn và nút 14–16 px, thông tin phụ 12–14 px. Dùng đường kẻ phân tách các buổi. Hạn chế thẻ lồng nhau và biểu tượng trang trí.
- Trang chủ chỉ có thanh điều hướng và tranh ba thiên thần phủ phần màn hình còn lại. Tên ca đoàn và lời giới thiệu nằm bên trái trên máy tính và dưới khuôn mặt các thiên thần trên màn hình dọc. Giữ huy hiệu ca đoàn trên thanh điều hướng.
- Đặt trích đoạn [Singing Angels của Jan van Eyck](https://commons.wikimedia.org/wiki/File:Jan_van_Eyck_-_The_Ghent_Altarpiece_-_Singing_Angels_(detail)_-_WGA07641.jpg) cạnh nội dung về sứ mạng, kèm nguồn tác phẩm.
- Dùng chung kiểu nút, biểu mẫu và tiêu điểm bàn phím. Giảm chuyển động khi thiết bị yêu cầu.

## Luồng sử dụng

### Trang chủ và nghe thử

1. Thanh điều hướng dẫn đến lịch, hộp thư, đăng nhập và gia nhập. Trang `/gioi-thieu` có phần giới thiệu, bổn mạng và bốn bè hát. Các liên kết cũ đến từng phần vẫn dùng được.
2. Người nghe chủ động phát hoặc dừng đoạn hòa âm tổng hợp. Chọn một trong bốn bè để nghe riêng cùng giai điệu của bè đó. Một lần chỉ phát một đoạn. Khi kết thúc hoặc rời trang, trả nút về trạng thái nghỉ. Thông báo nếu trình duyệt chặn âm thanh.
3. Số liệu, lịch và thông báo lấy từ hệ thống. Khi chưa có sự kiện, hiển thị lịch định kỳ với nhãn rõ ràng. Phân biệt lỗi tải dữ liệu với danh sách trống.

### Lịch và bảng tin

- Chế độ danh sách phân trang như hiện tại. Chế độ tháng lấy đủ sự kiện của tháng theo giờ Việt Nam, gồm cả những ngày đã qua. Chuyển tháng qua giao thừa, lọc tập hát hoặc phụng vụ và tải lại trang đều giữ đúng tháng cùng loại lịch trong URL.
- Mở chi tiết từ danh sách hoặc ô lịch, xem phiếu bài hát, in hoặc tải sự kiện iCalendar. Tệp giữ thời điểm bắt đầu, tên, địa điểm, ghi chú và mã định danh ổn định. Giờ nhập từ biểu mẫu quản trị là giờ Việt Nam.
- Tìm thông báo trên trang đang xem theo tiêu đề hoặc nội dung, bỏ qua dấu tiếng Việt, kết hợp bộ lọc ghim hoặc chưa đọc. Cập nhật số kết quả sau thao tác đánh dấu đã đọc.
- Hộp thoại chi tiết hỗ trợ Escape, giới hạn tiêu điểm trong hộp và trả tiêu điểm cho nút mở khi đóng.

### Quản trị

- Tổng quan hiển thị lịch sắp tới và nút điểm danh ngay dưới số liệu tóm tắt. Đặt biểu đồ phân bè ở cuối. Cho phép tìm nhanh mục quản trị theo tên tiếng Việt.
- Thanh bên có thể thu gọn trên máy tính, đóng bằng Escape trên di động. Giữ nguyên quyền truy cập của từng vai trò và các đường dẫn hiện có.

### Ca viên, điểm danh và lịch tuần

- Trên điện thoại, thanh điều hướng dưới cùng mở tổng quan, ca viên, lịch, điểm danh và thống kê. Các thao tác chính dùng được từ màn hình rộng 320 px.
- Tìm hồ sơ bằng tên có dấu hoặc không dấu, số điện thoại, lớp và số thứ tự. Có thể phân bè cho nhiều ca viên và giữ nội dung đã nhập khi biểu mẫu báo lỗi.
- Hát lễ lúc **17:30 từ Thứ Hai đến Thứ Sáu**. Tập hát lúc **19:30 vào Thứ Năm và Thứ Bảy**. Mọi ngày giờ tính theo múi giờ Việt Nam.
- Danh sách sắp tới lấy thêm lịch định kỳ trong 7 ngày tới. Lịch tháng bổ sung các buổi định kỳ chưa diễn ra trong tháng đang xem. Một buổi đã nhập cùng loại và ngày được ưu tiên, kể cả khi giờ thay đổi. Xóa buổi đã đăng sẽ ẩn cả giờ định kỳ tương ứng.
- Tạo tự động từ đầu ngày hiện tại đến hết Chủ Nhật của tuần thứ ba sau tuần hiện tại. Mở **Lịch → Lịch tuần** để nhập bài hát, chỉnh sửa và điểm danh ngay. Với tuần xa hơn, có thể dùng **Tạo trước**. Để hủy một buổi, xóa buổi đó. Muốn phục hồi, vào lịch đã xóa.
- Máy chủ chạy `php /var/www/html/bin/sync-weekly.php` khi khởi động và sau mỗi 24 giờ, thử lại sau 5 phút nếu lỗi. Khi mở tổng quan, danh sách buổi hoặc lịch tuần, hệ thống kiểm tra bổ sung một lần mỗi tuần trong phiên quản trị. Hệ thống không tự thêm buổi vào ngày đã qua.
- Mỗi buổi tự tạo dùng UUID ổn định theo loại và ngày dự kiến. Giữ nguyên buổi đã nhập, phiếu bài hát, điểm danh, thay đổi giờ và trạng thái đã xóa. Có thể thêm buổi khác cùng ngày vào giờ khác. Mỗi phút chỉ có một buổi đang hoạt động, kể cả khi khác loại lịch. Khi một buổi 17:30 bị gắn nhãn tập hát, vẫn giữ buổi tập 19:30 Thứ Năm.
- Trang đăng nhập quản trị đặt biểu mẫu ở giữa màn hình trên nền tranh thiên thần. Màn hình dọc ưu tiên vùng ánh sáng giữa tranh. Điện thoại xoay ngang thu gọn phần đầu và cho phép cuộn khi mở bàn phím. Hỗ trợ tự điền email và mật khẩu, nút hiện mật khẩu, báo lỗi ngay tại biểu mẫu.
- Điểm danh theo bè, tên hoặc trạng thái. Chọn cả nhóm chỉ áp dụng cho kết quả đang hiển thị. Có thể hoàn tác trước khi lưu. Thống kê theo tháng chỉ tính bản ghi đã lưu cho các buổi chưa xóa.

## Nghiệm thu và phát hành

| Tình huống | Kết quả cần đạt |
| --- | --- |
| Máy tính và điện thoại | Tiêu đề, tranh, menu và nút đọc được, trang không tràn ngang. Bảng rộng cuộn trong vùng riêng. |
| Nghe chung, chuyển bè, nhấn dừng | Trạng thái phát nhất quán, âm thanh không chồng lấp. |
| Tháng 12 sang tháng 1, sự kiện sát nửa đêm | Đúng năm, ngày và giờ Việt Nam. Lịch tháng hiển thị cả sự kiện thứ 31. |
| Tải lịch có tiếng Việt và ký tự đặc biệt | Tệp .ics hợp lệ, không lệch giờ khi nhập. |
| Tìm kiếm và bàn phím | Thử từ có dấu, không dấu, kết quả rỗng, đóng hộp thoại và menu bằng Escape. |
| Máy chủ và trang quản trị cùng tạo lịch tuần | Mỗi khung giờ chỉ được thêm một lần. Thứ Năm có cả lễ và tập hát. |
| Gửi lại yêu cầu lưu điểm danh | Không tăng phiên bản hai lần. Nếu thiết bị khác đã thay đổi dữ liệu, báo xung đột và giữ nguyên dữ liệu trên máy chủ. |
| Kiểm tra bản phát hành | Kiểm tra cú pháp PHP, dựng giao diện với dữ liệu thử, chạy thử trên trình duyệt, xác minh trang chủ, lịch, ảnh và /api/health trên Render. |

## Nâng cấp cơ sở dữ liệu

- Khi phát hành qua nhánh `main`, tác vụ `php src/bin/sync-weekly.php` chạy bước gộp trước lần đồng bộ đầu tiên. Tác vụ cần quyền tạo bảng trong `choir_private` và tạo chỉ mục trên `public.choir_events`.
- Chỉ gộp khi có buổi chuẩn đúng mã, loại, ngày và giờ định kỳ, trùng tiêu đề và địa điểm với bản còn lại. Lưu bản gốc của hai buổi và điểm danh trong `choir_private.event_merge_history`. Giữ buổi phụ trong mục Đã xóa cùng các lần lưu ban đầu.
- Giữ bài hát của cả hai buổi. Mỗi ca viên được tính một lần theo lần ghi mới nhất, nếu cùng thời điểm thì giữ bản của buổi chuẩn. Tăng phiên bản điểm danh để phát hiện màn hình còn mở từ trước.
- Chỉ mục `choir_events_active_minute_uidx` chặn việc thêm, sửa hoặc khôi phục trùng giờ. Nếu vẫn có cặp chưa xác định được hoặc nội dung gộp vượt giới hạn, toàn bộ giao dịch được hoàn tác. Hoàn tác mã nguồn không tự hoàn tác dữ liệu đã gộp.
- Chạy `php tests/weekly-schedule.php` và `php tests/event-duplicates.php`. Bài kiểm thử thứ hai cần `DATABASE_URL` trỏ tới PostgreSQL trống tên `angelchoir_test` tại `127.0.0.1` và tự hoàn tác khi kết thúc.
