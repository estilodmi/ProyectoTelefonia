
function mostrarFormulario(id) {
    var el = document.getElementById(id);
    if (el) {
        el.classList.add('mostrar');
        setTimeout(function() {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }
}

function ocultarFormulario(id) {
    var el = document.getElementById(id);
    if (el) {
        el.classList.remove('mostrar');
    }
}


function filtrarTabla(tablaId, busquedaId) {
    var input = document.getElementById(busquedaId);
    if (!input) return;
    
    var filter = input.value.toUpperCase();
    var table = document.getElementById(tablaId);
    if (!table) return;
    
    var tr = table.getElementsByTagName('tr');
    
    for (var i = 1; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName('td');
        var found = false;
        for (var j = 0; j < td.length; j++) {
            if (td[j]) {
                var txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        tr[i].style.display = found ? '' : 'none';
    }
}