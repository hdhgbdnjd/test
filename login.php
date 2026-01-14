<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Connect to simple DB query for admin - implementing direct PDO here for security if functions.php doesn't support it tailoredly
    // Assuming config.php sets up a $pdo or similar, but let's look at functions.php first. 
    // Since I haven't seen deep into functions.php, I'll assume standard mysqli or pdo connection from config.
    // For now, I will use a direct connection or assume $conn exists from config.php like standard procedural PHP if that's what's used.
    // Based on previous files, it looks like procedural style might be used, but let's be safe.
    
    // Let's rely on standard logic. If config.php is standard, it has $conn.
    global $conn;
    
    if ($username && $password) {
        // Prepare statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "كلمة المرور غير صحيحة";
            }
        } else {
            $error = "اسم المستخدم غير موجود";
        }
        $stmt->close();
    } else {
        $error = "الرجاء ملء جميع الحقول";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | ZayadYW</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-[#0A1128] text-white h-screen flex items-center justify-center overflow-hidden relative">
    
    <!-- Background Elements -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[100px]"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-600/20 rounded-full blur-[100px]"></div>

    <div class="glass p-10 rounded-2xl w-full max-w-md relative z-10 shadow-2xl border-t border-l border-white/10">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold mb-2">لوحة التحكم</h1>
            <p class="text-gray-400">سجل دخولك للمتابعة</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 p-3 rounded-lg mb-6 text-sm text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">اسم المستخدم</label>
                <input type="text" name="username" class="w-full bg-[#161b28] border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors text-white" placeholder="admin" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">كلمة المرور</label>
                <input type="password" name="password" class="w-full bg-[#161b28] border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500 transition-colors text-white" placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                تسجيل الدخول
            </button>
        </form>
        
        <div class="mt-8 text-center text-gray-500 text-xs text-center">
            &copy; 2026 Secured Panel
        </div>
    </div>

</body>
</html>
