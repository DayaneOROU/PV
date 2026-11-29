{{--
    Import en masse de PV (chefs de département + administrateurs).
    Inclus depuis dashboard.blade.php ; données fournies par le View Composer
    enregistré dans AppServiceProvider. Aucune logique du dashboard n'est touchée.
--}}@if (! empty($bulkAllowed))

@php
    $pvbNiveaux = $bulkNiveaux->map(fn ($n) => [
        'id' => $n->id,
        'label' => trim($n->code . ($n->nom ? ' (' . $n->nom . ')' : '')),
    ])->values();

    $pvbAnnees = $bulkAnnees->map(fn ($a) => [
        'id' => $a->id,
        'label' => $a->libelle . ($a->est_active ? ' ★' : ''),
        'active' => (bool) $a->est_active,
    ])->values();
@endphp

<div class="card-box" id="pv-bulk">

    <div class="card-box-header">
        <div>
            <h2 class="card-box-title">Import en masse</h2>
            <p class="card-box-subtitle">Déposez plusieurs procès-verbaux, complétez leurs affectations puis importez-les d'un seul élan</p>
        </div>
        <span class="badge-pill">Chefs de département · Administrateurs</span>
    </div>

    <div class="card-box-body">

        {{-- 1. Zone de dépôt --}}
        <div class="pvb-drop" id="pvb-drop" role="button" tabindex="0"
             aria-label="Déposer ou choisir des fichiers PDF">
            <div class="pvb-drop-icon">
                <svg class="i" style="width: 26px; height: 26px;" aria-hidden="true"><use href="#layers"/></svg>
            </div>
            <p class="pvb-drop-title">
                <span>Cliquez pour choisir</span> ou glissez-déposez vos PV ici
            </p>
            <p class="pvb-drop-hint">PDF uniquement · 10 Mo max par fichier · 10 fichiers max par lot</p>
        </div>
        <input type="file" id="pvb-input" accept="application/pdf,.pdf" multiple hidden>

        <div class="alert-custom alert-error" id="pvb-notice" role="alert" hidden>
            <svg class="i" style="color: #ef4444;" aria-hidden="true"><use href="#shield"/></svg>
            <div>
                <p style="font-weight: 600; margin-bottom: 4px;">Fichiers ignorés :</p>
                <ul id="pvb-notice-list" style="margin: 0; padding-left: 20px; font-size: 13px;"></ul>
            </div>
        </div>

        {{-- 2. Étapes --}}
        <ol class="pvb-steps">
            <li><b>1</b> <span>Déposez les fichiers</span></li>
            <li><b>2</b> <span>Complétez chaque ligne</span></li>
            <li><b>3</b> <span>Importez tout en un clic</span></li>
        </ol>

        {{-- 3. Lignes --}}
        <div class="pvb-rows" id="pvb-rows"></div>

        {{-- 4. Résumé --}}
        <div class="pvb-summary" id="pvb-summary" hidden>
            <span class="pvb-count" id="pvb-count"></span>

            <button type="button" class="pvb-link" id="pvb-apply-year">Appliquer l'année à toutes les lignes</button>

            <div class="pvb-actions">
                <button type="button" class="btn-sec" id="pvb-cancel">Tout annuler</button>
                <button type="button" class="btn-pri" id="pvb-import" disabled>
                    <svg class="i" aria-hidden="true"><use href="#check-circle"/></svg>
                    <span id="pvb-import-label">Importer les PV prêts</span>
                </button>
            </div>

            <div class="pvb-progress" id="pvb-progress" hidden>
                <div class="pvb-progress-bar" id="pvb-progress-bar"></div>
            </div>
        </div>

        <div class="alert-custom" id="pvb-result" role="status" hidden></div>

    </div>
</div>

<div id="pvb-data" hidden
     data-departements='@json($bulkDepartements)'
     data-niveaux='@json($pvbNiveaux)'
     data-annees='@json($pvbAnnees)'
     data-departement="{{ $bulkUserDepartementId }}"
     data-chef="{{ $bulkIsChef ? '1' : '0' }}"
     data-endpoint="{{ route('pvs.bulk.store') }}"></div>

<template id="pvb-row-tpl">
    <div class="pvb-row">
        <div class="pvb-thumb">
            <canvas></canvas>
            <span class="pvb-thumb-icon">
                <svg class="i" style="width: 26px; height: 26px;" aria-hidden="true"><use href="#file"/></svg>
            </span>
        </div>

        <div class="pvb-body">
            <div class="pvb-head">
                <div>
                    <p class="pvb-name" data-name></p>
                    <small class="pvb-size" data-size></small>
                </div>
                <div class="pvb-side">
                    <span class="badge-status badge-inactive" data-status>À compléter</span>
                    <button type="button" class="btn-action btn-action-del" data-remove title="Retirer ce fichier">
                        <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                    </button>
                </div>
            </div>

            <div class="pvb-fields">
                <label class="pvb-field">
                    <span class="form-label">Département</span>
                    <select class="form-control-custom" data-dep filter-select></select>
                </label>
                <label class="pvb-field">
                    <span class="form-label">Filière</span>
                    <select class="form-control-custom" name="filiere_id" data-fil></select>
                </label>
                <label class="pvb-field">
                    <span class="form-label">Niveau</span>
                    <select class="form-control-custom" name="niveau_id" data-niv></select>
                </label>
                <label class="pvb-field">
                    <span class="form-label">Classe</span>
                    <select class="form-control-custom" name="classe_id" data-cla></select>
                </label>
                <label class="pvb-field">
                    <span class="form-label">Année académique</span>
                    <select class="form-control-custom" name="annee_academique_id" data-ann></select>
                </label>
                <label class="pvb-field">
                    <span class="form-label">Date de délibération</span>
                    <input type="date" class="form-control-custom" name="date_deliberation" data-date>
                </label>
            </div>

            <p class="pvb-error" data-error hidden></p>
        </div>
    </div>
</template>

@push('styles')
<style>
#pv-bulk [hidden]{display:none!important}
#pv-bulk .pvb-drop{display:grid;place-items:center;gap:6px;text-align:center;border:2px dashed #bfd4f5;border-radius:14px;padding:40px 20px;background:#f6f9ff;cursor:pointer;transition:border-color .2s,background .2s}
#pv-bulk .pvb-drop:hover,#pv-bulk.is-drag .pvb-drop{border-color:var(--pri2);background:var(--soft)}
#pv-bulk .pvb-drop-icon{width:52px;height:52px;border-radius:14px;background:var(--soft);color:var(--pri);display:grid;place-items:center;margin-bottom:2px}
#pv-bulk .pvb-drop-title{font-size:15px;font-weight:500;color:var(--fg)}
#pv-bulk .pvb-drop-title span{color:var(--pri2);font-weight:600}
#pv-bulk .pvb-drop-hint{font-size:12px;color:var(--mut)}
#pv-bulk .pvb-steps{display:flex;flex-wrap:wrap;gap:8px 24px;list-style:none;padding:0;margin:16px 0 0;font-size:12.5px;color:var(--mut)}
#pv-bulk .pvb-steps li{display:flex;align-items:center;gap:8px}
#pv-bulk .pvb-steps b{width:20px;height:20px;border-radius:50%;background:var(--pri);color:#fff;font-size:11px;font-weight:600;display:grid;place-items:center}
#pv-bulk .pvb-rows{margin-top:18px}
#pv-bulk .pvb-row{display:flex;gap:14px;align-items:flex-start;border:1px solid var(--bd);border-radius:12px;padding:14px;background:#fff;margin-bottom:12px}
#pv-bulk .pvb-row.is-done{border-color:#bbf7d0;background:#f6fef9}
#pv-bulk .pvb-row.is-failed{border-color:#fecaca}
#pv-bulk .pvb-thumb{width:70px;height:92px;flex:none;border:1px solid var(--bd);border-radius:8px;background:#f8fafc;display:grid;place-items:center;overflow:hidden}
#pv-bulk .pvb-thumb canvas{display:none;width:100%;height:100%;object-fit:contain}
#pv-bulk .pvb-thumb.has-canvas canvas{display:block}
#pv-bulk .pvb-thumb.has-canvas .pvb-thumb-icon{display:none}
#pv-bulk .pvb-thumb-icon{color:#dc2626}
#pv-bulk .pvb-body{flex:1;min-width:0}
#pv-bulk .pvb-head{display:flex;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:10px}
#pv-bulk .pvb-name{font-weight:600;font-size:13.5px;overflow-wrap:anywhere}
#pv-bulk .pvb-size{font-size:12px;color:var(--mut)}
#pv-bulk .pvb-side{margin-left:auto;display:inline-flex;align-items:center;gap:8px}
#pv-bulk .pvb-fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
#pv-bulk .pvb-field{display:block}
#pv-bulk .pvb-field .form-label{font-size:11.5px;margin-bottom:5px;color:var(--mut);text-transform:uppercase;letter-spacing:.04em}
#pv-bulk .pvb-field .form-control-custom{padding:8px 10px;font-size:13px}
#pv-bulk .pvb-field .form-control-custom.pvb-missing{border-color:#ef4444}
#pv-bulk .pvb-field .form-control-custom:disabled{background:#f8fafc;color:var(--mut);cursor:not-allowed}
#pv-bulk .pvb-error{margin:8px 0 0;font-size:12.5px;color:#b91c1c}
#pv-bulk .pvb-done-link{font-size:12.5px;color:#047857;text-decoration:underline;margin-left:6px}
#pv-bulk .pvb-link{font-size:12.5px;color:var(--pri2);text-decoration:underline;background:none;border:0;padding:0;font-family:inherit;cursor:pointer}
#pv-bulk .pvb-summary{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:6px;padding-top:16px;border-top:1px solid var(--bd);font-size:13px;color:var(--mut)}
#pv-bulk .pvb-count strong{color:var(--pri)}
#pv-bulk .pvb-actions{margin-left:auto;display:flex;gap:10px;flex-wrap:wrap}
#pv-bulk .pvb-progress{width:100%;height:6px;border-radius:6px;background:#eef2f7;overflow:hidden}
#pv-bulk .pvb-progress-bar{height:100%;width:0;background:var(--pri2);transition:width .25s}
#pv-bulk .badge-run{background:#fffbeb;color:#b45309;border:1px solid #fde68a}
#pv-bulk .badge-fail{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
@media(max-width:1100px){#pv-bulk .pvb-fields{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){
#pv-bulk .pvb-row{flex-direction:column}
#pv-bulk .pvb-thumb{width:100%;height:128px}
#pv-bulk .pvb-fields{grid-template-columns:1fr}
}
</style>
@endpush

@push('scripts')
<script>
function initBulkImport() {
    const root = document.getElementById('pv-bulk');
    if (!root) return;

    const dataEl = document.getElementById('pvb-data');
    const departements = JSON.parse(dataEl.dataset.departements || '[]');
    const niveaux = JSON.parse(dataEl.dataset.niveaux || '[]');
    const annees = JSON.parse(dataEl.dataset.annees || '[]');
    const chefDepartementId = dataEl.dataset.departement || '';
    const isChef = dataEl.dataset.chef === '1';
    const endpoint = dataEl.dataset.endpoint;
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const activeAnneeId = (annees.find(a => a.active) || {}).id || '';

    const MAX_FILES = 10;
    const MAX_SIZE = 10 * 1024 * 1024;
    const STATUSES = {
        todo: ['badge-status badge-inactive', 'À compléter'],
        ready: ['badge-status badge-active', 'Prêt'],
        run: ['badge-status badge-run', 'Envoi…'],
        fail: ['badge-status badge-fail', 'Échec'],
    };

    const drop = document.getElementById('pvb-drop');
    const input = document.getElementById('pvb-input');
    const rowsBox = document.getElementById('pvb-rows');
    const summary = document.getElementById('pvb-summary');
    const countEl = document.getElementById('pvb-count');
    const importBtn = document.getElementById('pvb-import');
    const importLabel = document.getElementById('pvb-import-label');
    const cancelBtn = document.getElementById('pvb-cancel');
    const applyYearBtn = document.getElementById('pvb-apply-year');
    const progress = document.getElementById('pvb-progress');
    const progressBar = document.getElementById('pvb-progress-bar');
    const resultEl = document.getElementById('pvb-result');
    const notice = document.getElementById('pvb-notice');
    const noticeList = document.getElementById('pvb-notice-list');
    const tpl = document.getElementById('pvb-row-tpl');

    const rows = [];
    let busy = false;
    let pdfLibPromise = null;

    // pdf.js est chargé à la demande : un CDN lent ou bloqué ne doit jamais
    // empêcher l'import (seules les miniatures sont alors remplacées par l'icône).
    function loadPdfJs() {
        if (window.pdfjsLib) return Promise.resolve(window.pdfjsLib);

        if (!pdfLibPromise) {
            pdfLibPromise = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
                script.async = true;
                script.onload = () => window.pdfjsLib ? resolve(window.pdfjsLib) : reject(new Error('pdf.js indisponible'));
                script.onerror = () => reject(new Error('pdf.js indisponible'));
                document.head.appendChild(script);
            });
        }

        return pdfLibPromise;
    }

    const fmtSize = b => b < 1024 * 1024
        ? Math.max(1, Math.round(b / 1024)) + ' Ko'
        : (b / (1024 * 1024)).toFixed(1).replace('.', ',') + ' Mo';

    function makeOption(value, label) {
        const o = document.createElement('option');
        o.value = value;
        o.textContent = label;
        return o;
    }

    function fillSelect(select, items, placeholder) {
        select.innerHTML = '';
        if (placeholder !== null) select.appendChild(makeOption('', placeholder));
        items.forEach(it => select.appendChild(makeOption(it.id, it.label)));
    }

    function populateFilieres(row, depId) {
        let list = [];
        if (depId) {
            const dep = departements.find(d => String(d.id) === String(depId));
            if (dep && dep.filieres) list = dep.filieres;
        }
        fillSelect(row.fil, list.map(f => ({ id: f.id, label: f.nom + (f.code ? ' (' + f.code + ')' : '') })), 'Sélectionner une filière…');
        row.fil.disabled = !depId;
        fillSelect(row.cla, [], 'Choisir une filière et un niveau…');
        row.cla.disabled = true;
    }

    function populateClasses(row) {
        const filId = row.fil.value;
        const nivId = row.niv.value;
        let classes = [];

        if (filId && nivId) {
            for (const dep of departements) {
                const filiere = (dep.filieres || []).find(f => String(f.id) === String(filId));
                if (filiere && filiere.classes) {
                    classes = filiere.classes.filter(c => String(c.niveau_id) === String(nivId));
                    break;
                }
            }
        }

        fillSelect(row.cla, classes.map(c => ({ id: c.id, label: c.nom })),
            classes.length ? 'Sélectionner une classe…' : 'Choisir une filière et un niveau…');
        row.cla.disabled = classes.length === 0;
    }

    function refresh(row) {
        if (row.imported) return;

        if (row.failed) {
            row.failed = false;
            row.el.classList.remove('is-failed');
            row.error.hidden = true;
        }

        const missing = {
            fil: !row.fil.value,
            niv: !row.niv.value,
            cla: !row.cla.value,
            ann: !row.ann.value,
        };

        [[row.fil, missing.fil], [row.niv, missing.niv], [row.cla, missing.cla], [row.ann, missing.ann]]
            .forEach(([el, isMissing]) => el.classList.toggle('pvb-missing', isMissing));

        row.ready = !missing.fil && !missing.niv && !missing.cla && !missing.ann;
        setStatus(row, row.ready ? 'ready' : 'todo');
        updateSummary();
    }

    function setStatus(row, kind) {
        row.status.className = STATUSES[kind][0];
        row.status.textContent = STATUSES[kind][1];
    }

    function updateSummary() {
        const live = rows.filter(r => !r.imported);
        const ready = live.filter(r => r.ready).length;
        const todo = live.length - ready;

        summary.hidden = rows.length === 0;
        countEl.innerHTML = '<strong>' + rows.length + '</strong> fichier' + (rows.length > 1 ? 's' : '')
            + ' · <strong>' + ready + '</strong> prêt' + (ready > 1 ? 's' : '')
            + ' · <strong>' + todo + '</strong> à compléter';

        importBtn.disabled = busy || ready === 0;
        importLabel.textContent = ready > 0
            ? 'Importer les ' + ready + ' PV prêt' + (ready > 1 ? 's' : '')
            : 'Importer les PV prêts';
    }

    function createRow(file) {
        const node = tpl.content.firstElementChild.cloneNode(true);

        const row = {
            file: file,
            el: node,
            ready: false,
            imported: false,
            failed: false,
            dep: node.querySelector('[data-dep]'),
            fil: node.querySelector('[data-fil]'),
            niv: node.querySelector('[data-niv]'),
            cla: node.querySelector('[data-cla]'),
            ann: node.querySelector('[data-ann]'),
            date: node.querySelector('[data-date]'),
            status: node.querySelector('[data-status]'),
            error: node.querySelector('[data-error]'),
            thumb: node.querySelector('.pvb-thumb'),
            canvas: node.querySelector('canvas'),
        };

        node.querySelector('[data-name]').textContent = file.name;
        node.querySelector('[data-size]').textContent = fmtSize(file.size);

        fillSelect(row.niv, niveaux, 'Sélectionner…');
        fillSelect(row.ann, annees, 'Sélectionner…');
        if (activeAnneeId) row.ann.value = activeAnneeId;

        if (isChef) {
            fillSelect(row.dep, departements
                .filter(d => String(d.id) === String(chefDepartementId))
                .map(d => ({ id: d.id, label: d.nom })), null);
            row.dep.disabled = true;
            populateFilieres(row, row.dep.value);
        } else {
            fillSelect(row.dep, departements.map(d => ({ id: d.id, label: d.nom })), 'Sélectionner un département…');
            populateFilieres(row, '');
        }

        row.dep.addEventListener('change', () => {
            populateFilieres(row, row.dep.value);
            refresh(row);
        });
        row.fil.addEventListener('change', () => {
            populateClasses(row);
            refresh(row);
        });
        row.niv.addEventListener('change', () => {
            populateClasses(row);
            refresh(row);
        });
        [row.cla, row.ann, row.date].forEach(el => el.addEventListener('change', () => refresh(row)));
        node.querySelector('[data-remove]').addEventListener('click', () => removeRow(row));

        rowsBox.appendChild(node);
        rows.push(row);
        renderThumb(row);
        refresh(row);
    }

    async function renderThumb(row) {
        try {
            const lib = await loadPdfJs();
            lib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

            const data = new Uint8Array(await row.file.arrayBuffer());
            const pdf = await lib.getDocument({ data: data }).promise;
            const page = await pdf.getPage(1);
            const base = page.getViewport({ scale: 1 });
            const viewport = page.getViewport({ scale: (70 * (window.devicePixelRatio || 1) * 2) / base.width });

            row.canvas.width = Math.round(viewport.width);
            row.canvas.height = Math.round(viewport.height);
            await page.render({ canvasContext: row.canvas.getContext('2d'), viewport: viewport }).promise;
            row.thumb.classList.add('has-canvas');
            pdf.destroy();
        } catch (e) {
            row.thumb.classList.remove('has-canvas');
            console.warn('Miniature PDF non générée :', e);
        }
    }

    function removeRow(row) {
        if (busy) return;
        const index = rows.indexOf(row);
        if (index > -1) rows.splice(index, 1);
        row.el.remove();
        updateSummary();
    }

    function showNotice(list) {
        noticeList.innerHTML = '';
        list.forEach(text => {
            const li = document.createElement('li');
            li.textContent = text;
            noticeList.appendChild(li);
        });
        notice.hidden = list.length === 0;
    }

    function addFiles(fileList) {
        const rejected = [];

        Array.from(fileList).forEach(file => {
            const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
            const duplicate = rows.some(r => r.file.name === file.name
                && r.file.size === file.size
                && r.file.lastModified === file.lastModified);

            if (rows.length >= MAX_FILES) {
                rejected.push(file.name + ' : limite de ' + MAX_FILES + ' fichiers par lot');
            } else if (!isPdf) {
                rejected.push(file.name + ' : format non PDF');
            } else if (file.size > MAX_SIZE) {
                rejected.push(file.name + ' : ' + fmtSize(file.size) + ' (10 Mo maximum)');
            } else if (duplicate) {
                rejected.push(file.name + ' : déjà présent dans le lot');
            } else {
                createRow(file);
            }
        });

        showNotice(rejected);
        updateSummary();
    }

    function markImported(row, data) {
        row.imported = true;
        row.ready = false;
        row.el.classList.remove('is-failed');
        row.el.classList.add('is-done');
        row.error.hidden = true;

        row.status.className = 'badge-status badge-active';
        row.status.textContent = data.reference || 'Importé';

        if (data.url) {
            const link = document.createElement('a');
            link.className = 'pvb-done-link';
            link.href = data.url;
            link.textContent = 'Ouvrir la fiche';
            row.status.parentNode.insertBefore(link, row.status.nextSibling);
        }

        [row.dep, row.fil, row.niv, row.cla, row.ann, row.date].forEach(el => { el.disabled = true; });
        updateSummary();
    }

    function markFailed(row, message) {
        row.ready = false;
        row.failed = true;
        row.el.classList.add('is-failed');
        setStatus(row, 'fail');
        row.error.textContent = message;
        row.error.hidden = false;
        updateSummary();
    }

    function errorMessage(payload, status) {
        if (!payload) return 'Erreur serveur (' + status + ').';
        if (payload.errors) {
            const first = Object.values(payload.errors)[0];
            return Array.isArray(first) ? first[0] : String(first);
        }
        return payload.message || 'Erreur serveur (' + status + ').';
    }

    async function sendRow(row) {
        const fd = new FormData();
        [['filiere_id', row.fil], ['niveau_id', row.niv], ['classe_id', row.cla],
         ['annee_academique_id', row.ann], ['date_deliberation', row.date]]
            .forEach(([name, el]) => { if (el.value) fd.append(name, el.value); });

        fd.append('fichier_pdf', row.file, row.file.name);

        const res = await fetch(endpoint, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd,
        });

        let payload = null;
        try { payload = await res.json(); } catch (e) { payload = null; }

        return res.ok
            ? { ok: true, data: payload || {} }
            : { ok: false, message: errorMessage(payload, res.status) };
    }

    function showResult(ok, ko) {
        resultEl.hidden = false;
        resultEl.className = 'alert-custom ' + (ko ? 'alert-error' : 'alert-success');
        resultEl.textContent = ko
            ? ok + ' PV importé' + (ok > 1 ? 's' : '') + ' · ' + ko + ' échec' + (ko > 1 ? 's' : '')
              + ' — corrigez les lignes en échec puis relancez l\'import.'
            : ok + ' PV importé' + (ok > 1 ? 's' : '') + ' avec succès.';
    }

    async function runImport() {
        const targets = rows.filter(r => r.ready && !r.imported);
        if (!targets.length || busy) return;

        busy = true;
        resultEl.hidden = true;
        progress.hidden = false;
        updateSummary();

        let done = 0, ok = 0, ko = 0;

        for (const row of targets) {
            setStatus(row, 'run');
            try {
                const res = await sendRow(row);
                if (res.ok) { ok++; markImported(row, res.data); }
                else { ko++; markFailed(row, res.message); }
            } catch (err) {
                ko++;
                markFailed(row, 'Erreur réseau : ' + err.message);
            }

            done++;
            progressBar.style.width = Math.round((done / targets.length) * 100) + '%';
            updateSummary();
        }

        busy = false;
        progress.hidden = true;
        progressBar.style.width = '0';
        showResult(ok, ko);
        updateSummary();
    }

    let skipClick = false;
    let dragDepth = 0;

    const hasFiles = (e) => {
        const t = e.dataTransfer;
        return !!t && Array.from(t.types || []).indexOf('Files') > -1;
    };

    drop.addEventListener('click', () => {
        if (skipClick) { skipClick = false; return; }
        input.click();
    });
    drop.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            input.click();
        }
    });

    // Le dépôt est accepté sur toute la carte, pas seulement sur la zone pointillés.
    root.addEventListener('dragenter', e => {
        if (!hasFiles(e)) return;
        dragDepth++;
        root.classList.add('is-drag');
    });
    root.addEventListener('dragover', e => {
        if (!hasFiles(e)) return;
        e.preventDefault();
        e.dataTransfer.dropEffect = 'copy';
        root.classList.add('is-drag');
    });
    root.addEventListener('dragleave', e => {
        if (!hasFiles(e)) return;
        dragDepth = Math.max(0, dragDepth - 1);
        if (dragDepth === 0) root.classList.remove('is-drag');
    });
    root.addEventListener('drop', e => {
        if (!hasFiles(e)) return;
        e.preventDefault();
        dragDepth = 0;
        root.classList.remove('is-drag');
        skipClick = true;
        setTimeout(() => { skipClick = false; }, 400);
        addFiles(e.dataTransfer.files);
    });

    // Empêche le navigateur d'ouvrir le PDF dans l'onglet si le dépôt rate la carte.
    ['dragover', 'drop'].forEach(type => {
        document.addEventListener(type, e => {
            if (hasFiles(e) && !root.contains(e.target)) e.preventDefault();
        });
    });

    input.addEventListener('change', function () {
        addFiles(this.files);
        this.value = '';
    });

    importBtn.addEventListener('click', runImport);
    cancelBtn.addEventListener('click', () => {
        if (busy) return;
        rows.splice(0, rows.length).forEach(r => r.el.remove());
        resultEl.hidden = true;
        showNotice([]);
        updateSummary();
    });
    applyYearBtn.addEventListener('click', () => {
        const source = rows.find(r => r.ann.value);
        const year = (source && source.ann.value) || activeAnneeId;
        if (!year) return;

        rows.filter(r => !r.imported).forEach(r => {
            r.ann.value = year;
            refresh(r);
        });
    });

    updateSummary();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBulkImport);
} else {
    initBulkImport();
}
</script>
@endpush

@endif
