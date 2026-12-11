-- Script de creación de base de datos para el sistema de Gimnasio
-- Este script crea las tablas en el SERVIDOR de base de datos PostgreSQL

-- Crear base de datos (ejecutar como superusuario)
-- CREATE DATABASE gimnasio_db;
-- \c gimnasio_db;

-- Tabla de Miembros
CREATE TABLE IF NOT EXISTS members (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Clases
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    schedule_time TIME NOT NULL,
    schedule_days VARCHAR(50) NOT NULL, -- Ej: 'Lunes, Miércoles, Viernes'
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Tipos de Membresía
CREATE TABLE IF NOT EXISTS membership_types (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_days INTEGER NOT NULL CHECK (duration_days > 0),
    description TEXT
);

-- Tabla de Pagos
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    membership_type_id INTEGER NOT NULL REFERENCES membership_types(id),
    amount DECIMAL(10, 2) NOT NULL CHECK (amount >= 0),
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method VARCHAR(50) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'card', 'transfer')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para tipos de membresía
INSERT INTO membership_types (name, price, duration_days, description) VALUES
    ('Mensual', 50.00, 30, 'Membresía mensual estándar'),
    ('Trimestral', 135.00, 90, 'Membresía trimestral con descuento'),
    ('Anual', 500.00, 365, 'Membresía anual con máximo descuento')
ON CONFLICT (name) DO NOTHING;

-- Insertar datos de ejemplo
INSERT INTO members (name, email, phone, registration_date) VALUES
    ('Juan Pérez', 'juan.perez@email.com', '0987654321', '2024-01-15'),
    ('María García', 'maria.garcia@email.com', '0987654322', '2024-02-20'),
    ('Carlos López', 'carlos.lopez@email.com', '0987654323', '2024-03-10')
ON CONFLICT (email) DO NOTHING;

INSERT INTO classes (name, instructor, schedule_time, schedule_days, capacity, description) VALUES
    ('Yoga Matutino', 'Ana Martínez', '08:00:00', 'Lunes, Miércoles, Viernes', 20, 'Clase de yoga para principiantes'),
    ('CrossFit', 'Pedro Rodríguez', '18:00:00', 'Martes, Jueves, Sábado', 15, 'Entrenamiento de alta intensidad'),
    ('Pilates', 'Laura Sánchez', '10:00:00', 'Lunes, Miércoles, Viernes', 18, 'Clase de pilates para fortalecimiento')
ON CONFLICT DO NOTHING;

-- ============================================================
-- TALLER #2: Módulos agregados por grupos (sin romper el
-- estilo arquitectónico Cliente-Servidor + MVC existente)
-- ============================================================

-- Grupo #1: Módulo Servicios
CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_minutes INTEGER NOT NULL DEFAULT 60 CHECK (duration_minutes > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Grupo #2: Módulo gestionar casilleros (lockers)
CREATE TABLE IF NOT EXISTS lockers (
    id SERIAL PRIMARY KEY,
    locker_number VARCHAR(20) NOT NULL UNIQUE,
    location VARCHAR(100),
    status VARCHAR(20) NOT NULL DEFAULT 'available'
        CHECK (status IN ('available', 'occupied', 'maintenance')),
    member_id INTEGER REFERENCES members(id) ON DELETE SET NULL,
    assigned_at DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Grupo #3: Módulo gestionar rutinas de ejercicios
CREATE TABLE IF NOT EXISTS exercise_routines (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    routine_name VARCHAR(100) NOT NULL,
    exercise_name VARCHAR(100) NOT NULL,
    muscle_group VARCHAR(100),
    day_of_week VARCHAR(20) NOT NULL CHECK (day_of_week IN
        ('Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')),
    sets_count INTEGER NOT NULL CHECK (sets_count > 0),
    repetitions INTEGER NOT NULL CHECK (repetitions > 0),
    weight_kg DECIMAL(10, 2) CHECK (weight_kg IS NULL OR weight_kg >= 0),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_routine_member_exercise_day
        UNIQUE (member_id, routine_name, exercise_name, day_of_week)
);

-- Grupo #4: Módulo gestionar alimentación - dieta semanal
CREATE TABLE IF NOT EXISTS meal_plans (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    day_of_week VARCHAR(20) NOT NULL CHECK (day_of_week IN
        ('Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')),
    meal_type VARCHAR(30) NOT NULL CHECK (meal_type IN
        ('Desayuno', 'Almuerzo', 'Merienda', 'Cena', 'Snack')),
    food_description TEXT NOT NULL,
    calories INTEGER CHECK (calories IS NULL OR calories >= 0),
    protein_g DECIMAL(10, 2) CHECK (protein_g IS NULL OR protein_g >= 0),
    week_start DATE NOT NULL DEFAULT CURRENT_DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_meal_member_day_type_week
        UNIQUE (member_id, day_of_week, meal_type, week_start)
);

-- Grupo #5: Módulo gestionar accesos
CREATE TABLE IF NOT EXISTS access_logs (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    access_date DATE NOT NULL DEFAULT CURRENT_DATE,
    entry_time TIME NOT NULL,
    exit_time TIME,
    method VARCHAR(20) NOT NULL DEFAULT 'manual'
        CHECK (method IN ('manual', 'tarjeta', 'qr', 'huella')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_access_exit_after_entry
        CHECK (exit_time IS NULL OR exit_time >= entry_time)
);

-- Grupo #6: Módulo gestionar productos del gym (tienda)
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL CHECK (category IN
        ('Suplementos', 'Alimentacion', 'Bebidas', 'Ropa', 'Accesorios', 'Otros')),
    brand VARCHAR(100),
    description TEXT,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo: Grupo #1 Servicios
INSERT INTO services (name, description, price, duration_minutes) VALUES
    ('Entrenamiento personalizado', 'Sesión 1 a 1 con entrenador', 30.00, 60),
    ('Sesión de sauna', 'Acceso a sauna por sesión', 15.00, 30),
    ('Masaje deportivo', 'Masaje de recuperación muscular', 25.00, 45),
    ('Asesoría nutricional', 'Plan de alimentación personalizado', 20.00, 45)
ON CONFLICT (name) DO NOTHING;

-- Datos de ejemplo: Grupo #2 Casilleros
INSERT INTO lockers (locker_number, location, status, member_id, assigned_at) VALUES
    ('A-01', 'Vestidor principal', 'available', NULL, NULL),
    ('A-02', 'Vestidor principal', 'occupied',
        (SELECT id FROM members WHERE email = 'juan.perez@email.com'), CURRENT_DATE),
    ('B-01', 'Vestidor principal', 'available', NULL, NULL),
    ('B-02', 'Vestidor principal', 'maintenance', NULL, NULL)
ON CONFLICT (locker_number) DO NOTHING;

-- Datos de ejemplo: Grupo #3 Rutinas de ejercicios
INSERT INTO exercise_routines
    (member_id, routine_name, exercise_name, muscle_group, day_of_week, sets_count, repetitions, weight_kg, notes)
VALUES
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Volumen Semana 1', 'Press de banca', 'Pecho', 'Lunes', 4, 10, 60.00, 'Calentar 5 min antes'),
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Volumen Semana 1', 'Sentadilla', 'Piernas', 'Lunes', 4, 8, 80.00, 'Técnica primero'),
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Volumen Semana 1', 'Dominadas', 'Espalda', 'Miercoles', 4, 8, NULL, 'Agarrar ancho'),
    ((SELECT id FROM members WHERE email = 'maria.garcia@email.com'),
        'Movilidad y yoga', 'Saludo al sol', 'Cuerpo completo', 'Martes', 3, 12, NULL, 'Respiración lenta')
ON CONFLICT (member_id, routine_name, exercise_name, day_of_week) DO NOTHING;

-- Datos de ejemplo: Grupo #4 Alimentación (dieta semanal)
INSERT INTO meal_plans
    (member_id, day_of_week, meal_type, food_description, calories, protein_g, week_start, notes)
VALUES
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Lunes', 'Desayuno', 'Avena con plátano y leche', 450, 20.00, '2024-01-15', 'Pre-entreno'),
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Lunes', 'Almuerzo', 'Arroz, pollo a la plancha y verduras', 650, 45.00, '2024-01-15', ''),
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        'Lunes', 'Cena', 'Ensalada de atún con papa', 500, 35.00, '2024-01-15', 'Ligera'),
    ((SELECT id FROM members WHERE email = 'maria.garcia@email.com'),
        'Martes', 'Desayuno', 'Yogur griego con granola y fresas', 380, 18.00, '2024-01-15', '')
ON CONFLICT (member_id, day_of_week, meal_type, week_start) DO NOTHING;

-- Datos de ejemplo: Grupo #5 Accesos
INSERT INTO access_logs (member_id, access_date, entry_time, exit_time, method, notes)
VALUES
    ((SELECT id FROM members WHERE email = 'juan.perez@email.com'),
        CURRENT_DATE, '07:00', '08:30', 'tarjeta', 'Ingreso matutino'),
    ((SELECT id FROM members WHERE email = 'maria.garcia@email.com'),
        CURRENT_DATE, '18:00', NULL, 'qr', 'Aún dentro del gimnasio')
ON CONFLICT DO NOTHING;

-- Datos de ejemplo: Grupo #6 Productos gym
INSERT INTO products (name, category, brand, description, price, stock) VALUES
    ('Proteína Whey 1kg', 'Suplementos', 'GymFuel', 'Proteína en polvo sabor vainilla', 65.00, 20),
    ('Creatina monohidratada 300g', 'Suplementos', 'GymFuel', 'Creatina para fuerza', 35.00, 3),
    ('Botella de agua 750ml', 'Bebidas', 'Hydra', 'Botella reutilizable', 3.00, 100),
    ('Camiseta logo gimnasio', 'Ropa', 'GymWear', 'Talla M, algodón', 18.00, 12),
    ('Guantes de entrenamiento', 'Accesorios', 'GripPro', 'Guantes con refuerzo', 15.00, 8)
ON CONFLICT (name) DO NOTHING;

