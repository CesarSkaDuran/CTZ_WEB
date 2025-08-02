<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Soy - asesorias</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">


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
          <p>Soy una empresa</p>
        </div>

          <div class="col-lg-8 offset-lg-2 mt-5 mt-lg-0" data-aos="fade-left" data-aos-delay="200">
            <form action="forms/contact.php" method="post" role="form" class="php-email-form">
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Nombre o Razón social" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <select>
                	<option hidden selected>Tipo de empresa</option>
                	<option>Persona natural</option>
                	<option>Persona Jurídica</option>
                </select>
              </div>
              <div class="form-row">
	          	<div class="col-md-6 form-group">
	            	<input type="text" name="name" class="form-control" id="name" placeholder="NIT" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
	                  <div class="validate"></div>
	                </div>
	                <div class="col-md-6 form-group">
	                  <input type="email" class="form-control" name="email" id="lastname" placeholder="DV" data-rule="email" data-msg="Please enter a valid email" />
	                  <div class="validate"></div>
	                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Representante legal" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Teléfono empresa" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Correo electrónico" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <select>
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
                <select>
                	<option hidden selected>Ciudad</option>
                	<option>ciudad 1</option>
                	<option>ciudad 2</option>
                	<option>ciudad 3</option>
                </select>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Dirección" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Nombre contacto" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Teléfono contacto" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validate"></div>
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