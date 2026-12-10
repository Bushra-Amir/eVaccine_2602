ALTER TABLE users
MODIFY role ENUM('admin','patient','hospital') DEFAULT 'patient';

UPDATE users
SET role = 'hospital'
WHERE role = 'hospital admin';
