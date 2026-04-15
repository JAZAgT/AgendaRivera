CREATE DATABASE IF NOT EXISTS agenda;
USE agenda;

CREATE TABLE contacto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(100) NOT NULL,
  genero ENUM('Masculino','Femenino','Otro') NOT NULL,
  fecha_nacimiento DATE NOT NULL,
  telefono VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  linkedin VARCHAR(150),
  tipo_sangre VARCHAR(5) NOT NULL
);

INSERT INTO contacto (nombres, genero, fecha_nacimiento, telefono, email, linkedin, tipo_sangre) VALUES
('Ana Lopez', 'Femenino', '1995-03-15', '987654321', 'ana@gmail.com', 'linkedin.com/in/analopez', 'O+'),
('Carlos Rivera', 'Masculino', '1998-07-22', '912345678', 'carlos@gmail.com', 'linkedin.com/in/carlosrivera', 'A+'),
('Maria Quispe', 'Femenino', '2000-11-05', '956781234', 'maria@gmail.com', '', 'B+');