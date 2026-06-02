var mStep = 1;
function mNavigate(dir) {
    var next = mStep + dir;
    if (next < 1 || next > 3) return;
    document.querySelector('.m-step[data-step="'+mStep+'"]').style.display='none';
    document.querySelector('.m-step[data-step="'+next+'"]').style.display='block';
    mStep = next;
    document.getElementById('mCounter').textContent = mStep + ' / 3';
    document.getElementById('mProgress').style.width = Math.round((mStep/3)*100)+'%';
    document.getElementById('mAnterior').style.display = mStep===1?'none':'inline-flex';
    document.getElementById('mSiguiente').style.display = mStep===3?'none':'inline-flex';
    document.getElementById('mGuardar').style.display = mStep===3?'inline-flex':'none';
}
