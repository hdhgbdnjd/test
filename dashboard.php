<?php
require_once 'includes/auth_check.php';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ADD PRODUCT
    if (isset($_POST['action']) && $_POST['action'] === 'add_product') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $old_price = $_POST['old_price'] ?? 0;
        $stock = $_POST['stock'];
        $category = $_POST['category'];
        
        // Handle Image Upload
        $image_path = '';
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'assets/img/products/';
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = uniqid() . '.' . pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $fileName)) {
                $image_path = $uploadDir . $fileName;
            }
        }

        if(addProduct($name, $price, $old_price, $stock, $category, "", $image_path)) {
            $success_msg = "تم إضافة المنتج بنجاح!";
        } else {
            $error_msg = "حدث خطأ أثناء الإضافة.";
        }
    }

    // UPDATE PRODUCT
    if (isset($_POST['action']) && $_POST['action'] === 'edit_product') {
        $id = $_POST['product_id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $old_price = $_POST['old_price'] ?? 0;
        $stock = $_POST['stock'];
        $category = $_POST['category'];
        
        // Handle Image Upload (Optional)
        $image_path = null;
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'assets/img/products/';
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
            $fileName = uniqid() . '.' . pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $uploadDir . $fileName)) {
                $image_path = $uploadDir . $fileName;
            }
        }

        if(updateProduct($id, $name, $price, $old_price, $stock, $category, "", $image_path)) {
            $success_msg = "تم تحديث المنتج بنجاح!";
        } else {
            $error_msg = "حدث خطأ أثناء التحديث.";
        }
    }
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    if(deleteProduct($_GET['delete_id'])) {
        header("Location: dashboard.php");
        exit();
    }
}

$stats = getStats();
$products = getProducts();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | ZayadYW</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Specific Dashboard overrides */
        body { display: flex; overflow: hidden; height: 100vh; background: #F3F4F6; color: #1F2937; }
        .glass-panel { background: white; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .glass-card { background: white; border: 1px solid #E5E7EB; box-shadow: 0 1px 3px 0 rgba(0,0,0,0.1); border-radius: 12px; }
        
        #sidebar { width: 260px; background: white; border-left: 1px solid #E5E7EB; display: flex; flex-direction: column; padding: 20px; }
        .sidebar-logo { font-size: 1.5rem; font-weight: 800; margin-bottom: 40px; color: #111827; letter-spacing: -0.5px; }
        .menu-item { display: flex; align-items: center; padding: 12px 15px; color: #6B7280; border-radius: 8px; margin-bottom: 5px; cursor: pointer; transition: all 0.2s; font-weight: 500; }
        .menu-item:hover, .menu-item.active { background: #EEF2FF; color: #4F46E5; }
        .menu-item i { margin-left: 10px; width: 20px; }
        
        #main-content { flex: 1; padding: 40px; overflow-y: auto; background: #F9FAFB; }
        
        .stat-card { display: flex; justify-content: space-between; align-items: center; padding: 24px; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #111827; }
        .stat-label { color: #6B7280; font-size: 0.875rem; font-weight: 500; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        
        .table-container { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .data-table th { text-align: right; padding: 16px; border-bottom: 1px solid #E5E7EB; color: #6B7280; font-weight: 600; font-size: 0.875rem; background: #F9FAFB; }
        .data-table td { padding: 16px; border-bottom: 1px solid #E5E7EB; color: #374151; vertical-align: middle; }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: #F9FAFB; }
        
        .modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 50; display: none; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; }
        .modal.show { display: flex; opacity: 1; }
        .modal-content { background: white; padding: 30px; border-radius: 16px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; transform: scale(0.95); transition: transform 0.3s; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .modal.show .modal-content { transform: scale(1); }
        
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 6px; color: #374151; font-weight: 500; font-size: 0.875rem; }
        .form-input { width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; transition: border 0.2s; outline: none; }
        .form-input:focus { border-color: #4F46E5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        
        .btn-circle { width: 32px; height: 32px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; transition: background 0.2s; }
        .btn-circle:hover { background: #E5E7EB; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="sidebar-logo"><span style="color: #4F46E5;">Zayad</span>YW</div>
        <div class="menu-item active" onclick="switchView('products')"><i class="fas fa-box"></i> المنتجات</div>
        <div class="menu-item"><i class="fas fa-shopping-cart"></i> الطلبات</div>
        <div class="menu-item"><i class="fas fa-users"></i> العملاء</div>
        <div style="margin-top: auto;">
             <a href="logout.php" class="menu-item" style="color: #EF4444;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main id="main-content">
        
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #111827;">المنتجات</h2>
                <p style="color: #6B7280; margin-top: 4px;">إدارة جميع المنتجات والخصومات</p>
            </div>
            <button class="btn btn-primary" onclick="openModal('add')"><i class="fas fa-plus ml-2"></i> إضافة منتج</button>
        </header>

        <?php if(isset($success_msg)): ?>
            <div style="background: #ECFDF5; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; border: 1px solid #A7F3D0;">
                <i class="fas fa-check-circle ml-2"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="glass-card table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">صورة</th>
                        <th>اسم المنتج</th>
                        <th>القسم</th>
                        <th>السعر (ريال)</th>
                        <th>خصم / سعر سابق</th>
                        <th>المخزون</th>
                        <th style="text-align: center;">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr data-product='<?php echo json_encode($p); ?>'>
                        <td>
                            <?php if(!empty($p['image']) && $p['image'] != 'assets/img/default.png' && file_exists($p['image'])): ?>
                                <img src="<?php echo $p['image']; ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 40px; height: 40px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #9CA3AF;"><i class="fas fa-box"></i></div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: 500;"><?php echo $p['name']; ?></td>
                        <td><span style="background: #EEF2FF; color: #4F46E5; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;"><?php echo $p['category']; ?></span></td>
                        <td style="font-weight: 700; color: #059669;"><?php echo $p['price']; ?> ⃁</td>
                        <td style="color: #6B7280; text-decoration: line-through;"><?php echo ($p['old_price'] > 0) ? $p['old_price'] . ' ⃁' : '-'; ?></td>
                        <td><?php echo $p['stock']; ?></td>
                        <td style="text-align: center;">
                            <button class="btn-circle" style="color: #2563EB;" onclick='openModal("edit", <?php echo json_encode($p, JSON_HEX_APOS); ?>)' title="تعديل"><i class="fas fa-edit"></i></button>
                            <a href="?delete_id=<?php echo $p['id']; ?>" class="btn-circle" style="color: #EF4444;" onclick="return confirm('هل أنت متأكد من الحذف؟')" title="حذف"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 id="modalTitle" style="font-size: 1.25rem; font-weight: 700;">إضافة منتج جديد</h3>
                <button onclick="closeModal()" style="background: none; border: none; font-size: 1.25rem; color: #6B7280; cursor: pointer;">&times;</button>
            </div>
            
            <form id="productForm" method="POST" action="dashboard.php" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add_product">
                <input type="hidden" name="product_id" id="productId">
                
                <div class="form-group">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" id="productName" class="form-input" required placeholder="مثال: Windows 11 Pro">
                </div>
                
                <div class="grid grid-cols-2 gap-4" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">السعر الحالي</label>
                        <input type="number" step="0.01" name="price" id="productPrice" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">السعر قبل الخصم (اختياري)</label>
                        <input type="number" step="0.01" name="old_price" id="productOldPrice" class="form-input" placeholder="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">صورة المنتج</label>
                    <input type="file" name="product_image" class="form-input">
                    <small style="color: #6B7280; font-size: 0.75rem;">اتركها فارغة للإبقاء على الصورة الحالية عند التعديل</small>
                </div>

                <div class="grid grid-cols-2 gap-4" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                     <div class="form-group">
                        <label class="form-label">المخزون</label>
                        <input type="number" name="stock" id="productStock" class="form-input" required value="10">
                    </div>
                     <div class="form-group">
                        <label class="form-label">القسم</label>
                        <select name="category" id="productCategory" class="form-input">
                            <option value="windows">Anzimah (Windows)</option>
                            <option value="office">Office</option>
                            <option value="security">Protection</option>
                            <option value="bundle">Bundles</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" class="btn" style="background: white; border: 1px solid #D1D5DB; color: #374151;" onclick="closeModal()">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('productModal');
        const form = document.getElementById('productForm');
        const modalTitle = document.getElementById('modalTitle');
        const formAction = document.getElementById('formAction');
        const productId = document.getElementById('productId');
        
        function openModal(mode, product = null) {
            modal.classList.add('show');
            if (mode === 'edit' && product) {
                modalTitle.textContent = 'تعديل المنتج';
                formAction.value = 'edit_product';
                productId.value = product.id;
                document.getElementById('productName').value = product.name;
                document.getElementById('productPrice').value = product.price;
                document.getElementById('productOldPrice').value = product.old_price;
                document.getElementById('productStock').value = product.stock;
                document.getElementById('productCategory').value = product.category;
            } else {
                modalTitle.textContent = 'إضافة منتج جديد';
                formAction.value = 'add_product';
                productId.value = '';
                form.reset();
            }
        }

        function closeModal() {
            modal.classList.remove('show');
        }

        // Close on clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    </script>
</body>
</html>
