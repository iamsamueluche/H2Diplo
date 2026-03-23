<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Digital Nigeria - Welcome to a world of innovations</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    
    <link rel="stylesheet" href="{{ asset('digital/assets/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('digital/assets/css/responsive.css') }}">
   

    <link rel="shortcut icon" href="{{ asset('digital/assets/img/favicon.png') }}" type="image/x-icon">
    <!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

 
  
  
    <style>
        .page-content {
            padding-top: 120px
        }
      #mainmenu a, .headline-wrapper h1 {
   
          color: #ffffff !important;

      }
        .links{
        color:white !important ;
      }
      .mobile-menu{
        top:100px !important
      }
      .sponsor-tab.active {
  
   		 top: 75px !important;
      }
      .social-icons {
    	 display: inline-block;
      }

       .dark-scheme footer a {
          color: #ffffffbf;
      }
       .social-icons i{
         background: rgba(255, 255, 255, .1);
       }
      
      .social-icons i{
        text-shadow: none;
        padding: 10px 5px;
        width: 36px;
        height: 36px;
        text-align: center;
        font-size: 16px;
        margin: 0 3px 0 3px;
        border-radius: 6px;
        -moz-border-radius: 6px;
        -webkit-border-radius: 6px;
        
      }
     
    </style>

    @hasSection('header')
    <style>
        /*special css for congrats card*/
        #card {
            position: relative;
            width: 520px;
            display: block;
            box-shadow: 0px 1px 16px 0 rgb(0 0 0 / 30%);
            margin: 40px auto;
            text-align: center;
            border-radius: 8px;
            margin-top: 150px
        }

        #checkmark {
            font-weight: lighter;
            fill: #fff;
            margin: -3.5em auto auto 90px;
        }

        svg {
            overflow: hidden;
            vertical-align: middle;
        }

        #status {
            font-weight: lighter;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1em;
            margin-top: -0.2em;
            margin-bottom: 0;
        }

        #upper-side {
            padding: 2em;
            background-color: #8BC34A;
            display: block;
            color: #fff;
            border-top-right-radius: 8px;
            border-top-left-radius: 8px;
        }

        #lower-side {
            padding: 2em 2em 5em 2em;
            background: #f5f5f5;
            display: block;
            border-bottom-right-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        #message {
            margin-top: -0.5em;
            color: #757575;
            letter-spacing: 1px;
        }

        #contBtn {
            position: relative;
            top: 1.5em;
            text-decoration: none;
            background: #8bc34a;
            color: #fff;
            margin: auto;
            padding: 0.8em 3em;
            -webkit-box-shadow: 0px 15px 30px rgb(50 50 50 / 21%);
            -moz-box-shadow: 0px 15px 30px rgba(50, 50, 50, 0.21);
            box-shadow: 0px 15px 30px rgb(50 50 50 / 21%);
            border-radius: 25px;
            -webkit-transition: all .4s ease;
            -moz-transition: all .4s ease;
            -o-transition: all .4s ease;
            transition: all .4s ease;
        }

        .social-media {
            background: green;
            margin-top: -10px;
            padding: 3px;
            display: flex;
            justify-content: flex-end;
            padding-right: 30px;
        }

        .social-media i {
            color: #fff;
            font-size: 14px;
            margin-left: 35px;
        }

        .button1 {
            background-color: #4CAF50;
            /* Green */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            -webkit-transition-duration: 0.4s;
            /* Safari */
            transition-duration: 0.4s;
        }

        .button2 {
            box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        .button3:hover {
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);
            text-decoration: none;
            color: white;
            text-transform: uppercase;
        }

        .step-up {
            cursor: pointer;
        }

        .step-up:hover {
            box-shadow: 0 12px 16px 0 rgba(0, 0, 0, 0.24), 0 17px 50px 0 rgba(0, 0, 0, 0.19);

        }


        .pos-rl {
            position: relative !important;
        }


        .backBtn {
            padding: 13px 25px;
            background: #cc0505;
            border: 0px;
            margin-bottom: 5px;
            margin-right: 10px;
            margin-left: 10px;
            color: #fff;
            border-radius: 5px;
        }

        .backBtn:hover {
            text-decoration: none !important;
            color: #fff !important;
        }

        .required_txt {
            font-weight: bold !important;
            color: red !important;
        }
    </style>
   <!-- <script src="https://www.google.com/recaptcha/api.js?" async defer></script> -->

    <style>
        .h6 {
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .tacbox {
            font-weight: bold !important;
            letter-spacing: 1.5px;
            margin-top: 20px;
        }
    
    </style>
    @endif
	{!! NoCaptcha::renderJs() !!}

    @yield('local_css')
</head>

<body>

   
    <nav class="navbar">
        <div class="logo-box">
            <!--<div class="logo">
                <div class="logo-desc">DG</div>
                <div class="logo-year">25</div>
            </div> -->

            <div class="logo">
              <style>
              .logo img {
          height: 80px !important;
          margin-left: 40px;
      }
                
              </style>
                <a href="{{ url('/') }}">
                    <img src="{{ asset('digital/assets/img/logo.png') }}" alt="digital nigeria logo">
                </a>
            </div>
        </div>
       <!-- <div class="link-box" id="menuContent">
          <a href="{{ route('home_digital') }}"
                class="links {{ Route::is('home_digital') ? 'active' : null }}">Home</a>
            <a href="{{ route('digital_register') }}"
                class="links {{ Route::is('digital_register') ? 'active' : null }}">Register</a>
            <a href="{{ route('agenda_digital') }}"
                class="links {{ Route::is('agenda_digital') ? 'active' : null }}">Agenda & Speakers</a>
            <a href="{{ route('sponsor_register') }}"
                class="links {{ Route::is('sponsor_register') ? 'active' : null }}">Become a sponsor</a>
           
            <a href="{{ route('digital_help') }}"
                class="links {{ Route::is('digital_help') ? 'active' : null }}">Help</a>
            
        </div>-->
      <div class="link-box" id="menuContent">
          <a href="{{ route('home_digital') }}"
                class="links ">Home</a>
            <a href="{{ route('home_digital') }}#section-about"
                class="links ">About</a>
            <a href="{{ route('home_digital') }}#section-why-attend"
                class="links ">Why Attend</a>
            <a href="{{ route('home_digital') }}#section-speakers"
                class="links">Speakers</a>
           
            <a href="{{ route('home_digital') }}#section-agenda"
                class="links ">Agenda</a>
           <a href="{{ route('home_digital') }}#section-faq"
                class="links">FAQ</a>
            
        </div>
        <div class="link-box" id="menuContent">
	<a href="{{ route('digital_register') }}" class="i-button">
                        Register
                    </a>
          
          <a href="{{ route('sponsor_register') }}" class="i-button white ml-3" style="border:white 1px solid;background:transparent">Become A Sponsor</a>
        </div>
        <div class="more-box">
            <div class="more-ctrl">
                <div class="nav-text">More</div>
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </nav>
  

    <div class="mobile-menu"></div>
 

    @yield('content')
    @yield('header')

    {{-- footer section --}}
  <style>
  	.footer-section{
      color:white !important;
    }
    .subfooter {
    
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 20px 0px;
}
  </style>
    <section class="footer-section">
       <!-- <div class="col-lg-12">
            <div class="row">
                <div class="col-lg-6">
                    <div class="footer-logo">
                        <img src="{{ asset('digital/assets/img/logo.png') }}" alt="digital nigeria logo">
                        <a href="{{ route('digital_register') }}" class="cta-button white">register now: november 11 - 13 in ICC</a>
                    </div>
                    <h1 class="entitled-footer">
                        Stay ahead of what's next. Get first access to {{ env('EVENT_ABBR') }} news and updates.
                    </h1>
                    <p class="footer-desc">
                        Your privacy matters to us. {{ env('EVENT_ABBR') }} uses the information you provide to keep you
                        informed about our content, updates, and upcoming events. You can unsubscribe from these
                        communications at any time. For more details, please review our
                        <a href="#">privacy policy.</a>
                    </p>
                    <div class="devs-area">
                        <img src="{{ asset('digital/assets/img/brevity.png') }}" alt="developers logo">
                        <img src="{{ asset('digital/assets/img/nitda.png') }}" alt="developers logo">
                        <h6>&copy; {{ date('Y') }} Brevity Anderson, Inc.</h6>
                        <a href="#">privacy policy</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="footer-social-links">
                        <h6 class="hash-tag">#DNC2025</h6>
                        <div class="d-flex social-parent">
                            <a href="#" class="footer-social">
                                <i class="fab fa-x-twitter"></i>
                            </a>
                            <a href="#" class="footer-social">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="footer-social">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="footer-social">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="footer-social">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>

                    <div class="footer-form">
                        <input type="text" placeholder="Enter your Email address">
                        <button>subscribe</button>
                    </div>
                </div>
            </div>
        </div> -->
      
      <div class="col-lg-12">
          <div class="row g-4 align-items-center">
            <div class="col-md-12">
              <div class="d-lg-flex align-items-center justify-content-around text-center">
                <div>
                  <h3 class="fs-20">Address</h3>
                  Digital Nigeria Conference <br>
                  Abuja, FCT, Nigeria
                </div>
                <div>
                  <img src="{{ asset("/landing/images/logo.png") }}" class="w-150px" style="width:150px" alt=""><br>
                  <div class="social-icons mb-sm-30 mt-4">
                    <a href="https://www.facebook.com/DigitalNigeria/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://x.com/DigitalNigeria1" target='_blank'><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.linkedin.com/company/nitda-nigeria" target='_blank'><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.youtube.com/@nitdanigeria" target='_blank'><i class="fa-brands fa-youtube"></i></a>
                  </div>

                </div>
                 <div>
                            <h3 class="fs-20">Contact Us</h3>
                             ‪+234 818 537 9364<br>
                           mabiola@nitda.gov.ng<br>
                            stephanie.adebayo@brevityanderson.com<br>
                          Paul.kolo@brevityanderson.com


                        </div>
              </div>
            </div>
          </div>
            
        </div> 
  
      
  
  
  
  		<!--<footer class="text-light section-dark">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-12">
                        <div class="d-lg-flex align-items-center justify-content-between text-center">
                            <div>
                                <h3 class="fs-20">Address</h3>
                                Digital Nigeria Conference <br>
                                Abuja, FCT, Nigeria
                            </div>
                            <div>
                                <img src="{{ asset("/landing/images/logo.png") }}" class="w-150px" alt=""><br>
                                <div class="social-icons mb-sm-30 mt-4">
                                    <a href="https://www.facebook.com/DigitalNigeria/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a href="https://x.com/DigitalNigeria1" target='_blank'><i class="fa-brands fa-twitter"></i></a>
                                    <a href="https://www.linkedin.com/company/nitda-nigeria" target='_blank'><i class="fa-brands fa-linkedin"></i></a>
                                    <a href="https://www.youtube.com/@nitdanigeria" target='_blank'><i class="fa-brands fa-youtube"></i></a>
                                </div>

                            </div>
                            <div>
                                <h3 class="fs-20">Contact Us</h3>
                                 ‪+234 818 537 9364<br>
                                stephanie.adebayo@brevityanderson.com<br>
                              Paul.kolo@brevityanderson.com


                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="subfooter">
                <div class="container">
                    <div class="row">
                        <div class="col text-center small text-muted">
                            &copy; 2025 Digital Nigeria Conference. All Rights Reserved.
                        </div>
                    </div>
                </div>
            </div>
        </footer>-->
  
    </section>
  
  
   <div class="floating-menu">
        <button id="menuToggle" class="btn shadow-lg d-flex align-items-center justify-content-between"
            style="background-color: #024d2ee8; color: #fff; width: 85px; height: 50px; border-radius: 8px; padding: 0 10px;">
            <span>Tracks</span>
            <span id="menuArrow" style="display:inline-block; transition: transform 0.3s;"><i class='fas fa-caret-down'></i></span>
        </button>

        <!-- Hidden Menu -->
        <ul id="menuList" class="menu-list list-unstyled text-center">
            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/7" 
                   class="menu-item menu-item-track text-white" 
                   data-title="EduTech and the Future of E-Learning">Track 7</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/6" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Digital Trade and the Promise of AfCFTA">Track 6</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/5" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Digital Innovation & Entrepreneurship">Track 5</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/4" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Blockchain, Digital Currency & Web3">Track 4</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/3" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Cyber Security">Track 3</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/2" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Artificial Intelligence">Track 2</a></li>

            <li><a href="https://digitalnigeria.gov.ng/tracks-focus-area/1" 
                   class="menu-item menu-item-track text-white" 
                   data-title="Fiber Optics & Digital Infrastructure">Track 1</a></li>
        </ul>

    </div>

    <style>
        .floating-menu {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }

        .menu-list {
            position: absolute;
            bottom: 60px;
            right: 0;
            padding: 0;
            margin: 0;
            list-style: none;
            pointer-events: none;
        }

        .menu-item-track {
            display: block;
            padding: 8px 15px;
            margin: 3px 0;
            width: 100px;
            text-decoration: none;
            color: #fff;
            background-color: #024d2ee8;
            border-radius: 8px;
            opacity: 0;
            transform: translateY(20px);
        }
      
      
      .menu-item-track {
    position: relative;
}

/* Tooltip bubble */
.menu-item-track::before {
    content: attr(data-title);
    position: absolute;
    right: 110%; /* bubble on the left */
    top: 50%;
    transform: translateY(-50%);
    background: #024d2ee8;
    color: #fff !important;
    padding: 6px 10px;
    border-radius: 6px;
    white-space: nowrap;
    font-size: 13px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

/* Little arrow on bubble */
.menu-item-track::after {
    content: '';
    position: absolute;
    right: 100%;
    top: 50%;
    transform: translateY(-50%);
    border-width: 6px;
    border-style: solid;
    border-color: transparent #024d2ee8 transparent transparent;
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* Show tooltip on hover */
.menu-item-track:hover::before,
.menu-item-track:hover::after {
    opacity: 1;
    transform: translateY(-50%) translateX(-5px);
}

    </style>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        const toggleBtn = document.getElementById("menuToggle");
        const menuList = document.getElementById("menuList");
        const items = Array.from(menuList.querySelectorAll(".menu-item"));
        const arrow = document.getElementById("menuArrow");

        let isOpen = false;
        let tl = gsap.timeline({ paused: true });

        // Animate from Track 1 → Track 7
        tl.to(items.reverse(), {
            opacity: 1,
            y: 0,
            duration: 0.3,
            stagger: 0.1,
            ease: "power2.out",
            pointerEvents: "auto"
        });

        toggleBtn.addEventListener("click", () => {
            if (isOpen) {
                tl.reverse(); // close
                arrow.style.transform = "rotate(0deg)"; // arrow down
            } else {
                tl.play(); // open
                arrow.style.transform = "rotate(180deg)"; // arrow up
            }
            isOpen = !isOpen;
        });

        // Optional: close menu if clicked outside
        document.addEventListener("click", (e) => {
            if (!e.target.closest(".floating-menu") && isOpen) {
                tl.reverse();
                arrow.style.transform = "rotate(0deg)";
                isOpen = false;
            }
        });
    </script>
  <div class="subfooter" style="background-color:#042729;">
                <div class="container">
                    <div class="row">
                        <div class="col text-center small text-muted">
                            &copy; 2025 Digital Nigeria Conference. All Rights Reserved.
                        </div>
                    </div>
                </div>
            </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  
    <script>
        var mobile_menus = $('#menuContent').html();
        $('.mobile-menu').html(mobile_menus);

        $('.more-ctrl').click(function() {
            $('.mobile-menu').toggleClass('active');
        });

        $('.backBtn').click(function(e) {
            e.preventDefault();
            window.history.back();
        });
        
      	$("a[href^='#']").on('click', function(e) {
          e.preventDefault();

          var target = this.hash;
          var $target = $(target);

          $('html, body').animate({
            scrollTop: $target.offset().top
          }, 800, 'swing');
        });
    </script>

<!-- WOW.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script>
  new WOW().init();
</script>

    @yield('local_js')
</body>

</html>
