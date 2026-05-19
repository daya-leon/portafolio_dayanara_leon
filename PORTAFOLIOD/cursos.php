<?php include 'include/header.php'; ?>

<div class="container">
    <section data-aos="fade-up">
        <div class="card">
            <h2><i class="fas fa-graduation-cap"></i> Mis Certificados Guardados</h2>
            
            <form action="#" method="POST" enctype="multipart/form-data" class="form-subida" id="formCertificados">
                <div class="input-group">
                    <label>Nombre del Certificado:</label>
                    <input type="text" name="nombre_curso" id="nombre_curso" placeholder="Ej. Curso de PHP Avanzado" required>
                </div>
                
                <div class="input-group">
                    <label>Seleccionar archivo (PDF o Imagen):</label>
                    <input type="file" name="archivo_certificado" id="file-input" required>
                </div>
                
                <button type="submit" class="btn-social btn-linkedin">
                    <i class="fas fa-upload"></i> Subir Certificado
                </button>
            </form>

            <hr style="margin: 30px 0; border: 0; border-top: 1px solid var(--subtexto-oscuro); opacity: 0.2;">

            <div style="overflow-x: auto;">
                <table class="tabla-cursos">
                    <thead>
                        <tr>
                            <th>Nombre del Curso</th>
                            <th>Fecha</th>
                            <th>Vista Previa</th>
                        </tr>
                    </thead>
                    <tbody id="lista-certificados">
                        </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script>
document.getElementById('formCertificados').addEventListener('submit', function(e) {
    e.preventDefault(); 

    const nombre = document.getElementById('nombre_curso').value;
    const inputArchivo = document.getElementById('file-input');
    const fechaActual = new Date().toLocaleDateString();
    const tabla = document.getElementById('lista-certificados');

    // Verificamos que realmente se haya seleccionado un archivo
    if (inputArchivo.files && inputArchivo.files[0]) {
        const archivo = inputArchivo.files[0];
        
        // ESTA ES LA CLAVE: Creamos una URL temporal que el navegador puede abrir
        const urlTemporal = URL.createObjectURL(archivo);

        const nuevaFila = document.createElement('tr');

        nuevaFila.innerHTML = `
            <td style="padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); color: white;">${nombre}</td>
            <td style="padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); color: white;">${fechaActual}</td>
            <td style="padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <a href="${urlTemporal}" target="_blank" style="color: #00d1ff; text-decoration: none; border: 1px solid #00d1ff; padding: 6px 12px; border-radius: 5px; font-size: 12px; display: inline-block;">
                    <i class="fas fa-external-link-alt"></i> Ver Archivo
                </a>
            </td>
        `;

        tabla.appendChild(nuevaFila);

        // Limpiamos el formulario
        this.reset();
    } else {
        alert("Selecciona un archivo primero");
    }
});
</script>

<?php include 'include/footer.php'; ?>