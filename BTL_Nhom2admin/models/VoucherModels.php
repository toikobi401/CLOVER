<?php
require_once 'config/database.php';

class VoucherModels
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll($page = 1, $perPage = 6, $search = '', $status = '')
    {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT * FROM vouchers WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $isNumeric = is_numeric($search) && $search > 0;
            if ($isNumeric) {
                $query .= " AND id = :search_id";
                $params[':search_id'] = (int)$search;
            } else {
                $query .= " AND name LIKE :search";
                $params[':search'] = "%$search%";
            }
        }

        if ($status !== '') {
            if ($status === 'expired') {
                $query .= " AND expiry_date <= NOW()";
            } elseif ($status === 'upcoming') {
                $query .= " AND start_date > NOW()";
            } elseif ($status === 'current') {
                $query .= " AND start_date <= NOW() AND expiry_date > NOW() AND is_active = 1";
            } else {
                // For is_active status (0 or 1)
                $query .= " AND is_active = :status";
                $params[':status'] = (int)$status;
            }
        }

        $query .= " ORDER BY id DESC LIMIT :offset, :perPage";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getById($id)
    {
        $query = "SELECT * FROM vouchers WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getTotalVouchers($search = '', $status = '')
    {
        $query = "SELECT COUNT(*) FROM vouchers WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $isNumeric = is_numeric($search) && $search > 0;
            if ($isNumeric) {
                $query .= " AND id = :search_id";
                $params[':search_id'] = (int)$search;
            } else {
                $query .= " AND name LIKE :search";
                $params[':search'] = "%$search%";
            }
        }

        if ($status !== '') {
            $query .= " AND is_active = :status";
            $params[':status'] = (int)$status;
        }

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn() ?: 0;
    }

    public function getActiveVouchers()
    {
        $query = "SELECT * FROM vouchers 
                  WHERE is_active = 1 
                  AND start_date <= NOW() 
                  AND expiry_date > NOW() 
                  ORDER BY discount_percentage DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getExpiredVouchers()
    {
        $query = "SELECT * FROM vouchers 
                  WHERE expiry_date <= NOW() 
                  ORDER BY expiry_date DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getUpcomingVouchers()
    {
        $query = "SELECT * FROM vouchers 
                  WHERE start_date > NOW() 
                  ORDER BY start_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function checkVoucherNameExists($name, $excludeId = null)
    {
        $query = "SELECT COUNT(*) FROM vouchers WHERE name = :name";
        $params = [':name' => $name];

        if ($excludeId) {
            $query .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function validateVoucherCode($code)
    {
        $query = "SELECT * FROM vouchers 
                  WHERE name = :code 
                  AND is_active = 1 
                  AND start_date <= NOW() 
                  AND expiry_date > NOW() 
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':code', $code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getVouchersByDateRange($start_date, $end_date)
    {
        $query = "SELECT * FROM vouchers 
                  WHERE (start_date BETWEEN :start_date AND :end_date) 
                  OR (expiry_date BETWEEN :start_date AND :end_date)
                  OR (start_date <= :start_date AND expiry_date >= :end_date)
                  ORDER BY start_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':start_date' => $start_date,
            ':end_date' => $end_date
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function add($data)
    {
        // Kiểm tra tên voucher đã tồn tại chưa
        if ($this->checkVoucherNameExists($data['name'])) {
            throw new Exception('Tên voucher đã tồn tại');
        }

        $query = "INSERT INTO vouchers (name, discount_percentage, start_date, expiry_date, is_active, created_at, updated_at) 
                  VALUES (:name, :discount_percentage, :start_date, :expiry_date, :is_active, NOW(), NOW())";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':name' => $data['name'],
            ':discount_percentage' => $data['discount_percentage'],
            ':start_date' => $data['start_date'],
            ':expiry_date' => $data['expiry_date'],
            ':is_active' => $data['is_active'] ?? 1
        ]);
    }

    public function update($id, $data)
    {
        // Kiểm tra tên voucher đã tồn tại chưa (trừ voucher hiện tại)
        if ($this->checkVoucherNameExists($data['name'], $id)) {
            throw new Exception('Tên voucher đã tồn tại');
        }

        $query = "UPDATE vouchers SET 
                  name = :name, 
                  discount_percentage = :discount_percentage, 
                  start_date = :start_date, 
                  expiry_date = :expiry_date, 
                  is_active = :is_active, 
                  updated_at = NOW() 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            ':name' => $data['name'],
            ':discount_percentage' => $data['discount_percentage'],
            ':start_date' => $data['start_date'],
            ':expiry_date' => $data['expiry_date'],
            ':is_active' => $data['is_active'] ?? 1,
            ':id' => $id
        ]);
    }

    public function delete($id)
    {
        $query = "DELETE FROM vouchers WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function toggleStatus($id)
    {
        $query = "UPDATE vouchers SET 
                  is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END,
                  updated_at = NOW() 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    public function bulkDelete($ids)
    {
        if (empty($ids) || !is_array($ids)) {
            return false;
        }

        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $query = "DELETE FROM vouchers WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($ids);
    }

    public function bulkUpdateStatus($ids, $status)
    {
        if (empty($ids) || !is_array($ids)) {
            return false;
        }

        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $query = "UPDATE vouchers SET is_active = ?, updated_at = NOW() WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($query);
        $params = array_merge([$status], $ids);
        return $stmt->execute($params);
    }

    public function getVoucherStatistics()
    {
        $query = "SELECT 
                    COUNT(*) as total_vouchers,
                    SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_vouchers,
                    SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as inactive_vouchers,
                    SUM(CASE WHEN expiry_date <= NOW() THEN 1 ELSE 0 END) as expired_vouchers,
                    SUM(CASE WHEN start_date > NOW() THEN 1 ELSE 0 END) as upcoming_vouchers,
                    SUM(CASE WHEN start_date <= NOW() AND expiry_date > NOW() AND is_active = 1 THEN 1 ELSE 0 END) as current_active_vouchers,
                    AVG(discount_percentage) as avg_discount,
                    MAX(discount_percentage) as max_discount,
                    MIN(discount_percentage) as min_discount
                  FROM vouchers";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function searchVouchers($keyword, $limit = 10)
    {
        $query = "SELECT * FROM vouchers 
                  WHERE name LIKE :keyword 
                  OR CAST(discount_percentage AS CHAR) LIKE :keyword
                  ORDER BY 
                    CASE WHEN name LIKE :exact_keyword THEN 1 ELSE 2 END,
                    discount_percentage DESC
                  LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':keyword', "%$keyword%");
        $stmt->bindValue(':exact_keyword', "$keyword%");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getVouchersExpiringInDays($days = 7)
    {
        $query = "SELECT * FROM vouchers 
                  WHERE is_active = 1 
                  AND expiry_date > NOW() 
                  AND expiry_date <= DATE_ADD(NOW(), INTERVAL :days DAY)
                  ORDER BY expiry_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
