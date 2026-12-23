-- Kosakata dari materi PPT Deutsch A1: Greetings
-- Hubungkan seluruh kosakata ke materials.id = 17 (Materi Week 1 - Greetings).
-- Jalankan sekali agar data tidak terduplikasi.

INSERT INTO `vocabularies`
    (`material_id`, `german_word`, `translation`, `example_sentence`, `example_translation`, `created_at`, `updated_at`)
VALUES
    (17, 'hallo', 'hello, hi', NULL, NULL, NOW(), NOW()),
    (17, 'Guten Morgen', 'good morning', NULL, NULL, NOW(), NOW()),
    (17, 'Guten Tag', 'good day, hello', NULL, NULL, NOW(), NOW()),
    (17, 'Guten Abend', 'good evening, hello', NULL, NULL, NOW(), NOW()),
    (17, 'Gute Nacht', 'good night', NULL, NULL, NOW(), NOW()),
    (17, 'tschüs', 'bye, see you', NULL, NULL, NOW(), NOW()),
    (17, 'auf Wiedersehen', 'see you again, goodbye', NULL, NULL, NOW(), NOW()),
    (17, 'auf Wiederhören', 'goodbye, talk to you later', NULL, NULL, NOW(), NOW()),
    (17, 'danke', 'thanks, thank you', NULL, NULL, NOW(), NOW()),
    (17, 'bitte', 'you''re welcome, no problem', NULL, NULL, NOW(), NOW()),
    (17, 'Entschuldigung', 'excuse me, sorry', NULL, NULL, NOW(), NOW()),
    (17, 'die Hilfe', 'help, assistance', NULL, NULL, NOW(), NOW()),
    (17, 'willkommen', 'welcome', NULL, NULL, NOW(), NOW()),
    (17, 'ja', 'yes', NULL, NULL, NOW(), NOW()),
    (17, 'nein', 'no', NULL, NULL, NOW(), NOW()),
    (17, 'bitten', 'to ask, to request', NULL, NULL, NOW(), NOW()),
    (17, 'danken', 'to thank, to express gratitude', NULL, NULL, NOW(), NOW()),
    (17, 'vorstellen', 'to introduce', NULL, NULL, NOW(), NOW()),
    (17, 'Wie geht''s?', 'How are you?; How''s it going?', NULL, NULL, NOW(), NOW()),
    (17, 'Wie geht es dir?', 'How are you?', NULL, NULL, NOW(), NOW()),
    (17, 'Wie geht es Ihnen?', 'How are you?', NULL, NULL, NOW(), NOW());
