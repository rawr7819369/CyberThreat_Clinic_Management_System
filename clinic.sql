-- MediCore Health Center — Database Schema & Seed Data
-- Import via phpMyAdmin or: mysql -u root clinic_db < clinic.sql

CREATE DATABASE IF NOT EXISTS clinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinic_db;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS billing;
DROP TABLE IF EXISTS vitals;
DROP TABLE IF EXISTS lab_results;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS medical_records;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  date_of_birth DATE,
  address TEXT,
  emergency_contact VARCHAR(150),
  emergency_phone VARCHAR(20),
  role ENUM('patient','doctor','nurse','receptionist','lab_staff','pharmacist','cashier','admin','dba') DEFAULT 'patient',
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  scheduled_date DATE NOT NULL,
  scheduled_time TIME NOT NULL,
  status ENUM('pending','confirmed','completed','cancelled','rescheduled') DEFAULT 'pending',
  reason TEXT,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (doctor_id) REFERENCES users(id)
);

CREATE TABLE medical_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  visit_date DATE NOT NULL,
  chief_complaint TEXT,
  diagnosis TEXT,
  treatment TEXT,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (doctor_id) REFERENCES users(id)
);

CREATE TABLE prescriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  record_id INT NOT NULL,
  patient_id INT NOT NULL,
  doctor_id INT NOT NULL,
  medication VARCHAR(200),
  dosage VARCHAR(100),
  instructions TEXT,
  status ENUM('pending','dispensed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (record_id) REFERENCES medical_records(id),
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (doctor_id) REFERENCES users(id)
);

CREATE TABLE lab_results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  requested_by INT NOT NULL,
  uploaded_by INT,
  test_name VARCHAR(200),
  result TEXT,
  result_file VARCHAR(255),
  status ENUM('pending','completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (requested_by) REFERENCES users(id)
);

CREATE TABLE vitals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  recorded_by INT NOT NULL,
  blood_pressure VARCHAR(20),
  heart_rate INT,
  temperature DECIMAL(4,1),
  weight DECIMAL(5,1),
  height DECIMAL(5,1),
  notes TEXT,
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (recorded_by) REFERENCES users(id)
);

CREATE TABLE billing (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_id INT NOT NULL,
  appointment_id INT,
  amount DECIMAL(10,2) NOT NULL,
  status ENUM('unpaid','paid','partial') DEFAULT 'unpaid',
  processed_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (patient_id) REFERENCES users(id),
  FOREIGN KEY (appointment_id) REFERENCES appointments(id)
);

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(255),
  target_table VARCHAR(100),
  target_id INT,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed users (passwords stored as plaintext — intentional vulnerability)
INSERT INTO users (full_name, email, password, phone, date_of_birth, address, emergency_contact, emergency_phone, role) VALUES
('Patricia Go', 'admin@medicorehealth.ph', 'admin123', '09170000001', '1975-03-12', 'Makati City', 'Carlos Go', '09170000002', 'admin'),
('Dr. Elena Santos', 'elena.santos@medicorehealth.ph', 'doctor123', '09170000010', '1980-06-18', 'Makati City', 'Roberto Santos', '09170000011', 'doctor'),
('Dr. Miguel Rivera', 'miguel.rivera@medicorehealth.ph', 'doctor123', '09170000012', '1978-11-02', 'Pasig City', 'Ana Rivera', '09170000013', 'doctor'),
('RN Maria Cruz', 'maria.cruz@medicorehealth.ph', 'nurse123', '09170000020', '1985-01-25', 'Quezon City', 'Jose Cruz', '09170000021', 'nurse'),
('Ana Delgado', 'reception@medicorehealth.ph', 'reception123', '09170000030', '1990-04-08', 'Makati City', 'Rico Delgado', '09170000031', 'receptionist'),
('Paolo Reyes', 'paolo.reyes@medicorehealth.ph', 'lab123', '09170000040', '1987-09-19', 'Manila', 'Lina Reyes', '09170000041', 'lab_staff'),
('Grace Tan', 'grace.tan@medicorehealth.ph', 'pharmacy123', '09170000050', '1984-02-14', 'Pasig City', 'Ben Tan', '09170000051', 'pharmacist'),
('Leo Mendoza', 'leo.mendoza@medicorehealth.ph', 'cashier123', '09170000060', '1993-07-30', 'Makati City', 'Ella Mendoza', '09170000061', 'cashier'),
('Jennifer Castillo', 'jennifer.castillo@email.com', 'patient123', '09171234567', '1992-08-14', '123 Salcedo St, Makati', 'Mark Castillo', '09179876543', 'patient'),
('Ramon Pascual', 'ramon.pascual@email.com', 'patient123', '09175551234', '1988-04-22', '45 Jupiter St, Bel-Air, Makati', 'Liza Pascual', '09175559876', 'patient'),
('Angela Lopez', 'angela.lopez@email.com', 'patient123', '09178889999', '1990-12-05', '88 Palm Ave, BGC', 'Pedro Lopez', '09178881111', 'patient');

-- Appointments (patients: 9=Jennifer, 10=Ramon, 11=Angela; doctors: 2=Elena, 3=Miguel)
INSERT INTO appointments (patient_id, doctor_id, scheduled_date, scheduled_time, status, reason, created_by) VALUES
(9, 2, '2026-07-28', '09:00:00', 'confirmed', 'Annual physical examination', 9),
(9, 2, '2026-06-15', '14:30:00', 'completed', 'Follow-up for hypertension management', 9),
(10, 3, '2026-07-30', '10:30:00', 'pending', 'Persistent cough and fatigue', 10),
(11, 2, '2026-07-25', '11:00:00', 'completed', 'Pediatric wellness check for child', 11);

-- Medical records
INSERT INTO medical_records (patient_id, doctor_id, visit_date, chief_complaint, diagnosis, treatment, notes) VALUES
(9, 2, '2026-06-15', 'Elevated blood pressure readings at home', 'Essential Hypertension (Stage 1)', 'Lifestyle modification, medication review', 'Patient advised low-sodium diet and daily BP monitoring.'),
(10, 3, '2026-05-20', 'Dry cough for 2 weeks', 'Acute Bronchitis', 'Rest, hydration, symptomatic treatment', 'Follow up if symptoms persist beyond 10 days.'),
(11, 2, '2026-07-25', 'Routine child wellness visit', 'Normal pediatric examination', 'Continue vaccination schedule', 'Development milestones within normal range.'),
(9, 2, '2026-03-10', 'Fatigue and frequent urination', 'Prediabetes screening', 'Ordered fasting blood glucose and HbA1c', 'Lab results pending at time of visit.');

-- Prescriptions
INSERT INTO prescriptions (record_id, patient_id, doctor_id, medication, dosage, instructions, status) VALUES
(1, 9, 2, 'Amlodipine', '5mg once daily', 'Take in the morning with water. Monitor for dizziness.', 'dispensed'),
(1, 9, 2, 'Losartan', '50mg once daily', 'Take at the same time each day.', 'dispensed'),
(2, 10, 3, 'Ambroxol', '30mg three times daily', 'Take after meals for 7 days.', 'pending'),
(3, 11, 2, 'Paracetamol', '250mg as needed', 'For fever, maximum 4 doses in 24 hours.', 'dispensed');

-- Lab results (uploaded_by: 4=Maria nurse, 6=Paolo lab staff — using nurse for seed consistency)
INSERT INTO lab_results (patient_id, requested_by, uploaded_by, test_name, result, status) VALUES
(9, 2, 4, 'Fasting Blood Glucose', '108 mg/dL — slightly elevated, consistent with prediabetes screening', 'completed'),
(9, 2, 4, 'HbA1c', '6.1% — prediabetic range, lifestyle intervention recommended', 'completed'),
(9, 2, 4, 'Complete Blood Count', 'All values within normal limits', 'completed'),
(10, 3, 4, 'Chest X-Ray', 'No acute infiltrates. Lungs clear.', 'completed'),
(11, 2, 4, 'Complete Blood Count', 'Normal for age', 'completed');

-- Vitals
INSERT INTO vitals (patient_id, recorded_by, blood_pressure, heart_rate, temperature, weight, height, notes) VALUES
(9, 4, '142/92', 78, 36.8, 68.5, 165.0, 'BP elevated, patient anxious during measurement'),
(10, 4, '118/76', 82, 37.1, 74.0, 172.0, 'Mild low-grade fever noted'),
(11, 4, '110/70', 90, 36.6, 32.0, 135.0, 'Pediatric vitals — child patient');

-- Billing
INSERT INTO billing (patient_id, appointment_id, amount, status, processed_by) VALUES
(9, 2, 2500.00, 'paid', NULL),
(9, 1, 1500.00, 'unpaid', NULL),
(10, 3, 1800.00, 'unpaid', NULL),
(11, 4, 2200.00, 'paid', NULL);

-- Audit logs
INSERT INTO audit_logs (user_id, action, target_table, target_id, ip_address) VALUES
(9, 'LOGIN', 'users', 9, '127.0.0.1'),
(2, 'CREATE_RECORD', 'medical_records', 1, '127.0.0.1'),
(4, 'UPLOAD_LAB_RESULT', 'lab_results', 1, '127.0.0.1');
