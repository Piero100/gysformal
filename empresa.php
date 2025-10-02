
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>GYS FORMAL | Empresa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Lexend', sans-serif;
      margin: 0;
      padding: 0;
    }

    .hero {
      position: relative;
      height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      overflow: hidden;
    }

    .hero-video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: 1;
    }

    .hero .overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.55);
      z-index: 2;
    }

    .hero .content {
      position: relative;
      z-index: 3;
    }

    .hero h1 {
      font-size: 4.8rem;
      font-weight: 800;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
    }

    .hero p {
      font-size: 1.5rem;
      margin-top: 20px;
      text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
    }

    section {
      padding: 100px 0;
    }

    .section-title {
      font-weight: 800;
      font-size: 2.8rem;
      margin-bottom: 20px;
      text-align: center;
      color: #2c3e50;
    }

    .divider {
      width: 120px;
      height: 6px;
      background: #d35400;
      margin: 0 auto 50px auto;
      border-radius: 3px;
    }

    .card-custom {
      border: none;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      padding: 40px;
      background: #fff;
      text-align: center;
      transition: transform .3s ease;
      height: 100%;
    }

    .card-custom:hover {
      transform: translateY(-8px);
    }

    .card-custom i {
      font-size: 3rem;
      color: #00b894;
      margin-bottom: 20px;
    }

    .card-custom h4 {
      font-weight: bold;
      color: #00b894;
      margin-bottom: 15px;
    }

    .card-custom p {
      font-size: 1.1rem;
    }

    .logos img {
      max-height: 120px;
      margin: 25px;
      filter: grayscale(100%);
      transition: all .2s ease;
    }

    .logos img:hover {
      filter: grayscale(0%);
      transform: scale(1.1);
    }

    .cta {
      background: #00b894;
      color: #fff;
      text-align: center;
      padding: 80px 20px;
    }

    .cta h2 {
      font-size: 2.8rem;
      font-weight: 800;
    }

    .cta a {
      background: #fff;
      color: #00b894;
      font-weight: 700;
      border-radius: 25px;
      padding: 14px 32px;
      display: inline-block;
      margin-top: 25px;
      text-decoration: none;
      font-size: 1.2rem;
    }

    .cta a:hover {
      background: #f1f1f1;
    }

    .footer-top {
      background: #d5f5f5;
      padding: 50px 20px;
    }

    .footer-bottom {
      background: #212529;
      color: #fff;
      text-align: center;
      padding: 20px;
    }
  </style>
</head>
<?php include 'header.php'; ?>
<body>


  <section class="hero">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="videos/20250920_0128_Construction Site Collaboration_simple_compose_01k5jwyxx0e72s41ycc3d763pa.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>
    <div class="content">
      <h1>BIENVENIDOS A GYS FORMAL</h1>
      <p>Comprometidos con la innovación, calidad y excelencia en cada proyecto.</p>
    </div>
  </section>
 

<section id="servicios">
  <div class="container">
    <h2 class="section-title">NUESTROS SERVICIOS</h2>
    <div class="divider"></div>
    <div class="row g-5">
      
      <div class="col-md-4">
        <div class="card-custom h-100" data-bs-toggle="modal" data-bs-target="#construccionModal">
          <i class="bi bi-hammer"></i>
          <h4>Construcción</h4>
          <p>Edificaciones residenciales y comerciales con altos estándares de calidad.</p>
        </div>
      </div>

    
      <div class="col-md-4">
        <div class="card-custom h-100" data-bs-toggle="modal" data-bs-target="#mantenimientoModal">
          <i class="bi bi-lightning-charge"></i>
          <h4>Mantenimiento</h4>
          <p>Servicios integrales de mantenimiento eléctrico, drywall y más.</p>
        </div>
      </div>

      
      <div class="col-md-4">
        <div class="card-custom h-100" data-bs-toggle="modal" data-bs-target="#remodelacionesModal">
          <i class="bi bi-bricks"></i>
          <h4>Remodelaciones</h4>
          <p>Transformamos espacios para darles un nuevo diseño funcional y moderno.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="modal fade" id="construccionModal" tabindex="-1" aria-labelledby="construccionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 30px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 30px; border-top-right-radius: 30px;">
        <h5 class="modal-title" id="construccionModalLabel">Servicio de Construcción</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9; border-radius: 30px;">
        <div class="row">
          <div class="col-md-6">
            <img src="ims/Captura de pantalla 2025-06-24 233143.png" alt="Construcción" class="img-fluid rounded" style="max-height: 300px; object-fit: cover; border-radius: 20px;">
          </div>
          <div class="col-md-6">
            <p>Nos especializamos en la construcción de edificaciones residenciales, comerciales e industriales. Nuestro equipo de expertos se encarga de cada detalle, asegurando la máxima calidad en cada proyecto. Desde la planificación hasta la entrega final, garantizamos cumplimiento de plazos, normativas de seguridad y atención personalizada. Ya sea que estés buscando construir tu hogar, un edificio de oficinas o un centro comercial, estamos aquí para hacerlo realidad.</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="mantenimientoModal" tabindex="-1" aria-labelledby="mantenimientoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 30px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 30px; border-top-right-radius: 30px;">
        <h5 class="modal-title" id="mantenimientoModalLabel">Servicio de Mantenimiento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9; border-radius: 30px;">
        <div class="row">
          <div class="col-md-6">
            <img src="ims/mantenimiento.jpg" alt="Mantenimiento" class="img-fluid rounded" style="max-height: 300px; object-fit: cover; border-radius: 20px;">
          </div>
          <div class="col-md-6">
            <p>Ofrecemos servicios integrales de mantenimiento para todo tipo de infraestructuras. Realizamos mantenimiento eléctrico, de sistemas de climatización, fontanería, drywall y más. Nuestro equipo está altamente capacitado para asegurar que tu espacio se mantenga en óptimas condiciones. Nos encargamos de la revisión periódica y las reparaciones necesarias, previniendo fallos y alargando la vida útil de las instalaciones.</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="remodelacionesModal" tabindex="-1" aria-labelledby="remodelacionesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 30px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 30px; border-top-right-radius: 30px;">
        <h5 class="modal-title" id="remodelacionesModalLabel">Servicio de Remodelaciones</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9; border-radius: 30px;">
        <div class="row">
          <div class="col-md-6">
            <img src="ims/remodelaciones.jpg" alt="Remodelaciones" class="img-fluid rounded" style="max-height: 300px; object-fit: cover; border-radius: 20px;">
          </div>
          <div class="col-md-6">
            <p>Transformamos espacios anticuados o no funcionales en áreas modernas y funcionales. Ya sea que necesites una remodelación completa de un local comercial, una oficina o tu hogar, ofrecemos soluciones personalizadas que se adaptan a tus necesidades y presupuesto. Nos encargamos de todo, desde el diseño hasta la ejecución final, siempre con el objetivo de mejorar la estética, la funcionalidad y la eficiencia energética de los espacios.</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


  <section id="valores" class="bg-light">
    <div class="container">
      <h2 class="section-title">NUESTROS VALORES</h2>
      <div class="divider"></div>
      <div class="row g-5 text-center">
        <div class="col-md-4">
          <div class="card-custom"><i class="bi bi-people"></i>
            <h4>Responsabilidad</h4>
            <p>Cumplimos con cada compromiso garantizando confianza y seriedad.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-custom"><i class="bi bi-speedometer"></i>
            <h4>Eficiencia</h4>
            <p>Optimizamos recursos y procesos para lograr resultados superiores.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-custom"><i class="bi bi-recycle"></i>
            <h4>Sostenibilidad</h4>
            <p>Trabajamos cuidando el medio ambiente en cada uno de nuestros proyectos.</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="clientes" class="bg-light">
    <div class="container text-center">
      <h2 class="section-title">NUESTROS CLIENTES</h2>
      <div class="divider"></div>
      <div id="carouselClientes" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner">
          
          <div class="carousel-item active">
            <div class="d-flex justify-content-center flex-wrap logos">
              <img src="ims/fallabela.jpg" alt="Falabella">
              <img src="ims/plaza ve.png" alt="Plaza Vea">
              <img src="ims/mall plaza.png" alt="Open">
            </div>
          </div>
          
          <div class="carousel-item">
            <div class="d-flex justify-content-center flex-wrap logos">
              <img src="ims/store_type_1727223159544.jpg" alt="Tottus">
              <img src="ims/HrcOb_r2_400x400.jpg" alt="Sodimac">
              <img src="ims/rp.png" alt="Real Plaza">
            </div>
          </div>
          
          <div class="carousel-item">
            <div class="d-flex justify-content-center flex-wrap logos">
              <img src="ims/promart.png" alt="Promart">
              <img src="ims/dollarcity.png" alt="Dollarcity">
              <img src="ims/caja huancayo.jpg" alt="Caja Huancayo">
            </div>
          </div>
        </div>


        <button class="carousel-control-prev" type="button" data-bs-target="#carouselClientes" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselClientes" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </section>

<section id="certificaciones">
  <div class="container text-center">
    <h2 class="section-title">NUESTRAS CERTIFICACIONES</h2>
    <div class="divider"></div>
    <div class="row g-5 justify-content-center">
      
      <div class="col-md-4">
        <div class="card-custom hover-card" data-bs-toggle="modal" data-bs-target="#iso9001Modal">
          <i class="bi bi-patch-check-fill"></i>
          <h4>ISO 9001</h4>
          <p>Gestión de calidad.</p>
          <button class="btn" style="background-color: #00b894; color: white; border-radius: 25px; padding: 10px 20px; margin-top: 15px;">Click para ver</button>
        </div>
      </div>
      
      
      <div class="col-md-4">
        <div class="card-custom hover-card" data-bs-toggle="modal" data-bs-target="#iso45001Modal">
          <i class="bi bi-shield-lock-fill"></i>
          <h4>ISO 45001</h4>
          <p>Seguridad y salud en el trabajo.</p>
          <button class="btn" style="background-color: #00b894; color: white; border-radius: 25px; padding: 10px 20px; margin-top: 15px;">Click para ver</button>
        </div>
      </div>

     
      <div class="col-md-4">
        <div class="card-custom hover-card" data-bs-toggle="modal" data-bs-target="#iso14001Modal">
          <i class="bi bi-globe2"></i>
          <h4>ISO 14001</h4>
          <p>Gestión ambiental.</p>
          <button class="btn" style="background-color: #00b894; color: white; border-radius: 25px; padding: 10px 20px; margin-top: 15px;">Click para ver</button>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="modal fade" id="iso9001Modal" tabindex="-1" aria-labelledby="iso9001ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 15px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px;">
        <h5 class="modal-title" id="iso9001ModalLabel">Certificación ISO 9001</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9;">
        <iframe src="docs/certificado-iso9001.pdf" width="100%" height="500px" style="border: none; border-radius: 10px;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="iso45001Modal" tabindex="-1" aria-labelledby="iso45001ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 15px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px;">
        <h5 class="modal-title" id="iso45001ModalLabel">Certificación ISO 45001</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9;">
        <iframe src="docs/certificado-iso45001.pdf" width="100%" height="500px" style="border: none; border-radius: 10px;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="iso14001Modal" tabindex="-1" aria-labelledby="iso14001ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 15px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);">
      <div class="modal-header" style="background-color: #00b894; color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px;">
        <h5 class="modal-title" id="iso14001ModalLabel">Certificación ISO 14001</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="background-color: #f9f9f9;">
        <iframe src="docs/certificado-iso14001.pdf" width="100%" height="500px" style="border: none; border-radius: 10px;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


  
 
  <style>
    .hover-zoom {
      transition: transform 0.1s ease;
      cursor: pointer;
    }

    .hover-zoom:hover {
      transform: scale(1.05);
    }

    #carouselProyectos img {
      max-height: 155vh;
      object-fit: cover;
    }
  </style>

  
  <section id="contacto">
    <div class="container">
      <h2 class="section-title">CONTÁCTANOS</h2>
      <div class="divider"></div>
      <div class="row g-4">
        <div class="col-md-6">
          <form>
            <div class="mb-3"><input type="text" class="form-control" placeholder="Nombre completo"></div>
            <div class="mb-3"><input type="email" class="form-control" placeholder="Correo electrónico"></div>
            <div class="mb-3"><textarea class="form-control" rows="5" placeholder="Mensaje"></textarea></div>
            <button class="btn btn-success px-4">Enviar</button>
          </form>
        </div>
        <div class="col-md-6">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3900.8315401893966!2d-75.2115!3d-12.0650!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTLCsDAzJzUyLjAiUyA3NcKwMTInNDAuOCJX!5e0!3m2!1ses!2spe!4v1700000000000" width="100%" height="350" style="border:0;" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </section>


  <section class="cta">
    <h2>¿Listo para trabajar con nosotros?</h2>
    <p>Construyamos juntos el futuro de tus proyectos</p>
    <a href="trabaja.php">CONTÁCTANOS</a>
  </section>

  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>