-- Tambahkan kolom WhatsApp ke tabel services dan products (jika belum ada)

-- Untuk tabel services
ALTER TABLE services ADD COLUMN IF NOT EXISTS wa_message TEXT DEFAULT NULL COMMENT 'Custom WhatsApp message for this service';

-- Untuk tabel products  
ALTER TABLE products ADD COLUMN IF NOT EXISTS wa_message TEXT DEFAULT NULL COMMENT 'Custom WhatsApp message for this product';

-- Update kolom phone di tabel profile agar lebih fleksibel
ALTER TABLE profile MODIFY COLUMN phone VARCHAR(20) NOT NULL;

-- Tambahkan kolom image ke tabel profile untuk foto owner
ALTER TABLE profile ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL COMMENT 'Profile image/avatar of the owner';
