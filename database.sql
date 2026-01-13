CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(255)
);

CREATE TABLE nota (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE,
  pelanggan VARCHAR(100),
  keterangan TEXT,
  total DECIMAL(10,2)
);
