const db = require('./database');
const bcrypt = require('bcryptjs');

async function seed() {
  await db.initDb();
  console.log('Seeding database...');

  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('Diagnostic Equipment', 'diagnostic', 'Blood pressure monitors, thermometers, stethoscopes and more');
  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('PPE & Safety', 'ppe', 'Masks, gloves, gowns, and protective equipment');
  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('Mobility Aids', 'mobility', 'Wheelchairs, walkers, crutches and mobility accessories');
  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('Surgical Supplies', 'surgical', 'Surgical instruments, gloves, and sterilization supplies');
  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('First Aid', 'first-aid', 'First aid kits, bandages, and emergency supplies');
  await db.prepare('INSERT IGNORE INTO categories (name, slug, description) VALUES (?, ?, ?)').run('Patient Care', 'patient-care', 'Bedding, gloves, and daily care essentials');

  const categories = await db.prepare('SELECT * FROM categories').all();
  const catMap = {};
  categories.forEach(c => catMap[c.name] = c.id);

  const products = [
    { name: 'Digital Blood Pressure Monitor', slug: 'digital-blood-pressure-monitor', description: 'Automatic upper arm blood pressure monitor with large LCD display and irregular heartbeat detection. FDA approved for clinical accuracy.', price: 49.99, compare_price: 69.99, stock: 150, category: 'Diagnostic Equipment', featured: 1 },
    { name: 'Professional Stethoscope', slug: 'professional-stethoscope', description: 'High-quality acoustic stethoscope with dual-sided chest piece. Suitable for cardiology and general examination.', price: 89.99, compare_price: 119.99, stock: 200, category: 'Diagnostic Equipment', featured: 1 },
    { name: 'Clinical Thermometer (Digital)', slug: 'clinical-thermometer-digital', description: 'Fast and accurate digital thermometer with flexible tip. Suitable for oral, rectal, or underarm use.', price: 12.99, compare_price: null, stock: 500, category: 'Diagnostic Equipment', featured: 0 },
    { name: 'Pulse Oximeter', slug: 'pulse-oximeter', description: 'Fingertip pulse oximeter for SpO2 and pulse rate monitoring. Compact and portable with OLED display.', price: 29.99, compare_price: 39.99, stock: 300, category: 'Diagnostic Equipment', featured: 1 },
    { name: 'N95 Respirator Masks (Box of 20)', slug: 'n95-respirator-masks', description: 'NIOSH-approved N95 particulate respirator masks. 3-layer protection with adjustable nose clip.', price: 24.99, compare_price: 34.99, stock: 1000, category: 'PPE & Safety', featured: 1 },
    { name: 'Surgical Face Masks (Box of 50)', slug: 'surgical-face-masks', description: 'Disposable 3-ply surgical face masks with ear loops. ASTM Level 3 rated for fluid resistance.', price: 14.99, compare_price: 19.99, stock: 2000, category: 'PPE & Safety', featured: 0 },
    { name: 'Nitrile Exam Gloves (Box of 100)', slug: 'nitrile-exam-gloves', description: 'Powder-free nitrile examination gloves. Latex-free, ambidextrous, and textured for grip.', price: 18.99, compare_price: 24.99, stock: 800, category: 'PPE & Safety', featured: 1 },
    { name: 'Isolation Gown (Pack of 10)', slug: 'isolation-gown-pack', description: 'Disposable isolation gowns with thumb loops. Fluid resistant and breathable material.', price: 39.99, compare_price: null, stock: 300, category: 'PPE & Safety', featured: 0 },
    { name: 'Standard Wheelchair', slug: 'standard-wheelchair', description: 'Lightweight folding wheelchair with padded armrests and swing-away footrests. Weight capacity: 250 lbs.', price: 299.99, compare_price: 399.99, stock: 50, category: 'Mobility Aids', featured: 1 },
    { name: 'Rolling Walker with Seat', slug: 'rolling-walker-seat', description: '4-wheeled rollator walker with padded seat and storage pouch. Height adjustable with ergonomic handles.', price: 129.99, compare_price: 159.99, stock: 75, category: 'Mobility Aids', featured: 0 },
    { name: 'Adjustable Crutches (Pair)', slug: 'adjustable-crutches-pair', description: 'Aluminum underarm crutches with ergonomic hand grips. Height adjustable from 4\'10" to 6\'5".', price: 44.99, compare_price: 54.99, stock: 120, category: 'Mobility Aids', featured: 0 },
    { name: 'Surgical Scalpel Set', slug: 'surgical-scalpel-set', description: 'Premium surgical scalpel handle with #3 handle and #10, #11, #15 blades. Sterile and individually wrapped.', price: 34.99, compare_price: 44.99, stock: 200, category: 'Surgical Supplies', featured: 0 },
    { name: 'Surgical Suture Kit', slug: 'surgical-suture-kit', description: 'Complete suture kit with needle holder, tissue forceps, scissors, and assorted sutures.', price: 49.99, compare_price: null, stock: 150, category: 'Surgical Supplies', featured: 0 },
    { name: 'Sterilization Pouches (Box of 200)', slug: 'sterilization-pouches', description: 'Self-sealing sterilization pouches with indicator. Compatible with steam and ethylene oxide sterilization.', price: 22.99, compare_price: 29.99, stock: 400, category: 'Surgical Supplies', featured: 0 },
    { name: 'Deluxe First Aid Kit (120 Pieces)', slug: 'deluxe-first-aid-kit', description: 'Comprehensive first aid kit with bandages, gauze, antiseptic wipes, scissors, and emergency blanket. Perfect for home or office.', price: 34.99, compare_price: 44.99, stock: 250, category: 'First Aid', featured: 1 },
    { name: 'CPR Rescue Mask with Keychain', slug: 'cpr-rescue-mask', description: 'Compact CPR mask with one-way valve and keychain carrying case. Essential for emergency preparedness.', price: 9.99, compare_price: null, stock: 500, category: 'First Aid', featured: 0 },
    { name: 'Emergency Blanket (Pack of 10)', slug: 'emergency-blanket-pack', description: 'Mylar thermal emergency blankets. 52" x 84" each. Reflective, waterproof, and windproof.', price: 14.99, compare_price: 19.99, stock: 300, category: 'First Aid', featured: 0 },
    { name: 'Hospital Grade Disposable Gloves (Box of 200)', slug: 'hospital-gloves-200', description: 'Heavy-duty disposable gloves for patient care. Powder-free, latex-free, with beaded cuff.', price: 28.99, compare_price: 36.99, stock: 600, category: 'Patient Care', featured: 0 },
    { name: 'Patient Bed Pad (Waterproof, 5-Pack)', slug: 'patient-bed-pad', description: 'Reusable waterproof bed pads 30"x36". Machine washable with absorbent core and waterproof backing.', price: 39.99, compare_price: 49.99, stock: 180, category: 'Patient Care', featured: 0 },
    { name: 'Disposable Underpad (50-Pack)', slug: 'disposable-underpad', description: 'Heavy-absorbency disposable underpads with waterproof backing. 23" x 36".', price: 24.99, compare_price: null, stock: 350, category: 'Patient Care', featured: 0 }
  ];

  for (const p of products) {
    await db.prepare('INSERT IGNORE INTO products (name, slug, description, price, compare_price, stock, category_id, featured) VALUES (?,?,?,?,?,?,?,?)')
      .run(p.name, p.slug, p.description, p.price, p.compare_price, p.stock, catMap[p.category], p.featured);
  }

  const adminPassword = bcrypt.hashSync('admin123', 10);
  await db.prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)').run('Admin', 'admin@medisupply.com', adminPassword, 'admin');

  const customerPassword = bcrypt.hashSync('customer123', 10);
  await db.prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?,?,?,?)').run('John Customer', 'john@example.com', customerPassword, 'customer');

  await db.prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)').run('WELCOME10', 'percentage', 10, 0, 100, '2027-12-31', 1);
  await db.prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)').run('SAVE20', 'percentage', 20, 100, 50, '2027-12-31', 1);
  await db.prepare('INSERT IGNORE INTO coupons (code, discount_type, discount_value, min_order, max_uses, expires_at, is_active) VALUES (?,?,?,?,?,?,?)').run('FREESHIP', 'fixed', 9.99, 0, 200, '2027-12-31', 1);

  await db.prepare('INSERT IGNORE INTO banners (title, subtitle, link, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?)').run('Premium Medical Supplies', 'Quality products for healthcare professionals and home care', '/products', 'from-blue-600 to-blue-800', 1, 1);
  await db.prepare('INSERT IGNORE INTO banners (title, subtitle, link, bg_color, is_active, sort_order) VALUES (?,?,?,?,?,?)').run('Free Shipping Over $100', 'On all orders across the continental US', '/products', 'from-green-600 to-green-800', 1, 2);

  console.log('Database seeded successfully!');
  console.log('---');
  console.log('Admin login: admin@medisupply.com / admin123');
  console.log('Customer login: john@example.com / customer123');
  console.log('Coupons: WELCOME10 (10% off), SAVE20 (20% off $100+), FREESHIP (free shipping)');
  process.exit(0);
}

seed().catch(e => { console.error(e); process.exit(1); });
