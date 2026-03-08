<?php
// generate_test_data.php
// Script to generate fake test data for Smart Shop

require_once 'db.php';

// Configuration
$DAYS_TO_SIMULATE = 30;
$PRODUCTS_COUNT = 50;
$CUSTOMERS_COUNT = 20;
$MAX_DAILY_ORDERS = 15;
$MIN_DAILY_ORDERS = 5;

// Helper Functions
function getRandomName() {
    $firstNames = ['محمد', 'أحمد', 'فاطمة', 'خديجة', 'يوسف', 'عمر', 'علي', 'سارة', 'مريم', 'حسن', 'إبراهيم', 'زينب', 'هدى', 'كريم', 'ليلى'];
    $lastNames = ['العلوي', 'الإدريسي', 'التازي', 'الفاسي', 'المنصوري', 'بنسودة', 'العمراوي', 'الناصري', 'الرحماني', 'الداودي'];
    return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
}

function getRandomPhone() {
    return '06' . rand(10000000, 99999999);
}

function getRandomEmail($name) {
    $latin_names = ['mohamed', 'ahmed', 'fatima', 'khadija', 'youssef', 'omar', 'ali', 'sara', 'meryem', 'hassan', 'ibrahim', 'zainab', 'houda', 'karim', 'layla'];
    $latin_last = ['alaoui', 'idrissi', 'tazi', 'fassi', 'mansouri', 'bensouda', 'amraoui', 'nassiri', 'rahmani', 'daoudi'];
    return $latin_names[array_rand($latin_names)] . '.' . $latin_last[array_rand($latin_last)] . rand(10, 99) . '@example.com';
}

function getRandomAddress() {
    $streets = ['شارع محمد الخامس', 'شارع الحسن الثاني', 'حي الرياض', 'حي السلام', 'شارع الجيش الملكي', 'حي المنصور', 'زنقة فاس', 'حي الوفاء'];
    return $streets[array_rand($streets)] . ' رقم ' . rand(1, 100);
}

function getRandomCity() {
    $cities = ['الدار البيضاء', 'الرباط', 'مراكش', 'طنجة', 'فاس', 'أكادير', 'مكناس', 'وجدة', 'القنيطرة', 'تطوان'];
    return $cities[array_rand($cities)];
}

function getCategories($conn) {
    $cats = [];
    $result = $conn->query("SELECT id FROM categories");
    while($row = $result->fetch_assoc()) $cats[] = $row['id'];
    return $cats;
}

function getProducts($conn) {
    $prods = [];
    $result = $conn->query("SELECT id, price, cost_price, quantity, name, category_id, barcode, image, created_at FROM products");
    while($row = $result->fetch_assoc()) $prods[] = $row;
    return $prods;
}

function getCustomers($conn) {
    $custs = [];
    $result = $conn->query("SELECT id FROM customers");
    while($row = $result->fetch_assoc()) $custs[] = $row['id'];
    return $custs;
}

function isHolidayDate($conn, $date) {
    $stmt = $conn->prepare("SELECT name FROM holidays WHERE date = ?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) return $row['name'];
    
    // Check weekends (default Sat/Sun or just Sun?)
    // Assuming Sunday is holiday
    /*
    if (date('N', strtotime($date)) == 7) {
        return 'عطلة أسبوعية (الأحد)';
    }
    */
    return false;
}

echo "<h1>Generating Test Data...</h1>";

// 1. Ensure Categories Exist
$categories = getCategories($conn);
if (empty($categories)) {
    echo "Creating Categories...<br>";
    $cats = ['مواد غذائية', 'مشروبات', 'منظفات', 'إلكترونيات', 'ملابس', 'أدوات منزلية'];
    foreach ($cats as $c) {
        $conn->query("INSERT INTO categories (name) VALUES ('$c')");
    }
    $categories = getCategories($conn);
}

// 2. Ensure Products Exist
$products = getProducts($conn);
if (count($products) < $PRODUCTS_COUNT) {
    echo "Creating Products...<br>";
    for ($i = 0; $i < $PRODUCTS_COUNT; $i++) {
        $name = "منتج تجريبي " . ($i + 1);
        $price = rand(10, 500);
        $cost = $price * 0.7;
        $qty = rand(10, 100);
        $cat = $categories[array_rand($categories)];
        $barcode = rand(10000000, 99999999);
        
        $stmt = $conn->prepare("INSERT INTO products (name, price, cost_price, quantity, category_id, barcode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sddiis", $name, $price, $cost, $qty, $cat, $barcode);
        $stmt->execute();
    }
    $products = getProducts($conn);
}

// Ensure Removed Products exist
$checkRemoved = $conn->query("SELECT id FROM removed_products LIMIT 1");
if ($checkRemoved->num_rows == 0) {
    echo "Creating Removed Products...<br>";
    for ($i = 0; $i < 5; $i++) {
        $p = $products[array_rand($products)];
        $removedAt = date('Y-m-d H:i:s', strtotime("-" . rand(1, 20) . " days"));
        $stmt = $conn->prepare("INSERT INTO removed_products (id, name, price, quantity, category_id, barcode, image, created_at, removed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isdiissss", $p['id'], $p['name'], $p['price'], $p['quantity'], $p['category_id'], $p['barcode'], $p['image'], $p['created_at'], $removedAt);
        $stmt->execute();
    }
}

// 3. Ensure Customers Exist
$customers = getCustomers($conn);
if (count($customers) < $CUSTOMERS_COUNT) {
    echo "Creating Customers...<br>";
    for ($i = 0; $i < $CUSTOMERS_COUNT; $i++) {
        $name = getRandomName();
        $phone = getRandomPhone();
        $email = getRandomEmail($name);
        $address = getRandomAddress();
        $city = getRandomCity();
        $stmt = $conn->prepare("INSERT INTO customers (name, phone, email, address, city) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $address, $city);
        $stmt->execute();
    }
    $customers = getCustomers($conn);
}

// Ensure Notifications exist
$checkNotifs = $conn->query("SELECT id FROM notifications LIMIT 1");
if ($checkNotifs->num_rows == 0) {
    echo "Creating Notifications...<br>";
    $types = ['low_stock', 'new_sale', 'business_day_start', 'business_day_end', 'product_delete', 'refund'];
    for ($i = 0; $i < 10; $i++) {
        $type = $types[array_rand($types)];
        $msg = "رسالة تجريبية " . ($i + 1);
        $status = rand(0, 1) ? 'unread' : 'read';
        $createdAt = date('Y-m-d H:i:s', strtotime("-" . rand(1, 30) . " days"));
        $stmt = $conn->prepare("INSERT INTO notifications (message, type, status, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $msg, $type, $status, $createdAt);
        $stmt->execute();
    }
}

// 4. Simulate Activity
echo "Simulating $DAYS_TO_SIMULATE days of activity...<br>";

$startDate = date('Y-m-d', strtotime("-$DAYS_TO_SIMULATE days"));
$endDate = date('Y-m-d'); // Today

$currentDate = $startDate;
while ($currentDate <= $endDate) {
    echo "Processing $currentDate... ";
    
    // Check if data already exists for this day to avoid duplication on re-run
    $check = $conn->query("SELECT id FROM business_days WHERE DATE(start_time) = '$currentDate'");
    if ($check->num_rows > 0) {
        echo "Skipping (Already exists)<br>";
        $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        continue;
    }

    $isHoliday = isHolidayDate($conn, $currentDate);
    
    // Start Business Day
    $openingBalance = rand(500, 2000);
    $startTime = $currentDate . ' ' . sprintf("%02d", rand(8, 10)) . ':00:00';
    
    // Assuming admin user id 1
    $conn->query("INSERT INTO business_days (start_time, opening_balance, user_id) VALUES ('$startTime', $openingBalance, 1)");
    $dayId = $conn->insert_id;
    
    // Variables for closing balance
    $totalSales = 0;
    $totalRefunds = 0;
    $drawerExpenses = 0;
    
    // Generate Invoices
    $numOrders = rand($MIN_DAILY_ORDERS, $MAX_DAILY_ORDERS);
    if ($isHoliday) $numOrders = round($numOrders * 0.5); // Less sales on holidays? Or maybe more? Let's say less for logic variation.
    
    for ($j = 0; $j < $numOrders; $j++) {
        $hour = rand(9, 20);
        $minute = rand(0, 59);
        $invTime = $currentDate . ' ' . sprintf("%02d", $hour) . ':' . sprintf("%02d", $minute) . ':00';
        
        // Items
        $numItems = rand(1, 5);
        $invoiceTotal = 0;
        $invoiceItems = [];
        
        for ($k = 0; $k < $numItems; $k++) {
            $prod = $products[array_rand($products)];
            $qty = rand(1, 3);
            $invoiceTotal += $prod['price'] * $qty;
            $invoiceItems[] = ['product' => $prod, 'qty' => $qty];
        }
        
        $customerId = (rand(0, 10) > 3) ? $customers[array_rand($customers)] : null; // 70% chance of registered customer
        
        $holidayName = $isHoliday ? $isHoliday : null;
        $isHolidayFlag = $isHoliday ? 1 : 0;
        
        $paymentMethod = 'cash';
        $paymentStatus = 'paid';
        $paidAmount = $invoiceTotal;
        $amountReceived = $invoiceTotal;
        $changeDue = 0;

        if ($customerId && rand(1, 100) <= 30) { // 30% chance of credit if customer exists
            $paymentMethod = 'credit';
            if (rand(0, 1)) {
                $paymentStatus = 'unpaid';
                $paidAmount = 0;
                $amountReceived = 0;
            } else {
                $paymentStatus = 'partial';
                $paidAmount = round($invoiceTotal * rand(10, 50) / 100, 2);
                $amountReceived = $paidAmount;
            }
            // Update customer balance
            $unpaid = $invoiceTotal - $paidAmount;
            $conn->query("UPDATE customers SET balance = balance + $unpaid WHERE id = $customerId");
        }

        $stmt = $conn->prepare("INSERT INTO invoices (customer_id, total, created_at, is_holiday, holiday_name, payment_method, amount_received, change_due, payment_status, paid_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("idssssddsd", $customerId, $invoiceTotal, $invTime, $isHolidayFlag, $holidayName, $paymentMethod, $amountReceived, $changeDue, $paymentStatus, $paidAmount);
        $stmt->execute();
        $invoiceId = $stmt->insert_id;
        
        // Insert Items
        $stmtItem = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_id, product_name, quantity, price, cost_price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($invoiceItems as $item) {
            $p = $item['product'];
            $q = $item['qty'];
            $stmtItem->bind_param("iisidd", $invoiceId, $p['id'], $p['name'], $q, $p['price'], $p['cost_price']);
            $stmtItem->execute();
            
            // Update stock (decrement)
            $conn->query("UPDATE products SET quantity = quantity - $q WHERE id = " . $p['id']);
        }
        
        $totalSales += $paidAmount;
        
        // Chance of Refund (5%)
        if (rand(1, 100) <= 5) {
            $refundAmount = $invoiceTotal; // Full refund for simplicity
            $itemsJson = json_encode($invoiceItems);
            $reason = "استرجاع تجريبي";
            
            $stmtRef = $conn->prepare("INSERT INTO refunds (invoice_id, amount, items_json, reason, created_at) VALUES (?, ?, ?, ?, ?)");
            $refundTime = date('Y-m-d H:i:s', strtotime($invTime . ' +1 hour'));
            $stmtRef->bind_param("idsss", $invoiceId, $refundAmount, $itemsJson, $reason, $refundTime);
            $stmtRef->execute();
            
            $totalRefunds += $refundAmount;
            
            // Restock
            foreach ($invoiceItems as $item) {
                $p = $item['product'];
                $q = $item['qty'];
                $conn->query("UPDATE products SET quantity = quantity + $q WHERE id = " . $p['id']);
            }
        }
    }
    
    // Generate Expenses
    $numExpenses = rand(0, 2);
    for ($e = 0; $e < $numExpenses; $e++) {
        $amount = rand(20, 200);
        $paidFromDrawer = (rand(0, 1) == 1);
        $title = "مصروف " . rand(1, 100);
        $expTime = $currentDate; // Expenses usually by date
        
        $stmtExp = $conn->prepare("INSERT INTO expenses (title, amount, expense_date, paid_from_drawer, created_at) VALUES (?, ?, ?, ?, ?)");
        $createdAt = $currentDate . ' 12:00:00';
        $stmtExp->bind_param("sdsis", $title, $amount, $expTime, $paidFromDrawer, $createdAt);
        $stmtExp->execute();
        
        if ($paidFromDrawer) {
            $drawerExpenses += $amount;
        }
    }
    
    // Debt Repayments simulation (random chance per day)
    if (rand(1, 100) <= 20) {
        $debtors = [];
        $res = $conn->query("SELECT id, balance FROM customers WHERE balance > 0");
        while($row = $res->fetch_assoc()) $debtors[] = $row;
        
        if (!empty($debtors)) {
            $debtor = $debtors[array_rand($debtors)];
            $payAmount = round($debtor['balance'] * rand(20, 100) / 100, 2);
            $payTime = $currentDate . ' ' . rand(10, 18) . ':' . rand(10, 59) . ':00';
            
            $stmtPay = $conn->prepare("INSERT INTO payments (customer_id, amount, payment_date, notes) VALUES (?, ?, ?, 'دفعة تجريبية')");
            $stmtPay->bind_param("ids", $debtor['id'], $payAmount, $payTime);
            $stmtPay->execute();
            
            $conn->query("UPDATE customers SET balance = balance - $payAmount WHERE id = " . $debtor['id']);
            $totalSales += $payAmount;
            echo " (Repayment: $payAmount)";
        }
    }

    // Close Business Day
    $closingBalance = $openingBalance + $totalSales - $totalRefunds - $drawerExpenses;
    $endTime = $currentDate . ' 21:00:00';
    
    $stmtClose = $conn->prepare("UPDATE business_days SET end_time = ?, closing_balance = ? WHERE id = ?");
    $stmtClose->bind_param("sdi", $endTime, $closingBalance, $dayId);
    $stmtClose->execute();
    
    echo "Done (Sales: $totalSales, Refunds: $totalRefunds)<br>";
    
    $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
}

echo "<h2>Test Data Generation Complete!</h2>";
echo "<a href='index.php'>Go to Dashboard</a>";
?>