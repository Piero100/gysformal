
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuestros Proyectos | GYS FORMAL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Lexend', sans-serif; background: #f7f7f7; margin: 0; padding: 0; }

    .hero {
      background: url("ims/proyectos-banner.jpg") center/cover no-repeat;
      height: 60vh;
      display: flex; align-items: center; justify-content: center;
      text-align: center; color: #fff; position: relative;
    }
    .hero::before {
      content: ""; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.55);
    }
    .hero .content { position: relative; z-index: 2; }
    .hero h1 { font-size: 4rem; font-weight: 800; text-shadow: 2px 2px 8px rgba(0,0,0,0.7); }
    .hero p { font-size: 1.3rem; margin-top: 15px; }

    section { padding: 90px 0; }
    .section-title { font-weight: 800; font-size: 2.5rem; text-align: center; margin-bottom: 20px; color: #2c3e50; }
    .divider { width: 120px; height: 6px; background: #00b894; margin: 0 auto 50px auto; border-radius: 3px; }

    .project-card {
      border: none; border-radius: 16px; box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      overflow: hidden; background: #fff; transition: transform .3s ease;
    }
    .project-card:hover { transform: translateY(-8px); }
    .project-card img { width: 100%; height: 250px; object-fit: cover; }
    .project-card .card-body { padding: 25px; }
    .project-card h5 { font-weight: 700; color: #00b894; }
    .project-card p { font-size: 1.05rem; color: #555; }
    .project-card .btn { margin-top: 10px; border-radius: 25px; }

   
    .modal-content {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      animation: zoomFade .4s ease;
    }
    .modal-header {
      border: none;
      background: linear-gradient(135deg, #00b894, #019870);
      color: #fff;
      padding: 20px 30px;
    }
    .modal-header h3 { margin: 0; font-weight: 700; }
    .modal-body { padding: 35px; }
    .modal-body p { font-size: 1.1rem; color: #555; }
    .modal-body ul { padding-left: 18px; }
    .modal-body li { margin-bottom: 8px; color: #2c3e50; }
    .btn-close { filter: invert(1); }
    .modal-footer { border: none; padding: 20px 30px; }
    .btn-primary {
      background: #00b894;
      border: none;
      border-radius: 30px;
      font-weight: 600;
      padding: 10px 24px;
    }
    .btn-primary:hover { background: #019870; }

    
    @keyframes zoomFade {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<?php include 'header.php'; ?>
<body>


<section class="hero">
  <div class="content">
    <h1>NUESTROS PROYECTOS</h1>
    <p>Calidad, innovación y confianza en cada obra realizada.</p>
  </div>
</section>


<section id="proyectos">
  <div class="container">
    <h2 class="section-title">PROYECTOS REALIZADOS</h2>
    <div class="divider"></div>
    <div class="row g-5">

     
      <div class="col-md-4">
        <div class="project-card">
          <img src="ims/proyecto1.jpg" alt="Proyecto 1">
          <div class="card-body">
            <h5>Edificio Corporativo Central</h5>
            <p>Construcción de un edificio corporativo de 10 pisos en Huancayo.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proyecto1Modal">Ver más</a>
          </div>
        </div>
      </div>

 
      <div class="col-md-4">
        <div class="project-card">
          <img src="ims/proyecto2.jpg" alt="Proyecto 2">
          <div class="card-body">
            <h5>Centro Comercial Real Plaza</h5>
            <p>Remodelación integral de áreas comunes y ampliación de estacionamientos.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proyecto2Modal">Ver más</a>
          </div>
        </div>
      </div>

      
      <div class="col-md-4">
        <div class="project-card">
          <img src="ims/proyecto3.jpg" alt="Proyecto 3">
          <div class="card-body">
            <h5>Residencial Los Álamos</h5>
            <p>Urbanización de 40 viviendas modernas y ecoeficientes.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proyecto3Modal">Ver más</a>
          </div>
        </div>
      </div>

      
      <div class="col-md-4">
        <div class="project-card">
          <img src="ims/maestro-central.jpg" alt="Maestro Oficina Central">
          <div class="card-body">
            <h5>Maestro Perú S.A. – Oficina Central</h5>
            <p>Implementación en oficinas centrales: drywall, instalaciones eléctricas y mobiliario.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proyecto4Modal">Ver más</a>
          </div>
        </div>
      </div>

    
      <div class="col-md-4">
        <div class="project-card">
          <img src="ims/maestro-tiendas.jpg" alt="Maestro Tiendas">
          <div class="card-body">
            <h5>Maestro Perú S.A. – Tiendas y Oficinas</h5>
            <p>Implementaciones y mantenimiento integral en diversas tiendas a nivel nacional.</p>
            <a href="#" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#proyecto5Modal">Ver más</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<div class="modal fade" id="proyecto1Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Edificio Corporativo Central</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <img src="ims/proyecto1.jpg" class="img-fluid" alt="Proyecto 1">
      <div class="modal-body">
        <p>Edificio de 10 pisos en Huancayo, diseñado con oficinas inteligentes y espacios de coworking.</p>
        <ul>
          <li>✔ Oficinas modernas</li>
          <li>✔ Sistemas eléctricos inteligentes</li>
          <li>✔ Certificación sostenible internacional</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="proyecto2Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Centro Comercial Real Plaza</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <img src="ims/proyecto2.jpg" class="img-fluid" alt="Proyecto 2">
      <div class="modal-body">
        <p>Remodelación integral de áreas comunes y ampliación de estacionamientos para más de 50 locales.</p>
        <ul>
          <li>✔ Ampliación de estacionamientos</li>
          <li>✔ Modernización de más de 50 locales</li>
          <li>✔ Nuevas áreas comunes y de recreación</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="proyecto3Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Residencial Los Álamos</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <img src="ims/proyecto3.jpg" class="img-fluid" alt="Proyecto 3">
      <div class="modal-body">
        <p>Urbanización ecoeficiente de 40 viviendas modernas con diseños minimalistas.</p>
        <ul>
          <li>✔ Viviendas con eficiencia energética</li>
          <li>✔ Áreas verdes y ciclovías</li>
          <li>✔ Plan integral de mantenimiento comunitario</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="proyecto4Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Maestro Perú S.A. – Oficina Central</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <img src="ims/maestro-central.jpg" class="img-fluid" alt="Proyecto 4">
      <div class="modal-body">
        <p>Implementación integral en las oficinas centrales de Maestro Perú S.A.</p>
        <ul>
          <li>✔ Modificación de muros en drywall</li>
          <li>✔ Instalaciones eléctricas integrales</li>
          <li>✔ Remodelación de ambientes internos</li>
          <li>✔ Instalación de mobiliario corporativo</li>
          <li>✔ Divisiones modulares modernas</li>
        </ul>
        <p><b>Referencia:</b> OC N° 71300079089</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="proyecto5Modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Maestro Perú S.A. – Tiendas y Oficinas</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <img src="ims/maestro-tiendas.jpg" class="img-fluid" alt="Proyecto 5">
      <div class="modal-body">
        <p>Implementaciones y mantenimiento a nivel nacional en distintas tiendas y oficinas.</p>
        <ul>
          <li>✔ Remodelaciones de áreas administrativas y comerciales</li>
          <li>✔ Instalación de estructuras en metal y madera</li>
          <li>✔ Implementaciones eléctricas</li>
          <li>✔ Obras civiles y acabados</li>
        </ul>
        <p><b>Tiendas destacadas:</b> Surquillo, San Miguel, Comas, Independencia, Atocongo, Trujillo, Piura, Chiclayo, entre otras.</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
