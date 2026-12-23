import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/bootstrap-theme.css',
                'resources/css/admin.css',
                'resources/css/lms.css',
                'resources/css/kelas.css',
                'resources/css/soal.css',
                'resources/css/pengaturan.css',
                'resources/css/progress.css',
                'resources/css/vocabulary.css',
                'resources/css/vocabulary-bootstrap.css',
                'resources/css/kalender.css',
                'resources/css/login.css',
                'resources/css/murid.css',
                'resources/css/kelasMurid.css',
                'resources/css/kelasDetailMurid.css',
                'resources/css/latihanMurid.css',
                'resources/css/progressMurid.css',
                'resources/css/vocabularyMurid.css',
                'resources/css/kalenderMurid.css',
                'resources/css/aktivitasKelasMurid.css',
                'resources/js/app.js',
                'resources/js/lms.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
