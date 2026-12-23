/*
|--------------------------------------------------------------------------
| CONTROLLER BUKA / TUTUP SIDEBAR
|--------------------------------------------------------------------------
*/
(function() {
    // Terapkan status tersimpan segera
    const savedState = localStorage.getItem('germ_sidebar_collapsed');
    if (savedState === 'true' && window.innerWidth > 991) {
        document.documentElement.classList.add('sidebar-collapsed');
        if (document.body) document.body.classList.add('sidebar-collapsed');
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (document.documentElement.classList.contains('sidebar-collapsed')) {
            document.body.classList.add('sidebar-collapsed');
        }

        const toggleBtns = document.querySelectorAll('.sidebar-toggle-btn');
        const closeBtns = document.querySelectorAll('.sidebar-close-btn');

        // Buat backdrop otomatis jika belum ada
        let backdrop = document.getElementById('sidebarBackdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.id = 'sidebarBackdrop';
            backdrop.className = 'sidebar-backdrop';
            document.body.appendChild(backdrop);
        }

        function toggleSidebar() {
            if (window.innerWidth <= 991) {
                document.body.classList.toggle('sidebar-open-mobile');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
                document.documentElement.classList.toggle('sidebar-collapsed');
                const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                localStorage.setItem('germ_sidebar_collapsed', isCollapsed ? 'true' : 'false');
            }
        }

        function closeSidebar() {
            if (window.innerWidth <= 991) {
                document.body.classList.remove('sidebar-open-mobile');
            } else {
                document.body.classList.add('sidebar-collapsed');
                document.documentElement.classList.add('sidebar-collapsed');
                localStorage.setItem('germ_sidebar_collapsed', 'true');
            }
        }

        toggleBtns.forEach(btn => btn.addEventListener('click', toggleSidebar));
        closeBtns.forEach(btn => btn.addEventListener('click', closeSidebar));
        backdrop.addEventListener('click', () => {
            document.body.classList.remove('sidebar-open-mobile');
        });
    });
})();

(() => {
    const STORAGE_KEY = 'germ_tts_settings';
    const defaults = { rate: 0.9, pitch: 1, volume: 1 };
    const supported = 'speechSynthesis' in window && 'SpeechSynthesisUtterance' in window;

    function readSettings() {
        try {
            const stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
            return {
                rate: Number(stored.rate) || defaults.rate,
                pitch: Number(stored.pitch) || defaults.pitch,
                volume: Number.isFinite(Number(stored.volume)) ? Number(stored.volume) : defaults.volume,
            };
        } catch {
            return { ...defaults };
        }
    }

    function germanVoices() {
        return supported ? window.speechSynthesis.getVoices().filter(voice => voice.lang.toLowerCase().startsWith('de')) : [];
    }

    function findGermanVoice() {
        const voices = germanVoices();
        return voices.find(voice => voice.lang.toLowerCase() === 'de-de') || voices[0] || null;
    }

    function speak(text) {
        if (!supported || !String(text || '').trim()) return false;
        const settings = readSettings();
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(String(text).trim());
        utterance.lang = 'de-DE';
        utterance.rate = Number(settings.rate) || defaults.rate;
        utterance.pitch = Number(settings.pitch) || defaults.pitch;
        utterance.volume = Math.min(1, Math.max(0, Number(settings.volume)));
        const voice = findGermanVoice();
        if (voice) utterance.voice = voice;
        window.speechSynthesis.speak(utterance);
        return true;
    }

    window.GermTTS = { speak, supported, germanVoices, readSettings };

    document.addEventListener('DOMContentLoaded', () => {
        const panel = document.querySelector('[data-tts-settings]');
        if (!panel) return;

        const rate = panel.querySelector('#ttsRate');
        const pitch = panel.querySelector('#ttsPitch');
        const volume = panel.querySelector('#ttsVolume');
        const preview = panel.querySelector('#ttsPreviewButton');
        const saved = panel.querySelector('#ttsSettingsSaved');

        const settings = readSettings();
        rate.value = settings.rate;
        pitch.value = settings.pitch;
        volume.value = settings.volume;

        function updateLabels() {
            panel.querySelector('#ttsRateValue').textContent = `${Number(rate.value).toFixed(1)}×`;
            panel.querySelector('#ttsPitchValue').textContent = Number(pitch.value).toFixed(1);
            panel.querySelector('#ttsVolumeValue').textContent = `${Math.round(Number(volume.value) * 100)}%`;
        }

        function save() {
            const next = {
                rate: Number(rate.value),
                pitch: Number(pitch.value),
                volume: Number(volume.value),
            };
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
                saved.textContent = 'Tersimpan di browser ini';
            } catch {
                saved.textContent = 'Browser tidak mengizinkan penyimpanan';
            }
            updateLabels();
        }

        [rate, pitch, volume].forEach(input => input.addEventListener('input', save));
        preview.addEventListener('click', () => {
            save();
            speak('Guten Tag. Wie geht es Ihnen?');
        });
        updateLabels();
    });
})();

document.addEventListener('DOMContentLoaded', () => {
    const translateSpeakButton = document.getElementById('translateSpeakButton');
    const replayGermanButton = document.getElementById('replayGermanButton');
    const ttsIndonesian = document.getElementById('ttsIndonesian');
    const ttsGerman = document.getElementById('ttsGerman');

    // Pastikan elemen utama TTS tersedia
    if (!translateSpeakButton || !ttsIndonesian || !ttsGerman) {
        console.log('Elemen TTS tidak ditemukan.');
        return;
    }


    // Simpan hasil terjemahan terakhir yang berhasil
    let translatedText = '';

    // Cek dukungan Text-to-Speech
    const supportsSpeech =
        'speechSynthesis' in window &&
        'SpeechSynthesisUtterance' in window;

    // Mengatur status tombol replay
    function updateReplayButton() {
        if (!replayGermanButton) return;

        const currentGermanText = ttsGerman.value.trim();

        replayGermanButton.disabled =
            !supportsSpeech ||
            !translatedText ||
            currentGermanText !== translatedText;
    }

    // Memutar suara bahasa Jerman
    function speakGerman(text) {
        if (!supportsSpeech) {
            alert('Browser tidak mendukung Text-to-Speech.');
            return;
        }

        const germanText = text.trim();

        if (!germanText) return;

        // Hentikan suara sebelumnya
        window.GermTTS?.speak(germanText);
    }

    // Tombol replay hanya memutar hasil yang sudah diterjemahkan
    if (replayGermanButton) {
        replayGermanButton.disabled = true;

        replayGermanButton.addEventListener('click', () => {
            const currentGermanText = ttsGerman.value.trim();

            if (
                !translatedText ||
                currentGermanText !== translatedText
            ) {
                return;
            }

            speakGerman(translatedText);
        });
    }

    // Jika input Indonesia berubah, hasil sebelumnya tidak lagi valid
    ttsIndonesian.addEventListener('input', () => {
        translatedText = '';

        if (!ttsIndonesian.value.trim()) {
            ttsGerman.value = '';
        }

        updateReplayButton();
    });

    // Jika hasil Jerman diedit, validasi tombol replay
    ttsGerman.addEventListener('input', updateReplayButton);

    // Tombol translate
    translateSpeakButton.addEventListener('click', async () => {
        const indonesianText = ttsIndonesian.value.trim();

        if (!indonesianText) {
            alert('Masukkan kalimat bahasa Indonesia terlebih dahulu.');
            return;
        }

        // Nonaktifkan tombol selama proses terjemahan
        translateSpeakButton.disabled = true;

        if (replayGermanButton) {
            replayGermanButton.disabled = true;
        }

        try {
            // Terjemahkan Indonesia ke Jerman
            const url =
                'https://api.mymemory.translated.net/get' +
                '?q=' + encodeURIComponent(indonesianText) +
                '&langpair=id|de';

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error(
                    'Gagal menghubungi layanan terjemahan.'
                );
            }

            const data = await response.json();

            console.log('Response translation:', data);

            if (
                data.responseStatus &&
                Number(data.responseStatus) !== 200
            ) {
                throw new Error(
                    data.responseDetails || 'Terjemahan gagal.'
                );
            }

            const germanText = (
                data?.responseData?.translatedText || ''
            ).trim();

            if (!germanText) {
                throw new Error(
                    'Hasil terjemahan tidak ditemukan.'
                );
            }

            // Tampilkan dan simpan hasil terjemahan
            ttsGerman.value = germanText;
            translatedText = germanText;

            updateReplayButton();

            // Putar suara secara otomatis
            if (supportsSpeech) {
                speakGerman(germanText);
            } else {
                console.warn(
                    'Browser tidak mendukung Text-to-Speech.'
                );
            }
        } catch (error) {
            console.error('Translation / TTS Error:', error);

            translatedText = '';
            updateReplayButton();

            alert(
                'Terjadi kesalahan saat menerjemahkan. ' +
                'Silakan coba lagi.'
            );
        } finally {
            // Aktifkan kembali tombol tanpa mengubah ikon
            translateSpeakButton.disabled = false;
        }
    });

    // Kondisi awal
    updateReplayButton();
});
