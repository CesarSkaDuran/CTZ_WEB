<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Soy - asesorias</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
<link href="{{ asset('vd/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"/>
<link href="{{ asset('vd/icofont/icofont.min.css') }}" rel="stylesheet">
<link href="{{ asset('vd/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('vd/venobox/venobox.css') }}" rel="stylesheet">
<link href="{{ asset('vd/remixicon/remixicon.css') }}" rel="stylesheet">
<link href="{{ asset('vd/owl.carousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('vd/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet"/>
</head>


<body class="formulario">
    <section id="contact" class="contact">
      <div class="container">
        <div class="row">
        <div class="section-title col-lg-8 offset-lg-2" data-aos="fade-up">
          <h2>Por favor ingresar la siguiente información:</h2>
          <p>Soy un independiente</p>
        </div>

          <div class="col-lg-8 offset-lg-2 mt-5 mt-lg-0" data-aos="fade-left" data-aos-delay="200">
            <form action="independiente" class="php-email-form"><!--method="post" role="form"-->
              @csrf
              <div class="form-row">
                <div class="col-md-6 form-group">
                  <input type="text" name="nombres" class="form-control" id="name" placeholder="Nombres" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                  <div class="validate"></div>
                </div>
                <div class="col-md-6 form-group">
                  <input type="email" class="form-control" name="apellidos" id="lastname" placeholder="Apellidos" data-rule="email" data-msg="Please enter a valid email" />
                  <div class="validate"></div>
                </div>
              </div>
              <div class="form-group">
                <select name="modalidad">
                	<option hidden selected>Modalidad</option>
                	<option>Independiente voluntario</option>
                	<option>Independiente contratista</option>
                </select>
              </div>
              <div class="form-group">
                <select name="tipo_documento">
                	<option hidden selected>Tipo de documento</option>
                	<option>CC</option>
                	<option>Pasaporte</option>
                	<option>DNI</option>
                </select>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="numero_documento" id="subject" placeholder="Número de documento" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group" name="departamento">
                <select name="departamento">
                	<option hidden selected>Departamento</option>
                	<option>Amazonas</option>
                	<option>Antioquia</option>
                	<option>Arauca</option>
                	<option>Atlántico</option>
                	<option>Bolívar</option>
                	<option>Boyacá</option>
                	<option>Caldas</option>
                	<option>Caquetá</option>
                	<option>Casanare</option>
                	<option>Cauca</option>
                	<option>Cesar</option>
                	<option>Chocó</option>
                	<option>Córdoba</option>
                	<option>Cundinamarca</option>
                	<option>Guainía</option>
                	<option>Guaviare</option>
                	<option>Huila</option>
                	<option>La Guajira</option>
                	<option>Magdalena</option>
                	<option>Meta</option>
                	<option>Nariño</option>
                	<option>Norte de Santander</option>
                	<option>Putumayo</option>
                	<option>Quindío</option>
                	<option>Risaralda</option>
                	<option>San Andrés y Providencia</option>
                	<option>Santander</option>
                	<option>Sucre</option>
                	<option>Tolima</option>
                	<option>Valle del Cauca</option>
                	<option>Vaupés</option>
                	<option>Vichada</option>
                </select>
              </div>
              <div class="form-group">
                <select name="ciudad">
                	<option hidden selected>Ciudad</option>
                	<option>ciudad 1</option>
                	<option>ciudad 2</option>
                	<option>ciudad 3</option>
                </select>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="direccion" id="subject" placeholder="Dirección" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="email" id="subject" placeholder="Correo electrónico" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="fijo" id="subject" placeholder="Teléfono fijo/celular" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <select name="tipo_afiliacion">
                	<option hidden selected>Tipo de afiliación</option>
                	<option>Afiliación inicial</option>
                	<option>Traslado EPS(eps actual-eps a trasladar)</option>
                	<option>Cambio empleador</option>
                	<option>Reingreso como independiente</option>
                </select>
              </div>
              <div class="mb-3">
                <div class="loading">Cargando</div>
                <div class="error-message"></div>
                <div class="sent-message">Sus datos han sido cargados</div>
              </div>
              <div class="text-center"><button type="submit">Enviar</button></div>
            </form>
          </div>
        </div>
      </div>
    </section>




   <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
  <div id="preloader"></div>
  <script type="text/javascript" src="{{ asset('vd/jquery/jquery.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/jquery.easing/jquery.easing.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/php-email-form/validate.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/venobox/venobox.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/waypoints/jquery.waypoints.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/counterup/counterup.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/owl.carousel/owl.carousel.min.js') }}"></script>
  <script type="text/javascript" src="{{ asset('vd/aos/aos.js') }}"></script>
  <script type="text/javascript" src="{{ asset('js/main.js') }}"></script>
</body>
</html>