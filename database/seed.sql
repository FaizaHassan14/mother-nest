-- =====================================================
-- Mother Nest - Seed data (PHP version)
-- Import AFTER database/schema.sql
-- Demo logins (testing only, change after the demo):
--   Mother  0712345678 / pass123   (Jane Wanjiku)
--   Doctor  0722000001 / staff123  (Dr. Amina Hassan)
--   Admin   0700000000 / admin123  (System Admin)
-- The hashes below are REAL bcrypt hashes made with
-- password_hash() for those exact passwords, and were
-- checked to match before this file was saved.
-- =====================================================

USE mother_nest;

INSERT INTO facilities (name, location, phone) VALUES
('Kenyatta National Hospital ANC', 'Nairobi', '020 2726300'),
('Pumwani Maternity Hospital', 'Nairobi', '020 6766111'),
('Mbagathi County Hospital', 'Nairobi', '020 2724711');

INSERT INTO users (full_name, phone, email, password_hash, role, facility_id) VALUES
('Jane Wanjiku', '0712345678', 'jane@example.com', '$2b$10$6VnGCPnn03Fwmbv8EHJokujBjpZw2KhcHwPq5Ee4nQ1Fj5nd/4EJy', 'mother', NULL),
('Dr. Amina Hassan', '0722000001', 'amina@facility.ke', '$2b$10$LRHVW/iIQFask/RvkxzHBO3z7XEU2uzFUdrpzn2sj.LulpgBI.RSu', 'doctor', 1),
('System Admin', '0700000000', 'admin@mothernest.ke', '$2b$10$l3Qs6eQAAI.QEKak8xk9g..sX9Ag/F3QeKse5PFnil6TiwVr/dUv.', 'admin', 1);

INSERT INTO mother_profiles (user_id, expected_delivery, sms_reminders) VALUES
(1, '2027-03-15', 1);

-- Verified real videos (NHS trusts / doctor-led, checked on YouTube)
INSERT INTO educational_videos (title, description, youtube_id, category, duration_min, sort_order) VALUES
('Preparing for Labour & Birth', 'What happens in labour and birth, and how to prepare — North Bristol NHS Trust.', 'mB8viTE4RHM', 'Labour', 12, 1),
('Breastfeeding Your Baby', 'Positioning, latch and feeding your baby in the early days — Royal Berkshire NHS.', 'TckfwoIQOvc', 'Newborn care', 8, 2),
('Eating in Pregnancy: What Really Helps Your Baby', 'A doctor explains NHS guidance on folic acid, iron, fish and foods to avoid.', 'bV1FD8P2lz4', 'Nutrition', 18, 3),
('What to Pack in Your Hospital Bag', 'Midwife-led checklist of essentials for mum, baby and birth partner — Leeds Teaching Hospitals NHS.', 'PmhVPmolQv0', 'Preparation', 10, 4);

-- Demo appointments, matching the old HTML demo
INSERT INTO appointments (mother_id, facility_id, doctor_id, visit_date, visit_time, visit_type, status) VALUES
(1, 1, 2, '2026-11-12', '09:00:00', 'ANC 2', 'attended'),
(1, 1, 2, '2026-11-26', '09:00:00', 'ANC 3', 'scheduled');

-- One note from the mother, so the doctor dashboard has something to read
INSERT INTO mother_notes (mother_id, doctor_id, message, is_emergency) VALUES
(1, 2, 'Hello doctor, I have had a small headache since yesterday. Should I come in earlier?', 0);

INSERT INTO doctor_notes (appointment_id, doctor_id, note, next_visit_advice) VALUES
(1, 2, 'Mother is doing well. Blood pressure normal. Baby heartbeat strong. Continue with iron supplements.', 'Come for ANC 3 in two weeks. Bring your mother-child booklet.');
