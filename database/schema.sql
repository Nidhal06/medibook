CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TYPE role_enum AS ENUM ('PATIENT', 'DOCTOR', 'ADMIN');
CREATE TYPE appointment_status AS ENUM ('PENDING', 'CONFIRMED', 'CANCELLED', 'COMPLETED');
CREATE TYPE day_of_week_enum AS ENUM ('MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY');
CREATE TYPE chat_role_enum AS ENUM ('USER', 'ASSISTANT');

CREATE TABLE profiles (
  id         UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  full_name  VARCHAR(255) NOT NULL,
  email      VARCHAR(255) UNIQUE NOT NULL,
  password   VARCHAR(255) NOT NULL,
  role       role_enum DEFAULT 'PATIENT',
  phone      VARCHAR(50),
  avatar_url TEXT,
  is_active  BOOLEAN DEFAULT true,
  created_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE doctors (
  id         UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id    UUID REFERENCES profiles(id) ON DELETE CASCADE,
  full_name  VARCHAR(255) NOT NULL,
  specialty  VARCHAR(255) NOT NULL,
  bio        TEXT,
  phone      VARCHAR(50),
  email      VARCHAR(255),
  experience INTEGER DEFAULT 0,
  rating     DECIMAL(3,2) DEFAULT 0.0,
  avatar_url TEXT,
  is_active  BOOLEAN DEFAULT true,
  created_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE appointments (
  id         UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  patient_id UUID REFERENCES profiles(id) ON DELETE CASCADE,
  doctor_id  UUID REFERENCES doctors(id) ON DELETE CASCADE,
  date       DATE NOT NULL,
  time       TIME NOT NULL,
  status     appointment_status DEFAULT 'PENDING',
  reason     TEXT,
  notes      TEXT,
  created_at TIMESTAMPTZ DEFAULT now(),
  updated_at TIMESTAMPTZ DEFAULT now()
);

CREATE TABLE availability (
  id          UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  doctor_id   UUID REFERENCES doctors(id) ON DELETE CASCADE,
  day_of_week day_of_week_enum NOT NULL,
  start_time  TIME NOT NULL,
  end_time    TIME NOT NULL,
  is_active   BOOLEAN DEFAULT true
);

CREATE TABLE chat_messages (
  id         UUID PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id    UUID REFERENCES profiles(id) ON DELETE CASCADE,
  role       chat_role_enum NOT NULL,
  content    TEXT NOT NULL,
  session_id VARCHAR(255) NOT NULL,
  created_at TIMESTAMPTZ DEFAULT now()
);

CREATE INDEX idx_profiles_role ON profiles(role);
CREATE INDEX idx_doctors_active ON doctors(is_active);
CREATE INDEX idx_appointments_patient ON appointments(patient_id);
CREATE INDEX idx_appointments_doctor_date ON appointments(doctor_id, date, time);
CREATE INDEX idx_availability_doctor_day ON availability(doctor_id, day_of_week);
CREATE INDEX idx_chat_messages_session ON chat_messages(session_id, created_at DESC);

INSERT INTO doctors (full_name, specialty, bio, phone, email, experience, rating, is_active) VALUES
('Dr. Sami Ben Ali', 'Médecine générale', 'Médecin généraliste de première ligne.', '+216 20 000 001', 'sami@example.com', 8, 4.80, true),
('Dr. Amel Trabelsi', 'Cardiologie', 'Spécialiste du suivi cardiovasculaire.', '+216 20 000 002', 'amel@example.com', 12, 4.90, true),
('Dr. Haythem Jaziri', 'Dermatologie', 'Consultations de dermatologie et suivi cutané.', '+216 20 000 003', 'haythem@example.com', 10, 4.70, true),
('Dr. Ines Khelifi', 'Pédiatrie', 'Suivi des enfants et des nourrissons.', '+216 20 000 004', 'ines@example.com', 9, 4.85, true),
('Dr. Rania Gharbi', 'Gynécologie', 'Suivi gynécologique et obstétrical.', '+216 20 000 005', 'rania@example.com', 11, 4.95, true),
('Dr. Walid Haddad', 'Ophtalmologie', 'Consultations de la vue et dépistage.', '+216 20 000 006', 'walid@example.com', 14, 4.65, true),
('Dr. Marwa Jmal', 'Dentisterie', 'Soins dentaires et hygiène bucco-dentaire.', '+216 20 000 007', 'marwa@example.com', 7, 4.75, true),
('Dr. Moez Farhat', 'Orthopédie', 'Prise en charge des douleurs ostéo-articulaires.', '+216 20 000 008', 'moez@example.com', 13, 4.60, true);
