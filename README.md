# ✝ Ca Đoàn Thiên Thần — Backend API

RESTful API quản lý Ca Đoàn Thiên Thần · Giáo xứ Bắc Hòa · Giáo phận Xuân Lộc.

[Hướng dẫn chạy kiểm thử E2E bằng Playwright](tests/e2e/README.md)

**Tech stack:** PHP 8.2 · Apache · PostgreSQL (Supabase) · JWT (HS256) · Docker

---

## Kiến trúc tổng quan

```
AngelChoir/                  ← Git repo root
├── src/
│   ├── public/              ← DocumentRoot Apache
│   │   ├── index.php        ← Entry point duy nhất
│   │   ├── swagger.html     ← Swagger UI
│   │   └── openapi.json     ← OpenAPI 3.0 spec
│   ├── routes/routes.php    ← Bộ định tuyến
│   ├── config/              ← env, database, cors, jwt, error_handler
│   └── app/
│       ├── controllers/     ← Auth, Members, Events, Attendance,
│       │                       Announcements, Applications, Health
│       ├── models/          ← BaseModel + 1 model mỗi controller
│       └── middleware/      ← AuthMiddleware (JWT guard)
├── docker/
│   ├── apache/000-default.conf
│   └── entrypoint.sh        ← Xử lý PORT động từ Render
├── Dockerfile               ← Multi-stage build
├── render.yaml              ← Render Blueprint
├── composer.json
├── .env.example
└── .gitignore
```

**Luồng xác thực:**
1. `POST /api/auth/login` → backend gọi Supabase Auth → nhận user_id
2. Kiểm tra `choir_private.admins` trong DB → xác định quyền
3. Phát hành JWT nội bộ HS256 (8 giờ)
4. Mọi request tiếp theo gửi `Authorization: Bearer <token>`

---

## Chạy local

### Yêu cầu
- PHP 8.2+ với extension: `pdo`, `pdo_pgsql`, `curl`, `json`
- Composer 2
- Một project Supabase đã có schema (chạy migrations trong `supabase/`)

### Các bước

```bash
# 1. Clone repo
git clone https://github.com/NathanDev-tech/AngelChoir.git
cd AngelChoir

# 2. Cài dependencies
composer install

# 3. Tạo file .env
cp .env.example .env
# Mở .env và điền DATABASE_URL, SUPABASE_URL, SUPABASE_ANON_KEY, JWT_SECRET

# 4. Chạy PHP built-in server (trỏ vào src/public/)
php -S localhost:8000 -t src/public

# 5. Mở trình duyệt
#    Swagger UI:  http://localhost:8000/swagger
#    Health:      http://localhost:8000/api/health
```

> **Lưu ý:** `APP_DEBUG=true` trong `.env` để xem chi tiết lỗi khi dev.

---

## Test API qua Swagger

1. Mở `http://localhost:8000/swagger` (local) hoặc `https://<app>.onrender.com/swagger` (production)
2. Gọi **`POST /api/auth/login`** với email + password → copy `data.token`
3. Click **Authorize 🔒** ở góc trên bên phải → paste token → **Authorize**
4. Test bất kỳ endpoint nào với token đã gắn tự động

---

## Deploy lên Render.com

### Bước 1 — Push lên GitHub

```bash
git init                          # Nếu chưa init
git remote add origin https://github.com/NathanDev-tech/AngelChoir.git
git add .
git commit -m "feat: Angel Choir API v3"
git push -u origin main
```

### Bước 2 — Tạo Web Service trên Render

1. Đăng nhập [render.com](https://render.com) → **New → Web Service**
2. Chọn repo `AngelChoir`
3. Render tự detect `Dockerfile` → **Runtime: Docker**
4. Điền tên service: `angel-choir-api`

### Bước 3 — Cấu hình biến môi trường

Vào tab **Environment** trên Render Dashboard, thêm từng biến:

| Biến | Giá trị |
|------|---------|
| `DATABASE_URL` | `postgresql://postgres:...@db.xxx.supabase.co:5432/postgres?sslmode=require` |
| `SUPABASE_URL` | `https://xxx.supabase.co` |
| `SUPABASE_ANON_KEY` | `sb_publishable_...` |
| `JWT_SECRET` | Chuỗi ngẫu nhiên ≥ 32 ký tự |
| `CORS_ORIGINS` | `https://your-frontend.onrender.com` |
| `APP_DEBUG` | `false` |

> **Tạo JWT_SECRET:** chạy `openssl rand -hex 32` hoặc dùng [generate-secret.vercel.app](https://generate-secret.vercel.app/32)

### Bước 4 — Health Check

Render tự động gọi `/api/health` để kiểm tra. Sau khi deploy thành công:

- **Swagger UI:** `https://<app>.onrender.com/swagger`
- **Health:** `https://<app>.onrender.com/api/health`

### Lưu ý về cold start

Render free tier tắt service sau 15 phút không có request. Request đầu tiên sau khi tắt mất ~30-60 giây để khởi động lại. Để giảm thiểu, dùng [UptimeRobot](https://uptimerobot.com) ping `/api/health` mỗi 14 phút.

---

## Danh sách API endpoints

| Method | Endpoint | Quyền | Mô tả |
|--------|----------|-------|-------|
| GET | `/api/health` | Public | Health check |
| POST | `/api/auth/login` | Public | Đăng nhập → JWT |
| POST | `/api/auth/register` | Public | Đăng ký |
| POST | `/api/auth/verify-otp` | Public | Xác minh email OTP |
| GET | `/api/auth/me` | Auth | Thông tin user hiện tại |
| GET | `/api/members` | Auth | Danh sách ca viên |
| POST | `/api/members` | Admin | Thêm ca viên |
| PUT | `/api/members/{id}` | Admin | Cập nhật ca viên |
| POST | `/api/members/manage` | Admin | Thao tác hàng loạt |
| GET | `/api/events` | Auth | Danh sách lịch |
| POST | `/api/events` | Admin | Thêm lịch |
| PUT | `/api/events/{id}` | Admin | Cập nhật lịch |
| DELETE | `/api/events/{id}` | Admin | Xóa mềm lịch |
| GET | `/api/attendance/event/{id}` | Admin | Điểm danh 1 buổi |
| POST | `/api/attendance/save` | Admin | Lưu batch điểm danh |
| GET | `/api/attendance/me` | Auth | Chuyên cần cá nhân |
| GET | `/api/announcements` | Auth | Danh sách thông báo |
| POST | `/api/announcements` | Admin | Đăng thông báo |
| POST | `/api/applications` | Auth | Nộp đơn tham gia |
| POST | `/api/applications/{id}/review` | Admin | Duyệt/từ chối đơn |

Xem đầy đủ tại **Swagger UI** (`/swagger`).

---

## Phân quyền

- **Public** — không cần token
- **Auth** — cần JWT hợp lệ (`Authorization: Bearer <token>`)
- **Admin** — cần JWT + user có trong bảng `choir_private.admins` trong Supabase

Để cấp quyền admin cho một tài khoản, chạy lệnh SQL trực tiếp trên Supabase:
```sql
INSERT INTO choir_private.admins (user_id) VALUES ('<uuid-của-user>');
```
