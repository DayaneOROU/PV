@props([
    'name' => 'fichier_pdf',
    'id' => 'file-input-' . Str::random(5),
    'label' => 'Fichier PDF',
    'accept' => '.pdf',
    'maxSize' => '10'
])

<div {{ $attributes->merge(['style' => 'margin-bottom: 2rem;']) }}>
    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem;">{{ $label }} *</label>
    
    <!-- 1. La grande zone de drop (visible au départ) -->
    <div id="drop-zone-{{ $id }}" style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 3rem 2rem; text-align: center; background-color: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem auto; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
        </svg>
        <p style="font-size: 1.1rem; color: #475569; margin-bottom: 0.5rem;">
            <span style="font-weight: bold; color: #3b82f6;">Cliquez pour choisir</span> ou glissez-déposez votre fichier ici
        </p>
        <p style="font-size: 0.9rem; color: #94a3b8;">Taille max : {{ $maxSize }} Mo</p>
    </div>

    <!-- 2. La carte du fichier sélectionné (cachée au départ) -->
    <div id="file-card-{{ $id }}" style="display: none; border: 1px solid #10b981; border-radius: 8px; padding: 1rem; background-color: #f0fdf4; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <svg style="width: 32px; height: 32px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <div>
                <p style="font-weight: bold; color: #065f46; margin: 0;" id="file-name-text-{{ $id }}"></p>
                <p style="font-size: 0.8rem; color: #047857; margin: 0;">Prêt à être importé</p>
            </div>
        </div>
        <button type="button" id="remove-file-{{ $id }}" style="background: none; border: none; cursor: pointer; color: #ef4444; padding: 0.5rem;">
            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- L'input caché (pour Laravel) -->
    <input type="file" name="{{ $name }}" id="{{ $id }}" accept="{{ $accept }}" style="display: none;" {{ $attributes->has('required') ? 'required' : '' }}>
    
    @error($name)
        <span style="color: red; font-size: 0.9rem; display: block; margin-top: 0.5rem;">{{ $message }}</span>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('drop-zone-{{ $id }}');
        const fileInput = document.getElementById('{{ $id }}');
        const fileCard = document.getElementById('file-card-{{ $id }}');
        const fileNameText = document.getElementById('file-name-text-{{ $id }}');
        const removeBtn = document.getElementById('remove-file-{{ $id }}');

        if (!dropZone) return;

        // Clic pour ouvrir le sélecteur
        dropZone.addEventListener('click', () => fileInput.click());

        // Drag & Drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#3b82f6';
            dropZone.style.backgroundColor = '#eff6ff';
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#cbd5e1';
            dropZone.style.backgroundColor = '#f8fafc';
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = '#cbd5e1';
            dropZone.style.backgroundColor = '#f8fafc';

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelect(files[0].name);
            }
        });

        // Sélection via le bouton
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                handleFileSelect(this.files[0].name);
            }
        });

        // Suppression du fichier
        removeBtn.addEventListener('click', function() {
            fileInput.value = ''; // Vide l'input
            fileCard.style.display = 'none'; // Cache la carte
            dropZone.style.display = 'block'; // Réaffiche la grande zone
        });

        // Fonction pour basculer de l'état "vide" à l'état "fichier chargé"
        function handleFileSelect(name) {
            fileNameText.textContent = name;
            dropZone.style.display = 'none'; // Cache la grande zone
            fileCard.style.display = 'flex'; // Affiche la carte compacte
        }
    });
</script>