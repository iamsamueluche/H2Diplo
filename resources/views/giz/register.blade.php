@extends('giz.layouts.app')

@section('css')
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
        /* background: ; */
        background-size: cover;
    }

    .banner-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
    }

    .event-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        font-weight: 500;
        letter-spacing: 1px;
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

    .event-subtitle {
        font-size: 1.3rem;
        opacity: 0.9;
        margin-bottom: 2rem;
        font-weight: 300;
        letter-spacing: 0.5px;
    }

    .banner-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 2rem;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        display: block;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Enhanced Form Styling */
    .auth-style {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
        padding: 3rem;
        margin-top: -50px;
        position: relative;
        z-index: 10;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
    }

    .auth-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.95rem;
    }

    /* Beautiful Dropdown Styling */
    .form-control {
        border: 2px solid #eef2f7;
        border-radius: 12px;
        width: 100%;
        padding: 0.85rem 1.2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
        background: #fafbfc;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232c3e50' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px;
    }

    .form-control:focus {
        border-color: #92c020;
        box-shadow: 0 0 0 4px rgba(147, 192, 32, 0.15);
        background: #fff;
        transform: translateY(-2px);
    }

    select.form-control {
        padding-right: 3rem;
    }

    /* Dropdown Option Styling */
    select.form-control option {
        padding: 0.75rem;
        font-size: 0.95rem;
    }

    select.form-control optgroup {
        font-weight: 600;
        color: #2c3e50;
        background: #f8f9fa;
        padding: 0.5rem;
    }

    select.form-control optgroup option {
        padding-left: 1.5rem;
        font-weight: normal;
        color: #495057;
    }

    .required_txt {
        color: #e74c3c;
    }

    .form-group {
        margin-bottom: 1.8rem;
    }

    /* Centered and Enhanced Subtitle Styling */
    .subtitle-container {
        position: relative;
        margin-bottom: 2rem;
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .sec-subtitle2 {
        color: #92c020;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 1.1rem;
        display: inline-block;
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #ffffffff, #ffffffff);
        border-radius: 50px;
        border: 2px solid #d7f099ff;
        position: relative;
        text-align: center;
        box-shadow: 0 4px 15px rgba(179, 225, 64, 0.1);
    }

    .sec-subtitle2::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -15px;
        width: 8px;
        height: 8px;
        background: #92c020;
        border-radius: 50%;
        transform: translateY(-50%);
    }

    .sec-subtitle2::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -15px;
        width: 8px;
        height: 8px;
        background: #92c020;
        border-radius: 50%;
        transform: translateY(-50%);
    }

    .sec-title {
        color: #2c3e50;
        font-weight: 700;
        font-size: 2.2rem;
        margin-top: 1rem;
        text-align: center;
    }

    /* Improved Button Styling with Better Spacing */
    .form-buttons {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .vs-btn {
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-size: 1rem;
        position: relative;
        overflow: hidden;
        min-width: 140px;
    }

    .vs-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }

    .vs-btn:hover::before {
        left: 100%;
    }

    .vs-btn-danger {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }

    .vs-btn-danger:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
    }

    .vs-btn-success {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
    }

    .vs-btn-success:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(46, 204, 113, 0.4);
    }

    .vs-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Enhanced World-Class Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
        margin: 2% auto;
        padding: 0;
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        width: 85%;
        max-width: 800px;
        animation: modalSlideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    @keyframes modalSlideIn {
        from { 
            transform: scale(0.8) translateY(-50px);
            opacity: 0;
        }
        to { 
            transform: scale(1) translateY(0);
            opacity: 1;
        }
    }

    /* Enhanced Modal Header */
    .modal-header {
        padding: 2rem 2.5rem;
        background: linear-gradient(135deg, #2c3e50, #3498db);
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        min-height: 80px;
    }

    .modal-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #e74c3c, #f39c12, #2ecc71, #3498db);
    }

    .modal-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 5%;
        width: 90%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
    }

    .modal-header h2 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .modal-header h2::before {
        font-size: 1.5rem;
    }

    /* Enhanced Close Button */
    .close, .close2 {
        color: #92c020;
        font-size: 1.8rem;
        font-weight: 300;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        line-height: 1;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        position: relative;
        overflow: hidden;
    }

    .close::before, .close2::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: scale(0);
        transition: transform 0.3s;
    }

    .close:hover, .close2:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
        transform: rotate(90deg) scale(1.1);
        color: red;
    }

    .close:hover::before, .close2:hover::before {
        transform: scale(1);
    }

    .modal-body {
        padding: 2.5rem;
        max-height: 70vh;
        overflow-y: auto;
        line-height: 1.7;
    }

    .modal-body::-webkit-scrollbar {
        width: 6px;
    }

    .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .modal-body::-webkit-scrollbar-thumb {
        background: #3498db;
        border-radius: 3px;
    }

    .modal-section {
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eef2f7;
    }

    .modal-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .modal-section h3 {
        color: #2c3e50;
        margin-top: 0;
        margin-bottom: 1rem;
        font-size: 1.3rem;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .modal-section h3::before {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #3498db;
        border-radius: 50%;
        margin-right: 12px;
    }

    .modal-section ul {
        padding-left: 1.5rem;
        margin-bottom: 1rem;
    }

    .modal-section li {
        margin-bottom: 0.5rem;
        position: relative;
    }

    .modal-section li::marker {
        color: #3498db;
    }

    .highlight-box {
        background: linear-gradient(135deg, #e3f2fd, #f0f4f8);
        border-left: 4px solid #3498db;
        padding: 1.5rem;
        border-radius: 0 12px 12px 0;
        margin: 1.5rem 0;
    }

    /* Form Checkbox Styling */
    .form-check {
        display: flex;
        align-items: flex-start;
    }

    .form-check-input {
        margin-top: 0.25rem;
        margin-right: 0.75rem;
        width: 1.2em;
        height: 1.2em;
    }

    .form-check-label {
        line-height: 1.5;
        font-size: 1rem;
    }

    .form-check-label a {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        border-bottom: 1px solid transparent;
        cursor: pointer;
    }

    .form-check-label a:hover {
        color: #2980b9;
        border-bottom-color: #2980b9;
    }

    /* Additional Participant Forms */
    .participant-form {
        border: 2px solid #eef2f7;
        border-radius: 16px;
        padding: 2rem;
        margin-top: 2rem;
        background: #fafbfc;
        transition: all 0.3s;
    }

    .participant-form:hover {
        border-color: #3498db;
        box-shadow: 0 5px 20px rgba(52, 152, 219, 0.1);
    }

    .participant-header {
        font-size: 1.3rem;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .participant-header::before {
        content: "👤";
        font-size: 1.5rem;
        margin-right: 0.75rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .event-title {
            font-size: 2rem;
        }
        
        .event-subtitle {
            font-size: 1.1rem;
        }
        
        .banner-stats {
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .auth-style {
            padding: 2rem;
            margin-top: -30px;
        }
        
        .modal-content {
            width: 95%;
            margin: 5% auto;
        }
        
        .modal-header {
            padding: 1.5rem;
            min-height: 70px;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-header h2 {
            font-size: 1.4rem;
        }

        .form-buttons {
            flex-direction: column;
            gap: 1rem;
        }

        .vs-btn {
            width: 100%;
        }

        .sec-subtitle2 {
            font-size: 0.9rem;
            padding: 0.6rem 1.5rem;
        }

        .sec-subtitle2::before,
        .sec-subtitle2::after {
            display: none;
        }

        .close, .close2 {
            width: 40px;
            height: 40px;
            font-size: 1.5rem;
        }
    }

    /* Error States */
    .is-invalid {
        border-color: #e74c3c !important;
        box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.15) !important;
    }

    .error-message {
        color: #e74c3c;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    /* Captcha Styling */
    .g-recaptcha {
        margin-bottom: 1rem;
        border-radius: 12px;
        overflow: hidden;
    }

    /* Floating Animation */
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .floating {
        animation: float 6s ease-in-out infinite;
    }
</style>
@endsection

@section('content')
    <!-- Enhanced Banner Section -->
    <div class="registration-banner">
        <div class="container">
            <div class="banner-content">
                <div class="event-badge floating">
                    📅 9-12 December, 2025 • Abuja, Nigeria
                </div>
                <h1 class="event-title">
                    Event Registration<br>
                    <span style="font-size: 2.2rem; background: linear-gradient(45deg, #1b4721ff, #26570eff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        German-Nigerian Hydrogen Symposium 2025
                    </span>
                </h1>
                <p class="event-subtitle">
                    Advancing H₂ Policy Implementation for Industrial Decarbonisation and Diversification
                </p>
                <div class="banner-stats">
                    <div class="stat-item">
                        <span class="stat-number">250+</span>
                        <span class="stat-label">Attendees</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">40+</span>
                        <span class="stat-label">Speakers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">150+</span>
                        <span class="stat-label">Industry Leaders</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">2</span>
                        <span class="stat-label">Days</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <section class="space-top space-extra-bottom">
        @include('components.policy')
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-10 mx-auto">
                    <div class="title-area text-center">
                        <div class="subtitle-container">
                            <span class="sec-subtitle2 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                                Complete Your Registration
                            </span>
                        </div>
                        <h3 class="sec-title wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">Complete Your Registration</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mx-auto">
                    <div class="auth-style wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                        <form class="auth-form style2" role="form" action="{{ route('profile_front') }}" method="POST" id="registrationForm">
                            {{ csrf_field() }}

                            <div class="row mt-3">
                                <input type="hidden" value="PARTICIPANT" name="type">

                                <!-- Organisation -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Organisation') }}</label>
                                    <input type="text" required id="organisation"
                                        placeholder="{{ __('Enter Your Organisation') }}" class="form-control"
                                        name="organisation">
                                </div>

                                <!-- Title -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Title') }}</label>
                                    <select class="form-control" name="title[]" required>
                                        <option value="">{{ __('Select Title') }}</option>
                                        <option>{{ __('Mrs') }}</option>
                                        <option>{{ __('Ms') }}</option>
                                        <option>{{ __('Mr') }}</option>
                                        <option>{{ __('Dr') }}</option>
                                        <option>{{ __('Professor') }}</option>
                                        <option>{{ __('Dame') }}</option>
                                        <option>{{ __('Sir') }}</option>
                                        <option>{{ __('Other') }}</option>
                                    </select>
                                </div>

                                <!-- First Name -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('First Name') }}</label>
                                    <input type="text" id="firstname" class="form-control" name="firstname[]"
                                        placeholder="{{ __('First Name') }}" required>
                                    <input type="hidden" name="twitter[]" value="NULL">
                                    <input type="hidden" name="facebook[]" value="NULL">
                                    <input type="hidden" name="linkedin[]" value="NULL">
                                    <input type="hidden" name="bio[]" value="NULL">
                                    <input type="hidden" name="abstractq[]" value="NULL" required>
                                </div>

                                <!-- Last Name -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Last Name') }}</label>
                                    <input type="text" id="lastname" class="form-control" name="lastname[]"
                                        placeholder="{{ __('Last Name') }}" required>
                                </div>

                                <!-- Email -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Email') }}</label>
                                    <input type="email" id="email" required class="form-control emailVerify"
                                        name="email[]" placeholder="{{ __('Email Address') }}">
                                </div>

                                <!-- Sector - RESTORED WITH BEAUTIFUL DESIGN -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Sector') }}</label>
                                    <select id="position" name="position[]" required class="form-control">
                                        <option value="">{{ __('Select Sector') }}</option>

                                        <optgroup label="{{ __('Primary Sector (Raw Materials)') }}">
                                            <option value="Agriculture">{{ __('Agriculture') }}</option>
                                            <option value="Forestry">{{ __('Forestry') }}</option>
                                            <option value="Fishing">{{ __('Fishing') }}</option>
                                            <option value="Mining">{{ __('Mining') }}</option>
                                            <option value="Oil and Gas">{{ __('Oil and Gas') }}</option>
                                            <option value="Livestock">{{ __('Livestock') }}</option>
                                        </optgroup>

                                        <optgroup label="{{ __('Secondary Sector (Manufacturing & Industry)') }}">
                                            <option value="Manufacturing">{{ __('Manufacturing') }}</option>
                                            <option value="Construction">{{ __('Construction') }}</option>
                                            <option value="Energy and Utilities">{{ __('Energy and Utilities') }}</option>
                                            <option value="Textiles and Apparel">{{ __('Textiles and Apparel') }}</option>
                                            <option value="Food Processing">{{ __('Food Processing') }}</option>
                                            <option value="Automobile Industry">{{ __('Automobile Industry') }}</option>
                                            <option value="Chemical Industry">{{ __('Chemical Industry') }}</option>
                                        </optgroup>

                                        <optgroup label="{{ __('Tertiary Sector (Services)') }}">
                                            <option value="Banking and Finance">{{ __('Banking and Finance') }}</option>
                                            <option value="Education">{{ __('Education') }}</option>
                                            <option value="Healthcare">{{ __('Healthcare') }}</option>
                                            <option value="Tourism and Hospitality">{{ __('Tourism and Hospitality') }}
                                            </option>
                                            <option value="Transportation and Logistics">
                                                {{ __('Transportation and Logistics') }}</option>
                                            <option value="Retail and Trade">{{ __('Retail and Trade') }}</option>
                                            <option value="Real Estate">{{ __('Real Estate') }}</option>
                                            <option value="Legal Services">{{ __('Legal Services') }}</option>
                                            <option value="Public Administration">{{ __('Public Administration') }}
                                            </option>
                                            <option value="Telecommunications">{{ __('Telecommunications') }}</option>
                                        </optgroup>

                                        <optgroup
                                            label="{{ __('Quaternary & Emerging Sectors (Innovation & Knowledge)') }}">
                                            <option value="Information and Communication Technology (ICT)">
                                                {{ __('Information and Communication Technology (ICT)') }}</option>
                                            <option value="Fintech">{{ __('Fintech') }}</option>
                                            <option value="Research and Development (R&D)">
                                                {{ __('Research and Development (R&D)') }}</option>
                                            <option value="Creative Industry">{{ __('Creative Industry') }}</option>
                                            <option value="Media and Entertainment">{{ __('Media and Entertainment') }}
                                            </option>
                                            <option value="Environmental Services and Renewable Energy">
                                                {{ __('Environmental Services and Renewable Energy') }}</option>
                                            <option value="Cybersecurity">{{ __('Cybersecurity') }}</option>
                                        </optgroup>
                                    </select>
                                </div>

                                <!-- Contact Number -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label"><span class="required_txt">*</span>
                                        {{ __('Contact Number') }}</label>
                                    <input type="text" id="contact" required class="form-control phoneCount"
                                        name="contactnumber[]" placeholder="{{ __('Enter Phone Number') }}">
                                </div>

                                <!-- Social Media Handles -->
                                <div class="form-group col-md-6">
                                    <label class="auth-label">{{ __('Twitter Handle') }}</label>
                                    <input class="form-control" name="twitter[]" type="text"
                                        placeholder="{{ __('Twitter URL') }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="auth-label">{{ __('LinkedIn Handle') }}</label>
                                    <input class="form-control" name="linkedin[]" type="text"
                                        placeholder="{{ __('LinkedIn URL') }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="auth-label">{{ __('Facebook Handle') }}</label>
                                    <input class="form-control" name="facebook[]" type="text"
                                        placeholder="{{ __('Facebook URL') }}">
                                </div>
                            </div>

                            <div id="newinputcontainer"></div>

                            <!-- Country -->
                            <div class="form-group mt-4">
                                <label class="auth-label"><span class="required_txt">*</span> {{ __('Country') }}</label>
                                <select id="country" name="location" required class="form-control selectCountri">
                                    <option>{{ __('Select country') }}</option>
                                </select>
                            </div>

                            <!-- Terms and Policies -->
                            <div class="form-group mt-3">
                                <div class="form-check">
                                    <input id="checkbox" type="checkbox" class="form-check-input" required>
                                    <label for="checkbox" class="form-check-label">
                                        {{ __('I agree to the') }} <a href="#" id="myBtn">{{ __('Privacy Policy') }}</a>
                                        {{ __('and') }} <a href="#" id="myBtn2">{{ __('Cancellation Policy') }}</a>.
                                    </label>
                                </div>
                            </div>

                            <!-- Captcha -->
                            <!-- <div class="form-group mt-4{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                <label class="auth-label">{{ __('Captcha') }}</label>
                                {!! app('captcha')->display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block text-danger">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
                            </div> -->

                            <!-- Improved Buttons with Better Spacing -->
                            <div class="form-buttons">
                                <a href="{{ url('/') }}" class="vs-btn vs-btn-danger backBtn">
                                    ← {{ __('Back') }}
                                </a>
                                <button type="submit" name="front" class="vs-btn vs-btn-success" id="registerFormBtn">
                                    {{ __('Next') }} →
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced World-Class Privacy Policy Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🔒 Privacy Policy</h2>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-section">
                    <h3>Your Privacy Matters</h3>
                    <p>We are committed to protecting your personal information and your right to privacy. This policy explains how we collect, use, and safeguard your information when you register for the German-Nigerian Hydrogen Symposium.</p>
                </div>

                <div class="modal-section">
                    <h3>Information We Collect</h3>
                    <p>We collect information that you provide directly to us when you:</p>
                    <ul>
                        <li>Register for the event and create an account</li>
                        <li>Complete your participant profile information</li>
                        <li>Contact our support team for assistance</li>
                        <li>Participate in event activities and sessions</li>
                        <li>Subscribe to our newsletters and updates</li>
                    </ul>
                </div>

                <div class="modal-section">
                    <h3>How We Use Your Information</h3>
                    <p>Your information helps us provide you with the best possible event experience:</p>
                    <ul>
                        <li>Process your registration and manage your participation</li>
                        <li>Create your event badge and profile</li>
                        <li>Send important event updates and schedule changes</li>
                        <li>Facilitate networking with other participants</li>
                        <li>Improve our events and services</li>
                        <li>Comply with legal obligations</li>
                    </ul>
                </div>

                <div class="modal-section">
                    <h3>Information Sharing & Disclosure</h3>
                    <p>We respect your privacy and do not sell your personal data. We may share information with:</p>
                    <ul>
                        <li>Event partners and sponsors (with your consent)</li>
                        <li>Service providers who assist with event operations</li>
                        <li>Legal authorities when required by law</li>
                    </ul>
                    <div class="highlight-box">
                        <strong>Note:</strong> Your basic profile (name, organization, position) may be visible to other participants in the event app for networking purposes. You can adjust these settings in your profile.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced World-Class Cancellation Policy Modal -->
    <div id="myModal2" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📋 Cancellation Policy</h2>
                <span class="close2">&times;</span>
            </div>
            <div class="modal-body">
                <div class="modal-section">
                    <h3>Cancellation Policy Overview</h3>
                    <p>We understand that plans can change. This policy outlines the terms and conditions for registration cancellations and refunds for the German-Nigerian Hydrogen Symposium.</p>
                </div>

                <div class="modal-section">
                    <h3>Cancellation by Participant</h3>
                    <p>If you need to cancel your registration, please notify us in writing via email. Refunds are processed based on the following timeline:</p>
                    <ul>
                        <li><strong>60+ days before event:</strong> Full refund minus 5% administrative fee</li>
                        <li><strong>30-59 days before event:</strong> 75% refund of registration fee</li>
                        <li><strong>15-29 days before event:</strong> 50% refund of registration fee</li>
                        <li><strong>8-14 days before event:</strong> 25% refund of registration fee</li>
                        <li><strong>Less than 7 days before event:</strong> No refund available</li>
                    </ul>
                    <div class="highlight-box">
                        <strong>Important:</strong> All cancellation requests must be sent to chiamaka.ezennaya@giz.de with your registration details. Refunds are processed within 14 business days.
                    </div>
                </div>

                <div class="modal-section">
                    <h3>Cancellation by Organizer</h3>
                    <p>In the unlikely event that we need to cancel or postpone the German-Nigerian Hydrogen Symposium:</p>
                    <ul>
                        <li>You will receive a full refund of your registration fee</li>
                        <li>We will notify all participants immediately via email and SMS</li>
                        <li>Alternative dates or virtual participation options will be offered</li>
                        <li>We are not liable for travel or accommodation expenses</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    $(document).ready(function() {
        // Form validation and submission
        $('#registerFormBtn').on('click', function(e) {
            const btn = $(this);
            const form = btn.closest('form');
            let valid = true;

            // Check regular required fields
            form.find('[required]').each(function() {
                const type = $(this).attr('type');

                // Handle checkbox separately
                if (type === 'checkbox') {
                    if (!$(this).is(':checked')) {
                        valid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                } else {
                    if (!$(this).val().trim()) {
                        valid = false;
                        $(this).addClass('is-invalid');
                    } else {
                        $(this).removeClass('is-invalid');
                    }
                }
            });

            // Check Google reCAPTCHA
            // if (typeof grecaptcha !== 'undefined') {
            //     const response = grecaptcha.getResponse();
            //     if (response.length === 0) {
            //         valid = false;
            //         $('.g-recaptcha').addClass('is-invalid');
            //         alert('Please complete the Captcha.');
            //     } else {
            //         $('.g-recaptcha').removeClass('is-invalid');
            //     }
            // }

            // If invalid, stop form submission
            if (!valid) {
                e.preventDefault();
                alert('Please fill all required fields and checkboxes.');
                return;
            }

            // If valid, disable button & show spinner
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-2" role="status"></span> Loading...');
            form.submit();
        });

        // Generate country options
        var countriesi = new Array(
            "Benin", "Burkina Faso", "Cabo Verde", "Cote d'Ivoire", "Gambia", "Ghana", 
            "Guinea", "Guinea-Bissau", "Liberia", "Mali", "Niger", "Nigeria", 
            "Senegal", "Sierra Leone", "Togo",
            "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica",
            "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan",
            "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize",
            "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil",
            "Brunei", "Bulgaria", "Burma", "Burundi", "Cambodia", "Cameroon", "Canada",
            "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros",
            "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica", "Croatia",
            "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica",
            "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador",
            "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France",
            "Gabon", "Georgia", "Germany", "Greece", "Greenland", "Grenada", "Guatemala",
            "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India",
            "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan",
            "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South",
            "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Libya",
            "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi",
            "Malaysia", "Maldives", "Malta", "Marshall Islands", "Mauritania", "Mauritius",
            "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Morocco", "Mozambique",
            "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua",
            "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru",
            "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda",
            "Samoa", "San Marino", "Sao Tome", "Saudi Arabia", "Serbia and Montenegro",
            "Seychelles", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia",
            "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden",
            "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Tonga",
            "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine",
            "United Arab Emirates", "United Kingdom", "United States", "Uruguay",
            "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
        );

        var selectore = document.getElementsByClassName("selectCountri");
        for (let u = 0; u < selectore.length; u++) {
            const element = selectore[u];
            for (var i = 0; i < countriesi.length; i++) {
                var option = document.createElement("option");
                var txt = document.createTextNode(countriesi[i]);
                option.appendChild(txt);
                option.setAttribute("value", countriesi[i]);
                element.insertBefore(option, element.lastChild);
            }
        }

        // Fixed Modal Functionality
        var modal = document.getElementById("myModal");
        var modal2 = document.getElementById("myModal2");
        var btn = document.getElementById("myBtn");
        var btn2 = document.getElementById("myBtn2");
        var span = document.getElementsByClassName("close")[0];
        var span2 = document.getElementsByClassName("close2")[0];

        // Privacy Policy Modal
        if (btn && modal && span) {
            btn.onclick = function(e) {
                e.preventDefault();
                modal.style.display = "block";
            }

            span.onclick = function() {
                modal.style.display = "none";
            }
        }

        // Cancellation Policy Modal
        if (btn2 && modal2 && span2) {
            btn2.onclick = function(e) {
                e.preventDefault();
                modal2.style.display = "block";
            }

            span2.onclick = function() {
                modal2.style.display = "none";
            }
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
            if (event.target == modal2) {
                modal2.style.display = "none";
            }
        }

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                if (modal) modal.style.display = "none";
                if (modal2) modal2.style.display = "none";
            }
        });

        // Generate additional participant forms
        function genLoopPass() {
            var MaxNo = 101;
            var text = '';
            var i = 1;
            while (i < MaxNo) {
                text += `<option value="${i}" >${i}</option>`;
                i++;
            }
            $('#experienceNo').html(text);
        }

        $('#experienceNo').on('change', function() {
            var noOfInp = ($(this).val()) - 1;
            var i = 0;
            var y = 2;
            var newInput = '';
            while (i < noOfInp) {
                newInput += `
                    <div class="participant-form">
                        <div class="participant-header">Participant ${y++}</div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> Title</label>
                                <select class="form-control" required name="title[]">
                                    <option value="">Select Title</option>
                                    <option>He</option>
                                    <option>Hon</option>
                                    <option>Engr</option>
                                    <option>Mrs</option>
                                    <option>Ms</option>
                                    <option>Mr</option>
                                    <option>Dr</option>
                                    <option>Professor</option>
                                    <option>Dame</option>
                                    <option>Sir</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> First Name</label>
                                <input type="text" required name="firstname[]" placeholder="First Name" class="form-control">
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> Last Name</label>
                                <input type="text" required name="lastname[]" placeholder="Last Name" class="form-control">
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> E-mail</label>
                                <input type="email" required name="email[]" placeholder="Email Address" class="form-control emailVerify">
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> Job Title</label>
                                <input type="text" required name="position[]" placeholder="Enter Job Title" class="form-control">
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label class="auth-label"><span class="required_txt">*</span> Contact Number</label>
                                <input type="text" required name="contactnumber[]" placeholder="Enter Phone Number" class="form-control phoneCount">
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label">Twitter Handle</label>
                                <input type="text" name="twitter[]" placeholder="@username" class="form-control">
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label">LinkedIn Handle</label>
                                <input type="text" name="linkedin[]" placeholder="LinkedIn URL" class="form-control">
                            </div>

                            <div class="form-group col-md-6">
                                <label class="auth-label">Facebook Handle</label>
                                <input type="text" name="facebook[]" placeholder="Facebook URL" class="form-control">
                            </div>
                        </div>
                    </div>
                `;
                i++;
            }

            $('#newinputcontainer').html(newInput);
        });

        // Initialize on page load
        genLoopPass();
    });
</script>
@endsection