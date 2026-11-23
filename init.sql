CREATE TABLE IF NOT EXISTS daigoku (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nrp VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  jurusan VARCHAR(100) NOT NULL,
  gambar VARCHAR(100) NOT NULL
);

-- entering value to table
INSERT INTO daigoku (nrp, nama, email, jurusan) VALUES
  (NULL,'1234567890', 'Hoshimachi Suisei', 'suisei@example.com', 'Music', 'suisei.png');
