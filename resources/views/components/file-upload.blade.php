@props([
    'name' => 'fichier_pdf',
    'id' => 'file-input-' . Str::random(5),
    'label' => 'Fichier PDF',
    'accept' => '.pdf',
    'maxSize' => '10'
])

<div {{ $attributes->merge(['class' => 'form-group']) }}>
    <label class="form-label" for="{{ $id }}">{{ $label }} <span style="color: #ef4444;">*</span></label>
    
    <!-- 1. La grande zone de drop (visible au départ) -->
    <div id="drop-zone-{{ $id }}" style="border: 2px dashed var(--bd); border-radius: 12px; padding: 2.5rem 1.5rem; text-align: center; background-color: #fafbfc; cursor: pointer; transition: all 0.2s ease;">
        <div style="width: 48px; height: 48px; margin: 0 auto 0.75rem auto; border-radius: 12px; background: var(--soft); color: var(--pri); display: grid; place-items: center;">
            <svg class="i" style="width: 26px; height: 26px;" aria-hidden="true"><use href="#file"/></svg>
        </div>
        <p style="font-size: 14px; color: var(--fg); margin-bottom: 4px; font-weight: 500;">
            <span style="color: var(--pri2); font-weight: 600;">Cliquez pour choisir</span> ou glissez-déposez votre PV ici
        </p>
        <p style="font-size: 12px; color: var(--mut);">Format PDF uniquement • Taille max : {{ $maxSize }} Mo</p>
    </div>

    <!-- 2. La carte du fichier sélectionné (cachée au départ) -->
    <div id="file-card-{{ $id }}" style="display: none; border: 1.5px solid #10b981; border-radius: 12px; padding: 1rem 1.25rem; background-color: #ecfdf5; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: #d1fae5; color: #059669; display: grid; place-items: center; flex: none;">
                <svg class="i" style="width: 22px; height: 22px;" aria-hidden="true"><use href="#check-circle"/></svg>
            </div>
            <div>
                <p style="font-weight: 600; color: #065f46; font-size: 14px; margin: 0;" id="file-name-text-{{ $id }}"></p>
                <p style="font-size: 12px; color: #047857; margin-top: 2px;">Fichier prêt pour l'importation</p>
            </div>
        </div>
        <button type="button" id="remove-file-{{ $id }}" class="btn-action btn-action-del" title="Retirer le fichier" style="border-radius: 8px;">
            <svg class="i" style="width: 18px; height: 18px;" aria-hidden="true"><use href="#trash"/></svg>
        </button>
    </div>

    <!-- L'input caché (pour Laravel) -->
    <input type="file" name="{{ $name }}" id="{{ $id }}" accept="{{ $accept }}" style="display: none;" {{ $attributes->has('required') ? 'required' : '' }}>
    
    @error($name)
        <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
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
            dropZone.style.borderColor = 'var(--pri2)';
            dropZone.style.backgroundColor = 'var(--soft)';
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--bd)';
            dropZone.style.backgroundColor = '#fafbfc';
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--bd)';
            dropZone.style.backgroundColor = '#fafbfc';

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