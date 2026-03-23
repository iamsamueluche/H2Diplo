@extends('giz.layouts.app')
@section('content')
 <style>
       .success-container {
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            padding: 40px;
            border-radius: 10px;
        
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: bounce 1s;
        }

        .success-icon i {
            color: white;
            font-size: 50px;
        }

        .success-title {
            font-size: 2.5rem;
            color: #198754;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .success-message {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-success-page {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-back-to-register {
            background: #1e6944;
            color: white;
            border: 2px solid #1e6944;
        }

        .btn-back-to-register:hover {
            background: #1e6944;
            border-color: #1e6944;
            color: white;
            transform: translateY(-2px);
        }

        .btn-back-to-home {
            background: white;
            color: #1e6944;
            border: 2px solid #1e6944;
        }

        .btn-back-to-home:hover {
            background: #f8f9fa;
            color: #17893f;
            transform: translateY(-2px);
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-20px);}
            60% {transform: translateY(-10px);}
        }

        /* Existing styles from your template */
        .td-hero-3-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.736);
            z-index: 1;
        }

        .td-breadcrumb-area {
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .td-breadcrumb-area .container,
        .td-breadcrumb-title-wrap {
            position: relative;
            z-index: 2;
        }

        .td-section-title {
            font-size: 2.75rem;
            line-height: 1.2;
            font-weight: 700;
            background: linear-gradient(to right, #17893f, #1e6944);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1.5rem !important;
        }
    </style>
        <div class="page-content" style="max-width: 100%;">
            <br><br>
            <div class="success-container ">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="success-title">Registration Complete!</h1>
                <p class="success-message">
                    Thank you for registering. Your registration has been successfully submitted. 
                    You will receive a confirmation email shortly with further details. 
                    If you don’t see the email in your inbox, please check your Spam or Junk folder.
                </p>

                <div class="button-group d-flex justify-content-center">
                   <a href="{{url('/')}}" class="i-button" >
                       <i class="fas fa-home mr-2"></i> Go Home
                    </a>
                 
                </div>
            </div>
        </div>

@endsection