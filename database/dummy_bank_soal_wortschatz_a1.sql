-- Bank soal dummy kosakata Bahasa Jerman (30 soal pilihan ganda)
-- Menyesuaikan struktur tabel question_banks, questions, dan question_options.
-- created_by otomatis memakai akun pertama dengan role teacher.
START TRANSACTION;

SET @teacher_id := (SELECT id FROM users WHERE role = 'teacher' ORDER BY id LIMIT 1);

INSERT INTO question_banks (created_by, name, description, created_at, updated_at)
SELECT @teacher_id, 'Wortschatz A1 - 30 Kosakata Dasar', 'Latihan pilihan ganda arti 30 kosakata dasar Bahasa Jerman tingkat A1.', NOW(), NOW()
WHERE @teacher_id IS NOT NULL;
SET @bank_id := LAST_INSERT_ID();

-- Soal 1
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Nacht” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'night', 0, 100.00),
(@question_id, 'day', 1, 0.00),
(@question_id, 'week', 2, 0.00),
(@question_id, 'time', 3, 0.00);

-- Soal 2
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Kind” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'mother', 0, 0.00),
(@question_id, 'family', 1, 0.00),
(@question_id, 'friend (male)', 2, 0.00),
(@question_id, 'child', 3, 100.00);

-- Soal 3
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Freund” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'man', 0, 0.00),
(@question_id, 'friend (female)', 1, 0.00),
(@question_id, 'friend (male)', 2, 100.00),
(@question_id, 'father', 3, 0.00);

-- Soal 4
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Hund” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'cat', 0, 0.00),
(@question_id, 'dog', 1, 100.00),
(@question_id, 'horse', 2, 0.00),
(@question_id, 'bird', 3, 0.00);

-- Soal 5
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Woche” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'week', 0, 100.00),
(@question_id, 'month', 1, 0.00),
(@question_id, 'year', 2, 0.00),
(@question_id, 'day', 3, 0.00);

-- Soal 6
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Jahr” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'time', 0, 0.00),
(@question_id, 'month', 1, 0.00),
(@question_id, 'week', 2, 0.00),
(@question_id, 'year', 3, 100.00);

-- Soal 7
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Uhr” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'door', 0, 0.00),
(@question_id, 'time', 1, 0.00),
(@question_id, 'clock/watch', 2, 100.00),
(@question_id, 'window', 3, 0.00);

-- Soal 8
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Katze” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'dog', 0, 0.00),
(@question_id, 'cat', 1, 100.00),
(@question_id, 'mouse', 2, 0.00),
(@question_id, 'bird', 3, 0.00);

-- Soal 9
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Buch” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'book', 0, 100.00),
(@question_id, 'table', 1, 0.00),
(@question_id, 'chair', 2, 0.00),
(@question_id, 'window', 3, 0.00);

-- Soal 10
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Wohnung” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'room', 0, 0.00),
(@question_id, 'house', 1, 0.00),
(@question_id, 'family', 2, 0.00),
(@question_id, 'apartment', 3, 100.00);

-- Soal 11
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Familie” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'mother', 0, 0.00),
(@question_id, 'child', 1, 0.00),
(@question_id, 'family', 2, 100.00),
(@question_id, 'friend (female)', 3, 0.00);

-- Soal 12
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Tag” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'night', 0, 0.00),
(@question_id, 'day', 1, 100.00),
(@question_id, 'week', 2, 0.00),
(@question_id, 'month', 3, 0.00);

-- Soal 13
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Haus” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'house', 0, 100.00),
(@question_id, 'apartment', 1, 0.00),
(@question_id, 'door', 2, 0.00),
(@question_id, 'window', 3, 0.00);

-- Soal 14
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Frau” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'friend (female)', 0, 0.00),
(@question_id, 'man', 1, 0.00),
(@question_id, 'mother', 2, 0.00),
(@question_id, 'woman', 3, 100.00);

-- Soal 15
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Freundin” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'woman', 0, 0.00),
(@question_id, 'friend (male)', 1, 0.00),
(@question_id, 'friend (female)', 2, 100.00),
(@question_id, 'child', 3, 0.00);

-- Soal 16
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Brot” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'water', 0, 0.00),
(@question_id, 'bread', 1, 100.00),
(@question_id, 'milk', 2, 0.00),
(@question_id, 'apple', 3, 0.00);

-- Soal 17
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Mutter” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'mother', 0, 100.00),
(@question_id, 'father', 1, 0.00),
(@question_id, 'woman', 2, 0.00),
(@question_id, 'child', 3, 0.00);

-- Soal 18
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Tür” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'chair', 0, 0.00),
(@question_id, 'window', 1, 0.00),
(@question_id, 'table', 2, 0.00),
(@question_id, 'door', 3, 100.00);

-- Soal 19
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Mann” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'father', 0, 0.00),
(@question_id, 'woman', 1, 0.00),
(@question_id, 'man', 2, 100.00),
(@question_id, 'friend (male)', 3, 0.00);

-- Soal 20
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Wasser” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'milk', 0, 0.00),
(@question_id, 'water', 1, 100.00),
(@question_id, 'bread', 2, 0.00),
(@question_id, 'time', 3, 0.00);

-- Soal 21
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Apfel” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'apple', 0, 100.00),
(@question_id, 'banana', 1, 0.00),
(@question_id, 'bread', 2, 0.00),
(@question_id, 'milk', 3, 0.00);

-- Soal 22
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Vater” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'child', 0, 0.00),
(@question_id, 'mother', 1, 0.00),
(@question_id, 'man', 2, 0.00),
(@question_id, 'father', 3, 100.00);

-- Soal 23
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Fenster” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'house', 0, 0.00),
(@question_id, 'door', 1, 0.00),
(@question_id, 'window', 2, 100.00),
(@question_id, 'clock/watch', 3, 0.00);

-- Soal 24
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “das Auto” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'bus', 0, 0.00),
(@question_id, 'car', 1, 100.00),
(@question_id, 'bicycle', 2, 0.00),
(@question_id, 'table', 3, 0.00);

-- Soal 25
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Milch” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'milk', 0, 100.00),
(@question_id, 'water', 1, 0.00),
(@question_id, 'bread', 2, 0.00),
(@question_id, 'apple', 3, 0.00);

-- Soal 26
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Tisch” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'window', 0, 0.00),
(@question_id, 'chair', 1, 0.00),
(@question_id, 'door', 2, 0.00),
(@question_id, 'table', 3, 100.00);

-- Soal 27
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Zeit” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'day', 0, 0.00),
(@question_id, 'clock/watch', 1, 0.00),
(@question_id, 'time', 2, 100.00),
(@question_id, 'year', 3, 0.00);

-- Soal 28
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “die Banane” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'apple', 0, 0.00),
(@question_id, 'banana', 1, 100.00),
(@question_id, 'bread', 2, 0.00),
(@question_id, 'milk', 3, 0.00);

-- Soal 29
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Stuhl” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'chair', 0, 100.00),
(@question_id, 'table', 1, 0.00),
(@question_id, 'door', 2, 0.00),
(@question_id, 'window', 3, 0.00);

-- Soal 30
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Apa arti kata bahasa Jerman “der Monat” dalam bahasa Inggris?', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'day', 0, 0.00),
(@question_id, 'week', 1, 0.00),
(@question_id, 'year', 2, 0.00),
(@question_id, 'month', 3, 100.00);

COMMIT;

