<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database/Database.php';

echo "Seeding database...\n";

$db = Database::getInstance();
$db->initDb();

// Categories
$categories = [
    ['name' => 'Diagnostic Equipment', 'slug' => 'diagnostic', 'desc' => 'Blood pressure monitors, thermometers, stethoscopes and more'],
    ['name' => 'PPE & Safety', 'slug' => 'ppe', 'desc' => 'Masks, gloves, gowns, and protective equipment'],
    ['name' => 'Mobility Aids', 'slug' => 'mobility', 'desc' => 'Wheelchairs, walkers, crutches and mobility accessories'],
    ['name' => 'Surgical Supplies', 'slug' => 'surgical', 'desc' => 'Surgical instruments, gloves, and sterilization supplies'],
    ['name' => 'First Aid', 'slug' => 'first-aid', 'desc' => 'First aid kits, bandages, and emergency supplies'],
    ['name' => 'Patient Care', 'slug' => 'patient-care', 'desc' => 'Bedding, gloves, and daily care essentials']
];

foreach ($categories as $c) {
    $db->prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)')->run($c['name'], $c['slug'], $c['desc']);
}

$catRows = $db->prepare('SELECT * FROM categories')->all();
$catMap = [];
foreach ($catRows as $c) $catMap[$c['name']] = $c['id'];

// Products
$products = [
    ['name' => 'Digital Blood Pressure Monitor', 'slug' => 'digital-blood-pressure-monitor', 'desc' => 'Automatic upper arm blood pressure monitor with large LCD display and irregular heartbeat detection. FDA approved for clinical accuracy.', 'price' => 49.99, 'compare' => 69.99, 'stock' => 150, 'cat' => 'Diagnostic Equipment', 'featured' => 1],
    ['name' => 'Professional Stethoscope', 'slug' => 'professional-stethoscope', 'desc' => 'High-quality acoustic stethoscope with dual-sided chest piece. Suitable for cardiology and general examination.', 'price' => 89.99, 'compare' => 119.99, 'stock' => 200, 'cat' => 'Diagnostic Equipment', 'featured' => 1],
    ['name' => 'Clinical Thermometer (Digital)', 'slug' => 'clinical-thermometer-digital', 'desc' => 'Fast and accurate digital thermometer with flexible tip. Suitable for oral, rectal, or underarm use.', 'price' => 12.99, 'compare' => null, 'stock' => 500, 'cat' => 'Diagnostic Equipment', 'featured' => 0],
    ['name' => 'Pulse Oximeter', 'slug' => 'pulse-oximeter', 'desc' => 'Fingertip pulse oximeter for SpO2 and pulse rate monitoring. Compact and portable with OLED display.', 'price' => 29.99, 'compare' => 39.99, 'stock' => 300, 'cat' => 'Diagnostic Equipment', 'featured' => 1],
    ['name' => 'N95 Respirator Masks (Box of 20)', 'slug' => 'n95-respirator-masks', 'desc' => 'NIOSH-approved N95 particulate respirator masks. 3-layer protection with adjustable nose clip.', 'price' => 24.99, 'compare' => 34.99, 'stock' => 1000, 'cat' => 'PPE & Safety', 'featured' => 1],
    ['name' => 'Surgical Face Masks (Box of 50)', 'slug' => 'surgical-face-masks', 'desc' => 'Disposable 3-ply surgical face masks with ear loops. ASTM Level 3 rated for fluid resistance.', 'price' => 14.99, 'compare' => 19.99, 'stock' => 2000, 'cat' => 'PPE & Safety', 'featured' => 0],
    ['name' => 'Nitrile Exam Gloves (Box of 100)', 'slug' => 'nitrile-exam-gloves', 'desc' => 'Powder-free nitrile examination gloves. Latex-free, ambidextrous, and textured for grip.', 'price' => 18.99, 'compare' => 24.99, 'stock' => 800, 'cat' => 'PPE & Safety', 'featured' => 1],
    ['name' => 'Isolation Gown (Pack of 10)', 'slug' => 'isolation-gown-pack', 'desc' => 'Disposable isolation gowns with thumb loops. Fluid resistant and breathable material.', 'price' => 39.99, 'compare' => null, 'stock' => 300, 'cat' => 'PPE & Safety', 'featured' => 0],
    ['name' => 'Standard Wheelchair', 'slug' => 'standard-wheelchair', 'desc' => 'Lightweight folding wheelchair with padded armrests and swing-away footrests. Weight capacity: 250 lbs.', 'price' => 299.99, 'compare' => 399.99, 'stock' => 50, 'cat' => 'Mobility Aids', 'featured' => 1],
    ['name' => 'Rolling Walker with Seat', 'slug' => 'rolling-walker-seat', 'desc' => '4-wheeled rollator walker with padded seat and storage pouch. Height adjustable with ergonomic handles.', 'price' => 129.99, 'compare' => 159.99, 'stock' => 75, 'cat' => 'Mobility Aids', 'featured' => 0],
    ['name' => 'Adjustable Crutches (Pair)', 'slug' => 'adjustable-crutches-pair', 'desc' => 'Aluminum underarm crutches with ergonomic hand grips. Height adjustable from 4\'10" to 6\'5".', 'price' => 44.99, 'compare' => 54.99, 'stock' => 120, 'cat' => 'Mobility Aids', 'featured' => 0],
    ['name' => 'Surgical Scalpel Set', 'slug' => 'surgical-scalpel-set', 'desc' => 'Premium surgical scalpel handle with #3 handle and #10, #11, #15 blades. Sterile and individually wrapped.', 'price' => 34.99, 'compare' => 44.99, 'stock' => 200, 'cat' => 'Surgical Supplies', 'featured' => 0],
    ['name' => 'Surgical Suture Kit', 'slug' => 'surgical-suture-kit', 'desc' => 'Complete suture kit with needle holder, tissue forceps, scissors, and assorted sutures.', 'price' => 49.99, 'compare' => null, 'stock' => 150, 'cat' => 'Surgical Supplies', 'featured' => 0],
    ['name' => 'Sterilization Pouches (Box of 200)', 'slug' => 'sterilization-pouches', 'desc' => 'Self-sealing sterilization pouches with indicator. Compatible with steam and ethylene oxide sterilization.', 'price' => 22.99, 'compare' => 29.99, 'stock' => 400, 'cat' => 'Surgical Supplies', 'featured' => 0],
    ['name' => 'Deluxe First Aid Kit (120 Pieces)', 'slug' => 'deluxe-first-aid-kit', 'desc' => 'Comprehensive first aid kit with bandages, gauze, antiseptic wipes, scissors, and emergency blanket. Perfect for home or office.', 'price' => 34.99, 'compare' => 44.99, 'stock' => 250, 'cat' => 'First Aid', 'featured' => 1],
    ['name' => 'CPR Rescue Mask with Keychain', 'slug' => 'cpr-rescue-mask', 'desc' => 'Compact CPR mask with one-way valve and keychain carrying case. Essential for emergency preparedness.', 'price' => 9.99, 'compare' => null, 'stock' => 500, 'cat' => 'First Aid', 'featured' => 0],
    ['name' => 'Emergency Blanket (Pack of 10)', 'slug' => 'emergency-blanket-pack', 'desc' => 'Mylar thermal emergency blankets. 52" x 84" each. Reflective, waterproof, and windproof.', 'price' => 14.99, 'compare' => 19.99, 'stock' => 300, 'cat' => 'First Aid', 'featured' => 0],
    ['name' => 'Hospital Grade Disposable Gloves (Box of 200)', 'slug' => 'hospital-gloves-200', 'desc' => 'Heavy-duty disposable gloves for patient care. Powder-free, latex-free, with beaded cuff.', 'price' => 28.99, 'compare' => 36.99, 'stock' => 600, 'cat' => 'Patient Care', 'featured' => 0],
    ['name' => 'Patient Bed Pad (Waterproof, 5-Pack)', 'slug' => 'patient-bed-pad', 'desc' => 'Reusable waterproof bed pads 30"x36". Machine washable with absorbent core and waterproof backing.', 'price' => 39.99, 'compare' => 49.99, 'stock' => 180, 'cat' => 'Patient Care', 'featured' => 0],
    ['name' => 'Disposable Underpad (50-Pack)', 'slug' => 'disposable-underpad', 'desc' => 'Heavy-absorbency disposable underpads with waterproof backing. 23" x 36".', 'price' => 24.99, 'compare' => null, 'stock' => 350, 'cat' => 'Patient Care', 'featured' => 0]
];

foreach ($products as $p) {
    $image = '/uploads/products/' . $p['slug'] . '.svg';
    $db->prepare('INSERT IGNORE INTO products (name, slug, description, price, compare_price, stock, category_id, featured, image) VALUES (?,?,?,?,?,?,?,?,?)')
        ->run($p['name'], $p['slug'], $p['desc'], $p['price'], $p['compare'], $p['stock'], $catMap[$p['cat']], $p['featured'], $image);
}

// Users
$adminPw = password_hash('admin123', PASSWORD_BCRYPT);
$db->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)')->run('Admin', 'admin@medisupply.com', $adminPw, 'admin');

$customerPw = password_hash('customer123', PASSWORD_BCRYPT);
$db->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)')->run('John Customer', 'john@example.com', $customerPw, 'customer');

$pw = password_hash('password123', PASSWORD_BCRYPT);
$db->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)')->run('Dr. Sarah Williams', 'sarah.williams@hospital.org', $pw, 'customer');
$db->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)')->run('Nurse Mike Johnson', 'mike.johnson@clinic.com', $pw, 'customer');
$db->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)')->run('Emily Rodriguez', 'emily.r@homecare.org', $pw, 'customer');

$userRows = $db->prepare('SELECT id, email FROM users')->all();
$userMap = [];
foreach ($userRows as $u) $userMap[$u['email']] = $u['id'];

$prodRows = $db->prepare('SELECT id, slug FROM products')->all();
$prodMap = [];
foreach ($prodRows as $p) $prodMap[$p['slug']] = $p['id'];

// Reviews
$reviews = [
    ['slug' => 'digital-blood-pressure-monitor', 'email' => 'sarah.williams@hospital.org', 'rating' => 5, 'comment' => 'Excellent accuracy. We use these in our cardiology department and they consistently match our wall-mounted monitors.', 'days' => 5],
    ['slug' => 'digital-blood-pressure-monitor', 'email' => 'john@example.com', 'rating' => 4, 'comment' => 'Easy to use at home. The large display is helpful for my elderly father.', 'days' => 12],
    ['slug' => 'professional-stethoscope', 'email' => 'sarah.williams@hospital.org', 'rating' => 5, 'comment' => 'Superb acoustic quality. Picks up even subtle heart murmurs clearly. Comparable to my much more expensive scope.', 'days' => 3],
    ['slug' => 'n95-respirator-masks', 'email' => 'mike.johnson@clinic.com', 'rating' => 5, 'comment' => 'Great fit and breathable. Our entire clinic switched to these after trying a sample box.', 'days' => 7],
    ['slug' => 'nitrile-exam-gloves', 'email' => 'mike.johnson@clinic.com', 'rating' => 4, 'comment' => 'Good quality gloves, no tears during use. Sizing runs slightly large.', 'days' => 10],
    ['slug' => 'pulse-oximeter', 'email' => 'emily.r@homecare.org', 'rating' => 5, 'comment' => 'Accurate and fast readings. I use this for my home care patients and it never fails.', 'days' => 2],
    ['slug' => 'standard-wheelchair', 'email' => 'emily.r@homecare.org', 'rating' => 4, 'comment' => 'Sturdy and comfortable. Folds easily for transport. Would recommend for home use.', 'days' => 15],
    ['slug' => 'deluxe-first-aid-kit', 'email' => 'john@example.com', 'rating' => 5, 'comment' => 'Comprehensive kit with everything you need. Great value for the price.', 'days' => 20],
    ['slug' => 'clinical-thermometer-digital', 'email' => 'emily.r@homecare.org', 'rating' => 4, 'comment' => 'Fast and accurate. The flexible tip is a nice feature for pediatric patients.', 'days' => 8],
    ['slug' => 'surgical-face-masks', 'email' => 'mike.johnson@clinic.com', 'rating' => 4, 'comment' => 'Reliable everyday masks. Comfortable for extended wear during long shifts.', 'days' => 6],
    ['slug' => 'rolling-walker-seat', 'email' => 'emily.r@homecare.org', 'rating' => 5, 'comment' => 'My patient loves this walker. The seat is a game changer for their grocery trips.', 'days' => 4],
    ['slug' => 'isolation-gown-pack', 'email' => 'sarah.williams@hospital.org', 'rating' => 3, 'comment' => 'Adequate for basic use. The material could be thicker for higher-risk procedures.', 'days' => 18]
];

foreach ($reviews as $r) {
    $pid = $prodMap[$r['slug']] ?? null;
    $uid = $userMap[$r['email']] ?? null;
    if ($pid && $uid) {
        $db->prepare('INSERT IGNORE INTO reviews (product_id, user_id, rating, comment, created_at) VALUES (?,?,?,?,DATE_SUB(NOW(), INTERVAL ? DAY))')
            ->run($pid, $uid, $r['rating'], $r['comment'], $r['days']);
    }
}

// Coupons
$db->prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)')
    ->run('WELCOME10', 'percentage', 10, 0, 100, '2027-12-31', 1);
$db->prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)')
    ->run('SAVE20', 'percentage', 20, 100, 50, '2027-12-31', 1);
$db->prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)')
    ->run('FREESHIP', 'fixed', 9.99, 0, 200, '2027-12-31', 1);

// Banners
$db->prepare('INSERT IGNORE INTO banners (title, subtitle, link, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?)')
    ->run('Premium Medical Supplies', 'Quality products for healthcare professionals and home care', '/products', 'from-blue-600 to-blue-800', 1, 1);
$db->prepare('INSERT IGNORE INTO banners (title, subtitle, link, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?)')
    ->run('Free Shipping Over $100', 'On all orders across the continental US', '/products', 'from-green-600 to-green-800', 1, 2);

// Settings
$defaults = [
    ['shipping_threshold', '100'],
    ['shipping_cost', '9.99'],
    ['tax_rate', '0']
];
foreach ($defaults as $d) {
    $db->prepare('INSERT IGNORE INTO settings (`key`, `value`) VALUES (?,?)')->run($d[0], $d[1]);
}

echo "Database seeded successfully!\n";
echo "---\n";
echo "Admin login: admin@medisupply.com / admin123\n";
echo "Customer login: john@example.com / customer123\n";
echo "Coupons: WELCOME10 (10% off), SAVE20 (20% off \$100+), FREESHIP (free shipping)\n";
