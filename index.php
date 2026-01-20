<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر السلطان - إدارة المنتجات الإلكترونية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- الهيدر -->
        <header>
            <div class="logo">
                <i class="fas fa-crown"></i>
                <h1>متجر السلطان</h1>
            </div>
            <p class="subtitle">نظام إدارة المنتجات الإلكترونية</p>
        </header>

        <!-- رسائل التنبيه -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <?php 
                echo $_SESSION['message'];
                unset($_SESSION['message']);
                unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

        <!-- قسم إضافة منتج جديد -->
        <section class="add-section">
            <div class="form-title">
                <i class="fas fa-plus-circle"></i>
                <h2>إضافة منتج جديد</h2>
            </div>
            
            <form method="POST" action="" class="product-form">
                <div class="form-row">
                    <div class="input-group">
                        <label for="name"><i class="fas fa-tag"></i> اسم المنتج</label>
                        <input type="text" id="name" name="name" required 
                               placeholder="أدخل اسم المنتج">
                    </div>
                    
                    <div class="input-group">
                        <label for="price"><i class="fas fa-dollar-sign"></i> السعر ($)</label>
                        <input type="number" id="price" name="price" step="0.01" required 
                               placeholder="أدخل السعر" min="0">
                    </div>
                    
                    <button type="submit" name="add_product" class="btn add-btn">
                        <i class="fas fa-save"></i> إضافة المنتج
                    </button>
                </div>
            </form>
        </section>

        <!-- قسم عرض المنتجات -->
        <section class="products-section">
            <div class="section-title">
                <i class="fas fa-boxes"></i>
                <h2>المنتجات المضافة</h2>
            </div>
            
            <?php
            // جلب المنتجات من قاعدة البيانات
            $query = "SELECT * FROM products ORDER BY id DESC";
            $result = mysqli_query($conn, $query);
            $product_count = mysqli_num_rows($result);
            ?>
            
            <?php if ($product_count > 0): ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>رقم المنتج</th>
                            <th>اسم المنتج</th>
                            <th>السعر ($)</th>
                            <th>تاريخ الإضافة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td class="product-name"><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="price">$<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="delete-link"
                                   onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 15px; text-align: center; color: #666;">
                    <i class="fas fa-info-circle"></i>
                    عدد المنتجات: <?php echo $product_count; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-box-open" style="font-size: 3em; margin-bottom: 15px;"></i>
                    <h3>لا توجد منتجات مضافة بعد</h3>
                    <p>ابدأ بإضافة أول منتج لك باستخدام النموذج أعلاه</p>
                </div>
            <?php endif; ?>
        </section>

        <!-- الفوتر -->
        <footer>
            <p>© 2024 متجر السلطان - نظام إدارة المنتجات الإلكترونية</p>
            <p>تم التطوير خصيصاً لـ InfinityFree</p>
        </footer>
    </div>

    <script>
        // إضافة تأثيرات بسيطة
        document.addEventListener('DOMContentLoaded', function() {
            // إعادة تعيين النموذج بعد الإضافة
            const form = document.querySelector('.product-form');
            form.addEventListener('submit', function() {
                setTimeout(() => {
                    this.reset();
                }, 100);
            });
            
            // تأثير عند تمرير الماوس على الصفوف
            const rows = document.querySelectorAll('.products-table tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = '#f8f9fa';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>