const mysql = require('mysql2/promise');
const config = require('./config');

let pool;

function getPool() {
  if (!pool) {
    pool = mysql.createPool(config.db);
  }
  return pool;
}

function toNumbers(row) {
  if (!row) return row;
  const numericKeys = ['price', 'compare_price', 'total', 'subtotal', 'shipping', 'tax', 'discount_value', 'min_order', 'avg_order', 'total_spent'];
  for (const key of Object.keys(row)) {
    if (typeof row[key] === 'string' && (numericKeys.includes(key) || key.endsWith('rice') || key.endsWith('total') || key.endsWith('spent') || key.endsWith('venue') || key.endsWith('alue') || key.endsWith('rders'))) {
      const n = Number(row[key]);
      if (!isNaN(n)) row[key] = n;
    }
  }
  return row;
}

function prepare(sql) {
  const hasLimit = /\bLIMIT\b/i.test(sql);
  return {
    async get(...params) {
      const p = await getPool();
      const query = hasLimit ? sql : sql + ' LIMIT 1';
      const [rows] = await p.execute(query, params);
      return rows.length > 0 ? toNumbers(rows[0]) : null;
    },
    async all(...params) {
      const p = await getPool();
      const [rows] = await p.execute(sql, params);
      return rows.map(toNumbers);
    },
    async run(...params) {
      const p = await getPool();
      const [result] = await p.execute(sql, params);
      return { lastInsertRowid: result.insertId, affectedRows: result.affectedRows };
    }
  };
}

async function initDb() {
  const p = await getPool();

  await p.execute(`
    CREATE TABLE IF NOT EXISTS users (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      email VARCHAR(255) UNIQUE NOT NULL,
      password VARCHAR(255) NOT NULL,
      role VARCHAR(50) DEFAULT 'customer',
      phone VARCHAR(50),
      address TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS categories (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL UNIQUE,
      slug VARCHAR(255) NOT NULL UNIQUE,
      description TEXT,
      image VARCHAR(500)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS products (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      slug VARCHAR(255) NOT NULL UNIQUE,
      description TEXT,
      price DECIMAL(10,2) NOT NULL,
      compare_price DECIMAL(10,2),
      stock INT DEFAULT 0,
      category_id INT,
      image VARCHAR(500),
      featured TINYINT DEFAULT 0,
      prescription_required TINYINT DEFAULT 0,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (category_id) REFERENCES categories(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS orders (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT,
      order_number VARCHAR(255) UNIQUE NOT NULL,
      status VARCHAR(50) DEFAULT 'pending',
      total DECIMAL(10,2) NOT NULL,
      subtotal DECIMAL(10,2) NOT NULL,
      shipping DECIMAL(10,2) DEFAULT 0,
      tax DECIMAL(10,2) DEFAULT 0,
      payment_method VARCHAR(50),
      payment_status VARCHAR(50) DEFAULT 'pending',
      shipping_address TEXT,
      notes TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS order_items (
      id INT AUTO_INCREMENT PRIMARY KEY,
      order_id INT NOT NULL,
      product_id INT NOT NULL,
      product_name VARCHAR(255) NOT NULL,
      price DECIMAL(10,2) NOT NULL,
      quantity INT NOT NULL,
      total DECIMAL(10,2) NOT NULL,
      FOREIGN KEY (order_id) REFERENCES orders(id),
      FOREIGN KEY (product_id) REFERENCES products(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS reviews (
      id INT AUTO_INCREMENT PRIMARY KEY,
      product_id INT NOT NULL,
      user_id INT NOT NULL,
      rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
      comment TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (product_id) REFERENCES products(id),
      FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS page_visits (
      id INT AUTO_INCREMENT PRIMARY KEY,
      page VARCHAR(255) NOT NULL,
      ip VARCHAR(50),
      user_agent TEXT,
      visited_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS coupons (
      id INT AUTO_INCREMENT PRIMARY KEY,
      code VARCHAR(50) UNIQUE NOT NULL,
      discount_type VARCHAR(20) NOT NULL CHECK(discount_type IN ('percentage','fixed')),
      discount_value DECIMAL(10,2) NOT NULL,
      min_order DECIMAL(10,2) DEFAULT 0,
      max_uses INT DEFAULT 0,
      used_count INT DEFAULT 0,
      expires_at DATETIME,
      is_active TINYINT DEFAULT 1,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS wishlist (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NOT NULL,
      product_id INT NOT NULL,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (user_id) REFERENCES users(id),
      FOREIGN KEY (product_id) REFERENCES products(id),
      UNIQUE KEY unique_wishlist (user_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS banners (
      id INT AUTO_INCREMENT PRIMARY KEY,
      title VARCHAR(255) NOT NULL,
      subtitle TEXT,
      link VARCHAR(500),
      image VARCHAR(500),
      bg_color VARCHAR(100) DEFAULT 'from-blue-600 to-blue-800',
      is_active TINYINT DEFAULT 1,
      sort_order INT DEFAULT 0,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS newsletter_subscribers (
      id INT AUTO_INCREMENT PRIMARY KEY,
      email VARCHAR(255) UNIQUE NOT NULL,
      subscribed_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS addresses (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NOT NULL,
      label VARCHAR(100) DEFAULT 'Home',
      street VARCHAR(255) NOT NULL,
      city VARCHAR(100) NOT NULL,
      state VARCHAR(100) NOT NULL,
      zip VARCHAR(20) NOT NULL,
      country VARCHAR(100) DEFAULT 'US',
      is_default TINYINT DEFAULT 0,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS review_flags (
      id INT AUTO_INCREMENT PRIMARY KEY,
      review_id INT NOT NULL,
      flagged_by INT,
      reason TEXT,
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (review_id) REFERENCES reviews(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  // Track ALTER TABLE for existing tables
  try {
    await p.execute(`ALTER TABLE products ADD COLUMN reorder_point INT DEFAULT 0`);
  } catch (e) { /* column may already exist */ }
  try {
    await p.execute(`ALTER TABLE products ADD COLUMN bin_location VARCHAR(100)`);
  } catch (e) { /* column may already exist */ }

  // ------ Shipment Tracking ------
  await p.execute(`
    CREATE TABLE IF NOT EXISTS tracking_events (
      id INT AUTO_INCREMENT PRIMARY KEY,
      order_id INT NOT NULL,
      carrier VARCHAR(100),
      tracking_number VARCHAR(255),
      status VARCHAR(50) DEFAULT 'pending',
      location VARCHAR(255),
      description TEXT,
      eta DATE,
      event_date DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (order_id) REFERENCES orders(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  // ------ Inventory Log ------
  await p.execute(`
    CREATE TABLE IF NOT EXISTS inventory_log (
      id INT AUTO_INCREMENT PRIMARY KEY,
      product_id INT NOT NULL,
      user_id INT,
      type VARCHAR(50) NOT NULL,
      quantity INT NOT NULL,
      stock_before INT NOT NULL,
      stock_after INT NOT NULL,
      reference_type VARCHAR(50),
      reference_id INT,
      notes TEXT,
      bin_location VARCHAR(100),
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (product_id) REFERENCES products(id),
      FOREIGN KEY (user_id) REFERENCES users(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  // ------ Lot Tracking ------
  await p.execute(`
    CREATE TABLE IF NOT EXISTS lot_items (
      id INT AUTO_INCREMENT PRIMARY KEY,
      product_id INT NOT NULL,
      order_item_id INT,
      lot_number VARCHAR(100),
      serial_number VARCHAR(100),
      expiration_date DATE,
      quantity INT DEFAULT 1,
      status VARCHAR(50) DEFAULT 'available',
      created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (product_id) REFERENCES products(id),
      FOREIGN KEY (order_item_id) REFERENCES order_items(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  await p.execute(`
    CREATE TABLE IF NOT EXISTS settings (
      \`key\` VARCHAR(100) PRIMARY KEY,
      \`value\` TEXT NOT NULL,
      updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  `);

  console.log('Database tables created successfully');
}

module.exports = { prepare, initDb };
