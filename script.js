function searchTable() {
    var txtSearch, tabla, tr, visible, td, texto;
    txtSearch = document.getElementById("txtSearch").value.toUpperCase();
    tabla = document.getElementById("tabla");
    //accede al tbody, y a todos los tags tr
    tr = tabla.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

    //recorre la tabla
    for (let i = 0; i < tr.length; i++) {
        visible = false;
        td = tr[i].getElementsByTagName("td");
        for (let j = 0; j < td.length; j++) {
            texto = td[j].innerText || td[j].textContent;
                            
            //normaliza texto: saca $ y puntos
            let textoNormalizado = texto.replace(/\$/g, "").replace(/\./g, "").toUpperCase();

            if (textoNormalizado.indexOf(txtSearch.replace(/\$/g, "").replace(/\./g, "")) > -1) {
                visible = true;
            }
        }
        //quienes cumplan con el filtro seran visibles y los que no seran ocultados
        tr[i].style.display = visible ? "" : "none";
    }
}