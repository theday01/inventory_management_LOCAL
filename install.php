<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smart_shop";

// Prevent any output before the styled HTML
ob_start();

// Connect to MySQL server without specifying a database
try {
    $conn = new mysqli($servername, $username, $password);

    // Check connection
    if ($conn->connect_error) {
        $error_msg = "Connection failed: " . $conn->connect_error;
    } else {
    // Create database if it doesn't exist
    $sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if ($conn->query($sql_create_db) === TRUE) {
        $db_status = "Database '$dbname' ready.";
    } else {
        $error_msg = "Error creating database: " . $conn->error;
    }

    // Select the database
    $conn->select_db($dbname);
    $conn->set_charset("utf8mb4");

    // Comprehensive Table creation definitions
    $tables = [
        'users' => "CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'manager', 'cashier', 'user') NOT NULL DEFAULT 'cashier',
            first_login BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'security_questions' => "CREATE TABLE IF NOT EXISTS security_questions (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            question TEXT NOT NULL,
            answer VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'categories' => "CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'category_fields' => "CREATE TABLE IF NOT EXISTS category_fields (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            category_id INT UNSIGNED NOT NULL,
            field_name VARCHAR(100) NOT NULL,
            field_type VARCHAR(50) DEFAULT 'text',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'products' => "CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            cost_price DECIMAL(10, 2) DEFAULT 0,
            quantity INT NOT NULL DEFAULT 0,
            category_id INT UNSIGNED,
            barcode VARCHAR(255),
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'product_field_values' => "CREATE TABLE IF NOT EXISTS product_field_values (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT UNSIGNED NOT NULL,
            field_id INT UNSIGNED NOT NULL,
            value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
            FOREIGN KEY (field_id) REFERENCES category_fields(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'removed_products' => "CREATE TABLE IF NOT EXISTS removed_products (
            id INT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            quantity INT NOT NULL,
            category_id INT UNSIGNED,
            barcode VARCHAR(255),
            image VARCHAR(255),
            created_at TIMESTAMP,
            removed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'customers' => "CREATE TABLE IF NOT EXISTS customers (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            phone VARCHAR(20),
            address TEXT,
            city VARCHAR(100) DEFAULT NULL,
            balance DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'business_days' => "CREATE TABLE IF NOT EXISTS business_days (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            start_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            end_time TIMESTAMP NULL,
            opening_balance DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
            closing_balance DECIMAL(10, 2) NULL,
            user_id INT UNSIGNED NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'invoices' => "CREATE TABLE IF NOT EXISTS invoices (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED,
            total DECIMAL(10, 2) NOT NULL,
            discount_percent DECIMAL(5, 2) DEFAULT 0.00,
            discount_amount DECIMAL(10, 2) DEFAULT 0.00,
            delivery_city VARCHAR(100) NULL,
            delivery_cost DECIMAL(10, 2) NULL DEFAULT 0,
            barcode VARCHAR(100),
            payment_method VARCHAR(50) NOT NULL DEFAULT 'cash',
            amount_received DECIMAL(10, 2) DEFAULT 0.00,
            change_due DECIMAL(10, 2) DEFAULT 0.00,
            is_holiday BOOLEAN DEFAULT FALSE,
            holiday_name VARCHAR(255) DEFAULT NULL,
            payment_status ENUM('paid', 'unpaid', 'partial') NOT NULL DEFAULT 'paid',
            paid_amount DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'invoice_items' => "CREATE TABLE IF NOT EXISTS invoice_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            invoice_id INT UNSIGNED,
            product_id INT UNSIGNED,
            product_name VARCHAR(255) NOT NULL DEFAULT 'منتج محذوف',
            quantity INT NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            cost_price DECIMAL(10, 2) DEFAULT 0,
            FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'payments' => "CREATE TABLE IF NOT EXISTS payments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_id INT UNSIGNED NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'refunds' => "CREATE TABLE IF NOT EXISTS refunds (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            invoice_id INT UNSIGNED NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            items_json TEXT,
            reason TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'expenses' => "CREATE TABLE IF NOT EXISTS expenses (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            category VARCHAR(100) DEFAULT 'general',
            expense_date DATE NOT NULL,
            notes TEXT,
            paid_from_drawer BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'rental_payments' => "CREATE TABLE IF NOT EXISTS rental_payments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            paid_month VARCHAR(7) NOT NULL,
            payment_date DATE NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            currency VARCHAR(10) NOT NULL,
            rental_type ENUM('monthly','yearly') NOT NULL,
            landlord_name VARCHAR(255),
            landlord_phone VARCHAR(50),
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'holidays' => "CREATE TABLE IF NOT EXISTS holidays (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            date DATE NOT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY (date, name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'notifications' => "CREATE TABLE IF NOT EXISTS notifications (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            message TEXT NOT NULL,
            type VARCHAR(50) NOT NULL,
            status ENUM('unread', 'read') DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'media_gallery' => "CREATE TABLE IF NOT EXISTS media_gallery (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            file_path VARCHAR(255) NOT NULL UNIQUE,
            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

        'settings' => "CREATE TABLE IF NOT EXISTS settings (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            setting_name VARCHAR(255) NOT NULL UNIQUE,
            setting_value TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    ];

    $results = [];
    foreach ($tables as $name => $sql) {
        if ($conn->query($sql) === TRUE) {
            $results[] = ['name' => $name, 'status' => 'success'];
        } else {
            $results[] = ['name' => $name, 'status' => 'error', 'msg' => $conn->error];
        }
    }

    // Default Settings
    $default_settings = [
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('system_language', 'ar')",
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('currency', 'MAD')",
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('darkMode', '1')",
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('taxEnabled', '0')",
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('low_quantity_alert', '30')",
        "INSERT IGNORE INTO settings (setting_name, setting_value) VALUES ('critical_quantity_alert', '10')"
    ];

        foreach ($default_settings as $q) {
            $conn->query($q);
        }
    }
} catch (mysqli_sql_exception $e) {
    $error_msg = "خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage();
}

$output_buffer = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Shop - Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background-color: #0E1116; color: white; }
        .glass-panel { background: rgba(31, 41, 55, 0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .bg-primary { background-color: #3B82F6; }
        .hover\:bg-primary-hover:hover { background-color: #2563EB; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-2xl w-full glass-panel rounded-3xl overflow-hidden shadow-2xl animate-fade-in">
        <div class="p-8 border-b border-white/5 text-center">
            <div class="w-20 h-20 bg-blue-500/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <span class="material-icons-round text-blue-500 text-4xl">settings_suggest</span>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">تثبيت Smart Shop</h1>
            <p class="text-gray-400">إعداد قاعدة البيانات والنظام للعمل لأول مرة</p>
        </div>

        <div class="p-8 space-y-6">
            <?php if (isset($error_msg)): ?>
                <div class="bg-red-500/10 border border-red-500/20 p-4 rounded-xl flex items-center gap-3 text-red-400">
                    <span class="material-icons-round">error</span>
                    <p><?php echo $error_msg; ?></p>
                </div>
            <?php else: ?>
                <div class="bg-green-500/10 border border-green-500/20 p-4 rounded-xl flex items-center gap-3 text-green-400 mb-6">
                    <span class="material-icons-round">check_circle</span>
                    <p><?php echo $db_status; ?></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                    <?php foreach ($results as $res): ?>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/5 border border-white/5">
                            <span class="text-sm text-gray-300"><?php echo $res['name']; ?></span>
                            <?php if ($res['status'] === 'success'): ?>
                                <span class="material-icons-round text-green-500 text-sm">done</span>
                            <?php else: ?>
                                <span class="material-icons-round text-red-500 text-sm" title="<?php echo $res['msg']; ?>">close</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-8 pt-8 border-t border-white/5 text-center">
                    <h3 class="text-xl font-bold text-white mb-6">ماذا بعد؟</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="login.php" class="bg-primary hover:bg-primary-hover text-white font-bold py-4 px-6 rounded-2xl transition-all shadow-lg shadow-blue-500/20 flex items-center justify-center gap-2">
                            <span class="material-icons-round">login</span>
                            <span>الذهاب لتسجيل الدخول</span>
                        </a>
                        <a href="register.php" class="bg-white/5 hover:bg-white/10 text-white font-bold py-4 px-6 rounded-2xl border border-white/10 transition-all flex items-center justify-center gap-2">
                            <span class="material-icons-round">person_add</span>
                            <span>إنشاء حساب مدير</span>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    </style>
</body>
</html>
