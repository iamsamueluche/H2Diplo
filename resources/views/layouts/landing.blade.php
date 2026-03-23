<!DOCTYPE html>
<html lang="en">

<head>
    <title>Digital Nigeria International Conference</title>
    <link rel="icon" href="{{ asset("/landing/images/icon.webp") }}" type="image/gif" sizes="coun6x16">
    <meta content="text/html;charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Digital Nigeria" name="description">
    <meta content="" name="keywords">
    <meta content="" name="author">
      <link rel="shortcut icon" href="{{ asset('digital/assets/img/favicon.png') }}" type="image/x-icon">
    <!-- CSS Files
    ================================================== -->
    <link href="{{ asset("/landing/css/bootstrap.min.css") }}" rel="stylesheet" type="text/css" id="bootstrap">
    <link href="{{ asset("/landing/css/vendors.css") }}" rel="stylesheet" type="text/css">
    <link href="{{ asset("/landing/css/style.css") }}" rel="stylesheet" type="text/css">
    <!-- color scheme -->
    <link id="colors" href="{{ asset("/landing/css/colors/scheme-01.css") }}" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Righteous&family=Roboto:ital,wght@0,100..900;1,100..900&family=Russo+One&display=swap"
        rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@100..900&display=swap" rel="stylesheet">
    <style>
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        body,
        span,
        div {
            font-family: "Lexend Deca", sans-serif;
        }
    </style>
  
   <style>
     .btn-main {
       border-radius: 8px !important;
       background: #00823b !important;
       color: white !important;
       /* padding: 10px !important; */
       display: flex !important;
       font-size: 14px !important;
       font-weight: 400 !important;
       letter-spacing: 0.065rem !important;

       max-width: fit-content !important;
       
       text-transform: uppercase;
       transition: 0.25s ease !important;
       width: auto;
       padding:10px 20px !important;

       
     }
     
       
   

     .btn-line {
       background: none !important;
       color: white !important;
     }
     
     .btn-line:hover {
      
       border: 1px solid white !important;
     }

     header div#logo {
       /* padding-top: 40px; */
     }
  </style>
  
     <!-- Typing Effect Script -->
      <style>
        /* Cursor styling */
#typing-text::after {
    content: '|';
    animation: blink 1s infinite;
    margin-left: 2px;
    color: #ffffff; /* adjust cursor color */
}

@keyframes blink {
    0%, 50%, 100% { opacity: 1; }
    25%, 75% { opacity: 0; }
}

/* Hero heading adjustments */
#section-hero h1 {
    white-space: normal;  /* allow text wrapping */
    word-break: break-word;
}

/* Typing text adjustments */
#typing-text {
    white-space: normal;  /* wrap instead of overflow */
    word-break: break-word;
}
#section-hero {
  padding-top: 100px !important; /* pushes content down to avoid navbar overlap */
}


/* Partners logo sizing */
#section-hero .partners-logo {
    max-height: 70px;
    width: auto;
}

@media (max-width: 767px) {
    #section-hero .partners-logo {
        max-height: 70px; /* shrink logos on mobile */
    }
}
        
.divider-vertical {
    width: 1px;
    height: 70px;
    background-color: white;
    align-self: end; 
}


/* Fix hero headings on mobile */
@media (max-width: 767px) {
    #section-hero {
        padding-top: 100px !important; /* pushes content down to avoid navbar overlap */
    }

    #section-hero h1 {
        font-size: 7vw !important; /* smaller but responsive */
        line-height: 1.2;
    }

    #typing-text {
        font-size: 5vw !important; /* smaller typing text */
        line-height: 1.3;
    }
}

/* Date & Location styles */
#section-hero .event-info {
    display: flex;
    /* align-items: center; */
    flex-wrap: wrap;
    margin-bottom: 1rem;
}

#section-hero .event-info h4 {
    font-size: 1.4rem;  /* desktop size */
    font-weight: 500;
    white-space: normal;
    word-break: break-word;
}

/* Tablet adjustments */
@media (max-width: 991px) {
    #section-hero .event-info h4 {
        font-size: 1.1rem !important;
    }
     #section-hero {
        padding-top: 100px !important; /* pushes content down to avoid navbar overlap */
    }
}

/* Mobile adjustments */
@media (max-width: 767px) {
    #section-hero .event-info {
        flex-direction: column !important; /* stack icon & text */
        align-items: center !important;
        text-align: center !important;
    }

    #section-hero .event-info h4 {
        font-size: 4.5vw !important; /* scales with width */
        line-height: 1.3 !important;
    }

    #section-hero .event-info i {
        margin-bottom: 6px !important;
        margin-right: 0 !important;
    }
}

      </style>
  
  
        <style>
            /* #section-why-attend {
                padding: 0px 0 100px 0;
            } */
            section {
                padding: 10px 0 10px 0;
            }
        </style>

  
   <style>
            :root {
                --primary-tech: #004e2e;
                --primary-glow: #007a49;
                --tech-dark: #0a0a16;
                --tech-darker: #050510;
            }

            /* body {
            background-color: #121228;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        } */

            .tech-section {
                background: linear-gradient(135deg, var(--tech-darker) 0%, var(--tech-dark) 10%);
                padding: 5rem 0;
                position: relative;
                overflow: hidden;
            }

            .tech-bg {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background:
                    radial-gradient(circle at 20% 30%, rgba(0, 78, 46, 0.15) 0%, transparent 40%),
                    radial-gradient(circle at 80% 70%, rgba(0, 78, 46, 0.1) 0%, transparent 40%);
                z-index: 1;
            }

            .tech-grid {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image:
                    linear-gradient(rgba(0, 78, 46, 0.1) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(0, 78, 46, 0.1) 1px, transparent 1px);
                background-size: 30px 30px;
                z-index: 1;
                opacity: 0.3;
            }

            .section-header {
                position: relative;
                z-index: 3;
            }

            .tech-subtitle {
                color: var(--primary-tech);
                font-size: 0.9rem;
                letter-spacing: 3px;
                font-weight: 600;
                text-transform: uppercase;
                margin-bottom: 1rem;
            }

            /* .tech-title {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1.5rem;
                background: linear-gradient(90deg, #fff, #aaffdd);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            } */

            .tech-description {
                color: #aab8c2;
                font-size: 1.1rem;
                max-width: 600px;
                margin: 0 auto 2rem;
            }

            .speaker-card {
                background: rgba(10, 15, 25, 0.7);
                border-radius: 8px;
                overflow: hidden;
                transition: all 0.3s ease;
                border: 1px solid rgba(0, 78, 46, 0.3);
                height: 100%;
                position: relative;
                z-index: 2;
            }

            .speaker-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 78, 46, 0.4);
                /* border-color: var(--primary-tech); */
            }

            .speaker-img-container {
                position: relative;
                overflow: hidden;
                height: 250px;
            }

            .speaker-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: top;
                transition: transform 0.5s ease;
            }

            .speaker-card:hover .speaker-img {
                transform: scale(1.05);
            }

            .speaker-overlay {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                background: linear-gradient(transparent, rgba(0, 78, 46, 0.66));
                height: 50%;
                opacity: 0.8;
            }

            .speaker-tag {
                position: absolute;
                top: 15px;
                right: 15px;
                background: var(--primary-tech);
                color: white;
                padding: 4px 10px;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .speaker-content {
                padding: 1.2rem;
            }

            .speaker-name {
                font-size: 1.15rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .speaker-role {
                /* color: var(--primary-tech); */
                font-weight: 600;
                margin-bottom: 1rem;
                font-size: 0.9rem;
            }

            .speaker-bio {
                color: #aab8c2;
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }

            .speaker-social {
                display: flex;
                gap: 12px;
            }

            .speaker-social a {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: rgba(0, 78, 46, 0.2);
                color: #fff;
                transition: all 0.3s ease;
            }

            .speaker-social a:hover {
                background: var(--primary-tech);
                transform: translateY(-2px);
            }

            .view-all-btn {
                background: linear-gradient(90deg, var(--primary-tech), var(--primary-glow));
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 30px;
                font-weight: 600;
                letter-spacing: 1px;
                margin-top: 3rem;
                position: relative;
                z-index: 2;
                transition: all 0.3s ease;
            }

            .view-all-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0, 78, 46, 0.4);
            }

            @media (max-width: 768px) {
                .tech-title {
                    font-size: 2rem;
                }

                .speaker-img-container {
                    height: 200px;
                }
            }
        </style>
  <style>
                        .fa-brand-item {
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            height: 120px;
                            /* same height for all containers */
                            padding: 15px;
                            /* consistent padding */
                            border: 1px solid #eee;
                            /* optional: for clean alignment */
                            background: #fff;
                            /* optional: keep logos neat */
                            border-radius: 8px;
                            /* optional: rounded look */
                        }

                        .fa-brand-item img {
                            max-height: 80px;
                            /* consistent logo height */
                            max-width: 100%;
                            /* prevents overflow */
                            object-fit: contain;
                            /* keeps aspect ratio */
                        }
                    </style>


</head>

<body class="dark-scheme">

    <div id="wrapper">

        <div class="float-text show-on-scroll">
            <span><a href="{{ url("#") }}">Scroll to top</a></span>
        </div>
        <div class="scrollbar-v show-on-scroll"></div>

        <!-- page preloader begin -->
        <div id="de-loader"></div>
        <!-- page preloader close -->

       @include('layouts.partials.header')

       
       @yield('content')
  

      </div>

     @include('layouts.partials.footer')
    <!-- footer end -->
        <script>
            const phrases = [
                "Step into the future of digital innovation.",
                "Join leading technologists and visionaries.",
                "Explore AI and cutting-edge technologies."
            ];

            let currentPhrase = 0, charIndex = 0;
            const typingSpeed = 50;
            const delayBetween = 2000;

            function type() {
                const textEl = document.getElementById('typing-text');
                if (charIndex < phrases[currentPhrase].length) {
                    textEl.textContent = phrases[currentPhrase].substring(0, charIndex + 1);
                    charIndex++;
                    setTimeout(type, typingSpeed);
                } else {
                    setTimeout(erase, delayBetween);
                }
            }

            function erase() {
                const textEl = document.getElementById('typing-text');
                if (charIndex > 0) {
                    textEl.textContent = phrases[currentPhrase].substring(0, charIndex - 1);
                    charIndex--;
                    setTimeout(erase, typingSpeed / 2);
                } else {
                    currentPhrase = (currentPhrase + 1) % phrases.length;
                    setTimeout(type, typingSpeed);
                }
            }

            document.addEventListener("DOMContentLoaded", type);
        </script>

    <!-- Javascript Files
    ================================================== -->
    <script src="{{ asset("/landing/js/vendors.js") }}"></script>
    <script src="{{ asset("/landing/js/designesia.js") }}"></script>
    <script src="{{ asset("/landing/js/countdown-custom.js") }}"></script>
    <script src="{{ asset("/landing/js/custom-marquee.js") }}"></script>
  

</body>

</html>