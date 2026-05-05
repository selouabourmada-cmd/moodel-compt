(function () {
    'use strict';

    var faculteSelect = document.getElementById('faculte');
    var departementSelect = document.getElementById('departement');
    var wrapFaculteAutre = document.getElementById('wrap-faculte-autre');
    var faculteAutre = document.getElementById('faculte_autre');
    var wrapDepartementAutre = document.getElementById('wrap-departement-autre');
    var departementAutre = document.getElementById('departement_autre');
    var inputFaculte = document.getElementById('faculte_value');
    var inputDepartement = document.getElementById('departement_value');
    var form = document.getElementById('form-demande');

    if (!form || !faculteSelect || !departementSelect || !inputFaculte || !inputDepartement) {
        return;
    }

    var departementsParFaculte = {
        'Faculté des Sciences': ['Mathématiques', 'Informatique', 'Physique', 'Chimie', 'Biologie', 'Autre'],
        'Faculté des Lettres et Langues': ['Langues étrangères', 'Littérature', 'Histoire', 'Autre'],
        'Faculté de Droit et Sciences Politiques': ['Droit privé', 'Droit public', 'Sciences politiques', 'Autre'],
        'Faculté de Médecine': ['Médecine générale', 'Pharmacie', 'Autre'],
        'Faculté des Sciences Économiques et de Gestion': ['Économie', 'Comptabilité', 'Management', 'Autre'],
        Autre: ['Autre']
    };

    function fillDepartements(faculteKey) {
        departementSelect.innerHTML = '';
        var placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '— Choisir —';
        departementSelect.appendChild(placeholder);

        var list = departementsParFaculte[faculteKey];
        if (!list) {
            return;
        }
        list.forEach(function (label) {
            var opt = document.createElement('option');
            opt.value = label;
            opt.textContent = label;
            departementSelect.appendChild(opt);
        });
    }

    function syncFaculteField() {
        var v = faculteSelect.value;
        if (v === 'Autre') {
            wrapFaculteAutre.hidden = false;
            inputFaculte.value = faculteAutre.value.trim();
        } else {
            wrapFaculteAutre.hidden = true;
            faculteAutre.value = '';
            inputFaculte.value = v;
        }
    }

    function syncDepartementField() {
        var v = departementSelect.value;
        if (v === 'Autre') {
            wrapDepartementAutre.hidden = false;
            inputDepartement.value = departementAutre.value.trim();
        } else {
            wrapDepartementAutre.hidden = true;
            departementAutre.value = '';
            inputDepartement.value = v;
        }
    }

    faculteSelect.addEventListener('change', function () {
        syncFaculteField();
        var key = faculteSelect.value === 'Autre' ? 'Autre' : faculteSelect.value;
        fillDepartements(key || '');
        departementSelect.value = '';
        syncDepartementField();
    });

    departementSelect.addEventListener('change', syncDepartementField);
    faculteAutre.addEventListener('input', syncFaculteField);
    departementAutre.addEventListener('input', syncDepartementField);

    form.addEventListener('submit', function (e) {
        syncFaculteField();
        syncDepartementField();

        if (!inputFaculte.value.trim()) {
            e.preventDefault();
            faculteSelect.focus();
            return;
        }
        if (!inputDepartement.value.trim()) {
            e.preventDefault();
            departementSelect.focus();
            return;
        }
    });

    if (faculteSelect.value) {
        fillDepartements(faculteSelect.value === 'Autre' ? 'Autre' : faculteSelect.value);
    }
    syncFaculteField();
    syncDepartementField();
})();
