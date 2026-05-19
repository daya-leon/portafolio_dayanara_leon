<?php include 'include/header.php'; ?>

<style>
    /* Contenedor Principal */
    .seccion-interactiva {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        max-width: 900px;
        margin: 50px auto;
        padding: 30px;
        background: #121212; /* Fondo oscuro elegante */
        border-radius: 20px;
        color: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .seccion-interactiva h2 {
        color: #00d4ff; /* Azul neón */
        text-align: left;
        border-left: 4px solid #ff0055; /* Detalle rosa de tu imagen */
        padding-left: 15px;
        margin-bottom: 10px;
    }

    .tagline {
        color: #bbb;
        font-size: 1rem;
        margin-bottom: 30px;
    }

    /* Botones Grandes y Modernos */
    .botones-contenedor {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .btn-ajax {
        padding: 15px 25px;
        border: 2px solid #333;
        border-radius: 12px;
        background: #1e1e1e;
        color: white;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-ajax:hover {
        background: #00d4ff;
        color: #000;
        border-color: #00d4ff;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
    }

    .btn-ajax:active {
        transform: translateY(0);
    }

    /* Cuadro de Detalle Claro y Elegante */
    #cuadro-detalle {
        min-height: 180px;
        padding: 30px;
        border-radius: 15px;
        background: #1e293b; /* Azul grisáceo oscuro para contraste */
        border-left: 6px solid #00d4ff;
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.2);
    }

    #ajax-titulo {
        color: #00d4ff;
        font-size: 1.6rem;
        margin: 0 0 10px 0;
        font-weight: 700;
    }

    #ajax-fecha {
        display: inline-block;
        background: rgba(255, 255, 255, 0.1);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        color: #00ffa3; /* Verde para la fecha/estado */
        margin-bottom: 15px;
    }

    #ajax-desc {
        line-height: 1.6;
        color: #e0e0e0;
        font-size: 1.05rem;
        margin: 0;
    }

    #instruccion {
        font-style: italic;
        color: #888;
        text-align: center;
    }
</style>

<section class="seccion-interactiva">
    <h2>Experiencia Dinámica (AJAX)</h2>
    <p class="tagline">Haz clic para cargar mi formación y experiencia desde el servidor.</p>

    <div class="botones-contenedor">
        <button class="btn-ajax" onclick="pedirDatos('maq')">Maqtechnology</button>
        <button class="btn-ajax" onclick="pedirDatos('eventos')">Logística</button>
        <button class="btn-ajax" onclick="pedirDatos('educacion')">Formación</button>
    </div>

    <div id="cuadro-detalle">
        <p id="instruccion">Selecciona una categoría para ver los detalles...</p>
        
        <div id="contenido-ajax" style="display: none;">
            <h3 id="ajax-titulo"></h3>
            <span id="ajax-fecha"></span>
            <p id="ajax-desc"></p>
        </div>
    </div>
</section>

<script>
function pedirDatos(tipo) {
    const instruccion = document.getElementById('instruccion');
    const contenido = document.getElementById('contenido-ajax');
    const cuadro = document.getElementById('cuadro-detalle');

    // Efecto visual de carga
    cuadro.style.opacity = '0.4';
    cuadro.style.transform = 'scale(0.98)';

    fetch('datos.php?seccion=' + tipo)
        .then(response => response.json())
        .then(data => {
            cuadro.style.opacity = '1';
            cuadro.style.transform = 'scale(1)';
            instruccion.style.display = 'none';
            contenido.style.display = 'block';

            document.getElementById('ajax-titulo').innerText = data.titulo;
            document.getElementById('ajax-fecha').innerText = data.fecha;
            document.getElementById('ajax-desc').innerText = data.descripcion;
            
            console.log("Carga AJAX exitosa: " + tipo);
        })
        .catch(error => {
            console.error('Error:', error);
            cuadro.style.opacity = '1';
            cuadro.innerHTML = "<p style='color:#ff4d4d; text-align:center;'>⚠️ Error al conectar con el servidor.</p>";
        });
}
</script>

<?php include 'include/footer.php'; ?>