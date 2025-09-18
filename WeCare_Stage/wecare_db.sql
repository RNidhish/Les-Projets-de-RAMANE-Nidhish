DROP SCHEMA IF EXISTS wecare CASCADE;
CREATE SCHEMA wecare;
SET SCHEMA 'wecare';

-- Create enum types
CREATE TYPE user_role AS ENUM ('patient', 'doctor', 'admin');
CREATE TYPE appointment_status AS ENUM ('pending', 'confirmed', 'cancelled', 'completed');

-- Sequences for auto-incrementing IDs
CREATE SEQUENCE IF NOT EXISTS user_seq START 1;
CREATE SEQUENCE IF NOT EXISTS diag_seq START 1;
CREATE SEQUENCE IF NOT EXISTS loc_seq START 1;
CREATE SEQUENCE IF NOT EXISTS atype_seq START 1;
CREATE SEQUENCE IF NOT EXISTS clinic_seq START 1;
CREATE SEQUENCE IF NOT EXISTS docspec_seq START 1;
CREATE SEQUENCE IF NOT EXISTS clinicdoc_seq START 1;
CREATE SEQUENCE IF NOT EXISTS clinicatype_seq START 1;
CREATE SEQUENCE IF NOT EXISTS clinicdiag_seq START 1;
CREATE SEQUENCE IF NOT EXISTS appt_seq START 1;
CREATE SEQUENCE IF NOT EXISTS rev_seq START 1;

-- Tables with auto-incrementing IDs
CREATE TABLE users (
    user_id VARCHAR(20) PRIMARY KEY DEFAULT 'user-' || nextval('user_seq'),
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    role user_role NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE diagnosis (
    diagnosis_id VARCHAR(20) PRIMARY KEY DEFAULT 'diag-' || nextval('diag_seq'),
    name VARCHAR(100) NOT NULL,
    description TEXT,
    duration_minutes INTEGER NOT NULL,
    created_by VARCHAR(20) REFERENCES users(user_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clinic_locations (
    location_id VARCHAR(20) PRIMARY KEY DEFAULT 'loc-' || nextval('loc_seq'),
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    postcode VARCHAR(20) NOT NULL,
    created_by VARCHAR(20) REFERENCES users(user_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointment_types (
    type_id VARCHAR(20) PRIMARY KEY DEFAULT 'atype-' || nextval('atype_seq'),
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_by VARCHAR(20) REFERENCES users(user_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clinics (
    clinic_id VARCHAR(20) PRIMARY KEY DEFAULT 'clinic-' || nextval('clinic_seq'),
    name VARCHAR(100) NOT NULL,
    location_id VARCHAR(20) REFERENCES clinic_locations(location_id),
    days_opened VARCHAR(100) NOT NULL,
    opening_time VARCHAR(8) NOT NULL,
    closing_time VARCHAR(8) NOT NULL,
    created_by VARCHAR(20) REFERENCES users(user_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE doctor_specializations (
    id VARCHAR(20) PRIMARY KEY DEFAULT 'docspec-' || nextval('docspec_seq'),
    doctor_id VARCHAR(20) REFERENCES users(user_id) ON DELETE CASCADE,
    diagnosis_id VARCHAR(20) REFERENCES diagnosis(diagnosis_id) ON DELETE CASCADE,
    UNIQUE(doctor_id, diagnosis_id)
);

CREATE TABLE clinic_doctors (
    id VARCHAR(20) PRIMARY KEY DEFAULT 'clinicdoc-' || nextval('clinicdoc_seq'),
    clinic_id VARCHAR(20) REFERENCES clinics(clinic_id) ON DELETE CASCADE,
    doctor_id VARCHAR(20) REFERENCES users(user_id) ON DELETE CASCADE,
    UNIQUE(clinic_id, doctor_id)
);

CREATE TABLE clinic_appointment_types (
    id VARCHAR(20) PRIMARY KEY DEFAULT 'clinicatype-' || nextval('clinicatype_seq'),
    clinic_id VARCHAR(20) REFERENCES clinics(clinic_id) ON DELETE CASCADE,
    type_id VARCHAR(20) REFERENCES appointment_types(type_id) ON DELETE CASCADE,
    UNIQUE(clinic_id, type_id)
);

CREATE TABLE clinic_diagnosis (
    id VARCHAR(20) PRIMARY KEY DEFAULT 'clinicdiag-' || nextval('clinicdiag_seq'),
    clinic_id VARCHAR(20) REFERENCES clinics(clinic_id) ON DELETE CASCADE,
    diagnosis_id VARCHAR(20) REFERENCES diagnosis(diagnosis_id) ON DELETE CASCADE,
    UNIQUE(clinic_id, diagnosis_id)
);

CREATE TABLE appointments (
    appointment_id VARCHAR(20) PRIMARY KEY DEFAULT 'appt-' || nextval('appt_seq'),
    patient_id VARCHAR(20) REFERENCES users(user_id) ON DELETE CASCADE,
    doctor_id VARCHAR(20) REFERENCES users(user_id) ON DELETE SET NULL,
    clinic_id VARCHAR(20) REFERENCES clinics(clinic_id) ON DELETE SET NULL,
    diagnosis_id VARCHAR(20) REFERENCES diagnosis(diagnosis_id) ON DELETE SET NULL,
    type_id VARCHAR(20) REFERENCES appointment_types(type_id) ON DELETE SET NULL,
    appointment_date DATE NOT NULL,
    start_time VARCHAR(8) NOT NULL,
    end_time VARCHAR(8) NOT NULL,
    status appointment_status DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE reviews (
    review_id VARCHAR(20) PRIMARY KEY DEFAULT 'rev-' || nextval('rev_seq'),
    appointment_id VARCHAR(20) REFERENCES appointments(appointment_id) ON DELETE CASCADE,
    doctor_id VARCHAR(20) REFERENCES users(user_id) ON DELETE SET NULL,
    patient_id VARCHAR(20) REFERENCES users(user_id) ON DELETE SET NULL,
    rating INTEGER CHECK (rating BETWEEN 1 AND 5),
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Helper function for time conversion
CREATE OR REPLACE FUNCTION wecare.parse_time(time_str VARCHAR) RETURNS TIME AS $$
BEGIN
    RETURN time_str::TIME;
EXCEPTION WHEN OTHERS THEN
    IF time_str ~ '^\d{1,2}:\d{2}$' THEN
        RETURN (time_str || ':00')::TIME;
    ELSIF time_str ~ '^\d{1,2}:\d{2}:\d{2}$' THEN
        RETURN time_str::TIME;
    ELSE
        RETURN NULL;
    END IF;
END;
$$ LANGUAGE plpgsql;

-- Views for easier time handling
CREATE OR REPLACE VIEW wecare.clinics_with_times AS
SELECT 
    c.*,
    wecare.parse_time(c.opening_time) AS opening_time_parsed,
    wecare.parse_time(c.closing_time) AS closing_time_parsed
FROM wecare.clinics c;

CREATE OR REPLACE VIEW wecare.appointments_with_times AS
SELECT 
    a.*,
    wecare.parse_time(a.start_time) AS start_time_parsed,
    wecare.parse_time(a.end_time) AS end_time_parsed
FROM wecare.appointments a;

-- Sample Data with auto-incrementing IDs
-- Admin user
INSERT INTO wecare.users (user_id, name, email, password, role) VALUES 
(DEFAULT, 'Admin User', 'admin@example.com', 'admin123', 'admin');

-- Doctors
INSERT INTO wecare.users (user_id, name, email, password, role) VALUES 
(DEFAULT, 'Dr. Smith', 'dr.smith@example.com', 'doctor123', 'doctor'),
(DEFAULT, 'Dr. Johnson', 'dr.johnson@example.com', 'doctor123', 'doctor'),
(DEFAULT, 'Dr. Williams', 'dr.williams@example.com', 'doctor123', 'doctor');

-- Patients
INSERT INTO wecare.users (user_id, name, email, password, role) VALUES 
(DEFAULT, 'Patient One', 'patient1@example.com', 'patient123', 'patient'),
(DEFAULT, 'Patient Two', 'patient2@example.com', 'patient123', 'patient');

-- Diagnosis
INSERT INTO wecare.diagnosis (diagnosis_id, name, description, duration_minutes, created_by) VALUES 
(DEFAULT, 'General Checkup', 'Routine health examination', 30, 'user-1'),
(DEFAULT, 'Cardiology', 'Heart related issues', 60, 'user-1'),
(DEFAULT, 'Dermatology', 'Skin related issues', 45, 'user-1'),
(DEFAULT, 'Neurology', 'Nervous system disorders', 90, 'user-1');

-- Appointment types
INSERT INTO wecare.appointment_types (type_id, name, description, created_by) VALUES 
(DEFAULT, 'Consultation', 'Initial consultation with doctor', 'user-1'),
(DEFAULT, 'Follow-up', 'Follow-up appointment', 'user-1'),
(DEFAULT, 'Emergency', 'Emergency visit', 'user-1');

-- Clinic locations
INSERT INTO wecare.clinic_locations (location_id, name, address, city, postcode, created_by) VALUES 
(DEFAULT, 'Main Clinic', '123 Health St', 'London', 'SW1A 1AA', 'user-1'),
(DEFAULT, 'North Branch', '456 Wellness Ave', 'Manchester', 'M1 1AB', 'user-1');

-- Clinics
INSERT INTO wecare.clinics (clinic_id, name, location_id, days_opened, opening_time, closing_time, created_by) VALUES 
(DEFAULT, 'Central Health Clinic', 'loc-1', 'mon,tue,wed,thu,fri', '09:00', '17:00', 'user-1'),
(DEFAULT, 'Northern Specialists', 'loc-2', 'mon,wed,fri,sat', '08:00', '16:00', 'user-1');

-- Doctor specializations
INSERT INTO wecare.doctor_specializations (id, doctor_id, diagnosis_id) VALUES 
(DEFAULT, 'user-2', 'diag-1'),
(DEFAULT, 'user-2', 'diag-2'),
(DEFAULT, 'user-3', 'diag-3'),
(DEFAULT, 'user-3', 'diag-1'),
(DEFAULT, 'user-4', 'diag-4');

-- Clinic doctors
INSERT INTO wecare.clinic_doctors (id, clinic_id, doctor_id) VALUES 
(DEFAULT, 'clinic-1', 'user-2'),
(DEFAULT, 'clinic-1', 'user-3'),
(DEFAULT, 'clinic-2', 'user-2'),
(DEFAULT, 'clinic-2', 'user-4');

-- Clinic appointment types
INSERT INTO wecare.clinic_appointment_types (id, clinic_id, type_id) VALUES 
(DEFAULT, 'clinic-1', 'atype-1'),
(DEFAULT, 'clinic-1', 'atype-2'),
(DEFAULT, 'clinic-1', 'atype-3'),
(DEFAULT, 'clinic-2', 'atype-1'),
(DEFAULT, 'clinic-2', 'atype-2');

-- Clinic diagnosis
INSERT INTO wecare.clinic_diagnosis (id, clinic_id, diagnosis_id) VALUES 
(DEFAULT, 'clinic-1', 'diag-1'),
(DEFAULT, 'clinic-1', 'diag-2'),
(DEFAULT, 'clinic-1', 'diag-3'),
(DEFAULT, 'clinic-2', 'diag-1'),
(DEFAULT, 'clinic-2', 'diag-2'),
(DEFAULT, 'clinic-2', 'diag-4');

-- Appointments
INSERT INTO wecare.appointments (
    appointment_id,
    patient_id, 
    doctor_id, 
    clinic_id, 
    diagnosis_id, 
    type_id, 
    appointment_date, 
    start_time, 
    end_time,
    status
) VALUES 
(
    DEFAULT,
    'user-5',
    'user-2',
    'clinic-1',
    'diag-2',
    'atype-1',
    CURRENT_DATE + INTERVAL '3 days',
    '10:00',
    '11:00',
    'confirmed'
),
(
    DEFAULT,
    'user-6',
    'user-4',
    'clinic-2',
    'diag-4',
    'atype-1',
    CURRENT_DATE + INTERVAL '5 days',
    '14:00',
    '15:30',
    'pending'
);

-- Reviews
INSERT INTO wecare.reviews (
    review_id,
    appointment_id,
    doctor_id,
    patient_id,
    rating,
    comments
) VALUES 
(
    DEFAULT,
    'appt-1',
    'user-2',
    'user-5',
    5,
    'Excellent cardiology consultation, very thorough examination'
),
(
    DEFAULT,
    'appt-2',
    'user-4',
    'user-6',
    4,
    'Very knowledgeable neurologist, but waiting time was a bit long'
);
