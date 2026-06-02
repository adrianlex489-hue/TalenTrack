var currentStep = 1;

function selectEscala(el, val, color) {
    var step = el.dataset.step;
    el.querySelector('input').checked = true;
    document.querySelectorAll('.quiz-opt-item[data-step="' + step + '"]').forEach(function(e) {
        e.classList.remove('selected');
        var icon = e.querySelector('i.fas');
        if (icon) icon.style.color = '';
        var span = e.querySelector('span');
        if (span) span.style.color = '';
        var check = e.querySelector('.fa-check-circle');
        if (check) check.remove();
    });
    el.classList.add('selected');
    var icon = el.querySelector('i.fas');
    if (icon) icon.style.color = color;
    var span = el.querySelector('span');
    if (span) span.style.color = color;
    clearStepError(step);
}

function selectOpcion(el) {
    var step = el.dataset.step;
    el.querySelector('input').checked = true;
    document.querySelectorAll('.quiz-opt-label[data-step="' + step + '"]').forEach(function(e) {
        e.classList.remove('selected');
    });
    el.classList.add('selected');
    clearStepError(step);
}

function clearStepError(step) {
    document.querySelectorAll('.quiz-step[data-step="' + step + '"] textarea, .quiz-step[data-step="' + step + '"] input').forEach(function(inp) {
        inp.style.borderColor = '';
    });
}

function restoreStepVisuals(step) {
    var stepEl = document.querySelector('.quiz-step[data-step="' + step + '"]');
    if (!stepEl) return;
    var colors = ['', '#ef4444', '#f97316', '#eab308', '#22c55e', '#06b6d4'];
    stepEl.querySelectorAll('.quiz-opt-item').forEach(function(el) {
        var radio = el.querySelector('input[type="radio"]');
        if (radio && radio.checked) {
            if (el.classList.contains('selected')) return;
            el.classList.add('selected');
            var c = colors[radio.value] || '#06b6d4';
            var icon = el.querySelector('i.fas');
            if (icon) icon.style.color = c;
            var span = el.querySelector('span');
            if (span) span.style.color = c;
        } else {
            el.classList.remove('selected');
            var icon = el.querySelector('i.fas');
            if (icon) icon.style.color = '';
            var span = el.querySelector('span');
            if (span) span.style.color = '';
        }
    });
    stepEl.querySelectorAll('.quiz-opt-label').forEach(function(el) {
        var radio = el.querySelector('input[type="radio"]');
        if (radio && radio.checked) {
            el.classList.add('selected');
        } else {
            el.classList.remove('selected');
        }
    });
    stepEl.querySelectorAll('.quiz-textarea').forEach(function(ta) {
        if (ta.value) { ta.classList.add('has-value'); }
        else { ta.classList.remove('has-value'); }
    });
}

function navigateQuiz(dir) {
    var next = currentStep + dir;
    if (next < 1 || next > totalSteps) return;
    document.querySelector('.quiz-step[data-step="' + currentStep + '"]').style.display = 'none';
    document.querySelector('.quiz-step[data-step="' + next + '"]').style.display = 'block';
    currentStep = next;
    updateQuizUI();
    restoreStepVisuals(currentStep);
}

function updateQuizUI() {
    document.getElementById('quizCounter').textContent = currentStep + ' / ' + totalSteps;
    document.getElementById('quizProgress').style.width = Math.round((currentStep / totalSteps) * 100) + '%';
    document.getElementById('btnAnterior').style.visibility = currentStep === 1 ? 'hidden' : 'visible';
    document.getElementById('btnSiguiente').style.display = currentStep === totalSteps ? 'none' : 'inline-flex';
    document.getElementById('btnGuardar').style.display = currentStep === totalSteps ? 'inline-flex' : 'none';
}

function validateStep(step) {
    var el = document.querySelector('.quiz-step[data-step="' + step + '"]');
    var groups = {};
    var valid = true;
    el.querySelectorAll('input[required]').forEach(function(inp) {
        if (inp.type === 'radio') {
            if (!groups[inp.name]) groups[inp.name] = false;
            if (inp.checked) groups[inp.name] = true;
        } else if (!inp.value) {
            inp.style.borderColor = '#ef4444';
            valid = false;
        }
    });
    for (var name in groups) {
        if (!groups[name]) {
            var firstRadio = el.querySelector('input[name="' + name + '"]');
            if (firstRadio) firstRadio.style.outline = '2px solid #ef4444';
            valid = false;
        }
    }
    el.querySelectorAll('textarea[required]').forEach(function(ta) {
        if (!ta.value) {
            ta.style.borderColor = '#ef4444';
            ta.focus();
            valid = false;
        } else {
            ta.style.borderColor = 'var(--accent)';
        }
    });
    return valid;
}

document.addEventListener('DOMContentLoaded', function() {
    restoreStepVisuals(1);

    document.getElementById('btnSiguiente').addEventListener('click', function(e) {
        if (!validateStep(currentStep)) {
            e.preventDefault();
            return false;
        }
        navigateQuiz(1);
    });

    document.getElementById('quizForm').addEventListener('submit', function(e) {
        if (!validateStep(currentStep)) {
            e.preventDefault();
            return false;
        }
    });

    document.querySelectorAll('.quiz-opt-item input[type="radio"], .quiz-opt-label input[type="radio"]').forEach(function(el) {
        el.addEventListener('change', function() {
            var stepDiv = this.closest('.quiz-step');
            if (stepDiv) {
                stepDiv.querySelectorAll('.quiz-textarea').forEach(function(ta) { ta.style.borderColor = ''; });
            }
        });
    });
});
