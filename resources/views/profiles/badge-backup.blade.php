<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brevity Anderson | Badge Design</title>
    <link rel="stylesheet" href="{{ asset('badge/pass.css') }}" id="cssfile">
    <!-- <link rel="stylesheet" href="pass2.css"> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        rel="stylesheet"
    />
    <style>
        body {
            font-family: "Poppins", sans-serif;
            user-select: none;
            -moz-user-select: none;
            -webkit-user-select: none;
            -ms-user-select: none;
        }

        html,
        body {
            height: 100%;
        }

        #body {
            padding-bottom: 100px;
            /* position: relative; */
        }

        #holder {
            height: 100%;
            position: relative;
            padding: 10px 30px;
            margin-top: 20px;
            font-family: "Gotham", Arial, sans-serif;
        }

        .postall{
            margin-top: 5px;
        }

        .cordros-logo-container {
           padding: 0px 0px;
        }

        .cordros-logo {
            height: 70px;
            width: 90%;
        }

        .attendee-info {
            padding: 0px 40px;
            position: absolute;
            top: 120px;
            left: 0px;
            right: 20px;
        }

        .enbolden {
            font-size: 35px;
            /* font-weight: 600; */
            color: #333;
            line-height: 0.9;
        }

        .company-label {
            font-size: 12px;
            color: #111111ff;
            font-weight: bold;
            letter-spacing: 0.5px;
            line-height: 2;
        }

        .company-small-name {
            font-size: 15px;
            color: #666;
            font-weight: 400;
            letter-spacing: 0.5px;
            font-family: "Gotham", Arial, sans-serif;
        }

        .king {
            /*margin-top: -45px !important;*/
        }

        .date-vertical {
            position: absolute;
            right: 30px;
            top: 15px;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-orientation: mixed;
            font-size: 14px;
            /* font-weight: bold; */
            color: #000000ff;
            letter-spacing: 3px;
            font-family: "Gotham", Arial, sans-serif;
        }

        .badge-type {
            position: absolute;
            right: 0px;
            top: 270px;
            background: #e91e63;
            color: white;
            padding: 6px 15px;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
        }


        .event-info {
            /* position: absolute; */
            margin-top: 225px;
            padding: 0px 0px;
            /* bottom: 15px;  */
            left: 20px;
            right: 20px;
            font-family: "Gotham", Arial, sans-serif;
        }

        .event-title {
            
            font-size: 25px;
            font-weight: 700;
            color: #333;
            line-height: 1;
        }
        .event-subtitle,
        .event-venue {
            display: inline-block; /* shrink to fit text */
            border-bottom: 2px solid #000; 
            padding-bottom: 2px;
        }

        .event-subtitle {
            font-size: 8px;
            font-weight: 600;
            color: #179e20ff;
            letter-spacing: 0.5px;
            line-height: 0.95;
        }

        .event-venue {
            font-size: 7.5px;
            color: #000;
            letter-spacing: 0.5px;
            padding-top: 6px;
        }

        .qr-code {
            position: absolute;
            top:360px;
            bottom: 10px;
            right: 15px;
            width: 100px;
            height: 100px;
            /* background: #333; */
            /* border-radius: 3px; */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #header {
            width: 100%;
        }

        .footer {
            top: 35;
            bottom: 0;
            height: 100px;
            left: 0;
            position: absolute;
            right: 0;
            overflow: auto;
        }

        
        .controller{
            height: 100%;
            width: 20%;
            background: #fff;
            position: fixed;
            top: 0px;
            left: -100%;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,.2);
            transition: all .8s ease;
        }
        .controller.active{
            left: 0px;
        }
        .cancel-ctrl{
            content: 'x';
            background: #000;
            height: 20px;
            width: 20px;
            color: #fff;
            padding: 5px 8px;
            margin-bottom: 10px;
            display: block;
            text-align: center;
            font-size: 20px;
            margin: auto;
            cursor: pointer;
        }
        .controller{
            padding: 10px;
        }
        .form-group{
            margin-top: 15px;
        }
        .form-group label{
            display: block;
        }
        .form-group input,.form-group select{
            width: 80%;
            margin-top: 3px;
            border: 1px #ccc solid;
            padding: 10px 5px;
            box-shadow: none !important;
            outline: none !important;
        }
        
        .next-badge,.prev-badge{
            text-decoration: none !important;
            color: #fff;
            background: green;
            border-radius: 800px;
            padding: 10px 20px;
            text-transform: uppercase;
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            position: fixed;
            bottom: 250px;
        }
        .next-badge{
            right: 220px;
        }
        .next-badge:hover{
            background-color: black;
            transition: background-color 0.8s ease;
        }
        .prev-badge{
            left: 220px;
        }
        .prev-badge:hover{
            background-color: black;
            transition: background-color 0.8s ease;
        } 
    </style>
    
<?php
function reSizeStr($str){
    if(strlen($str) > 22){
        return 27.5;
    }else if(strlen($str) > 17){
        return 32;
    }else if(strlen($str) > 10){
        return 32;
    }else{
        return 32;
    }
}

function returnColorCode($profile_type){
    $colors = [
        'SPEAKER' => '#a1a1a1',
        'VIP' => '#a1a1a1',
        'EXHIBITOR' => '#e3cb0e',
        'DELEGATE' => '#11803d',
        'PARTICIPANT' => '#11803d',
        'VISITOR' => '#ab5607',
        'TEAM' => '#3ca4c3',
        'MEDIA' => '#e3cb0e',
        'OFFICIAL' => '#11803d',
        'ORGANISER' => '#11803d',
        'STARTUP' => '#e3cb0e'
    ];

    if (array_key_exists($profile_type, $colors)) {
        return $colors[$profile_type];
    } else {
        return '#000000';
    }
}
?>
</head>

<body>
    @if(isset($next))
    <a href="{{ url('printBadge',$next) }}" class="next-badge"><i class="fa-solid fa-chevron-right"></i></a>
    @endif
    
    @if(isset($previous))
        <a href="{{ url('printBadge',$previous) }}" class="prev-badge"><i class="fa-solid fa-chevron-left"></i></a>
    @endif
    
    <div class="controller" id="controller">
        <span class="cancel-ctrl">&times;</span>
        
        <div class="form-group">
            <label>Change Name fontSize</label>
            <input value="<?php echo reSizeStr($profile->lastname); ?>" type="number" id="fontSizeChange" />
        </div>
        <div class="form-group">
            <label>Change Company fontSize</label>
            <input value="14" type="number" id="CNfontSizeChange" />
        </div>
        <div class="form-group">
            <label>Change Position fontSize</label>
            <input value="17" type="number" id="PNfontSizeChange" />
        </div>
      	<form id="ajaxForm"  >
          <div class="form-group">
              <label>Change Firstname</label>
              <input value="{{strtoupper($profile->firstname)}}" type="text" id="FNChange" />
          </div>
          <div class="form-group">
              <label>Change Lastname</label>
              <input value="{{strtoupper($profile->lastname)}}" type="text" id="LNChange" />
          </div>
          <div class="form-group">
              <label>Change Profile Type</label>
            <select id="PTChange">
            	<option value="{{strtoupper($profile->type)}}">{{strtoupper($profile->type)}}</option>
            	<option value="VIP">VIP</option>
            	<option value="SPEAKER">SPEAKER</option>
            	<option value="DELEGATE">DELEGATE</option>
            	<option value="EXHIBITOR">EXHIBITOR</option>
            	<option value="PARTICIPANT">PARTICIPANT</option>
            	<option value="TEAM">TEAM</option>
            </select>
          </div>
          <button class="btn-save" type="submit">Save</button>
      	</form>
    </div>

    <div class="pass-holder" style="padding:0;" >
        <div class="card-pass-holder" id="pass_holder" style="width: 97mm;height: 276mm;">
            <div class="pass-card" id="content1">
                <div id="holder">
                    
                    
                    <div id="body">
                        <div class="card-center">
                            <p class="postall">

                                <!-- Cordros Logo -->
                                <div class="cordros-logo-container">
                                    <img class="cordros-logo" src="{{ asset('landing/assets/img/badge-logo.png') }}" alt="">
                                </div>

                                <!-- Attendee Information -->
                                <div class="attendee-info">
                                    <div class="pass-bold-name king" style="font-size: <?php echo reSizeStr($profile->lastname); ?>px;">
                                        <div class="enbolden">{{strtoupper($profile->lastname)}}</div>

                                        <div style="font-family: poppins-bold" class="lastname">{{strtoupper($profile->firstname)}}</div>
                                    </div>

                                    <div class="company-label" style="font-size: 14px !important;">
                                        {{strtoupper($profile->organisation)}}
                                    </div>

                                    <div class="company-small-name">
                                        {{strtoupper($profile->position)}}
                                    </div>
                                </div>

                                 <!-- Date (vertical) -->
                                <div class="date-vertical">26<sup>TH</sup> - 27<sup>TH</sup> NOVEMBER</div>

                                <!-- Badge Type-->
                                <div class="badge-type" style="background: {{ returnColorCode(strtoupper($profile->type)) }}">{{( strtoupper($profile->type) )}}</div>

                                <!-- Event Information -->
                                <div class="event-info">
                                    <div class="event-title">GERMAN-NIGERIAN<br />HYDROGEN<br />SYMPOSIUM 2025</div>
                                    <div class="event-subtitle" id="eventSubtitle">
                                       Advancing H2-Policy Implementation for <br> industrial decarbonisation and diversification
                                    </div>
                                    <div class="event-venue" id="eventVenue">
                                        LADI KWALI HALL, ABUJA CONTINENTAL, ABUJA
                                    </div>
                                </div>

                                <div class="qr-code">
                                    <!-- <div class="tag-place"> -->
                                        {!! QrCode::size(60)->generate($profile->id);!!}
                                    <!-- </div> -->
                                </div>
                            </p>
                        </div>
                    </div>
                    
                        
                    
                </div>
            </div>
            <div class="pass-card-flipped" id="flipped"></div>
        </div>
    </div>

</body>

</html>
<script src="https://reg.nigeriaenergysummit.com/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script type="text/javascript">
    $(function() {
        
        var realContents = $('#content1').html();
        $('#flipped').html(realContents);
        
        $(".btn-print").click(function() {
            var contents = $("#pass_holder").html();
            var frame1 = $('<iframe />');
            frame1[0].name = "frame1";
            frame1.css({
                "position": "absolute",
                "top": "-1000000px"
            });
            $("body").append(frame1);
            var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument
                .document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
            frameDoc.document.open();
            frameDoc.document.write(
                '<html style="width: 97mm;height: 276mm"><head><title>DIV Contents</title>');
            frameDoc.document.write('</head><body>');
            frameDoc.document.write(`<link href="pass.css" rel="stylesheet" type="text/css" />`);
            frameDoc.document.write(contents);
            frameDoc.document.write('</body></html>');
            frameDoc.document.close();
            setTimeout(function() {
                window.frames["frame1"].focus();
                window.frames["frame1"].print();
                frame1.remove();
            }, 500);
        });
    });
    
    $('#ajaxForm').on('submit', function(e) {
        e.preventDefault();

        let firstname = $('#LNChange').val();
        let lastname = $('#FNChange').val();
        let type = $('#PTChange').val();

        $.ajax({
            url: '{{ route("updatenames") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                firstname: lastname,
                lastname: firstname,
                type: type,
                profile_id: "{{ $profile->id }}",
            },
            success: function(response) {
                var thn = $('#FNChange').val();
                $('.lastname').text(thn.toUpperCase());
                
                
                var thn2 = $('#LNChange').val();
                $('.enbolden').text(thn2.toUpperCase());
                
                $('.profile_tag').text($('#PTChange option:selected').text().toUpperCase());
                
                var colors = {
                    'SPEAKER': '#a1a1a1',
                    'VIP': '#a1a1a1',
                    'DELEGATE': '#11803d',
                    'EXHIBITOR': '#e3cb0e',                   
                    'PARTICIPANT': '#11803d',
                    'VISITOR': '#ab5607',
                    'MEDIA': '#e3cb0e',
                    'OFFICIAL': '#11803d',
                    'TEAM': '#3ca4c3',
                    'STARTUP' : '#e3cb0e'
                };
                
                var selectedValue = $('#PTChange').val();
                var color = colors[selectedValue] || '#11803d'; // Fallback to '#20701a' if the role is not found
                
                $('.profile_tag').css('color', color);
                
                Toastify({
                  text: "Profile Updated Successfully",
                  duration: 3000,
                  style: {
                    background: "linear-gradient(to right, #00b09b, #96c93d)",
                  }
                }).showToast();
              },
              error: function(xhr) {
                Toastify({
                  text: "An error occurred, Please try again later",
                  duration: 3000,
                  style: {
                    background: "#82101f",
                  }
                }).showToast();
                console.log(xhr.responseText);
              }
        });
    });
  
  	window.onafterprint = function() {
          $.ajax({
            url: "{{ url('countprint') }}/{{ $profile->id }}",
            type: "GET",                        
            data: {},
            success: function(response) {
                console.log('Success:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });

        // window.location.href = "{{ url('onsitebadge') }}";
    };
    

    $('#pass_holder').on('dblclick',function(){
        $('#controller').addClass('active');
    })
    $('.cancel-ctrl').click(function(){
        $('#controller').removeClass('active');
    })

    $('#fontSizeChange').on('change',function(){
        $('.king').css('font-size',$(this).val()+'px');
    });
    
    $('#CNfontSizeChange').on('change',function(){
        var thn = $(this).val();
        $('.company-label').css('font-size',thn+'px','important');
    });
    $('#PNfontSizeChange').on('change',function(){
        var thn = $(this).val();
        $('.company-small-name').css('font-size',thn+'px','important');
    });
</script>