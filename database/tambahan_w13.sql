ALTER TABLE produk
  ADD COLUMN alt VARCHAR(255) NULL,
  ADD COLUMN terlaris TINYINT NOT NULL DEFAULT 0;
UPDATE produk SET terlaris = 1 WHERE id = 1;
UPDATE produk SET alt = 'Coffee buns, roti manis dengan lapisan kopi renyah di luar' WHERE id = 1;
UPDATE produk SET alt = 'Kornet roti coklat dengan isian yang lumer' WHERE id = 2;
UPDATE produk SET alt = 'Croissant dengan tekstur luar renyah dan bagian dalam lembut' WHERE id = 3;
UPDATE produk SET alt = 'Cromboloni, pastry bulat dengan isian krim lumer' WHERE id = 4;
UPDATE produk SET alt = 'Pretzel dengan tekstur renyah dan bentuk simpul tali khas' WHERE id = 5;
