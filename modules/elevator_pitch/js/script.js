var pStep = 1;
function pNavigate(dir) {
    var next = pStep + dir;
    if (next < 1 || next > 3) return;
    document.querySelector('.p-step[data-step="'+pStep+'"]').style.display='none';
    document.querySelector('.p-step[data-step="'+next+'"]').style.display='block';
    pStep = next;
    document.getElementById('pCounter').textContent = pStep + ' / 3';
    document.getElementById('pProgress').style.width = Math.round((pStep/3)*100)+'%';
    document.getElementById('pAnterior').style.display = pStep===1?'none':'inline-flex';
    document.getElementById('pSiguiente').style.display = pStep===3?'none':'inline-flex';
    document.getElementById('pGuardar').style.display = pStep===3?'inline-flex':'none';
}
