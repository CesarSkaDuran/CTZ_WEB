<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>CTZ - Concretos El Zulia</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/icofont/icofont.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/venobox/venobox.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/owl.carousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css')}}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('css/style.css')}}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Flexor - v2.3.0
  * Template URL: https://bootstrapmade.com/flexor-free-multipurpose-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<style>
.whatsapp-float {
  position: fixed;
  bottom: 80px;
  right: 20px;
  z-index: 999;
  width: 60px;
  height: 60px;
  background-color: #004c71;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
  transition: transform 0.2s ease-in-out;
}

.whatsapp-float:hover {
  transform: scale(1.1);
}

.whatsapp-float img {
  width: 35px;
  height: 35px;
}

.whatsapp-float-2 {
  position: fixed;
  bottom: 8px;
  right: 20px;
  z-index: 999;
  width: 60px;
  height: 60px;
  background-color: #25d366;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
  transition: transform 0.2s ease-in-out;
}

.whatsapp-float-2:hover {
  transform: scale(1.1);
}

.whatsapp-float-2 img {
  width: 35px;
  height: 35px;
}

</style>
  <script>

    var actual;
    var lista_imgs;

    function controles(acciones){
      carrusel=document.getElementById("carrusel_modal");

      if(acciones==true && actual<lista_imgs.length-1){
        cambioOpacidad(actual+1);
      }

      if(acciones==false && actual>0){
        cambioOpacidad(actual-1);
      }

    }

    function activarModal(etiqueta, elemento){
      document.body.style.overflow="hidden";
      document.getElementById("modal").style.display="flex";
      document.getElementById("controles_1").style.display="flex";
      document.getElementById("controles_2").style.display="flex";
      actual = 0;
      lista_imgs=elemento;

      if(etiqueta=="img"){
        insertarElementoEnModal(etiqueta, elemento);
      }

      if(etiqueta=="iframe"){
        insertarElementoEnModal2(etiqueta, elemento);
      }

      document.getElementById("hijo_"+actual).style.opacity=1;
      document.getElementById("hijo_"+actual).style.display="block";
    }

    function desactivarModal(){
      document.body.style.overflow="initial";
      document.getElementById("controles_1").style.display="none";
      document.getElementById("controles_2").style.display="none";
      document.getElementById("modal").style.display="none";

      if(document.getElementById("modal").firstChild!=null){
        modal.removeChild(modal.firstChild);
      }
    }

    function insertarElementoEnModal(etiqueta, elemento){
      //var hijo_prev=document.getElementById("hijo");
      var modal=document.getElementById("modal");

      if(modal.firstChild!=null){
        modal.removeChild(modal.firstChild);
      }

      var div_carrusel = document.createElement('div');
      var div_btn_modal_1 = document.createElement('div');
      var div_btn_modal_2 = document.createElement('div');

      div_carrusel.id="carrusel_modal";
      div_btn_modal_1.id="div_btn_modal_1";
      div_btn_modal_2.id="div_btn_modal_2";

      modal.appendChild(div_carrusel);
      //modal.appendChild(div_btn_modal_1);
      //modal.appendChild(div_btn_modal_2);



      for (let index = 0; index < elemento.length; index++) {


        var img = document.createElement(etiqueta);
        img.src = elemento[index];
        img.alt = "imagen";
        img.id = "hijo_"+index;
        div_carrusel.appendChild(img);
      }

    }

    function insertarElementoEnModal2(etiqueta, elemento){
      //var hijo_prev=document.getElementById("hijo");
      var modal=document.getElementById("modal");


      if(modal.firstChild!=null){
        modal.removeChild(modal.firstChild);
      }
      
      const video = document.createElement(etiqueta);
      video.width = 840;
      video.height = 472;
      video.src="https://"+elemento;//"https://www.youtube.com/embed/g0MLWIr2-Co"
      video.title="YouTube video player";
      video.frameborder="0";
      video.title="YouTube video player";
      video.allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
      video.allowfullscreen = true;
      //
      document.getElementById("modal").appendChild(video);
    }

    function cambioOpacidad(nuevo_indice){
      var hijo=document.getElementById("hijo_"+actual);
      hijo.style.opacity=0;
      hijo.style.display="none";

      actual=nuevo_indice;
      var hijo=document.getElementById("hijo_"+actual);
      hijo.style.display="block";
      hijo.style.opacity=1;
    }

  </script>
  
    <a href="https://wa.me/573142860906" class="whatsapp-float" target="_blank" aria-label="WhatsApp">
      <img src="https://cdn-icons-png.flaticon.com/512/220/220236.png" alt="WhatsApp" />
    </a>
    
        <a href="https://wa.me/573212371398" class="whatsapp-float-2" target="_blank" aria-label="WhatsApp">
      <img src="https://cdn-icons-png.flaticon.com/512/220/220236.png" alt="WhatsApp" />
    </a>
  <!-- ======= Top Bar ======= -->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container d-flex">
      <div class="contact-info mr-auto">
        <ul>
          <li><i class="icofont-envelope"></i><a href="mailto:contact@example.com">trituradoraelzulia@hotmail.com</a></li>
          <li><i class="icofont-phone"></i>3142860906 - 3212371398 </li>
          <!-- <li><i class="icofont-clock-time icofont-flip-horizontal"></i> Mon-Fri 9am - 5pm</li> -->
        </ul>

      </div>
      <!--<div class="cta">
        <a href="http://www.programador.trituradoselzulia.com" target="_blank">Ingresar</a>
      </div>-->
    </div>
  </section>

  <!-- ======= Header ======= -->
  <header id="header">
    <div class="container d-flex">

      <div class="logo mr-auto">
        <!--<h1 class="text-light"><a href="index.html"><span><img src="assets/img/logo-ctz.png"> </span></a></h1>-->
        <!-- Uncomment below if you prefer to use an image logo -->
        <a href="#hero"><img src="{{ asset('img/logo_nuevo.jpeg')}}" alt="" class="img-fluid"></a>
      </div>

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <li class="active"><a href="#hero">Inicio</a></li>
          <li><a href="#about">Nosotros</a></li>
          <li><a href="#videos">Videos</a></li>
          <li><a href="#values">Concretos y Triturados</a></li>
          <li><a href="#services">Covid-19</a></li>
          <li><a href="#contact">Contactenos</a></li>
          <li class="cont-ingresar"><a href="http://programador.trituradoselzulia.com/#/login">Ingresar</a></li>
          <li><img style="height: 40px; margin-left: 20px;" src="{{ asset('img/camion.jpeg')}}" alt="" class="img-fluid"></li>
          <!--</li> <li><a href="blog.html">Blog</a></li> <li class="drop-down"><a href="">Drop Down</a>
            <ul>
              <li><a href="#">Drop Down 1</a></li>
              <li class="drop-down"><a href="#">Drop Down 2</a>
                <ul>
                  <li><a href="#">Deep Drop Down 1</a></li>
                  <li><a href="#">Deep Drop Down 2</a></li>
                  <li><a href="#">Deep Drop Down 3</a></li>
                  <li><a href="#">Deep Drop Down 4</a></li>
                  <li><a href="#">Deep Drop Down 5</a></li>
                </ul>
              </li>
              <li><a href="#">Drop Down 3</a></li>
              <li><a href="#">Drop Down 4</a></li>
              <li><a href="#">Drop Down 5</a></li>
            </ul>
          </li>
          <li><a href="#contact">Contact</a></li>
          -->
        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
    <div class="container" data-aos="fade-in">
      <h1>BIENVENIDOS A CTZ</h1>
      <h2>Somos una empresa ambientalmente responsable</h2>
      <div class="d-flex align-items-center">
        <i class="bx bxs-right-arrow-alt get-started-icon"></i>
        <a href="#about" class="btn-get-started scrollto">Más Información</a>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Why Us Section ======= -->
    <section id="why-us" class="why-us">
      <div class="container">

        <div class="row">
          <div class="col-xl-4 col-lg-5" data-aos="fade-up">
            <div class="content">
              <h3>Más información</h3>
              <p>
                Sabemos que hacer las cosas bien es garantía de buenos resultados.
              </p>

              <p>
                Somos productores a nivel industrial de TODO tipo de concretos y agregados para la construcción.
              </p>
              <div class="text-center">
                <a href="#" class="more-btn">Saber más<i class="bx bx-chevron-right"></i></a>
              </div>
            </div>
          </div>
          <div class="col-xl-8 col-lg-7 d-flex">
            <div class="icon-boxes d-flex flex-column justify-content-center">
              <div class="row">
                <div class="col-xl-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                  <div class="icon-box mt-4 mt-xl-0">
                    <i class="bx bxs-badge-check"></i>
                    <h4>Trayectoria</h4>
                    <p>Desde el 2009 hemos entregado los mejores insumos para la construcción de un mejor país, de una mejor región y una ciudad pujante.</p>
                  </div>
                </div>
                <div class="col-xl-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                  <div class="icon-box mt-4 mt-xl-0">
                    <i class="bx bxs-bookmark-star"></i>
                    <h4>Compromiso</h4>
                    <p>implementar las mejores prácticas de explotación para conseguir una equilibrada relación compañía-medioambiente.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Why Us Section -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about section-bg">
      <div class="container">

        <div class="row">
          <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch" data-aos="fade-right">
            <a href="#" class="venobox play-btn mb-4"></a>
          </div>

          <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">

            <div class="icon-box" data-aos="fade-up">
              <div class="icon"><i class="bx bx-fingerprint"></i></div>
              <h4 class="title"><a href="">Política de Calidad</a></h4>
              <p class="description">Triturados El Zulia S.A.S. entrega productos que cumplen con los estándares de calidad requeridos por las regulaciones estatales y privadas. Nuestros procesos de obtención de materias primas, producción y comercialización se encuentran siempre en mejora continua. Apuntamos a cumplir con el 100% de los requerimientos de resistencias en el 50% del tiempo prometido.</p>
            </div>


            <div class="icon-box" data-aos="fade-up">
              <div class="icon"><i class="bx bx-fingerprint"></i></div>
              <h4 class="title"><a href="">Mision</a></h4>
              <p class="description">Triturados El Zulia S.A.S. planea y organiza cada una de sus actividades de producción, comercialización y administración apuntando al cumplimiento de la Política de Calidad y la satisfacción permanente del cliente.</p>
            </div>

            <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
              <div class="icon"><i class="bx bx-gift"></i></div>
              <h4 class="title"><a href="">Vision</a></h4>
              <p class="description">Triturados El Zulia S.A.S. será la principal empresa de producción y comercialización de agregados y concretos del Norte de Santander para el 2037.</p>
            </div>

          <!--
            <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
              <div class="icon"><i class="bx bx-atom"></i></div>
              <h4 class="title"><a href="">Filosifía</a></h4>
              <p class="description">En Concretos y Triturados El Zulia sabemos que hacer las cosas bien es garantía de buenos resultados, generando relaciones comerciales solidas y de largo plazo. A lo largo de 20 años, hemos entregado los mejores insumos para la construcción de un mejor país, de una mejor región y una ciudad pujante; todo con las mejores prácticas de explotación para conseguir una equilibrada relación compañia-medioambiente. Eso es ser ambientalmente responsable.</p>
            </div>
          -->
          </div>
        </div>

      </div>
    </section><!-- End About Section -->


    <!-- ======= Values Section ======= -->
    <section id="videos" class="values">
      <div class="container">

        <div class="row" style="padding: 30px 0px;">
          <div class="col-12 section-title" data-aos="fade-up">
            <h2>VIDEOS</h2>
          </div>
          <div class="col-md-4 d-flex align-items-stretch" data-aos="fade-up" style="flex-direction: column;">
            <div class="card" style="background-image: url(/img/values-6.jpg); cursor: pointer;" onclick="activarModal('iframe','www.youtube.com/embed/g0MLWIr2-Co')">
            </div>
            <h3 style="font-size: 20px; margin-top: 15px;"><strong>Quienes somos <i class="bx bx-caret-right-circle"></i></strong></h3>
          </div>
          <div class="col-md-4 d-flex mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="100" style="flex-direction: column;">
            <div class="card" style="background-image: url(/img/values-7.jpg);cursor: pointer;" onclick="activarModal('iframe','www.youtube.com/embed/sJ3ltEOMw3M')">
            </div>
            <h3 style="font-size: 20px;margin-top: 15px;"><strong>Productos <i class="bx bx-caret-right-circle"></i></strong></h3>
          </div>

          <div class="col-md-4 d-flex align-items-stretch mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="100" style="flex-direction: column;">
            <div class="card" style="background-image: url(/img/values-8.jpg);cursor: pointer;" onclick="activarModal('iframe','www.youtube.com/embed/sJ3ltEOMw3M')">
            </div>
            <h3 style="font-size: 20px;margin-top: 15px;"><strong>Lo que necesita para<br> su obra <i class="bx bx-caret-right-circle"></i></strong></h3>
          </div>
        </div>

      </div>
    </section><!-- End Values Section -->


    <!-- ======= Testimonials Section ======= -->

    <!--
    <section id="testimonials" class="testimonials">
      <div class="container" data-aos="fade-up">

        <div class="owl-carousel testimonials-carousel">

          <div class="testimonial-item">
            <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
            <h3>Saul Goodman</h3>
            <h4>Ceo &amp; Founder</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>

          <div class="testimonial-item">
            <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
            <h3>Sara Wilsson</h3>
            <h4>Designer</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>

          <div class="testimonial-item">
            <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
            <h3>Jena Karlis</h3>
            <h4>Store Owner</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>

          <div class="testimonial-item">
            <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
            <h3>Matt Brandon</h3>
            <h4>Freelancer</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>

          <div class="testimonial-item">
            <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
            <h3>John Larson</h3>
            <h4>Entrepreneur</h4>
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
          </div>

        </div>

      </div>
    </section>
    -->

    <!-- ======= Team Section ======= -->
    <!--
    <section id="team" class="team section-bg">
      <div class="container">

        <div class="section-title">
          <h2 data-aos="fade-up">NUESTRO EQUIPO</h2>
          <p data-aos="fade-up">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">

          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up">
            <div class="member">
              <div class="member-img">
                <img src="assets/img/team/team-1.jpg" class="img-fluid" alt="">
                <div class="social">
                  <a href=""><i class="icofont-twitter"></i></a>
                  <a href=""><i class="icofont-facebook"></i></a>
                  <a href=""><i class="icofont-instagram"></i></a>
                  <a href=""><i class="icofont-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4>Walter White</h4>
                <span>Jefe Ejecutivo Oficial</span>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="member-img">
                <img src="assets/img/team/team-2.jpg" class="img-fluid" alt="">
                <div class="social">
                  <a href=""><i class="icofont-twitter"></i></a>
                  <a href=""><i class="icofont-facebook"></i></a>
                  <a href=""><i class="icofont-instagram"></i></a>
                  <a href=""><i class="icofont-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4>Sarah Jhonson</h4>
                <span>Manager De Producto</span>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="member-img">
                <img src="assets/img/team/team-3.jpg" class="img-fluid" alt="">
                <div class="social">
                  <a href=""><i class="icofont-twitter"></i></a>
                  <a href=""><i class="icofont-facebook"></i></a>
                  <a href=""><i class="icofont-instagram"></i></a>
                  <a href=""><i class="icofont-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4>William Anderson</h4>
                <span>CTO</span>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="member-img">
                <img src="assets/img/team/team-4.jpg" class="img-fluid" alt="">
                <div class="social">
                  <a href=""><i class="icofont-twitter"></i></a>
                  <a href=""><i class="icofont-facebook"></i></a>
                  <a href=""><i class="icofont-instagram"></i></a>
                  <a href=""><i class="icofont-linkedin"></i></a>
                </div>
              </div>
              <div class="member-info">
                <h4>Amanda Jepson</h4>
                <span>Contadora</span>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>-->

    <!-- ======= F.A.Q Section ======= -->
    <!--
    <section id="faq" class="faq section-bg">
      <div class="container">

        <div class="section-title">
          <h2 data-aos="fade-up">F.A.Q</h2>
          <p data-aos="fade-up">Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="faq-list">
          <ul>
            <li data-aos="fade-up">
              <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse" class="collapse" href="#faq-list-1">Non consectetur a erat nam at lectus urna duis? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse show" data-parent=".faq-list">
                <p>
                  Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="100">
              <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse" href="#faq-list-2" class="collapsed">Feugiat scelerisque varius morbi enim nunc? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-parent=".faq-list">
                <p>
                  Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse" href="#faq-list-3" class="collapsed">Dolor sit amet consectetur adipiscing elit? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-3" class="collapse" data-parent=".faq-list">
                <p>
                  Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="300">
              <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse" href="#faq-list-4" class="collapsed">Tempus quam pellentesque nec nam aliquam sem et tortor consequat? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-4" class="collapse" data-parent=".faq-list">
                <p>
                  Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in.
                </p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="400">
              <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse" href="#faq-list-5" class="collapsed">Tortor vitae purus faucibus ornare. Varius vel pharetra vel turpis nunc eget lorem dolor? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-5" class="collapse" data-parent=".faq-list">
                <p>
                  Laoreet sit amet cursus sit amet dictum sit amet justo. Mauris vitae ultricies leo integer malesuada nunc vel. Tincidunt eget nullam non nisi est sit amet. Turpis nunc eget lorem dolor sed. Ut venenatis tellus in metus vulputate eu scelerisque.
                </p>
              </div>
            </li>

          </ul>
        </div>

      </div>
    </section>
    -->
    <!-- End F.A.Q Section -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>PROTOCOLO DE SEGURIDAD SANITARIA</h2>
          <p>Triturados El Zulia S.A.S. acogiéndose al ordenamiento del Gobierno Nacional establece los siguientes protocolos de seguridad sanitaria para sus operaciones, el cual es de OBLIGATORIO CUMPLIMIENTO para todo su personal.</p>
        </div>

        <div class="row">
          <div class="col-10 offset-1 col-sm-6 offset-sm-3 col-md-4 offset-md-4 col-lg-2 offset-lg-5" data-aos="fade-up">
            <div class="cont-foto-covid">
              <img src="{{ asset('img/foto-covid.jpeg')}}">
            </div>
          </div>
          <div class="col-md-12 offset-md-12" data-aos="fade-up" style="min-height: 50px;">
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">1. Elementos de seguridad</a></h4>
              <p class="description">Se debe de manera permanente usar
tapabocas y lentes. Esta norma aplica dentro y fuera de la empresa en ejecución de sus funciones operativas asignadas.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">2. Aislamiento social</a></h4>
              <p class="description">Todo el personal operativo deberá mantenerse a distancia mínima de 2 metros en operación recurrente. Los acercamientos obligados por la ejecución de la operación, deberán reducirse al mínimo tiempo de exposición entre
los funcionarios involucrados (o con personal externo) y mientras esta dure evitando contacto físico.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">3. Lavado de manos</a></h4>
              <p class="description">Se orienta lavado de manos, como mínimo 3 veces por jornada.
Una al llegar a las instalaciones, otra en el intermedio y otra al salir de las instalaciones.
Cada retiro con reingreso posterior a la empresa, obliga al lavado de manos al salir y al regresar.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">4. Limpieza</a></h4>
              <p class="description">Se orienta limpieza de los elementos de trabajo como mínimo 2 veces por jornada. Una al llegar a las instalaciones y otra al salir de las instalaciones. La limpieza cubre todos los elementos con los que el funcionario entra en
contacto, elementos operativos y administrativos sin excepción.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">5. Alimentos</a></h4>
              <p class="description">Deberá hacerse en zonas previamente delimitadas para ello y en aislamiento social mínimo a dos metros de distancia de cualquier otra persona y con las medidas de control sanitario establecido por el gobierno nacional.</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="icon-box">
              <div class="icon"><i class="icofont-star"></i></div>
              <h4 class="title"><a href="">6. Instalaciones</a></h4>
              <p class="description">Como requisito obligatorio para ingresar a las instalaciones de la empresa, toda persona, externa o interna, deberá pasar por el sistema de aspersión localizado en la portería.</p>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Services Section -->




    <!-- ======= Values Section ======= -->
    <section id="values" class="values">
      <div class="container">

        <div class="row">
          <div class="col-12 section-title" data-aos="fade-up">
            <h2>CONCRETOS Y TRITURADOS</h2>
          </div>
          <div class="col-md-6 d-flex align-items-stretch" data-aos="fade-up">
            <div class="card" style="background-image: url(/img/values-1-1.jpg); cursor: pointer;" onclick="activarModal('img',['/img/values-1-1.jpg', '/img/values-1-2.jpg', '/img/values-1-3.jpg', '/img/values-1-4.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>TRITURADORA 1</a></h5>
                <!--<p class="card-text">Lorem ipsum dolor sit amet, consectetur elit, sed do eiusmod tempor ut labore et dolore magna aliqua.</p>-->
              </div>
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="100">
            <div class="card" style="background-image: url(/img/values-2.jpg);cursor: pointer;" onclick="activarModal('img',['/img/values-2-1.jpg', '/img/values-2-2.jpg', '/img/values-2-3.jpg', '/img/values-2-4.jpg', '/img/values-2-5.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>TRITURADORA 2</a></h5>
                <!--<p class="card-text">Sed ut perspiciatis unde omnis iste natus error sit voluptatem doloremque laudantium, totam rem.</p>-->
              </div>
            </div>

          </div>
          <div class="col-md-6 d-flex align-items-stretch mt-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card" style="background-image: url(/img/values-3.jpg);cursor: pointer;" onclick="activarModal('img',['/img/values-3-1.jpg', '/img/values-3-2.jpg', '/img/values-3-3.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>PLANTA DE CONCRETO</a></h5>
                <!--<p class="card-text">Nemo enim ipsam voluptatem quia voluptas sit aut odit aut fugit, sed quia magni dolores.</p>-->
              </div>
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-stretch mt-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card" style="background-image: url(/img/values-4.jpg);cursor: pointer;" onclick="activarModal('img',['/img/values-4-1.jpg', '/img/values-4-2.jpg', '/img/values-4-3.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>LABORATORIO</a></h5>
                <!--<p class="card-text">Nostrum eum sed et autem dolorum perspiciatis. Magni porro quisquam laudantium voluptatem.</p>-->
              </div>
            </div>
          </div>
          <div class="col-md-6 d-flex align-items-stretch mt-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card" style="background-image: url(/img/values-5.jpg);cursor: pointer;" onclick="activarModal('img',['/img/values-5-1.jpg', '/img/values-5-2.jpg', '/img/values-5-3.jpg', '/img/values-5-4.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>OFICINAS</a></h5>
                <!--<p class="card-text">Nostrum eum sed et autem dolorum perspiciatis. Magni porro quisquam laudantium voluptatem.</p>-->
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-stretch mt-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card" style="background-image: url(/img/values-6-1.jpg);cursor: pointer;" onclick="activarModal('img',['/img/values-6-3.jpg', '/img/values-6-1.jpg', '/img/values-6-2.jpg'])">
              <div class="card-body">
                <h5 class="card-title"><a>ZONAS DE ESPARCIMIENTO</a></h5>
                <!--<p class="card-text">Nostrum eum sed et autem dolorum perspiciatis. Magni porro quisquam laudantium voluptatem.</p>-->
              </div>
            </div>
          </div>

        </div>

      </div>
    </section><!-- End Values Section -->


    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact contact-color">
      <div class="container">

        <div class="section-title">
          <h2 data-aos="fade-up">Contacto</h2>
          <p data-aos="fade-up">Para nosotros es muy importante conocer su opinión, o atenderle de la mejor forma posible.</p>
        </div>

        <div class="row justify-content-center">

          <div class="col-xl-3 col-lg-4 mt-4" data-aos="fade-up">
            <div class="info-box">
              <i class="bx bx-map"></i>
              <h3>Dirección</h3>
              <p>km 9 sector el zulia , la esperanza
              Zulia, N. de Santander
              Colombia</p>
            </div>
          </div>

          <div class="col-xl-3 col-lg-4 mt-4" data-aos="fade-up" data-aos-delay="100">
            <div class="info-box">
              <i class="bx bx-envelope"></i>
              <h3>Correo</h3>
              <p>trituradoraelzulia@hotmail.com<br><br><br>
              </p>
            </div>
          </div>
          <div class="col-xl-3 col-lg-4 mt-4" data-aos="fade-up" data-aos-delay="200">
            <div class="info-box">
              <i class="bx bx-phone-call"></i>
              <h3>Teléfono</h3>
              <p> 3212371398  <br> 3142860906
              <br><br>
              </p>
            </div>
          </div>
        </div>

        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
          <div class="col-xl-9 col-lg-12 mt-4">
            <form action="{{ route('contact') }}" method="POST" role="form" class="php-email-form">
              @csrf
              <div class="form-row">
                <div class="col-md-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Nombre" data-rule="minlen:4" data-msg="Ingrese nombre" />
                  <div class="validate"></div>
                </div>
                <div class="col-md-6 form-group">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Correo" data-rule="email" data-msg="Ingrese un email válido" />
                  <div class="validate"></div>
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Asunto" data-rule="minlen:4" data-msg="Ingrese el asunto" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Ingrese el mensaje" placeholder="Mensaje"></textarea>
                <div class="validate"></div>
              </div>
              <div class="mb-3">
                <div class="loading">Cargando</div>
                <div class="error-message"></div>
                <div class="sent-message">Su mensaje ha sido enviado ¡Gracias!</div>
              </div>
              <div class="text-center"><button type="submit">Enviar Mensaje</button></div>
            </form>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->


  <!-- ======= Footer ======= -->
  <footer id="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-6 footer-contact">
            <h3>CTZ</h3>
            <p>
              km 9 sector el zulia , la esperanza
              Zulia, Norte de Santander
              Colombia
            </p>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Contacto</h4>
            <strong>Teléfono:<br></strong>3212371398 - 3142860906<br>
            <strong>Correo:<br></strong>trituradoraelzulia@hotmail.com<br>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Nuestros Servicios</h4>
            <ul>
              <li><i class="bx bx-chevron-right"></i> <a href="http://trituradoselzulia.com:2095/">Webmail</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#hero">Terminos y condiciones</a></li>
              <li><i class="bx bx-chevron-right"></i> <a href="#faq">FAQ</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="container d-lg-flex py-4">

      <div class="mr-lg-auto text-center text-lg-left">
        <div class="copyright">
          &copy; Copyright <strong><span>CTZ</span></strong> Todos los derechos reservados.
        </div>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/flexor-free-multipurpose-bootstrap-template/ -->
          Desarrollado por <a href="https://boxmediaweb.com/home">BOX MEDIA SAS</a>
        </div>
      </div>
      <div class="social-links text-center text-lg-right pt-3 pt-lg-0">
        <a href="https://web.facebook.com/concretosytrituradoselzulia" class="facebook"><i class="bx bxl-facebook"></i></a>
        <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
        <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
      </div>
    </div>
  </footer><!-- End Footer -->

  <div class="controles controles_2" id="controles_1" onclick="controles(true)">
    <i class="bx bx-chevron-right"></i>
  </div>

  <div class="controles controles_1" id="controles_2" onclick="controles(false)">
    <i class="bx bx-chevron-left"></i>
  </div>

  <div id="modal" onclick="desactivarModal()"></div>


  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{ asset('vendor/jquery.easing/jquery.easing.min.js')}}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js')}}"></script>
  <script src="{{ asset('vendor/jquery-sticky/jquery.sticky.js')}}"></script>
  <script src="{{ asset('vendor/venobox/venobox.min.js')}}"></script>
  <script src="{{ asset('vendor/owl.carousel/owl.carousel.min.js')}}"></script>
  <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{ asset('vendor/aos/aos.js')}}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('js/main.js')}}"></script>

</body>

</html>