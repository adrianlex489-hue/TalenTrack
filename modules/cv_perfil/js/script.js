var cvStep = 1;
function cvNavigate(dir) {
    var next = cvStep + dir;
    if (next < 1 || next > 5) return;
    document.querySelector('.cv-step[data-step="'+cvStep+'"]').style.display='none';
    document.querySelector('.cv-step[data-step="'+next+'"]').style.display='block';
    cvStep = next;
    document.getElementById('cvCounter').textContent = cvStep + ' / 5';
    document.getElementById('cvProgress').style.width = Math.round((cvStep/5)*100)+'%';
    document.getElementById('cvAnterior').style.display = cvStep===1?'none':'inline-flex';
    document.getElementById('cvSiguiente').style.display = cvStep===5?'none':'inline-flex';
    document.getElementById('cvGuardar').style.display = cvStep===5?'inline-flex':'none';
}
