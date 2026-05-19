<?php include 'include/header.php'; ?>

<style>
    /* Contenedor de Conocimientos */
    .knowledge-section {
        padding: 40px 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, min-max(250px, 1fr));
        gap: 20px;
        max-width: 1000px;
        margin: 0 auto;
    }

    .knowledge-card {
        background-color: #111827; /* Fondo oscuro igual a tus certificados */
        border: 1px solid #1f2937;
        border-radius: 15px;
        padding: 25px;
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .knowledge-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 209, 255, 0.1);
    }

    /* Título de la tarjeta con la barra fucsia */
    .knowledge-card h3 {
        color: #00d1ff; /* Cian neón */
        font-size: 18px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .knowledge-card h3::before {
        content: "";
        width: 4px;
        height: 18px;
        background-color: #ff2d75; /* Fucsia neón */
        margin-right: 10px;
        border-radius: 2px;
    }

    /* Lista de conocimientos */
    .knowledge-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .knowledge-list li {
        color: #ffffff;
        margin-bottom: 8px;
        font-size: 14px;
        display: flex;
        align-items: center;
    }

    .knowledge-list li i {
        color: #00d1ff;
        margin-right: 8px;
        font-size: 12px;
    }
</style>

<div class="container">
    <section data-aos="fade-up" class="knowledge-section">
        
        <div class="knowledge-card">
            <h3><i class="fas fa-tools"></i> Mantenimiento Técnico</h3>
            <ul class="knowledge-list">
                <li><i class="fas fa-check"></i> Soporte técnico</li>
                <li><i class="fas fa-check"></i> Mantenimiento preventivo</li>
                <li><i class="fas fa-check"></i> Instalación de Sistemas Operativos</li>
            </ul>
        </div>

        <div class="knowledge-card">
            <h3><i class="fas fa-network-wired"></i> Infraestructura y Redes</h3>
            <ul class="knowledge-list">
                <li><i class="fas fa-check"></i> Ponchado de cables UTP</li>
                <li><i class="fas fa-check"></i> Manejo de fibra óptica</li>
                <li><i class="fas fa-check"></i> Topología de redes</li>
            </ul>
        </div>

        <div class="knowledge-card">
            <h3><i class="fas fa-code"></i> Herramientas de Desarrollo</h3>
            <ul class="knowledge-list">
                <li><i class="fas fa-check"></i> HTML / CSS / JavaScript</li>
                <li><i class="fas fa-check"></i> Python y Java</li>
                <li><i class="fas fa-check"></i> Visual Studio Code</li>
            </ul>
        </div>

        <div class="knowledge-card">
            <h3><i class="fas fa-database"></i> Base de Datos</h3>
            <ul class="knowledge-list">
                <li><i class="fas fa-check"></i> MySQL (Manejo de XAMPP)</li>
                <li><i class="fas fa-check"></i> Estructura de tablas y SQL</li>
                <li><i class="fas fa-check"></i> WordPress (Gestión)</li>
            </ul>
        </div>

    </section>
</div>

<?php include 'include/footer.php'; ?>