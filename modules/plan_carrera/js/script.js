var cStep = 1;
function cNavigate(dir) {
    var next = cStep + dir;
    if (next < 1 || next > 5) return;
    document.querySelector('.c-step[data-step="'+cStep+'"]').style.display='none';
    document.querySelector('.c-step[data-step="'+next+'"]').style.display='block';
    cStep = next;
    document.getElementById('cCounter').textContent = cStep + ' / 5';
    document.getElementById('cProgress').style.width = Math.round((cStep/5)*100)+'%';
    document.getElementById('cAnterior').style.display = cStep===1?'none':'inline-flex';
    document.getElementById('cSiguiente').style.display = cStep===5?'none':'inline-flex';
    document.getElementById('cGuardar').style.display = cStep===5?'inline-flex':'none';
}
