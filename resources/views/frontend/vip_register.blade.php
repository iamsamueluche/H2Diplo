@extends('layouts.digital')

@section('content')
    <style>
        .card-parent {
            padding: 25px 13%;
        }

        .mode-card {
            background: #f1f1f1;
            padding: 30px 25px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, .2);
        }

        .form_title {
            text-align: center;
            font-size: 28px;
        }

        /* The Modal (background) */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 1;
            /* Sit on top */
            padding-top: 100px;
            /* Location of the box */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        .modal2 {
            display: none;
            position: fixed;
            z-index: 1;
            padding-top: 100px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
        }

        /* Modal Content */
        .modal-content {
            position: relative;
            font-size: 18px;
            background-color: #fefefe;
            margin: auto;
            padding: 0;
            border: 1px solid #888;
            width: 80%;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            -webkit-animation-name: animatetop;
            -webkit-animation-duration: 0.4s;
            animation-name: animatetop;
            animation-duration: 0.4s;
        }

        /* Add Animation */
        @-webkit-keyframes animatetop {
            from {
                top: -300px;
                opacity: 0
            }

            to {
                top: 0;
                opacity: 1
            }
        }

        @keyframes animatetop {
            from {
                top: -300px;
                opacity: 0
            }

            to {
                top: 0;
                opacity: 1
            }
        }



        /* The Close Button */
        .close {
            color: white;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        .close2 {
            color: white;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close2:hover,
        .close2:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        .modal-head {
            padding: 2px 16px;
            background-color: #5cb85c;
            color: white;
        }

        .modal-body {
            padding: 2px 16px;
            margin-bottom: 40px;
        }

        .modal-foot {
            padding: 2px 16px;
            background-color: #5cb85c;
            color: white;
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
        .form-control{
            box-shadow: none !important;
        }
        #myBtn, #myBtn2{
            text-decoration: underline !important
        }
    </style>
    <div class="page-content " style="max-width: 100%;">
        <div class="wizard-v6-content2 ">
            <div class="wizard-form mt-5">
                <h4 class="form_title">VIP Registration Form</h4>
                <div class="card-parent">
                    <div class="mode-card">
                        <div class="d-flex justify-content-center">
                            <form class="form-horizontal" role="form" action="{{ route('profile_front') }}" method="POST">
                                @csrf
                                <div class="col-sm-9 offset-lg-2"><br>

                                    <!--  <div class="row">
                                        <div class="col-sm-6 mt-3">
                                            <label for="email" class="h6"><span class="required_txt">*</span> Number
                                                of forms</label>
                                            <input type="hidden" value="VIP" name="type">
                                            <select class="form-control" name="experienceNo" id="experienceNo"
                                                required="">
                                                <option value="1">1</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 mt-3">
                                            <label for="email" class="h6"><span class="required_txt">*</span>
                                                Organisation</label>
                                            <input type="text" required="" id="organisation"
                                                class="form-control form-white" name="organisation">
                                        </div>
                                    </div>-->
                                    <div class="row" style="margin-top: 40px">
                                        <!--<div class="col-sm-12"><b>Qty 1</b></div>-->
                                      <input type="hidden" value="VIP" name="type">
                                        <div class="col-sm-6 mt-2">
                                            <label for="firstname" class="h6"><span class="required_txt">*</span>
                                                Title</label>
                                            <select class="form-control" required="" name="title[]">
                                                <option value="">Select title</option>
                                                <option>HE</option>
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

                                        <div class="col-sm-6 mt-2">
                                            <label for="firstname" class="h6"><span class="required_txt">*</span> First
                                                Name</label>
                                            <input type="text" required="" id="firstname"
                                                class="form-control form-white" name="firstname[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="lastname" class="h6"><span class="required_txt">*</span> Last
                                                Name</label>
                                            <input type="text" required="" id="lastname"
                                                class="form-control form-white" name="lastname[]">
                                        </div>
                                      <div class="col-sm-6 mt-2">
                                            <label for="email" class="h6"><span class="required_txt">*</span>
                                                Organisation</label>
                                            <input type="text" required="" id="organisation"
                                                class="form-control form-white" name="organisation">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6"><span class="required_txt">*</span> Job
                                                Title</label>
                                            <input type="text" required="" id="position"
                                                class="form-control form-white" name="position[]">
                                        </div>
                                      
                                        <div class="col-sm-6 mt-2">
                                            <label for="email" class="h6"><span class="required_txt">*</span>
                                                E-mail</label>
                                            <input type="email" required="" id="email"
                                                class="form-control form-white emailVerify" name="email[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6"><span class="required_txt">*</span> Contact
                                                Number</label>
                                            <input class="phoneCount form-control form-white" name="contactnumber[]"
                                                required="" type="tel">
                                        </div>

                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6">Twitter handle</label>
                                            <input class="form-control form-white" name="twitter[]" type="text">
                                        </div>

                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6">LinkedIn handle</label>
                                            <input class="form-control form-white" name="linkedin[]" type="text">
                                        </div>

                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6">Facebook handle</label>
                                            <input class=" form-control form-white" name="facebook[]" type="text">
                                            <input type="hidden" name="bio[]" value="NULL">
                                            <input type="hidden" name="abstractq[]" value="NULL">
                                        </div>


                                        <div class="col-sm-6 mt-3">

                                        </div>

                                    </div>

                                    <div id="newinputcontainer"></div>

                                    <div class="row">
                                        <div class="col-sm-12 mt-5">
                                            <label for="website" class="h6">Country</label>
                                            <select name="location" required class="form-control selectCountri">
                                                <option value="">Select Country</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 mt-5">
                                            <label for="website" class="h6">Cart Total (&#8358;)</label>
                                            <input class="form-control" disabled name="cart_cost" id="totalledCart"
                                                value="{{ $vip }}" />
                                        </div>

                                        <div class="col-sm-6 mt-5">
                                            <label for="website" class="h6">Payment Options</label>
                                            <select id="" name="bankk" required="" class="form-control">
                                                <option value="">--Select--</option>
                                                <option value="bank">Bank Transfer</option>
                                                <option value="card">Card Payment</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- new section -->
                                    <div class="tacbox mt-4">
                                        <input id="checkbox" type="checkbox" required>
                                        <label for="checkbox"> I agree to the <a href="#" id="myBtn">Privacy Policy</a> and <a href="#" id="myBtn2">Cancellation Policy</a>.</label>
                                    </div>

                                    <!--Captcha Session-->
                                    <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                        <br>
                                        <label class="col-md-4 control-label">Captcha</label>
                                        <div class="col-md-6">
                                            {!! app('captcha')->display() !!}
                                            @if ($errors->has('g-recaptcha-response'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <!--End Captcha Session-->
                                    @include('components.policy')
                                </div>
                                <div class="d-flex justify-content-center">
                                    <a href="#" class="btn btn-danger btn-lg mt-5 text-white mr-3 backBtn">Back</a>
                                    <button type="submit" name="front" class="btn btn-success btn-lg mt-5" id="registerForm">Next</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <br>
            </div>

        </div>
    </div>
@endsection
@section('local_js')
    <script>
        $(window).ready(function() {
            genLoopPass();
        });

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
                <div class="row" style="margin-top: 40px">
                    <div class="mt-2 col-sm-12"><b>Qty ${y++}</b></div>
                    <br/><br/>
                    <div class="col-sm-6 mt-2">
                        <label for="firstname" class="h6"><span class="required_txt">*</span>Job Title</label>
                        <select class="form-control" required="" name="title[]">
                            <option selected="" value=""></option>
                            <option>HE</option>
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

                    <div class="col-sm-6 mt-2">
                        <label for="firstname" class="h6"><span class="required_txt">*</span> First Name</label>
                        <input type="text" required="" id="firstname" class="form-control form-white"
                            name="firstname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="lastname" class="h6"><span class="required_txt">*</span> Last Name</label>
                        <input type="text" required="" class="form-control form-white"
                            name="lastname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Job title</label>
                        <input type="text" required="" id="position" class="form-control form-white"
                            name="position[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="email" class="h6"><span class="required_txt">*</span> E-mail</label>
                        <input type="email" required="" class="form-control form-white emailVerify" name="email[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Contact Number</label>
                        <input type="text" required="" class="phoneCount form-control form-white"
                            name="contactnumber[]">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Twitter handle</label>
                        <input class="form-control form-white" name="twitter[]" type="text">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">LinkedIn handle</label>
                        <input class="form-control form-white" name="linkedin[]" type="text">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Facebook handle</label>
                        <input class=" form-control form-white" name="facebook[]" type="text">
                    </div>
                    
                    <div class="col-sm-12 mt-5" style="background: #fff; border: solid #ccc 0.3px;padding: 10px">
                        <div class="tacbox d-flex" style="margin-top: 10px;margin-left: 15px">
                            <br><br>
                            <input class="checkbox1" type="checkbox" name="ncdmb[]" data-cost="450">
                            <label style="margin-top: -5px;margin-left: 15px;font-size: 15px">Nigeria Content Networking Drinks ($450 + VAT)</label>
                        </div>
                        <div class="tacbox d-flex" style="margin-top: 5px;margin-left: 15px"><br>
                            <br>
                            <input class="checkbox2" type="checkbox" name="nnpc[]" data-cost="500">
                            <label style="margin-top: -5px;margin-left: 15px;font-size: 15px">CEO & DIRECTOR level dinner ($500 + VAT)</label>
                        </div>
                        <div class="tacbox d-flex" style="margin-top: 5px;margin-left: 15px"><br>
                            <br>
                            <input class="checkbox3" type="checkbox" name="dpr[]" data-cost="500">
                            <label style="margin-top: -5px;margin-left: 15px;font-size: 15px">CEO & DIRECTOR level dinner ($500 + VAT)</label>
                        </div>
                    </div>
                </div>
            `;
                i++;
            }
            $('#newinputcontainer').html(newInput);
        });

        var modal = document.getElementById("myModal");

        // Get the button that opens the Privacy Policy modal
        var btn = document.getElementById("myBtn");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks the button, open the modal 
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }


        // Cancellation Policy
        // Get the modal for Privacy Policy
        var modal2 = document.getElementById("myModal2");

        // Get the button that opens the Privacy Policy modal
        var btn2 = document.getElementById("myBtn2");

        // // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close2")[0];

        // When the user clicks the button, open the modal 
        btn2.onclick = function() {
            modal2.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal2.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal2) {
                modal2.style.display = "none";
            }
        }
    </script>

    <script>
        var countriesi = new Array('Nigeria', "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica",
            "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain",
            "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia",
            "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burma", "Burundi",
            "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China",
            "Colombia", "Comoros", "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica",
            "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica",
            "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea",
            "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana",
            "Greece", "Greenland", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras",
            "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy",
            "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait",
            "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania",
            "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta",
            "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Mongolia", "Morocco",
            "Monaco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger",
            "Nigeria", "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines",
            "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", " Sao Tome",
            "Saudi Arabia", "Senegal", "Serbia and Montenegro", "Seychelles", "Sierra Leone", "Singapore", "Slovakia",
            "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname",
            "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo",
            "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine",
            "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela",
            "Vietnam", "Yemen", "Zambia", "Zimbabwe");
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
    </script>
    
    <script>
        function doalert(checkboxElem, vAl) {
            if (checkboxElem.checked) {

                var ff = document.getElementById('totalledCart').value;
                var qq = parseInt(ff) + parseInt(vAl);
                document.getElementById('totalledCart').value = qq;
            } else {
                var ff = document.getElementById('totalledCart').value;
                var qq = parseInt(ff - vAl);
                document.getElementById('totalledCart').value = qq;
            }
        }
    </script>
@endsection
