const categoria = document.getElementById('categoria');
const buscar = document.getElementById('buscar');
const filtros = document.getElementById('filtros');
const resultados = document.getElementById('resultados');
const estado = document.getElementById('estado');
let tiempo, versionFiltros = 0, versionLista = 0;
async function cargarFiltros() {
    const version = ++versionFiltros;
    ++versionLista;
    filtros.replaceChildren();
    resultados.replaceChildren();
    estado.textContent = 'Cargando...';
    clearTimeout(tiempo);
    try {
        const respuesta = await fetch('index.php?accion=apiGetFiltros&categoria_id=' + categoria.value);
        if (!respuesta.ok) throw Error('HTTP');
        const datos = await respuesta.json();
        if (version !== versionFiltros) return;
        filtros.replaceChildren();
        datos.forEach(f => {
            const grupo = document.createElement('div');
            const label = document.createElement('label');
            label.textContent = f.nombre;
            label.htmlFor = 'filtro-' + f.id;
            const select = document.createElement('select');
            select.id = label.htmlFor;
            select.dataset.id = f.id;
            select.add(new Option('Todos', ''));
            f.valores.forEach(v => select.add(new Option(v, v)));
            select.addEventListener('change', listarProductos);
            grupo.append(label, select);
            filtros.append(grupo);
        });
        await listarProductos();
    } catch (e) { if (version === versionFiltros) estado.textContent = 'No se pudieron cargar los filtros.'; }
}
async function listarProductos() {
    const version = ++versionLista;
    const params = new URLSearchParams({accion:'listar', categoria_id:categoria.value, buscar:buscar.value});
    filtros.querySelectorAll('select').forEach(s => { if(s.value) params.set('filtros[' + s.dataset.id + ']', s.value); });
    try {
        const respuesta = await fetch('index.php?' + params);
        if (!respuesta.ok) throw Error('HTTP');
        const datos = await respuesta.json();
        if (version !== versionLista) return;
        resultados.replaceChildren();
        datos.forEach(p => {
            const tr = document.createElement('tr');
            [p.id,p.nombre,p.categoria].forEach(v => { const td = document.createElement('td'); td.textContent=v; tr.append(td); });
            resultados.append(tr);
        });
        estado.textContent = datos.length ? datos.length + ' producto(s)' : 'No se encontraron productos.';
    } catch(e) { if(version === versionLista) { resultados.replaceChildren(); estado.textContent='No se pudieron cargar los productos.'; } }
}
categoria.addEventListener('change', cargarFiltros);
buscar.addEventListener('input', () => { clearTimeout(tiempo); tiempo=setTimeout(listarProductos,400); });
cargarFiltros();
