var pvStep = 1;
function pvNavigate(dir) {
    var next = pvStep + dir;
    if (next < 1 || next > 3) return;
    document.querySelector('.pv-step[data-step="' + pvStep + '"]').style.display = 'none';
    document.querySelector('.pv-step[data-step="' + next + '"]').style.display = 'block';
    pvStep = next;
    document.getElementById('pvCounter').textContent = pvStep + ' / 3';
    document.getElementById('pvProgress').style.width = Math.round((pvStep / 3) * 100) + '%';
    document.getElementById('pvAnterior').style.display = pvStep === 1 ? 'none' : 'inline-flex';
    document.getElementById('pvSiguiente').style.display = pvStep === 3 ? 'none' : 'inline-flex';
    document.getElementById('pvGuardar').style.display = pvStep === 3 ? 'inline-flex' : 'none';
}
