-- Bank soal dummy grammar A1: adjective dan adverb (20 soal pilihan ganda)
-- Menyesuaikan struktur tabel question_banks, questions, dan question_options.
-- created_by otomatis memakai akun pertama dengan role teacher.
START TRANSACTION;

SET @teacher_id := (SELECT id FROM users WHERE role = 'teacher' ORDER BY id LIMIT 1);

INSERT INTO question_banks (created_by, name, description, created_at, updated_at)
SELECT @teacher_id, 'Grammatik A1 - Adjektive und Adverbien', 'Latihan pilihan ganda kosakata sifat dan keterangan dasar Bahasa Jerman tingkat A1.', NOW(), NOW()
WHERE @teacher_id IS NOT NULL;
SET @bank_id := LAST_INSERT_ID();

-- Soal 1
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “gladly / like to (adverb)”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'gern', 0, 100.00),
(@question_id, 'oft', 1, 0.00),
(@question_id, 'immer', 2, 0.00),
(@question_id, 'schnell', 3, 0.00);

-- Soal 2
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “slow”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'müde', 0, 0.00),
(@question_id, 'schlecht', 1, 0.00),
(@question_id, 'schnell', 2, 0.00),
(@question_id, 'langsam', 3, 100.00);

-- Soal 3
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “new”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'gut', 0, 0.00),
(@question_id, 'alt', 1, 0.00),
(@question_id, 'neu', 2, 100.00),
(@question_id, 'teuer', 3, 0.00);

-- Soal 4
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “always”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'oft', 0, 0.00),
(@question_id, 'immer', 1, 100.00),
(@question_id, 'gern', 2, 0.00),
(@question_id, 'sehr', 3, 0.00);

-- Soal 5
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “beautiful / nice”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'schön', 0, 100.00),
(@question_id, 'gut', 1, 0.00),
(@question_id, 'neu', 2, 0.00),
(@question_id, 'glücklich', 3, 0.00);

-- Soal 6
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “old”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'groß', 0, 0.00),
(@question_id, 'neu', 1, 0.00),
(@question_id, 'klein', 2, 0.00),
(@question_id, 'alt', 3, 100.00);

-- Soal 7
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “warm”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'müde', 0, 0.00),
(@question_id, 'kalt', 1, 0.00),
(@question_id, 'warm', 2, 100.00),
(@question_id, 'schön', 3, 0.00);

-- Soal 8
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “expensive”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'billig', 0, 0.00),
(@question_id, 'teuer', 1, 100.00),
(@question_id, 'neu', 2, 0.00),
(@question_id, 'gut', 3, 0.00);

-- Soal 9
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “cheap”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'billig', 0, 100.00),
(@question_id, 'teuer', 1, 0.00),
(@question_id, 'alt', 2, 0.00),
(@question_id, 'langsam', 3, 0.00);

-- Soal 10
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “small / little”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'schön', 0, 0.00),
(@question_id, 'groß', 1, 0.00),
(@question_id, 'alt', 2, 0.00),
(@question_id, 'klein', 3, 100.00);

-- Soal 11
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “cold”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'müde', 0, 0.00),
(@question_id, 'warm', 1, 0.00),
(@question_id, 'kalt', 2, 100.00),
(@question_id, 'langsam', 3, 0.00);

-- Soal 12
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “very”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'oft', 0, 0.00),
(@question_id, 'sehr', 1, 100.00),
(@question_id, 'gern', 2, 0.00),
(@question_id, 'immer', 3, 0.00);

-- Soal 13
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “interesting”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'interessant', 0, 100.00),
(@question_id, 'schön', 1, 0.00),
(@question_id, 'gut', 2, 0.00),
(@question_id, 'neu', 3, 0.00);

-- Soal 14
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “good”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'glücklich', 0, 0.00),
(@question_id, 'schlecht', 1, 0.00),
(@question_id, 'schön', 2, 0.00),
(@question_id, 'gut', 3, 100.00);

-- Soal 15
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “often”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'sehr', 0, 0.00),
(@question_id, 'immer', 1, 0.00),
(@question_id, 'oft', 2, 100.00),
(@question_id, 'gern', 3, 0.00);

-- Soal 16
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “fast / quick”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'langsam', 0, 0.00),
(@question_id, 'schnell', 1, 100.00),
(@question_id, 'gern', 2, 0.00),
(@question_id, 'müde', 3, 0.00);

-- Soal 17
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “happy”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'glücklich', 0, 100.00),
(@question_id, 'müde', 1, 0.00),
(@question_id, 'schön', 2, 0.00),
(@question_id, 'schlecht', 3, 0.00);

-- Soal 18
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “tired”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'teuer', 0, 0.00),
(@question_id, 'glücklich', 1, 0.00),
(@question_id, 'kalt', 2, 0.00),
(@question_id, 'müde', 3, 100.00);

-- Soal 19
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “bad”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'alt', 0, 0.00),
(@question_id, 'gut', 1, 0.00),
(@question_id, 'schlecht', 2, 100.00),
(@question_id, 'langsam', 3, 0.00);

-- Soal 20
INSERT INTO questions (question_bank_id, question_type, selection_mode, question_text, audio_path, points, created_at, updated_at)
VALUES (@bank_id, 'multiple_choice', 'single', 'Pilih kata bahasa Jerman yang berarti “big / tall”.', NULL, 10.00, NOW(), NOW());
SET @question_id := LAST_INSERT_ID();
INSERT INTO question_options (question_id, option_text, option_order, score_percentage)
VALUES
(@question_id, 'klein', 0, 0.00),
(@question_id, 'groß', 1, 100.00),
(@question_id, 'alt', 2, 0.00),
(@question_id, 'warm', 3, 0.00);

COMMIT;

