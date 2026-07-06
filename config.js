require('dotenv').config();

module.exports = {
  db: {
    host: process.env.DB_HOST || 'localhost',
    port: parseInt(process.env.DB_PORT || '3306'),
    user: process.env.DB_USER || 'root',
    password: process.env.DB_PASSWORD || '',
    database: process.env.DB_NAME || 'medical_supply_store',
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
  },
  session: {
    secret: process.env.SESSION_SECRET || 'med-supply-secret-key-2024',
    maxAge: 24 * 60 * 60 * 1000
  },
  port: process.env.PORT || 3000,
  social: {
    google: {
      clientID: process.env.GOOGLE_CLIENT_ID || '',
      clientSecret: process.env.GOOGLE_CLIENT_SECRET || '',
      callbackURL: process.env.GOOGLE_CALLBACK_URL || '/auth/google/callback'
    },
    facebook: {
      clientID: process.env.FACEBOOK_APP_ID || '',
      clientSecret: process.env.FACEBOOK_APP_SECRET || '',
      callbackURL: process.env.FACEBOOK_CALLBACK_URL || '/auth/facebook/callback'
    }
  }
};
