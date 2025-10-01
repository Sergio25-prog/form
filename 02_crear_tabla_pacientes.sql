USE clinica_bienestar;

CREATE TABLE pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    identificacion VARCHAR(50) UNIQUE NOT NULL,
    sexo VARCHAR(20),
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    correo VARCHAR(100) NOT NULL,
    motivo_consulta TEXT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);