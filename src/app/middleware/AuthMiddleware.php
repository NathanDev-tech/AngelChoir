<?php

/**
 * AuthMiddleware — xác minh JWT trước khi vào controller.
 *
 * Dùng như một helper function độc lập hoặc gọi từ routes.php.
 * Trả về array payload nếu hợp lệ, kết thúc với 401/403 nếu không.
 *
 * Cũng cung cấp hàm requireAdminMiddleware() cho các route
 * cần quyền admin mà không muốn extends BaseController.
 */

/**
 * Xác minh JWT từ header, trả về payload.
 * Kết thúc với JSON 401 nếu token thiếu hoặc không hợp lệ.
 */
function requireAuthMiddleware(): array
{
    $token = jwtFromHeader();

    if (!$token) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'success' => false,
            'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $payload = jwtDecode($token);

    if (!$payload) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'success' => false,
            'message' => 'Phiên đăng nhập đã hết hạn hoặc không hợp lệ. Hãy đăng nhập lại.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    return $payload;
}

/**
 * Xác minh JWT VÀ kiểm tra is_admin.
 * Kết thúc với 401 / 403 nếu không đủ quyền.
 */
function requireAdminMiddleware(): array
{
    $payload = requireAuthMiddleware();

    if (empty($payload['is_admin'])) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'success' => false,
            'message' => 'Bạn không có quyền thực hiện thao tác này.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    return $payload;
}
