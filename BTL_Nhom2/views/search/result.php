<main class="search-results-container">
    <div class="container">
        <div class="search-header">
            <h1>Kết quả tìm kiếm cho: "<?php echo htmlspecialchars($keyword); ?>"</h1>
            <p class="results-count"><?php echo $totalProducts; ?> sản phẩm được tìm thấy</p>
        </div>
        
        <div class="search-content">
            <!-- Bộ lọc bên trái -->
            <div class="filter-sidebar">
                <div class="filter-section">
                    <h3>Danh mục</h3>
                    <form action="index.php" method="GET" class="filter-form">
                        <input type="hidden" name="controller" value="product">
                        <input type="hidden" name="action" value="search">
                        <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
                        
                        <?php if($brand_id > 0): ?>
                        <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                        <?php endif; ?>
                        
                        <?php if($min_price > 0): ?>
                        <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                        <?php endif; ?>
                        
                        <?php if($max_price > 0): ?>
                        <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                        <?php endif; ?>
                        
                        <?php if(!empty($sort)): ?>
                        <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                        <?php endif; ?>
                        
                        <div class="filter-options">
                            <div class="filter-option">
                                <input type="radio" id="category-all" name="category_id" value="0" <?php echo $category_id == 0 ? 'checked' : ''; ?>>
                                <label for="category-all">Tất cả</label>
                            </div>
                            
                            <?php foreach($categories as $category): ?>
                            <div class="filter-option">
                                <input type="radio" id="category-<?php echo $category['id']; ?>" name="category_id" value="<?php echo $category['id']; ?>" <?php echo $category_id == $category['id'] ? 'checked' : ''; ?>>
                                <label for="category-<?php echo $category['id']; ?>"><?php echo $category['name']; ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <button type="submit" class="filter-apply-btn">Áp dụng</button>
                    </form>
                </div>
                
                <?php if(!empty($brands)): ?>
                <div class="filter-section">
                    <h3>Thương hiệu</h3>
                    <form action="index.php" method="GET" class="filter-form">
                        <input type="hidden" name="controller" value="product">
                        <input type="hidden" name="action" value="search">
                        <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
                        
                        <?php if($category_id > 0): ?>
                        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                        
                        <?php if($min_price > 0): ?>
                        <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                        <?php endif; ?>
                        
                        <?php if($max_price > 0): ?>
                        <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                        <?php endif; ?>
                        
                        <?php if(!empty($sort)): ?>
                        <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                        <?php endif; ?>
                        
                        <div class="filter-options">
                            <div class="filter-option">
                                <input type="radio" id="brand-all" name="brand_id" value="0" <?php echo $brand_id == 0 ? 'checked' : ''; ?>>
                                <label for="brand-all">Tất cả</label>
                            </div>
                            
                            <?php foreach($brands as $brand): ?>
                            <div class="filter-option">
                                <input type="radio" id="brand-<?php echo $brand['id']; ?>" name="brand_id" value="<?php echo $brand['id']; ?>" <?php echo $brand_id == $brand['id'] ? 'checked' : ''; ?>>
                                <label for="brand-<?php echo $brand['id']; ?>"><?php echo $brand['name']; ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <button type="submit" class="filter-apply-btn">Áp dụng</button>
                    </form>
                </div>
                <?php endif; ?>
                
                <div class="filter-section">
                    <h3>Giá</h3>
                    <form action="index.php" method="GET" class="filter-form">
                        <input type="hidden" name="controller" value="product">
                        <input type="hidden" name="action" value="search">
                        <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
                        
                        <?php if($category_id > 0): ?>
                        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                        
                        <?php if($brand_id > 0): ?>
                        <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                        <?php endif; ?>
                        
                        <?php if(!empty($sort)): ?>
                        <input type="hidden" name="sort" value="<?php echo $sort; ?>">
                        <?php endif; ?>
                        
                        <div class="price-range">
                            <div class="price-input">
                                <label for="min-price">Từ:</label>
                                <input type="number" id="min-price" name="min_price" value="<?php echo $min_price; ?>" min="0" placeholder="0">
                                <span>VND</span>
                            </div>
                            <div class="price-input">
                                <label for="max-price">Đến:</label>
                                <input type="number" id="max-price" name="max_price" value="<?php echo $max_price; ?>" min="0" placeholder="1.000.000">
                                <span>VND</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="filter-apply-btn">Áp dụng</button>
                    </form>
                </div>
            </div>
            
            <!-- Kết quả tìm kiếm bên phải -->
            <div class="search-results">
                <!-- Thanh sắp xếp -->
                <div class="sort-bar">
                    <span>Sắp xếp theo:</span>
                    <form action="index.php" method="GET" class="sort-form">
                        <input type="hidden" name="controller" value="product">
                        <input type="hidden" name="action" value="search">
                        <input type="hidden" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
                        
                        <?php if($category_id > 0): ?>
                        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                        
                        <?php if($brand_id > 0): ?>
                        <input type="hidden" name="brand_id" value="<?php echo $brand_id; ?>">
                        <?php endif; ?>
                        
                        <?php if($min_price > 0): ?>
                        <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                        <?php endif; ?>
                        
                        <?php if($max_price > 0): ?>
                        <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                        <?php endif; ?>
                        
                        <select name="sort" id="sort-select" onchange="this.form.submit()">
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Mới nhất</option>
                            <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Giá: Thấp đến cao</option>
                            <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Giá: Cao đến thấp</option>
                            <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Tên: A-Z</option>
                            <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Tên: Z-A</option>
                            <option value="bestseller" <?php echo $sort == 'bestseller' ? 'selected' : ''; ?>>Bán chạy nhất</option>
                        </select>
                    </form>
                </div>
                
                <!-- Danh sách sản phẩm -->
                <?php if(!empty($products)): ?>
                <div class="products-grid">
                    <?php foreach($products as $product): ?>
                    <div class="product-card">
                        <!-- <div class="product-image">
                            <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>">
                                <img src="<?php echo !empty($product['image']) ? $product['image'] : 'assets/img/no-image.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                        </div> -->
                        <div class="product-image">
                            <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>">
                            <img src="<?php echo !empty($product['image']) ? 'assets/img/' . $product['image'] : 'assets/img/no-image.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a>
                            </h3>
                            <div class="product-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> VND</div>
                            <div class="product-actions">
                                <button class="action-btn wishlist-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-heart"></i>
                                </button>
                                <button class="action-btn quickview-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-add">
                             <button class="add-to-cart-btn" data-id="<?php echo htmlspecialchars($product['id'] ?? ''); ?>"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                            
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Phân trang -->
                <?php if($totalPages > 1): ?>
                <div class="pagination">
                    <?php if($page > 1): ?>
                    <a href="index.php?controller=product&action=search&keyword=<?php echo urlencode($keyword); ?>&page=<?php echo ($page - 1); ?><?php echo $category_id > 0 ? '&category_id='.$category_id : ''; ?><?php echo $brand_id > 0 ? '&brand_id='.$brand_id : ''; ?><?php echo $min_price > 0 ? '&min_price='.$min_price : ''; ?><?php echo $max_price > 0 ? '&max_price='.$max_price : ''; ?><?php echo !empty($sort) ? '&sort='.$sort : ''; ?>" class="page-link prev">&laquo; Trước</a>
                    <?php endif; ?>
                    
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="index.php?controller=product&action=search&keyword=<?php echo urlencode($keyword); ?>&page=<?php echo $i; ?><?php echo $category_id > 0 ? '&category_id='.$category_id : ''; ?><?php echo $brand_id > 0 ? '&brand_id='.$brand_id : ''; ?><?php echo $min_price > 0 ? '&min_price='.$min_price : ''; ?><?php echo $max_price > 0 ? '&max_price='.$max_price : ''; ?><?php echo !empty($sort) ? '&sort='.$sort : ''; ?>" class="page-link <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                    <?php endfor; ?>
                    
                    <?php if($page < $totalPages): ?>
                    <a href="index.php?controller=product&action=search&keyword=<?php echo urlencode($keyword); ?>&page=<?php echo ($page + 1); ?><?php echo $category_id > 0 ? '&category_id='.$category_id : ''; ?><?php echo $brand_id > 0 ? '&brand_id='.$brand_id : ''; ?><?php echo $min_price > 0 ? '&min_price='.$min_price : ''; ?><?php echo $max_price > 0 ? '&max_price='.$max_price : ''; ?><?php echo !empty($sort) ? '&sort='.$sort : ''; ?>" class="page-link next">Tiếp &raquo;</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <?php else: ?>
                <div class="no-results">
                    <p>Không tìm thấy sản phẩm nào phù hợp với từ khóa "<?php echo htmlspecialchars($keyword); ?>".</p>
                    <p>Vui lòng thử lại với từ khóa khác hoặc xem các sản phẩm của chúng tôi.</p>
                    <a href="index.php?controller=product&action=index" class="btn btn-primary">Xem tất cả sản phẩm</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php include  'views/layouts/footer.php'; ?>