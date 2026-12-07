<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;

/**
 * JWT helpers — ký và xác minh token nội bộ của AngelChoir API.
 *
 * Thuật toán: HS256
 * Payload chuẩn:
 *   sub        → user_id (UUID từ Supabase auth.users)
 *   email      → email người dùng
 *   is_admin   → bool — có trong choir_private.admins không
 *   iat / exp  → issued at / expiry (giây Unix)
 */

define('JWT_ALGO', 'HS256');

function jwtSecret(): string
{
    $secret = env('JWT_SECRET');
    if (!$secret || strlen((string) $secret) < 32) {
        throw new \RuntimeException('JWT_SECRET chưa được cấu hình hoặc quá ngắn (tối thiểu 32 ký tự).');
    }
    return (string) $secret;
}

/**
 * Tạo JWT token cho user sau khi xác thực thành công.
 *
 * @param string $userId   UUID từ Supabase auth.users
 * @param string $email    Email người dùng
 * @param bool   $isAdmin  Có phải admin (trong choir_private.admins) không
 * @param int    $ttl      Thời gian sống tính bằng giây (mặc định 8 giờ)
 */
function jwtIssue(string $userId, string $email, bool $isAdmin, int $ttl = 28800): string
{
    $now = time();
    $payload = [
        'iss'      => 'angel-choir-api',
        'aud'      => 'angel-choir-web',
        'sub'      => $userId,
        'email'    => $email,
        'is_admin' => $isAdmin,
        'iat'      => $now,
        'exp'      => $now + $ttl,
    ];
    return JWT::encode($payload, jwtSecret(), JWT_ALGO);
}

/**
 * Xác minh và giải mã JWT từ header Authorization: Bearer <token>.
 * Trả về array payload hoặc null nếu không hợp lệ / hết hạn.
 */
function jwtDecode(string $token): ?array
{
    try {
        $decoded = JWT::decode($token, new Key(jwtSecret(), JWT_ALGO));
        return (array) $decoded;
    } catch (ExpiredException) {
        return null; // Token hết hạn
    } catch (SignatureInvalidException) {
        return null; // Chữ ký sai
    } catch (\Exception) {
        return null; // Mọi lỗi khác
    }
}

/**
 * Lấy Bearer token từ header Authorization.
 * Trả về chuỗi token hoặc null nếu không có.
 */
function jwtFromHeader(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? apache_request_headers()['Authorization']
        ?? apache_request_headers()['authorization']
        ?? '';

    if (str_starts_with($header, 'Bearer ')) {
        return substr($header, 7);
    }
    return null;
}
