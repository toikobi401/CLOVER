<?php
class ProductModel
{
    private $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function getCategories()
    {
        $query = "SELECT id, name, image FROM categories";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductsByTypeId($type_id, $page = 1, $perPage = 12)
    {
        $offset = ($page - 1) * $perPage;
        $query = "SELECT p.id, p.category_id, p.name, p.price, i.image
                  FROM products p
                  LEFT JOIN images i ON p.id = i.product_id
                  WHERE p.category_id = :type_id
                  ORDER BY p.created_at DESC
                  LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':type_id', $type_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalProductsByTypeId($type_id)
    {
        $query = "SELECT COUNT(*) as total
                  FROM products p
                  WHERE p.category_id = :type_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':type_id', $type_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getProductsTopSellingByType($type_id)
    {
        $query = "SELECT p.id, p.category_id, p.name, p.price, i.image
                  FROM products p
                  LEFT JOIN images i ON p.id = i.product_id
                  WHERE p.category_id = :type_id
                  ORDER BY p.sold DESC, p.id DESC
                  LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['type_id' => $type_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFeaturedProductsByType($type_id)
    {
        $query = "SELECT p.id, p.category_id, p.name, p.price, i.image
                  FROM products p
                  LEFT JOIN images i ON p.id = i.product_id
                  WHERE p.category_id = :type_id
                  AND p.is_featured = 1
                  LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['type_id' => $type_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchProducts($keyword, $category_id = 0, $brand_id = 0, $min_price = 0, $max_price = 0, $sort = '', $limit = 12, $offset = 0)
    {
        //Tạo câu lệnh truy vấn
        $query = "Select p.*, c.name as category_name, i.image
                  From images i
                  Join products p on i.product_id = p.id
                  Join categories c on p.category_id = c.id
                  Where (p.name like :keyword Or p.description like :keyword)";
        //Thêm điều kiện lọc theo loại sản phẩm
        if ($category_id > 0) {
            $query .= " And p.category_id = :category_id";
        }
        //Thêm điều kiện lọc theo thương hiệu
        if ($brand_id > 0) {
            $query .= " And p.brand_id = :brand_id";
        }
        //Thêm điều kiện lọc theo giá
        if ($min_price > 0) {
            $query .= " And p.price >= :min_price";
        }
        if ($max_price > 0) {
            $query .= " And p.price <= :max_price";
        }
        //Thêm điều kiện sắp xếp
        switch ($sort) {
            case 'price_asc':
                $query .= " ORDER BY p.price ASC";
                break;
            case 'price_desc':
                $query .= " ORDER BY p.price DESC";
                break;
            case 'name_asc':
                $query .= " ORDER BY p.name ASC";
                break;
            case 'name_desc':
                $query .= " ORDER BY p.name DESC";
                break;
            case 'newest':
                $query .= " ORDER BY p.created_at DESC";
                break;
            case 'bestseller':
                $query .= " ORDER BY p.sold DESC";
                break;
            default:
                $query .= " ORDER BY p.id DESC";
                break;
        }
        //Thêm điều kiện phân trang
        $query .= " LIMIT :limit OFFSET :offset";
        //Chuẩn bị câu lệnh
        $stmt = $this->conn->prepare($query);

        // Bind các tham số
        $keywordParam = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keywordParam, PDO::PARAM_STR);

        if ($category_id > 0) {
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        }

        if ($brand_id > 0) {
            $stmt->bindParam(':brand_id', $brand_id, PDO::PARAM_INT);
        }

        if ($min_price > 0) {
            $stmt->bindParam(':min_price', $min_price, PDO::PARAM_INT);
        }

        if ($max_price > 0) {
            $stmt->bindParam(':max_price', $max_price, PDO::PARAM_INT);
        }

        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Đếm tổng số kết quả tìm kiếm (cho phân trang)
     */
    public function countSearchResults($keyword, $category_id = 0, $brand_id = 0, $min_price = 0, $max_price = 0)
    {
        // Xây dựng câu truy vấn cơ bản
        $query = "SELECT COUNT(*) as total 
                 FROM products p 
                 WHERE (p.name LIKE :keyword OR p.description LIKE :keyword)";

        // Thêm điều kiện lọc theo loại sản phẩm
        if ($category_id > 0) {
            $query .= " AND p.category_id = :category_id";
        }

        // Thêm điều kiện lọc theo thương hiệu
        if ($brand_id > 0) {
            $query .= " AND p.brand_id = :brand_id";
        }

        // Thêm điều kiện lọc theo giá
        if ($min_price > 0) {
            $query .= " AND p.price >= :min_price";
        }

        if ($max_price > 0) {
            $query .= " AND p.price <= :max_price";
        }

        // Chuẩn bị và thực thi truy vấn
        $stmt = $this->conn->prepare($query);

        // Bind các tham số
        $keywordParam = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keywordParam, PDO::PARAM_STR);

        if ($category_id > 0) {
            $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        }

        if ($brand_id > 0) {
            $stmt->bindParam(':brand_id', $brand_id, PDO::PARAM_INT);
        }

        if ($min_price > 0) {
            $stmt->bindParam(':min_price', $min_price, PDO::PARAM_INT);
        }

        if ($max_price > 0) {
            $stmt->bindParam(':max_price', $max_price, PDO::PARAM_INT);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total'];
    }

    /**
     * Lấy thông tin sản phẩm theo ID
     */
    public function getProductById($id)
    {
        $query = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 JOIN categories c ON p.category_id = c.id 
                 WHERE p.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm phương thức để lấy chi tiết sản phẩm
    public function getProductsById($product_id)
    {
        $query = "SELECT 
            p.id, p.category_id, p.name, p.price, p.description, p.quantity, 
            i.image, 
            b.name AS brand_name, 
            c.name AS category_name
          FROM products p
          LEFT JOIN images i ON p.id = i.product_id
          LEFT JOIN brands b ON p.brand_id = b.id
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE p.id = :product_id
          GROUP BY p.id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm phương thức để lấy sản phẩm liên quan
    public function getRelatedProducts($category_id, $current_product_id, $limit = 5)
    {
        $query = "SELECT p.id, p.name, p.price, i.image
                  FROM products p
                  LEFT JOIN images i ON p.id = i.product_id
                  WHERE p.category_id = :category_id AND p.id != :current_id
                  ORDER BY p.created_at DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindValue(':current_id', $current_product_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>