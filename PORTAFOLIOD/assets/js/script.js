// Inicializar Animaciones
AOS.init({ duration: 1000, once: true });

// 1. Efecto Máquina de Escribir (En el subtítulo)
const subtitulo = document.querySelector('header p');
const texto = "Tecnóloga en Desarrollo de Software";
let index = 0;

function escribirTexto() {
    if (index < texto.length) {
        subtitulo.textContent += texto.charAt(index);
        index++;
        setTimeout(escribirTexto, 100);
    }
}

const btnTheme = document.getElementById('theme-toggle');

// Función para actualizar el texto del botón correctamente
function actualizarTextoBoton() {
    if (document.body.classList.contains('light-mode')) {
        btnTheme.innerHTML = "🌙 Modo Oscuro"; // Si está en claro, ofrece cambiar a oscuro
    } else {
        btnTheme.innerHTML = "☀️ Modo Claro";  // Si está en oscuro, ofrece cambiar a claro
    }
}

btnTheme.addEventListener('click', () => {
    document.body.classList.toggle('light-mode');
    
    if (document.body.classList.contains('light-mode')) {
        localStorage.setItem('tema-guardado', 'claro');
    } else {
        localStorage.setItem('tema-guardado', 'oscuro');
    }
    actualizarTextoBoton();
});

// Al cargar la página
window.onload = () => {
    escribir(); 
    
    if (localStorage.getItem('tema-guardado') === 'claro') {
        document.body.classList.add('light-mode');
    }
    actualizarTextoBoton(); // Asegura que el texto empiece bien
};
// Mantener el tema al recargar
if (localStorage.getItem('tema') === 'claro') {
    document.body.classList.add('light-mode');
    btnTheme.innerHTML = "☀️ Modo Claro";
}

// Iniciar escritura al cargar la página
document.addEventListener('DOMContentLoaded', escribirTexto);





function validar_cedula(cedula){

    let digitos = cedula.split('').map(Number);

    if(digitos.length !== 10) return false;


    let provincias = (digitos[0] * 10) + digitos[1];
    if(provincias < 1 || provincias > 24) return false;
 
    let suma = 0;

    for(let i = 0; i < 9; i++){
        let multi = 0;
        if(i % 2 === 0){
            multi = 2;
        } else {
            multi = 1;
        }

        let resultado = digitos[i] * multi;

        if(resultado > 9){
            resultado = resultado - 9;
        }
        suma = suma + resultado;
        
    } 

    let total = (10 - (suma % 10)) % 10;        

    if(total === digitos[9]){
        return "Es valido";
    } else {
        return "Invalido";
    }
}


const form = document.querySelector('#formContacto');

if (form) {
    console.log("Formulario encontrado, listo para validar."); 

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Detiene el refresco de la página

        const nombre = document.querySelector('#nombre').value;
        const email = document.querySelector('#email').value;
        const cedula = document.querySelector('#cedula').value;
        const telefono = document.querySelector('#telefono').value;
        const mensaje = document.querySelector('#mensaje').value;

        const resultadoCedula = validar_cedula(cedula);

        if (resultadoCedula === "Es valido") {
            // 1. Preparamos los datos para enviarlos al servidor
            const datos = new FormData();
            datos.append('nombre', nombre);
            datos.append('email', email);
            datos.append('cedula', cedula);
            datos.append('telefono', telefono);
            datos.append('mensaje', mensaje);

            // 2. Usamos AJAX (Fetch) para guardar en el archivo de texto
            fetch('guardar_contacto.php', {
                method: 'POST',
                body: datos
            })
            .then(res => res.text())
            .then(respuesta => {
                // 3. Cuando el servidor responde, mostramos el alert
                const resumen = `
                    ¡DATOS GUARDADOS CON ÉXITO!
                    ---------------------------
                    Nombre: ${nombre}
                    Email: ${email}
                    Cédula: ${cedula} (VÁLIDA)
                    Telefono: ${telefono}
                    Respuesta Servidor: ${respuesta}
                `;
                alert(resumen);
                form.reset(); // Limpia el formulario
            })
            .catch(error => {
                alert("Error al conectar con el servidor");
                console.error(error);
            });

        } else {
            alert("Error: La cédula ingresada no es válida. Revisa los datos.");
        }
    });
}

function validar_telefono(telefono) {
    // 1. Quitamos espacios o guiones si el usuario los pone por error
    let limpio = telefono.toString().trim();

    // 2. Validamos que tenga exactamente 10 caracteres y que todos sean números
    if (limpio.length === 10 && !isNaN(limpio)) {
        return "Teléfono válido";
    } else {
        return "Teléfono inválido (debe tener 10 dígitos)";
    }
}
//validacion del correo 
// 1. Validar Correo (Formato y @)
function validar_correo(correo) {
    
    let patron = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return patron.test(correo) ? "Es valido" : "Invalido";
}

// 2. Controlar el envío y Campos Vacíos
document.getElementById('enviar').onclick = function(e) {
    let nombre = document.getElementById('nombre').value;
    let email = document.getElementById('email').value;
    let cedula = document.getElementById('cedula').value;
    let telefono = document.getElementById('telefono').value;
    let mensaje = document.getElementById('mensaje').value;
    

    // Validación de campos vacíos
    if (nombre === "" || email === "" || cedula === "" || telefono === "" || mensaje === "") {
        e.preventDefault();
        alert("Por favor, llena todos los campos");
        return;
    }

    // Validación del formato de correo
    if (validar_correo(email) === "Invalido") {
        e.preventDefault();
        alert("Correo inválido (falta @ o dominio)");
        return;
    }

    if (validar_telefono(telefono) === "Teléfono inválido (debe tener 10 dígitos)") {
        e.preventDefault();
        alert("Teléfono inválido (debe tener 10 dígitos)");
        return;
    }
};



    // Esperamos a que cargue el documento
    document.addEventListener('DOMContentLoaded', function() {
        const formulario = document.querySelector('.form-subida');
        const tabla = document.getElementById('cuerpo-tabla');

        formulario.addEventListener('submit', function(e) {
            e.preventDefault(); // EVITA QUE LA PÁGINA SE RECARGUE

            // 1. Capturamos los datos de los inputs
            const nombreCurso = document.querySelector('input[name="nombre_curso"]').value;
            const fechaActual = new Date().toLocaleDateString(); // Obtiene la fecha de hoy

            // 2. Validamos que no esté vacío
            if (nombreCurso.trim() === "") {
                alert("Por favor, ingresa el nombre del certificado.");
                return;
            }

            // 3. Creamos la estructura de la nueva fila (tr)
            const nuevaFila = document.createElement('tr');
            
            // 4. Metemos el contenido (td) respetando el diseño
            nuevaFila.innerHTML = `
                <td style="padding: 15px; color: white; border-bottom: 1px solid #1f2937;">
                    ${nombreCurso}
                </td>
                <td style="padding: 15px; color: white; border-bottom: 1px solid #1f2937;">
                    ${fechaActual}
                </td>
                <td style="padding: 15px; border-bottom: 1px solid #1f2937;">
                    <a href="#" style="color: #00d1ff; text-decoration: none; border: 1px solid #00d1ff; padding: 5px 12px; border-radius: 5px; font-size: 12px;">
                        Vista Previa
                    </a>
                </td>
            `;

            // 5. Insertamos la fila en la tabla abajo
            tabla.appendChild(nuevaFila);

            // 6. Limpiamos el formulario para el siguiente registro
            formulario.reset();
        });
    });

