<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo EAV</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #17263d; font-family: Arial, sans-serif; font-size: 15px; }
        .cabecera { background: #14243e; color: white; padding: 38px max(24px, calc((100% - 1180px)/2)); }
        .marca { color: #93c5fd; font-size: 11px; font-weight: bold; letter-spacing: 3px; }
        h1 { margin: 12px 0 9px; font-size: clamp(27px, 4vw, 40px); }
        .cabecera p { margin: 0; color: #cbd5e1; line-height: 1.6; }
        .contenedor { max-width: 1228px; margin: 28px auto; padding: 0 24px; display: grid; grid-template-columns: 270px minmax(0, 1fr); gap: 24px; align-items: start; }
        .panel { background: white; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 5px 20px #14243e08; }
        h2 { font-size: 21px; margin: 0 0 8px; }
        .ayuda { color: #64748b; font-size: 14px; line-height: 1.5; margin: 0 0 24px; }
        label { display: block; margin-bottom: 7px; color: #334155; font-weight: bold; font-size: 13px; }
        select, input { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 9px; background: #f8fafc; color: #17263d; font: inherit; }
        select:focus, input:focus { outline: 2px solid #93c5fd; border-color: #2563eb; }
        #filtros { display: grid; gap: 17px; margin-top: 20px; }
        .buscador { position: relative; }
        .buscador svg { position: absolute; top: 13px; left: 13px; color: #64748b; pointer-events: none; }
        #buscar { padding-left: 42px; }
        .barra { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 24px 0 14px; }
        .barra strong { font-size: 14px; }
        #estado { margin: 0; background: #eaf2ff; color: #1e40af; border-radius: 30px; padding: 8px 14px; font-size: 13px; font-weight: bold; }
        .tabla { overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #eaf0f8; color: #334155; font-size: 12px; text-transform: uppercase; letter-spacing: .6px; }
        th, td { padding: 15px 16px; border-bottom: 1px solid #e2e8f0; }
        td:first-child { color: #64748b; width: 70px; }
        td:nth-child(2) { font-weight: 600; }
        td:last-child { color: #475569; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #eff6ff; }
        tbody tr:last-child td { border-bottom: 0; }
        footer { text-align: center; color: #64748b; font-size: 12px; padding: 0 20px 28px; }
        @media (max-width: 760px) { .contenedor { grid-template-columns: 1fr; padding: 0 14px; gap: 16px; margin: 16px auto; } .panel { padding: 17px; } .cabecera { padding: 28px 20px; } th, td { padding: 11px; } #filtros { grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); } }
    </style>
</head>
<body>
    <header class="cabecera">
        <span class="marca">CATÁLOGO DIGITAL</span>
        <h1>Catálogo de productos</h1>
        <p>Explora y encuentra productos con filtros dinámicos AJAX y EAV.</p>
    </header>
    <main class="contenedor">
        <aside class="panel">
            <h2>Filtros</h2>
            <p class="ayuda">Personaliza tu búsqueda.</p>
            <label for="categoria">Categoría:</label>
            <select id="categoria">
        <option value="0">Todas</option>

        <?php foreach ($categorias as $c) { ?>

            <option value="<?= (int)$c['id'] ?>">
                <?= htmlspecialchars($c['nombre']) ?>
            </option>

        <?php } ?>
    </select>
            <div id="filtros"></div>
        </aside>
        <section class="panel">
            <h2>Explorar productos</h2>
            <p class="ayuda">Consulta todos los productos disponibles.</p>
            <label for="buscar">Buscar producto:</label>
            <div class="buscador">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></svg>
                <input type="text" id="buscar" placeholder="Nombre del producto">
            </div>
            <div class="barra"><strong>Listado de productos</strong><p id="estado" role="status"></p></div>
            <div class="tabla">
                <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
            </tr>
        </thead>

        <tbody id="resultados">
        </tbody>
    </table>
            </div>
        </section>
    </main>
    <footer>Desarrollo de Aplicaciones Web II · PHP, AJAX y modelo EAV</footer>
    <script src="app.js"></script>
</body>
</html>
