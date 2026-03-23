@extends('giz.layouts.app')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        /* Enhanced Banner Styling */
        .registration-banner {
            background: linear-gradient(135deg,
                    rgb(99, 142, 81) 0%,
                    rgb(157, 188, 118) 100%);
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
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
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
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
        .close,
        .close2 {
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

        .close::before,
        .close2::before {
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

        .close:hover,
        .close2:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: rotate(90deg) scale(1.1);
            color: red;
        }

        .close:hover::before,
        .close2:hover::before {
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

            .close,
            .close2 {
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

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }
         select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232c3e50' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 16px !important;
            background: #fafbfc !important;
        }
    </style>
@endsection

@section('content')
    <!-- Enhanced Banner Section -->
    <div class="registration-banner">
        <div class="container">
            <div class="banner-content">

                <div class="event-badge floating">
                    💬 We Value Your Voice
                </div>

                <h1 class="event-title">
                    Share Your Feedback<br>
                    <span
                        style="font-size: 2.2rem; background: linear-gradient(45deg, #1b4721ff, #26570eff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Help Us Improve Your Experience
                    </span>
                </h1>

                <p class="event-subtitle">
                    Your insights guide our growth — please take a moment to tell us what we're doing right and where we can
                    improve.
                </p>

            </div>
        </div>
    </div>


    <section class="space-top space-extra-bottom">
        @include('components.policy')
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-10 mx-auto my-5">
                    <div class="title-area text-center">
                        <div class="subtitle-container">
                            <span class="sec-subtitle2 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                                GIZ MasterClass Feedback
                            </span>
                        </div>
                        <h3 class="sec-title wow animate__animated animate__fadeInUp" data-wow-delay="0.3s"></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 mx-auto">
                    <div class="auth-style wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert">
                                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show text-center mt-3" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif


                        <form id="form" class="auth-form style2" role="form"
                            action="{{ route('giz_feedback_store') }}" method="POST">
                            {{ csrf_field() }}

                            <div class="row mt-3">
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label"><span class="required_txt">*</span> Full Name</label>
                                    <input type="text" required placeholder="Full Name" name="fullname"
                                        class="form-control">
                                </div>
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label"> <span class="required_txt">*</span>Email Address</label>
                                    <input type="text" required placeholder="Email Address" name="email"
                                        class="form-control">
                                </div>
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label"><span class="required_txt">*</span> Nationality</label>
                                    <select name="nationality" class="form-control" required>
                                        <option value="">Select Nationality</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="Brunei">Brunei</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cabo Verde">Cabo Verde</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Central African Republic">Central African Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo (Brazzaville)">Congo (Brazzaville)</option>
                                        <option value="Congo (Kinshasa)">Congo (Kinshasa)</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Eswatini">Eswatini</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-Bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Laos">Laos</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libya">Libya</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Moldova">Moldova</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>

                                        <option value="North Korea">North Korea</option>
                                        <option value="North Macedonia">North Macedonia</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russia">Russia</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                        <option value="Saint Lucia">Saint Lucia</option>
                                        <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines
                                        </option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Korea">South Korea</option>
                                        <option value="South Sudan">South Sudan</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syria">Syria</option>
                                        <option value="Taiwan">Taiwan</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania">Tanzania</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Vatican City">Vatican City</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Vietnam">Vietnam</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label"><span class="required_txt">*</span>Location/City or
                                        Residence</label>
                                    <input type="text" required name="location"
                                        placeholder="Location/City or Residence" class="form-control">
                                </div>



                                <!-- Category of Participant -->
                                <div class="form-group col-12 mb-3">
                                    <label class="auth-label"><span class="required_txt">*</span> Category of
                                        Participant</label>
                                    <select class="form-control" name="participant_category" required>
                                        <option value="">Select Category</option>
                                        <option value="vip">VIP</option>
                                        <option value="speaker">Speaker / Panelist</option>
                                        <option value="delegate">Delegate / Guest / Visitors</option>
                                        <option value="exhibitor">Exhibitor / Partner</option>
                                        <option value="volunteer">Volunteer / Staff</option>
                                    </select>
                                </div>

                                <!-- Overall Experience -->
                                <div class="form-group col-md-12 mb-3">
                                    <label class="auth-label">
                                        <span class="required_txt">*</span>
                                        How would you rate your overall experience at GIZ MasterClass
                                    </label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @php
                                            $rates = [
                                                1 => 'Poor',
                                                2 => 'Fair',
                                                3 => 'Good',
                                                4 => 'Very Good',
                                                5 => 'Excellent',
                                            ];
                                        @endphp

                                        @foreach ($rates as $value => $label)
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="radio" name="overall_experience"
                                                    value="{{ $value }}" id="overall{{ $value }}">
                                                <label class="form-check-label" for="overall{{ $value }}">
                                                    {{ $value }} - {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>


                                <!-- Satisfaction Ratings -->
                                <div class="col-md-12">
                                    <label class="auth-label d-block mb-2">How satisfied were you with the
                                        following? <small class="text-muted">1 Poor – 5️ Excellent</small></label>
                                </div>
                                @php
                                    $ratings = [
                                        'registration_rating' => 'Registration & Check-in Process',
                                        'session_rating' => 'Session Content & Relevance',
                                        'speakers_rating' => 'Quality of Speakers & Panelists',
                                        'organization_rating' => 'Event Organization & Logistics',
                                        'hospitality_rating' => 'Hospitality ',
                                        'venue_rating' => 'Venue & Comfort',
                                        'networking_rating' => 'Networking Opportunities',
                                    ];
                                @endphp

                                <!-- Overall Experience -->



                                <!-- Satisfaction Ratings -->
                                @foreach ($ratings as $name => $label)
                                    <div class="form-group col-md-6 mb-3 d-inline-block align-top">
                                        <label class="auth-label">{{ $label }}</label>
                                        <div class="d-flex flex-wrap gap-1">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <div class="form-check me-2">
                                                    <input class="form-check-input" type="radio"
                                                        name="{{ $name }}" value="{{ $i }}"
                                                        id="{{ $name }}{{ $i }}">
                                                    <label class="form-check-label"
                                                        for="{{ $name }}{{ $i }}">{{ $i }}</label>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                @endforeach




                            </div>
                            <div class="row">

                                <!-- What did you enjoy most -->
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label">What did you enjoy most about the event?</label>
                                    <textarea style="height: 100px" class="form-control" name="enjoy_most" rows="3" placeholder="Your answer..."></textarea>
                                </div>

                                <!-- Areas of Improvement -->
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label">What areas can we improve on for next year?</label>
                                    <textarea style="height: 100px" class="form-control" name="improvement_areas" rows="3"
                                        placeholder="Your suggestions..."></textarea>
                                </div>

                                <!-- Future Participation -->
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label">Would you like to participate or partner with us in future
                                        editions?</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="future_participation"
                                                value="Yes" id="futureYes">
                                            <label class="form-check-label" for="futureYes">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="future_participation"
                                                value="No" id="futureNo">
                                            <label class="form-check-label" for="futureNo">No</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="future_participation"
                                                value="Maybe" id="futureMaybe">
                                            <label class="form-check-label" for="futureMaybe">Maybe</label>
                                        </div>
                                    </div>
                                </div>


                                <!-- Additional Comments -->
                                <div class="form-group col-md-6 mt-3">
                                    <label class="auth-label">Please Share any additional comments or suggestions :</label>
                                    <textarea style="height: 100px" class="form-control" name="additional_comments" rows="10"
                                        placeholder="Your comments..."></textarea>
                                </div>

                                <!-- Captcha -->
                                {{-- <div
                                    class="form-group col-md-12 mt-4{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                    <label class="auth-label">Captcha</label>
                                    {!! app('captcha')->display() !!}
                                    @if ($errors->has('g-recaptcha-response'))
                                        <span class="help-block text-danger">
                                            <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                        </span>
                                    @endif
                                </div> --}}

                                <!-- Buttons -->

                            </div>
                            <div class="d-flex justify-content-center mt-5 w-100" style="width: 100%">
                                <a href="{{ url('/') }}" class="vs-btn vs-btn-danger me-3 backBtn">Back</a>
                                <button type="submit" name="submit_feedback" class="vs-btn vs-btn-success"
                                    id="feedbackSubmitBtn">
                                    Submit Feedback
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form'); // change if your form has a specific ID

            form.addEventListener('submit', function(e) {

                // List all rating field names here
                const ratingFields = [
                    'overall_experience',
                    'registration_rating',
                    'session_rating',
                    'speakers_rating',
                    'organization_rating',
                    'hospitality_rating',
                    'venue_rating',
                    'networking_rating',
                    'future_participation'
                ];

                // Loop through each rating group to check if one option is selected
                for (let name of ratingFields) {
                    const options = document.querySelectorAll(`input[name="${name}"]`);
                    const checked = Array.from(options).some(option => option.checked);

                    if (!checked) {
                        e.preventDefault(); // stop form submission
                        alert(`Please select an option for each rating`);

                        options[0].scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        return; // stop checking after the first missing field
                    }
                }
            });
        });
    </script>
@endsection
