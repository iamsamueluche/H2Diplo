<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Nigeria International Energy Summit 2025</title>
	<link rel="icon" href="{{ asset('brev2/favicon.png')}}" type="image/png" sizes="16x16">
    @include('includes2023.css')
	{!! NoCaptcha::renderJs() !!}
	<style>
	    .h6{
	        font-weight: bold;
	        letter-spacing: 1.5px;
	    }
	    .tacbox{
	        font-weight: bold !important;
	        letter-spacing: 1.5px;
	        margin-top: 20px;
	    }
	</style>
	@yield('local_css')
</head>
<body>
    @include('includes2023.topbar')
    @yield('header')
    @yield('content')
    @include('includes2023.footer')
</body>
@include('includes2023.script')
<script src="{{ asset('brev/js/jquery-3.3.1.min.js')}}"></script>
<script src="{{ asset('brev/js/jquery.steps.js')}}"></script>
<script src="{{ asset('brev/js/jquery-ui.min.js')}}"></script>
<script src="{{ asset('brev/js/main.js')}}"></script>
<script>
	$(window).on('scroll', function () {
		var scroll = $(window).scrollTop(),
		mainHeader = $('#topbar');
		// menubar switch/changes with scroll action
		if (scroll > 150) {
			mainHeader.addClass("fixed-top");
		} else {
			mainHeader.removeClass("fixed-top");
		}
	});
</script>
<script>
	var countries = new Array('Nigeria',"Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burma", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Greenland", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Mongolia", "Morocco", "Monaco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", " Sao Tome", "Saudi Arabia", "Senegal", "Serbia and Montenegro", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe");
	var selector = document.getElementsByClassName("selectCountry");
	for (let u = 0; u < selector.length; u++) {
		const element = selector[u];
		for (var i = 0; i < countries.length; i++) {
			var option = document.createElement("option"); 
			var txt = document.createTextNode(countries[i]);
			option.appendChild(txt);
			option.setAttribute("value",countries[i]);
			element.insertBefore(option,element.lastChild);
		}
	}
</script>
<script>
    var inputv = document.getElementsByClassName("phoneCount");
    
    for (let u = 0; u < inputv.length; u++) {
	    const cont_drop = inputv[u];
		window.intlTelInput(cont_drop, {
          utilsScript: "{{ asset('brev/build_no/js/utils.js') }}",
        });
	}
	
	$('#experienceNo').on('change',function(){
	    for (let u = 0; u < inputv.length; u++) {
		    const cont_drop = inputv[u];
    		window.intlTelInput(cont_drop, {
              utilsScript: "{{ asset('brev/build_no/js/utils.js') }}",
            });
    	}   
	})
    
</script>
@yield('local_script')
</html>