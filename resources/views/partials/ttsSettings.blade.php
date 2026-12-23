<section class="settings-card tts-settings-card" data-tts-settings>
    <div class="settings-card-header">
        <div>
            <h3>Pengaturan Suara</h3>
            <p>Atur karakter suara untuk pengucapan kosakata dan hasil terjemahan. Pilihan disimpan di browser ini.</p>
        </div>
    </div>

    <div class="tts-settings-grid">
        <div class="form-group tts-range-group">
            <label for="ttsRate">Kecepatan <output id="ttsRateValue">0.9×</output></label>
            <input type="range" id="ttsRate" min="0.6" max="1.4" step="0.1" value="0.9">
        </div>

        <div class="form-group tts-range-group">
            <label for="ttsPitch">Nada suara <output id="ttsPitchValue">1.0</output></label>
            <input type="range" id="ttsPitch" min="0.5" max="1.5" step="0.1" value="1">
        </div>

        <div class="form-group tts-range-group">
            <label for="ttsVolume">Volume <output id="ttsVolumeValue">100%</output></label>
            <input type="range" id="ttsVolume" min="0" max="1" step="0.1" value="1">
        </div>
    </div>

    <div class="tts-settings-actions">
        <button type="button" class="secondary-button" id="ttsPreviewButton">
            <i class="bi bi-volume-up me-1" aria-hidden="true"></i> Preview Suara
        </button>
        <span id="ttsSettingsSaved" class="tts-settings-saved" aria-live="polite">Tersimpan di browser ini</span>
    </div>
</section>
