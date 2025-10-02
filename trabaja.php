<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nosotros | GYS FORMAL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Lexend', sans-serif;
      background: #f7f7f7;
      color: #333;
      margin: 0;
      padding: 0;
    }

   
    .hero {
      position: relative;
      height: 95vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      overflow: hidden;
    }
    .hero video {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: 1;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.55);
      z-index: 2;
    }
    .hero .content {
      position: relative;
      z-index: 3;
    }
    .hero h1 {
      font-size: 4.5rem;
      font-weight: 800;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }
    .hero p {
      font-size: 1.4rem;
      margin-top: 15px;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.6);
    }
    .hero a {
      margin-top: 30px;
      padding: 14px 34px;
      font-size: 1.1rem;
      font-weight: bold;
      color: white;
      background: #d35400;
      border-radius: 30px;
      text-decoration: none;
      display: inline-block;
    }
    .hero a:hover { background: #019870; }

    
    .section-title {
      font-weight: 800;
      font-size: 2.5rem;
      text-align: center;
      margin-bottom: 15px;
      color: #2c3e50;
    }
    .divider {
      width: 100px;
      height: 5px;
      background: #d35400;
      margin: 0 auto 50px auto;
      border-radius: 3px;
    }
    section { padding: 80px 0; }

    
    .card-custom {
      border: none;
      border-radius: 14px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      padding: 40px;
      background: #fff;
      transition: transform .3s ease;
      cursor: pointer;
    }
    .card-custom:hover { transform: translateY(-8px); }
    .card-custom i {
      font-size: 3rem;
      color: #00b894;
      margin-bottom: 18px;
    }
    .card-custom h4 { font-weight: 700; }

    
    .executive-photo {
      width: 220px;
      height: 220px;
      border-radius: 50%;
      overflow: hidden;
      margin: auto;
      border: 8px solid #00b894;
      margin-bottom: 25px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .executive-photo img { width: 100%; height: 100%; object-fit: cover; }
    .executive-info {
      font-weight: 700;
      font-size: 1.1rem;
      background: #e67e22;
      color: white;
      display: inline-block;
      padding: 12px 20px;
      border-radius: 8px;
    }

    
    .footer-top {
      background: #d5f5f5;
      padding: 50px 20px;
    }
    .footer-bottom {
      background: #212529;
      color: #fff;
      text-align: center;
      padding: 18px;
      font-size: 0.95rem;
    }

    
    .modal-content {
      border-radius: 15px;
      box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
    }

    

    
    .apply-form {
      background: #fff;
      padding: 50px;
      border-radius: 15px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
      margin-top: -60px;
      margin-bottom: 50px;
    }

    .form-label {
      font-weight: 600;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ddd;
      padding: 14px;
      font-size: 1.1rem;
      transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
      border-color: #00b894;
      box-shadow: 0 0 5px rgba(0, 179, 148, 0.5);
    }

    .btn-submit {
      background: #00b894;
      border: none;
      padding: 14px 35px;
      border-radius: 30px;
      font-weight: 700;
      color: white;
      display: block;
      margin: auto;
      font-size: 1.1rem;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .btn-submit:hover {
      background: #019870;
      transform: translateY(-3px);
    }

    
    .row.g-4 {
      margin-bottom: 15px;
    }

    .row.g-4 .col-md-6 {
      padding: 10px;
    }

    .apply-form .form-control {
      margin-bottom: 15px;
    }

  </style>
</head>
<body>


<?php include 'header.php'; ?>


<section class="hero">
  <video autoplay muted loop playsinline>
    <source src="videos/20250923_0351_Construction Teamwork in Action_simple_compose_01k5twaybted68h2d7ycc3axrm.mp4" type="video/mp4">
    Tu navegador no soporta la etiqueta de video.
  </video>
  <div class="overlay"></div>
  <div class="content">
    <h1>POSTULA CON NOSOTROS</h1>
    <p>Forma parte de un equipo que construye el futuro con innovación y excelencia.</p>
  </div>
</section>


<section class="benefits py-5">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">¿Por qué unirte a GYS FORMAL?</h2>
    <div class="row g-4">
      <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#culturaModal">
        <div class="card-custom h-100">
          <i class="bi bi-people-fill"></i>
          <h5>Cultura Colaborativa</h5>
          <p>Un ambiente donde cada idea cuenta y el trabajo en equipo es nuestra base.</p>
        </div>
      </div>
      <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#innovacionModal">
        <div class="card-custom h-100">
          <i class="bi bi-lightbulb-fill"></i>
          <h5>Innovación Constante</h5>
          <p>Proyectos con visión tecnológica y sostenible que marcan la diferencia.</p>
        </div>
      </div>
      <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#crecimientoModal">
        <div class="card-custom h-100">
          <i class="bi bi-award-fill"></i>
          <h5>Crecimiento Profesional</h5>
          <p>Capacitaciones y oportunidades de desarrollo para tu carrera.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="modal fade" id="culturaModal" tabindex="-1" aria-labelledby="culturaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #00b894; color: white;">
        <h5 class="modal-title" id="culturaModalLabel">Cultura Colaborativa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        En GYS Formal creemos que el trabajo en equipo es esencial para el éxito. Fomentamos un ambiente donde cada miembro puede aportar ideas y ser escuchado. 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="innovacionModal" tabindex="-1" aria-labelledby="innovacionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #00b894; color: white;">
        <h5 class="modal-title" id="innovacionModalLabel">Innovación Constante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        Apostamos por la innovación en cada uno de nuestros proyectos. Incorporamos tecnología avanzada y estrategias sostenibles que marcan la diferencia.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="crecimientoModal" tabindex="-1" aria-labelledby="crecimientoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #00b894; color: white;">
        <h5 class="modal-title" id="crecimientoModalLabel">Crecimiento Profesional</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        En GYS Formal ofrecemos oportunidades de capacitación continua y desarrollo profesional para que cada uno de nuestros colaboradores crezca junto a nosotros.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<section class="container">
  <div class="apply-form">
    <h2 class="text-center fw-bold mb-4">Formulario de Postulación</h2>
    <form action="procesar_postulacion.php" method="post" enctype="multipart/form-data" class="row g-4">
      <div class="col-md-6">
        <label class="form-label">Nombres y Apellidos</label>
        <input type="text" name="nombre" class="form-control" placeholder="Ingrese sus nombres completos" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control" placeholder="Ejemplo: 987654321" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Correo Electrónico</label>
        <input type="email" name="email" class="form-control" placeholder="ejemplo@gmail.com" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Puesto al que Postula</label>
        <input type="text" name="puesto" class="form-control" placeholder="Ejemplo: Ingeniero Civil" required>
      </div>
      <div class="col-md-12">
        <label class="form-label">Adjuntar CV (PDF o Word)</label>
        <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
      </div>
      <div class="col-md-12">
        <button type="submit" class="btn-submit">ENVIAR POSTULACIÓN</button>
      </div>
    </form>
  </div>
</section>



<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
