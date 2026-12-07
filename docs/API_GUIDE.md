# Ca Đoàn Thiên Thần — API Guide

Tài liệu này mô tả các nhóm endpoint chính. Xem đầy đủ tại **Swagger UI** (`/swagger`).

---

## Xác thực

Tất cả endpoint (trừ `/api/auth/*` và `/api/health`) yêu cầu:

```http
Authorization: Bearer <JWT_TOKEN>
```

Lấy token:

```http
POST /api/auth/login
Content-Type: application/json

{ "email": "admin@example.com", "password": "yourpassword" }
```

Response:
```json
{
  "success": true,
  "message": "Đăng nhập thành công.",
  "data": {
    "token": "eyJ...",
    "user": { "user_id": "uuid", "email": "...", "is_admin": true }
  }
}
```

---

## Response envelope

Mọi response đều bọc trong envelope chuẩn:

```json
// Thành công
{ "success": true,  "message": "...", "data": { ... } }

// Lỗi
{ "success": false, "message": "Mô tả lỗi tiếng Việt." }
```

HTTP status codes được dùng đúng ngữ nghĩa: `200`, `201`, `400`, `401`, `403`, `404`, `409`, `500`.

---

## Phân trang

Các endpoint list đều hỗ trợ:

```
GET /api/members?page=1&limit=50
```

Response `data` có dạng:
```json
{ "data": [...], "total": 120, "page": 1, "limit": 50, "pages": 3 }
```

---

## Nhóm endpoint

### Auth — `/api/auth`
| Method | Path | Mô tả |
|--------|------|-------|
| POST | `/api/auth/login` | Đăng nhập → JWT |
| POST | `/api/auth/register` | Đăng ký tài khoản |
| POST | `/api/auth/verify-otp` | Xác minh OTP email |
| POST | `/api/auth/resend` | Gửi lại email xác nhận |
| GET  | `/api/auth/me` | Thông tin user hiện tại |

### Ca viên — `/api/members`
| Method | Path | Quyền | Mô tả |
|--------|------|-------|-------|
| GET  | `/api/members` | Auth | Danh sách có filter + phân trang |
| GET  | `/api/members/active` | Auth | Danh sách active (dùng cho điểm danh) |
| POST | `/api/members` | Admin | Thêm ca viên |
| GET  | `/api/members/{id}` | Auth | Chi tiết 1 ca viên |
| PUT  | `/api/members/{id}` | Admin | Cập nhật ca viên |
| POST | `/api/members/manage` | Admin | Thao tác hàng loạt: archive/restore/status |
| GET  | `/api/members/{id}/account` | Admin | Tài khoản liên kết |
| POST | `/api/members/{id}/account` | Admin | Liên kết / gỡ tài khoản |

**Filter params cho GET /api/members:**
```
?search=nguyen       — tìm theo tên/phone/duty
?voice_part=Soprano  — Soprano|Alto|Tenor|Bass|Chưa xếp
?roster_status=Hoạt động
?member_class=Lớp A
?archived=1          — xem hồ sơ đã xóa mềm
```

### Lịch — `/api/events`
| Method | Path | Quyền | Mô tả |
|--------|------|-------|-------|
| GET  | `/api/events` | Auth | Danh sách lịch |
| GET  | `/api/events/upcoming` | Auth | Lịch sắp tới (tối đa 20) |
| POST | `/api/events` | Admin | Thêm lịch |
| GET  | `/api/events/{id}` | Auth | Chi tiết 1 lịch |
| PUT  | `/api/events/{id}` | Admin | Cập nhật lịch |
| DELETE | `/api/events/{id}` | Admin | Xóa mềm |
| POST | `/api/events/{id}/restore` | Admin | Khôi phục |

**Filter params:**
```
?kind=rehearsal      — rehearsal|liturgy
?period=upcoming     — upcoming|past|all
?month=2026-12       — lọc theo tháng (ghi đè period)
```

### Điểm danh — `/api/attendance`
| Method | Path | Quyền | Mô tả |
|--------|------|-------|-------|
| GET  | `/api/attendance/event/{eventId}` | Admin | Điểm danh 1 buổi kèm version |
| POST | `/api/attendance/save` | Admin | Lưu batch idempotent |
| GET  | `/api/attendance/me` | Auth | Chuyên cần cá nhân |
| GET  | `/api/attendance/stats` | Admin | Thống kê tất cả ca viên |

**Idempotency khi lưu điểm danh:**
Client tự sinh `request_id` (UUID) trước khi gửi. Nếu request bị timeout,
gửi lại cùng `request_id` — server trả version cũ thay vì lưu trùng.

### Thông báo — `/api/announcements`
| Method | Path | Quyền | Mô tả |
|--------|------|-------|-------|
| GET    | `/api/announcements` | Auth | Danh sách kèm `is_read` |
| POST   | `/api/announcements` | Admin | Đăng thông báo (idempotent theo `id`) |
| GET    | `/api/announcements/{id}` | Auth | Chi tiết |
| PUT    | `/api/announcements/{id}` | Admin | Sửa nội dung |
| PATCH  | `/api/announcements/{id}/pin` | Admin | Ghim/bỏ ghim |
| DELETE | `/api/announcements/{id}` | Admin | Xóa mềm |
| POST   | `/api/announcements/{id}/restore` | Admin | Khôi phục |
| POST   | `/api/announcements/{id}/read` | Auth | Đánh dấu đã đọc |
| POST   | `/api/announcements/read-all` | Auth | Đọc tất cả |

### Đơn tham gia — `/api/applications`
| Method | Path | Quyền | Mô tả |
|--------|------|-------|-------|
| GET  | `/api/applications` | Auth | Admin thấy tất cả; user thấy đơn mình |
| POST | `/api/applications` | Auth | Nộp đơn (1 đơn pending mỗi tài khoản) |
| GET  | `/api/applications/{id}` | Auth | Chi tiết đơn |
| PUT  | `/api/applications/{id}` | Auth | Sửa đơn (chỉ khi còn pending) |
| POST | `/api/applications/{id}/withdraw` | Auth | Rút đơn |
| POST | `/api/applications/{id}/review` | Admin | Duyệt/từ chối + ghi chú |
| DELETE | `/api/applications/{id}` | Admin | Lưu trữ |
| POST | `/api/applications/{id}/restore` | Admin | Khôi phục |

---

## Phân quyền chi tiết

- **Public** — không cần token: `/api/health`, `/api/auth/*`
- **Auth** — cần JWT hợp lệ
- **Admin** — cần JWT + có trong `choir_private.admins`

Cấp quyền admin (chạy trực tiếp trên Supabase SQL Editor):
```sql
INSERT INTO choir_private.admins (user_id)
VALUES ('<uuid-của-tài-khoản>');
```

---

## Cấu trúc bảng Supabase

```
public.choir_members         — Hồ sơ ca viên
public.choir_events          — Lịch tập / lịch phụng vụ
public.choir_attendance      — Điểm danh (event_id, member_id, status)
public.choir_announcements   — Thông báo
public.choir_reads           — Đã đọc (user_id, announcement_id)
public.choir_applications    — Đơn tham gia
public.choir_interviews      — Ghi chú phỏng vấn
choir_private.admins         — Danh sách admin
choir_private.member_accounts— Liên kết user ↔ hồ sơ ca viên
choir_private.attendance_batches — Idempotency log điểm danh
```
