<?php
require_once 'db.php';

echo "<h2>Adding 10 Test Products...</h2>";

// 1. Ensure a default category exists
$cat_name = 'مواد عامة';
$check_cat = $conn->query("SELECT id FROM categories WHERE name = '$cat_name'");
if ($check_cat && $check_cat->num_rows > 0) {
    $category_id = $check_cat->fetch_assoc()['id'];
} else {
    $conn->query("INSERT INTO categories (name, description) VALUES ('$cat_name', 'تصنيف افتراضي للمنتجات التجريبية')");
    $category_id = $conn->insert_id;
}

// 2. Define 10 test products
$test_products = [
    ['زيت زيتون 1 لتر', 85.00, 70.00, 50, '6111234567890'],
    ['أرز بسمتي 5 كجم', 120.00, 100.00, 30, '6111234567891'],
    ['شاي أخضر 200 جرام', 25.00, 18.00, 100, '6111234567892'],
    ['حليب كامل الدسم 1 لتر', 12.00, 9.50, 60, '6111234567893'],
    ['دقيق ممتاز 10 كجم', 55.00, 45.00, 40, '6111234567894'],
    ['مكرونة سباجيتي 500 جرام', 8.50, 6.00, 80, '6111234567895'],
    ['صلصة طماطم 400 جرام', 15.00, 12.00, 50, '6111234567896'],
    ['سكر أبيض 2 كجم', 18.00, 15.00, 100, '6111234567897'],
    ['ملح طعام 1 كجم', 3.00, 2.00, 200, '6111234567898'],
    ['عسل نحل طبيعي 500 جرام', 95.00, 75.00, 25, '6111234567899']
];

$stmt = $conn->prepare("INSERT INTO products (name, price, cost_price, quantity, category_id, barcode) VALUES (?, ?, ?, ?, ?, ?)");
$success_count = 0;

foreach ($test_products as $p) {
    $stmt->bind_param("sddiis", $p[0], $p[1], $p[2], $p[3], $category_id, $p[4]);
    if ($stmt->execute()) {
        $success_count++;
        echo "✓ Added: " . $p[0] . "<br>";
    } else {
        echo "✗ Error adding " . $p[0] . ": " . $conn->error . "<br>";
    }
}

$stmt->close();
echo "<h3>Successfully added $success_count products.</h3>";
$conn->close();
?>
