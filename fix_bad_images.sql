-- SCRIPT FIX NHANH 100% CAC ANH LOI VA THIEU COT TRONG DATABASE
-- Chay truc tiep tren phpMyAdmin hoac HeidiSQL cua Laragon

ALTER TABLE `room_types` ADD COLUMN IF NOT EXISTS `bed_type` VARCHAR(255) NULL AFTER `capacity`;
ALTER TABLE `room_types` ADD COLUMN IF NOT EXISTS `size_sqm` INT NULL AFTER `bed_type`;
ALTER TABLE `room_types` ADD COLUMN IF NOT EXISTS `view_type` VARCHAR(255) NULL AFTER `size_sqm`;
ALTER TABLE `room_types` ADD COLUMN IF NOT EXISTS `amenities` TEXT NULL AFTER `view_type`;

-- 1. Fix ảnh quả cầu 3D kim loại xám xịt tại Andochine Villas Resort & Spa Phu Quoc
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1624594895779-14457ba78dcd%' OR `name` LIKE '%Andochine Villas%';

-- 2. Fix ảnh lọ thuốc / ống nghiệm y tế tại MEANDER Saigon
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1590381105924-c72589b9ef3f?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1576671081837-49000212a370%' OR `name` LIKE '%MEANDER Saigon%';

-- 3. Fix ảnh cô gái mặc váy dạ hội sequin tại Regalia Nha Trang
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1582533561751-ef6f6ab93a2e%' OR `name` LIKE '%Regalia Nha Trang%';

-- 4. Fix ảnh lớp học học sinh tại The Hanoi Club Hotel
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1509062522246%' OR `name` LIKE '%Hanoi Club%';

-- 5. Fix ảnh dãy nhà phố ngoại thất kiểu Mỹ ngoài đường
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1600565193348-f74bd3c7ccdf%';

-- 6. Fix ảnh vỡ trắng xóa tại Little Saigon Boutique Hotel
UPDATE `room_types` SET `image` = 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=1200&q=80' 
WHERE `image` LIKE '%photo-1600566753376-12c8ab7fb75b%' OR `name` LIKE '%Little Saigon Boutique Hotel%';
