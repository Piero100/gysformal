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
  </style>
</head>
<body>

  
  <?php include 'header.php'; ?>

 
  <section class="hero">
    <video autoplay muted loop playsinline>
      <source src="20250923_0402_Construction Site Celebration_simple_compose_01k5twy6s8escb4cd5bav563q2.mp4" type="video/mp4">
    </video>
    <div class="content">
      <h1>GYS FORMAL</h1>
      <p>Expertos en mantenimiento y construcción con innovación y excelencia.</p>
      <a href="#about">DESCUBRE MÁS</a>
    </div>
  </section>

 
  <section id="about">
    <div class="container">
      <h2 class="section-title">QUIÉNES SOMOS</h2>
      <div class="divider"></div>
      <div class="row align-items-center">
        <div class="col-md-6 mb-4">
          <img src="ims/Captura de pantalla 2025-06-24 233143.png" alt="Quiénes Somos" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
          <p style="text-align:justify; font-size:1.2rem;">
            En <b>GYS FORMAL</b> brindamos servicios de construcción y mantenimiento con altos estándares de calidad. 
            Transformamos espacios con innovación, profesionalismo y responsabilidad, garantizando la satisfacción de cada cliente.
          </p>
        </div>
      </div>
    </div>
  </section>

 
  <section id="empresa" style="background:#fff;">
    <div class="container">
      <h2 class="section-title">NUESTROS INICIOS</h2>
      <div class="divider"></div>
      <div class="row align-items-center">
        <div class="col-md-6 mb-4">
          <img src="ims/image.png" alt="Oficina GYS Formal" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
          <p style="text-align:justify; font-size:1.2rem;">
            <b>GYS FORMAL</b> nació en Huancayo con el propósito de ofrecer servicios de calidad en construcción y mantenimiento. 
            Desde nuestros inicios, nos hemos enfocado en proyectos de gran envergadura y en la atención personalizada a cada cliente.
          </p>
          <p style="text-align:justify; font-size:1.2rem;">
            Nuestra filosofía empresarial se basa en tres pilares: <b>responsabilidad, eficiencia y sostenibilidad</b>, 
            apoyados por un equipo altamente calificado y tecnología de vanguardia.
          </p>
        </div>
      </div>
    </div>
  </section>


  <section id="mision-vision" style="background:#f9f9f9;">
    <div class="container">
      <h2 class="section-title">MISIÓN Y VISIÓN</h2>
      <div class="divider"></div>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card-custom text-center h-100">
            <i class="bi bi-bullseye"></i>
            <h4>MISIÓN</h4>
            <p>Brindar soluciones de construcción y mantenimiento de excelencia, adaptadas a las 
              necesidades de nuestros clientes, con innovación y compromiso constante.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card-custom text-center h-100">
            <i class="bi bi-eye"></i>
            <h4>VISIÓN</h4>
            <p>Ser líderes en la región en proyectos de construcción, reconocidos por la calidad, 
              confianza y sostenibilidad en cada obra ejecutada.</p>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section id="ejecutivos" class="text-center" style="background:#fff;">
    <div class="container">
      <h2 class="section-title">NUESTROS EJECUTIVOS</h2>
      <div class="divider"></div>
      <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
          <div class="executive-photo">
            <img src="ims/ejecutivo1.jpg" alt="Gerente">
          </div>
          <div class="executive-info">FELIX POVIS LADERA<br>GERENTE GENERAL</div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="executive-photo" style="border-color:#3498db;">
            <img src="ims/ejecutivo2.jpg" alt="Subgerente">
          </div>
          <div class="executive-info" style="background:#e74c3c;">JOSE MARIA CONTRERAS<br>SUBGERENTE</div>
        </div>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
