CREATE TABLE IF NOT EXISTS profil_sekolah (
  id INT PRIMARY KEY DEFAULT 1,
  visi TEXT,
  misi TEXT,
  sejarah TEXT
);

INSERT INTO profil_sekolah (id, visi, misi, sejarah)
SELECT 1, '', '', ''
WHERE NOT EXISTS (SELECT 1 FROM profil_sekolah WHERE id=1);
