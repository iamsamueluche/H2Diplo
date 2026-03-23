@extends('giz.layouts.app')

@section('css')
<!-- Flipbook StyleSheets -->
<link href="{{ asset('dflip/css/dflip.min.css') }}" rel="stylesheet" type="text/css">

<style>
    /* Enhanced Banner Styling */
    .registration-banner {
        background: linear-gradient(
    135deg,
    rgb(99, 142, 81) 0%,
    rgb(157, 188, 118) 100%
  );
        padding: 4rem 0;
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
    }

    .registration-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url({{ asset('landing/assets/img/bg-slider-home2.svg') }});
        background-size: cover;
    }

    .banner-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
    }


    .event-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 1rem;
        line-height: 1.2;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        background: linear-gradient(45deg, #fff, #e3f2fd);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    
   

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .event-title {
            font-size: 2rem;
        }
        
    }

</style>
@endsection

@section('content')
    <!-- Enhanced Banner Section -->
    <div class="registration-banner">
        <div class="container">
            <div class="banner-content">     
                <h1 class="event-title">
                    Event Agenda
                </h1>   
            </div>
        </div>
    </div>

    <div class="container py-5">
    <!-- <h2 class="text-center mb-4">{{ $agenda->title ?? 'Conference Agenda' }}</h2> -->

    @if($agenda)
        <!--Embedded Usage--> 
        <div class="_df_book" source="{{ asset($agenda->pdf_path) }}"></div>

        <!--Button Lightbox Usage--> 
        <div class="_df_button" source="{{ asset($agenda->pdf_path) }}"> Intro Book</div>

        <div class="text-center mt-4">
            <a style="margin-top:30px" href="{{ asset($agenda->pdf_path) }}" class="btn btn-yellow" download>
                <i class="fa fa-download me-2"></i>Download PDF
            </a>
        </div>
    @else
        <p class="text-center text-muted">No agenda uploaded yet.</p>
    @endif
</div>
    
@endsection

@section('js')
<script src="{{ asset('dflip/js/libs/jquery.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('dflip/js/dflip.min.js') }}" type="text/javascript"></script>
@endsection
