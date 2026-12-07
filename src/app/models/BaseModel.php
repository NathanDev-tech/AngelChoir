<?php

require_once __DIR__ . '/../../config/database.php';

/**
 * BaseModel — lớp nền cho tất cả model.
 *
 * Cung cấp:
 *   - $this->conn  → PDO connection (PostgreSQL)
 *   - paginate()   → helper phân trang nhất quán
 *   - now()        → timestamp ISO 8601 theo UTC
 */
class BaseModel
{
    protected \PDO $conn;

    public function __construct()
    {
        try {
            $this->conn = Database::getInstance()->getConnection();
        } catch (\PDOException $e) {
            error_log('[AngelChoir] BaseModel DB error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Chạy câu truy vấn có phân trang (LIMIT / OFFSET).
     *
     * @param string $sql    Câu SQL hoàn chỉnh không có LIMIT/OFFSET
     * @param array  $params Params cho PDO (không gồm limit/offset)
     * @param int    $page   Trang hiện tại (bắt đầu từ 1)
     * @param int    $limit  Số bản ghi mỗi trang (mặc định 50, tối đa 200)
     * @return array{data: array, total: int, page: int, limit: int, pages: int}
     */
    protected function paginate(string $sql, array $params = [], int $page = 1, int $limit = 50): array
    {
        $limit  = min(max(1, $limit), 200);
        $page   = max(1, $page);
        $offset = ($page - 1) * $limit;

        // Đếm tổng bản ghi
        $countSql  = "SELECT COUNT(*) FROM ({$sql}) AS _count_query";
        $countStmt = $this->conn->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Lấy dữ liệu trang hiện tại
        $stmt = $this->conn->prepare("{$sql} LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'  => $stmt->fetchAll(),
            'total' => $total,
            'page'  => $page,
            'limit' => $limit,
            'pages' => $total > 0 ? (int) ceil($total / $limit) : 0,
        ];
    }

    /** Timestamp hiện tại dạng ISO 8601 UTC (cho inserted_at / updated_at). */
    protected function now(): string
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format('Y-m-d\TH:i:s\Z');
    }
}
