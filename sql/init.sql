
CREATE TABLE admins (
  id SERIAL PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE sectors (
  id SERIAL PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  status BOOLEAN DEFAULT TRUE
);

CREATE TABLE devices (
  id SERIAL PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  status BOOLEAN DEFAULT TRUE
);

CREATE TABLE questions (
  id SERIAL PRIMARY KEY,
  text TEXT NOT NULL,
  order_no INTEGER DEFAULT 0,
  status BOOLEAN DEFAULT TRUE
);

CREATE TABLE evaluations (
  id SERIAL PRIMARY KEY,
  sector_id INTEGER REFERENCES sectors(id),
  question_id INTEGER REFERENCES questions(id),
  device_id INTEGER REFERENCES devices(id),
  score INTEGER NOT NULL CHECK (score >= 0 AND score <= 10),
  feedback TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE VIEW avg_by_sector_question AS
SELECT s.id as sector_id, s.name as sector_name, q.id as question_id, q.text as question_text,
       AVG(e.score)::numeric(5,2) as avg_score, COUNT(*) as responses
FROM evaluations e
JOIN sectors s ON s.id = e.sector_id
JOIN questions q ON q.id = e.question_id
GROUP BY s.id, s.name, q.id, q.text
ORDER BY s.id, q.id;


INSERT INTO admins (username, password) VALUES ('admin', 'admin'); 
INSERT INTO sectors (name) VALUES ('Recepção'), ('Vendas'), ('Caixa'), ('Estacionamento');
INSERT INTO devices (name) VALUES ('Tablet 1 - Recepção'), ('Tablet 2 - Vendas');
INSERT INTO questions (text, order_no) VALUES
('Como você avalia o atendimento recebido?', 1),
('Como você avalia a limpeza do ambiente?', 2),
('Como você avalia o tempo de espera?', 3);


