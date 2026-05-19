<?php include 'include/header.php'; ?>
<style>
    /* Fondo general de la página para que combine */
    body {
        background-color: #0b0f19; 
        margin: 0;
        padding: 0;
    }

    .hero {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    /* Contenedor Principal (Estilo de la imagen) */
    .hero-content {
        background-color: #111827; /* Fondo oscuro azulado */
        width: 100%;
        max-width: 600px;
        padding: 40px;
        border-radius: 20px;
        border: 1px solid #1f2937;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    /* Título con la barrita fucsia al lado */
    .hero-content h1 {
        color: #00d1ff; /* Cian brillante */
        font-size: 24px;
        font-weight: bold;
        display: flex;
        align-items: center;
        margin-bottom: 5px;
    }

    .hero-content h1::before {
        content: "";
        display: inline-block;
        width: 5px;
        height: 25px;
        background-color: #ff2d75; /* Fucsia */
        margin-right: 15px;
        border-radius: 2px;
    }

    .hero-content p {
        color: #9ca3af;
        margin-bottom: 30px;
        padding-left: 20px;
    }

    /* Formulario */
    #formContacto {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    label {
        color: #ffffff;
        font-weight: 500;
        margin-bottom: 5px;
        font-size: 15px;
    }

    /* Inputs con borde cian */
    input[type="text"],
    input[type="email"],
    textarea {
        background-color: #0b0f19;
        border: 2px solid #00d1ff; /* Borde cian */
        border-radius: 10px;
        padding: 12px 15px;
        color: #ffffff;
        font-size: 16px;
        transition: all 0.3s ease;
        width: 100%;
        box-sizing: border-box;
    }

    input::placeholder, textarea::placeholder {
        color: #4b5563;
    }

    input:focus, textarea:focus {
        outline: none;
        box-shadow: 0 0 10px rgba(0, 209, 255, 0.3);
        background-color: #111827;
    }

    /* Mensajes de error en Fucsia */
    .msj-error {
        color: #ff2d75;
        font-size: 13px;
        min-height: 18px;
        margin-bottom: 10px;
        display: block;
    }

    /* Botón azul (Estilo Subir Certificado) */
    #enviar {
        background-color: #007bbd;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 25px; /* Bordes redondeados como la imagen */
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.3s ease;
        text-transform: none;
    }

    #enviar:hover {
        background-color: #0095e6;
        box-shadow: 0 0 15px rgba(0, 123, 189, 0.4);
    }

    /* Estilo para el área de mensaje */
    textarea {
        height: 120px;
        resize: none;
    }
</style>

<section class="hero">
    <div class="hero-content">
        <h1>Contáctame</h1>
        <p>Complete los campos para comunicarme contigo</p>
        
        <form id="formContacto" class="cta-group">  
            
            <label for="nombre">Nombre Completo: </label>
            <input type="text" id="nombre" name="nombre" placeholder="Ej. Carlos Viteri">
            <span id="error-nombre" class="msj-error"></span> 

            <label for="email">Correo Electrónico: </label>
            <input type="email" id="email" name="email" placeholder="Ej. kevin@gmail.com">
            <span id="error-email" class="msj-error"></span> 

            <label for="cedula">Cédula: </label>
            <input type="text" id="cedula" name="cedula" placeholder="1234567890" maxlength="10">
            <span id="error-cedula" class="msj-error"></span> 

            <label for="telefono">Teléfono: </label>
            <input type="text" id="telefono" name="telefono" placeholder="Ej. 0999999999" maxlength="10">
            <span id="error-telefono" class="msj-error"></span> 

            <label for="mensaje">Mensaje: </label>
            <textarea name="mensaje" id="mensaje" placeholder="Cuéntame tu proyecto..."></textarea>
            <span id="error-mensaje" class="msj-error"></span> 

            <button type="submit" id="enviar">Enviar</button>
            


            
        </form>
    </div>
 
</section>



<?php include 'include/footer.php'; ?>

