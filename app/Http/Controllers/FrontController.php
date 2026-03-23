<?php

namespace App\Http\Controllers;
use App\Models\Profile;
use Session;
use DB;
use App\Models\Delegate_cart;
use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Mail\ContactFormMail;
use App\Models\SpeakerLanding;
use App\Models\AgendaLanding;
use App\Models\SponsorLanding;
use App\Models\Agenda;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use PDF;
use Illuminate\Support\Str;



use App\Models\{Temp_profile, PreReg};

use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function pay()
    {
        return view('frontend.pay');
    }
    public function congrats()
    {
        return view('giz.congrats');
    }
    public function visitors()
    {
        return view('frontend.visitor_register');
    }

    public function participants()
    {
        return view('frontend.participant_register');
    }

    public function agenda()
    {
        $speakers = DB::table('event_speakers')->get();
        return view('digital_nigeria.agenda')->with('speakers', $speakers);
    }

    public function vip_front()
    {
        $check = DB::table('prices')->select('item', 'amount', 'status')->get();
        $vip = $check->where('item', '=', 'VIP')->first()->amount;
        if (isset($check->where('item', '=', 'FPBM')->first()->amount)) {
            $fpbm = $check->where('item', '=', 'FPBM')->first()->amount;
        } else {
            $fpbm = 0;
        }
        return view('frontend.vip_register', compact('vip'))->with('fpbm', $fpbm);
    }

    public function delegate_front()
    {
        $check = DB::table('prices')->select('item', 'amount', 'status')->get();
        $delegate = $check->where('item', '=', 'DELEGATE')->first()->amount;
        if (isset($check->where('item', '=', 'FPBM')->first()->amount)) {
            $fpbm = $check->where('item', '=', 'FPBM')->first()->amount;
        } else {
            $fpbm = 0;
        }

        return view('frontend.delegate', compact('delegate'))->with('fpbm', $fpbm);
    }

    public function forefront()
    {
        $check = DB::table('prices')->select('item', 'amount', 'status')->get();
        $exchange_rate = DB::table('exchange_rate')->where('status', 'active')->select('rate')->first();

        $delegate = $check->where('item', '=', 'DELEGATE')->first();
        $vip = $check->where('item', '=', 'VIP')->first();
        $visitor = $check->where('item', '=', 'VISITOR')->first();


        $speakerz = SpeakerLanding::orderBy('placement')->get();
        //$agendaz   = AgendaLanding::orderBy('placement')->get();
        $agendaz = AgendaLanding::orderByRaw("STR_TO_DATE(start_time, '%H:%i') asc")
            ->get()
            ->groupBy(function ($agenda) {
                return $agenda->day; // assuming you have a date column
            });


        $sponsorz = SponsorLanding::orderBy('placement')->get();

        $speakers = DB::table('event_speakers')->get();
        return view('giz/index', compact('speakerz', 'agendaz', 'sponsorz'));
    }

    public function giz_register()
    {
        return view('giz/register');
    }

    public function giz_feedback()
    {
        return view('giz/feedback');
    }

    public function giz_feedback_store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|string|max:100',
            'nationality' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'participant_category' => 'required|string|max:100',
            'overall_experience' => 'required|integer|min:1|max:5',
            'registration_rating' => 'required|integer|min:1|max:5',
            'session_rating' => 'required|integer|min:1|max:5',
            'speakers_rating' => 'required|integer|min:1|max:5',
            'organization_rating' => 'required|integer|min:1|max:5',
            'hospitality_rating' => 'required|integer|min:1|max:5',
            'venue_rating' => 'required|integer|min:1|max:5',
            'networking_rating' => 'required|integer|min:1|max:5',
            'enjoy_most' => 'nullable|string',
            'improvement_areas' => 'nullable|string',
            'future_participation' => 'nullable|string|max:10',
            'additional_comments' => 'nullable|string',
        ]);

        DB::table('feedback_responses')->insert([
            'fullname' => $validated['fullname'],
            'email' => $validated['email'],
            'nationality' => $validated['nationality'],
            'location' => $validated['location'],
            'participant_category' => $validated['participant_category'],
            'overall_experience' => $validated['overall_experience'],
            'registration_rating' => $validated['registration_rating'],
            'session_rating' => $validated['session_rating'],
            'speakers_rating' => $validated['speakers_rating'],
            'organization_rating' => $validated['organization_rating'],
            'hospitality_rating' => $validated['hospitality_rating'],
            'venue_rating' => $validated['venue_rating'],
            'networking_rating' => $validated['networking_rating'],
            'enjoy_most' => $validated['enjoy_most'] ?? null,
            'improvement_areas' => $validated['improvement_areas'] ?? null,
            'future_participation' => $validated['future_participation'] ?? null,
            'additional_comments' => $validated['additional_comments'] ?? null,
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return back()->with('success', 'Your feedback has been recorded. Thank you for being part of GIZ MasterClass 2025!');
    }


    public function giz_agenda()
    {
        $agenda = Agenda::latest()->first();;
        return view('giz.agenda', compact('agenda'));
    }

    public function giz_speaker(Request $request, string $id)
    {
        $speakerz = SpeakerLanding::orderBy('placement')->where('id', '!=', $id)->get();
        $speaker = SpeakerLanding::find($id);
        return view('giz/speaker', compact('speaker', 'speakerz'));
    }
    public function sponsor_register()
    {
        return view('digital_nigeria/sponsor');
    }


    public function digital_help()
    {
        return view('digital_nigeria/help');
    }

    public function front2024()
    {
        $check = DB::table('prices')->select('item', 'amount', 'status')->get();
        $delegate = $check->where('item', '=', 'DELEGATE')->first();
        $vip = $check->where('item', '=', 'VIP')->first();
        $visitor = $check->where('item', '=', 'VISITOR')->first();

        $vip = $vip->amount;
        $delegate = $delegate->amount;
        $visitor = $visitor->amount;
        return view('frontend/register2024', compact('delegate', 'vip', 'visitor'));
    }


    public function profile_create(Request $request)
    {
        $check = DB::table('prices')->select('item', 'amount', 'status')->get();
        $delegate = $check->where('item', '=', 'DELEGATE')->first();
        $vip = $check->where('item', '=', 'VIP')->first();
        $visitor = $check->where('item', '=', 'VISITOR')->first();
        $participant = $check->where('item', '=', 'PARTICIPANT')->first();
        $fpbm = $check->where('item', '=', 'FPBM')->first();
        $nga = $check->where('item', '=', 'NGA')->first();

        // $this->validate($request, ['g-recaptcha-response' => 'required']);

        $vipprice = $vip->amount;
        $delegateprice = $delegate->amount;
        $visitorprice = $visitor->amount;
        $participantprice = $participant->amount;
        $fpbmprice = $fpbm->amount;
        $ngaprice = $nga->amount;

        //GET EXCHANGE RATES
        $exchange_rate = DB::table('exchange_rate')->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->pluck('rate')
            ->first();
        $country = $request->input('location');
        $location = $country;
        $passtype = $request->input('type');
        $type = $passtype;


        function convertcurrency($country)
        {
            if ($country == "Nigeria") {
                return "NGN";
            } else {
                return "USD";
            }
        }


        function location_pass($locate, $passt)
        {
            if ($passt == 'VIP') {
                return $locate;
            } elseif ($passt == 'VISITOR') {
                return 'Nigeria';
            } else {
                return $locate;
            }

        }

        $getcurrencynow = location_pass($location, $passtype);

        function returnprice($location, $type, $vipprice, $delegateprice, $visitorprice, $participantprice, $ngaprice, $exchange_rate)
        {
            if ($location == "Nigeria" && $type == "VIP") {
                return $vipprice * $exchange_rate;
            }
            if ($location !== "Nigeria" && $type == "VIP") {
                return $vipprice;
            }

            if ($location == "Nigeria" && $type == "DELEGATE") {
                return $delegateprice * $exchange_rate;
            }
            if ($location !== "Nigeria" && $type == "DELEGATE") {
                return $delegateprice;
            }

            if ($type == "VISITOR") {
                return $visitorprice;
            }
            if ($type == "PARTICIPANT") {
                return $participantprice;
            }
            if ($type == "NGA") {
                return $ngaprice;
            }
        }
        $myprice = returnprice($location, $type, $vipprice, $delegateprice, $participantprice, $visitorprice, $ngaprice, $exchange_rate);
        $ldate = date('Y-m-d H:i:s');


        function randomPassword()
        {
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        $track = randomPassword();
        //turn the array into a string
        $code_id = $request->input('code_id');


        if ($request->input('type') === "SPEAKER") {
            if ($request->file('sponsor_profile') !== null) {
                $request->validate([
                    'sponsor_profile' => 'mimes:pdf|max:2048',
                ]);
                $file = $request->sponsor_profile;

                $extension = 'spr_prof_' . $track . '.' . $file->getClientOriginalExtension();

                // $fileName = $extension.'.'.$request->file->extension(); 

                $getlocation = $file->storeAs('/home/oluwafemioluwole/public_html/public/fileuploads/sponsor/', $extension);
                $size = $file->getSize();
                // $size = $request->file('sponsor_profile')->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'sponsor',
                    'size' => number_format($size),
                ]);
            }
            if ($request->file('sponsor_ad') !== null) {
                $request->validate([
                    'sponsor_ad' => 'mimes:pdf|max:5048',
                ]);

                $file = $request->sponsor_ad;
                $extension = 'spr_ad_' . $track . '.' . $file->getClientOriginalExtension();
                // $fileName = $extension.'.'.$request->file->extension(); 
                $getlocation = $file->storeAs('/home/oluwafemioluwole/public_html/public/fileuploads/sponsor/', $extension);
                $size = $file->getSize();
                //  $size = $request->file('sponsor_ad')->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'sponsor',
                    'size' => number_format($size),
                ]);
            }

            if ($request->file('sponsor_video') !== null) {
                $request->validate([
                    'sponsor_video' => 'mimes:pdf|max:4048',
                ]);
                $file = $request->sponsor_video;
                $extension = 'spr_vid' . $track . '.' . $file->getClientOriginalExtension();
                //$fileName = $extention.'.'.$request->file->extension(); 
                $getlocation = $file->storeAs('/home/oluwafemioluwole/public_html/public/fileuploads/sponsor/', $extension);
                $size = $request->file('sponsor_video')->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $track,
                    'path' => 'sponsor',
                    'size' => number_format($size),
                ]);
            }

        }
        if ($request->input('type') === "MEDIA") {

            if ($request->file('media_id') !== null) {
                $request->validate([
                    'media_id' => 'required|mimes:pdf,jpg,jpeg,png|max:1024',
                ]);

                $file = $request->media_id;
                $extension = 'media_id' . $track . '.' . $file->getClientOriginalExtension();
                // $fileName = $extention.'.'.$request->file->extension(); 
                $getlocation = $file->storeAs('/home/oluwafemioluwole/public_html/public/fileuploads/media/', $extension);
                $size = $request->file('media_id')->getSize();
                $sendfiledetails = DB::table('images')->insert([
                    'title' => $extension,
                    'path' => 'speaker',
                    'size' => number_format($size),
                ]);
            }


        }
        $profile_id = array();
        // dd($request->input('speaker_apply'));
        foreach ($request->input('firstname') as $key => $value) {

            if ($request->input('firstname')[$key] && $request->input('lastname')[$key] !== 'NULL') {
                $profile = new Temp_profile();
                $profile->title = $request->input('title')[$key];
                $profile->firstname = $request->input('firstname')[$key];
                $profile->lastname = $request->input('lastname')[$key];
                $profile->email = $request->input('email')[$key];
                $profile->type = $request->input('type');
                $profile->organisation = $request->input('organisation');
                $profile->position = $request->input('position')[$key];
                $profile->contactnumber = $request->input('contactnumber')[$key];
                $profile->approval = 0;
                $profile->location = $request->input('location');
                $profile->badge_count = 0;
                $profile->twitter = $request->input('twitter')[$key];
                $profile->facebook = $request->input('facebook')[$key];
                $profile->linkedin = $request->input('linkedin')[$key];
                //Request to be a Speaker addition
                if ($request->input('speaker_apply') == '2') {
                    $profile->bio = $request->input('bio');
                    $profile->abstractq = $request->input('abstractq');
                    $profile->type = 'SPEAKER';
                }
                $profile->project_id = env('PROJECT_ID');
                $profile->tracking_code = $track;
                $profile->save();

                $profile_id[] = ['profile_id' => $profile->id,];
                // update NGA code to used
                if ($request->input('type') == 'NGA') {
                    DB::table('codes')
                        ->where('generated_code', $request->nga_track)
                        ->update(['VIP' => 1]);
                }

                if ($request->input('type') === "VIP") {
                    $invc = new Invoice;
                    $invc->profile_id = $profile->id;
                    $invc->tracking_code = $profile->tracking_code;
                    $invc->amount = $myprice;
                    $invc->currency = convertcurrency($getcurrencynow);
                    $invc->status = 'not confirmed';
                    $invc->description = $request->input('bankk');
                    $invc->vat = '';
                    $invc->save();
                }

                if ($request->input('type') === "DELEGATE") {
                    $invc = new Invoice;
                    $invc->profile_id = $profile->id;
                    $invc->tracking_code = $profile->tracking_code;
                    $invc->amount = $myprice;
                    $invc->currency = convertcurrency($getcurrencynow);
                    $invc->status = 'not confirmed';
                    $invc->description = $request->input('bankk');
                    $invc->vat = '';
                    $invc->save();
                }
                if ($request->input('type') === "VISITOR") {
                    $invc = new Invoice;
                    $invc->profile_id = $profile->id;
                    $invc->tracking_code = $profile->tracking_code;
                    $invc->amount = $myprice;
                    $invc->currency = convertcurrency($getcurrencynow);
                    $invc->status = 'not confirmed';
                    $invc->description = $request->input('bankk');
                    $invc->vat = '';
                    $invc->save();
                }
                if ($request->input('type') === "PARTICIPANT") {
                    $invc = new Invoice;
                    $invc->profile_id = $profile->id;
                    $invc->tracking_code = $profile->tracking_code;
                    $invc->amount = $myprice;
                    $invc->currency = convertcurrency($getcurrencynow);
                    $invc->status = 'not confirmed';
                    $invc->description = $request->input('bankk');
                    $invc->vat = '';
                    $invc->save();
                }
                if ($request->input('type') === "NGA") {
                    $invc = new Invoice;
                    $invc->profile_id = $profile->id;
                    $invc->tracking_code = $profile->tracking_code;
                    $invc->amount = $myprice;
                    $invc->currency = convertcurrency($getcurrencynow);
                    $invc->status = 'not confirmed';
                    $invc->description = $request->input('bankk');
                    $invc->vat = '';
                    $invc->save();
                }
            }


            //for speaker Upload
            $speaker = $request->input('speaker_apply');

            if (isset($speaker)) {
                //DISABLE MAIL UNTILL WHEN DONE

                $user = Temp_profile::find($profile->id)->toArray();
                Mail::send('emails.speaker_reg', $user, function ($message) use ($user) {
                    $message->to($user['email']);
                    $message->subject('DIGITAL NIGERIA 2025 SPEAKER REGISTRATION');
                });

                return view('frontend.speaker_message');
            }

            //for Media Upload
            $media = $request->input('type');
            if (($request->input('type')) == 'MEDIA') {
                $user = Temp_profile::find($profile->id)->toArray();
                Mail::send('emails.media_reg', $user, function ($message) use ($user) {
                    $message->to($user['email']);
                    $message->subject('DIGITAL NIGERIA 2025 MEDIA REGISTRATION');
                });
                return view('frontend.media_message');
            }
            //For Delegate selection
            if (isset($request->input('ncdmb')[$key]) == 'ncdmb') {
                $event = new Delegate_cart();
                $event->name = 'ncdmb';
                $event->profile_id = $profile->id;
                $event->description = 'Drinks Reception in Honour of NUPRC CEO State House';
                $event->amount = '450';
                $event->tracking_code = $track;
                $event->save();
            }
            if (isset($request->input('dpr')[$key]) == 'dpr') {
                $event = new Delegate_cart();
                $event->name = 'dpr';
                $event->profile_id = $profile->id;
                $event->description = 'NGA Gala Dinner & Awards Abuja Continental Hotel';
                $event->amount = '0';
                $event->tracking_code = $track;
                $event->save();
            }
            if (isset($request->input('nnpc')[$key]) == 'nnpc') {
                $event = new Delegate_cart();
                $event->name = 'nncp';
                $event->description = 'NNPC Board Chairman’s Dinner for CEOs and Directors Transcorp Hilton Hotel';
                $event->profile_id = $profile->id;
                $event->amount = '500';
                $event->tracking_code = $track;
                $event->save();
            }
            if (isset($request->input('fpbm')[$key]) == 'fpbm') {
                $event = new Delegate_cart();
                $event->name = 'fpbm';
                $event->description = 'Female-Powered Breakfast Meeting Niger Hall, ICC, Abuja';
                $event->profile_id = $profile->id;
                $event->amount = $fpbmprice;
                $event->tracking_code = $track;
                $event->save();
            }
        }

        //Prices

        $passt = $request->input('type');
        $getqty = collect($request->input('firstname'));
        $qtyy = $getqty->count();


        function passtype($passt, $qtyy, $exchange_rate, $country, $vipprice, $delegateprice, $visitorprice, $participantprice, $ngaprice)
        {
            if ($passt == 'VIP' && $country == "Nigeria") {

                //VIP NARIA
                $qty = $qtyy * $vipprice;
                $qtytotal = $qty * $exchange_rate;
                $qtytotalvat = $qtytotal * 0.075;
                $vip_gtotal = $qtytotalvat + $qtytotal;
                $carttotal = $vip_gtotal * 100;

                $arraysum[] = [
                    'sub_total' => $qtytotal,
                    'vat' => $qtytotalvat,
                    'total' => $vip_gtotal,
                    'card_total' => $carttotal,
                    'unit_price' => $qty,
                ];
                return $arraysum;
            }
            if ($passt == 'VIP') {
                //VIP DOLLAR
                $qtydollar = $vipprice * $qtyy;
                $dollarvat = $qtydollar * 0.075;
                $dollar_total = $dollarvat + $qtydollar;
                $cardtotal = $dollar_total * 100;

                $arraysum[] = [
                    'sub_total' => $qtydollar,
                    'vat' => $dollarvat,
                    'total' => $dollar_total,
                    'card_total' => $cardtotal,
                    'unit_price' => $vipprice,
                ];
                return $arraysum;
            }
            if ($passt == 'VISITOR') {
                //VISITOR
                $total = $visitorprice * $qtyy;
                $vat = $total * 0.075;
                $visitandvat = $vat + $total;
                $cardtotal = $visitandvat * 100;

                $arraysum[] = [
                    'sub_total' => $total,
                    'vat' => $vat,
                    'total' => $visitandvat,
                    'card_total' => $cardtotal,
                    'unit_price' => $visitorprice,
                ];
                return $arraysum;
            }

            if ($passt == 'DELEGATE' && $country == "Nigeria") {
                //DELEGATE NAIRA
                $qty = $qtyy * $delegateprice;
                $delqtytotal = $qty * $exchange_rate;
                $delegatevat = $delqtytotal * 0.075;
                $delvatandsum = $delegatevat + $delqtytotal;
                $delcardpay = $delvatandsum * 100;

                $arraysum[] = [
                    'sub_total' => $delqtytotal,
                    'vat' => $delegatevat,
                    'total' => $delvatandsum,
                    'unit_price' => $qty,
                    'card_total' => $delcardpay,
                ];
                return $arraysum;

            }
            if ($passt == 'NGA' && $country == "Nigeria") {
                //NGA NAIRA
                $qty = $qtyy * $ngaprice;
                $delqtytotal = $qty * $exchange_rate;
                $delegatevat = $delqtytotal * 0.075;
                $delvatandsum = $delegatevat + $delqtytotal;
                $delcardpay = $delvatandsum * 100;

                $arraysum[] = [
                    'sub_total' => $delqtytotal,
                    'vat' => $delegatevat,
                    'total' => $delvatandsum,
                    'unit_price' => $qty,
                    'card_total' => $delcardpay,
                ];
                return $arraysum;
            }
            if ($passt == 'PARTICIPANT' && $country == "Nigeria") {
                //NGA NAIRA
                $qty = $qtyy * $participantprice;
                $delqtytotal = $qty * $exchange_rate;
                $delegatevat = $delqtytotal * 0.075;
                $delvatandsum = $delegatevat + $delqtytotal;
                $delcardpay = $delvatandsum * 100;

                $arraysum[] = [
                    'sub_total' => $delqtytotal,
                    'vat' => $delegatevat,
                    'total' => $delvatandsum,
                    'unit_price' => $qty,
                    'card_total' => $delcardpay,
                ];
                return $arraysum;
            }
            if ($passt == 'NGA') {
                //NGA DOLLAR
                $qtydollar = $ngaprice * $qtyy;
                $dollarvat = $qtydollar * 0.075;
                $dollar_total = $dollarvat + $qtydollar;
                $cardtotal = $dollar_total * 100;

                $arraysum[] = [
                    'sub_total' => $qtydollar,
                    'vat' => $dollarvat,
                    'total' => $dollar_total,
                    'card_total' => $cardtotal,
                    'unit_price' => $ngaprice,
                ];
                return $arraysum;
            }


            if ($passt == 'PARTICIPANT') {
                //NGA DOLLAR
                $qtydollar = $participantprice * $qtyy;
                $dollarvat = $qtydollar * 0.075;
                $dollar_total = $dollarvat + $qtydollar;
                $cardtotal = $dollar_total * 100;

                $arraysum[] = [
                    'sub_total' => $qtydollar,
                    'vat' => $dollarvat,
                    'total' => $dollar_total,
                    'card_total' => $cardtotal,
                    'unit_price' => $participantprice,
                ];
                return $arraysum;
            }

            if ($passt == 'DELEGATE') {
                //DELEGATE NAIRA
                $delegate_amount = $delegateprice * $qtyy;
                $delegatevat = $delegate_amount * 0.075;
                $delegatesum = $delegatevat + $delegate_amount;
                $delegatecard = $delegatesum * 100;

                $arraysum[] = [
                    'sub_total' => $delegate_amount,
                    'vat' => $delegatevat,
                    'total' => $delegatesum,
                    'card_total' => $delegatecard,
                    'unit_price' => $delegateprice,
                    'card_total' => $delegatecard,
                ];
                return $arraysum;
            }
        }


        function delegate_carts($track, $exchange_rate, $country)
        {
            $delegatecart = DB::table('delegate_carts')->where('tracking_code', $track)->get();

            $collection = collect($delegatecart);

            //FOR CARD SUMMARY
            $counted = $collection->countBy('description');

            $countcart = $counted->all();

            //SUMMING CART SUBTOTAL
            $sumcartamount = $collection->sum('amount');
            if ($country !== "Nigeria") {

                //VAT CART TOTAL
                $cartvat = $sumcartamount * 0.075;

                //CART GRAND TOTAL

                $carttotal = $cartvat + $sumcartamount;

                $cartcard = $carttotal * 100;

                $outcart[] = [
                    'cart_sub_total' => $sumcartamount,
                    'cart_vat' => $cartvat,
                    'cart_gtotal' => $carttotal,
                    'cart_card' => $cartcard,
                ];

                return $outcart;
            }

            if ($country == "Nigeria") {
                //VAT CART TOTAL
                $sumcartamountt = $sumcartamount * $exchange_rate;
                $cartvat = $sumcartamountt * 0.075;

                //CART GRAND TOTAL

                $carttotal = $cartvat + $sumcartamountt;

                $cartcard = $carttotal * 100;

                $outcart[] = [
                    'cart_sub_total' => $sumcartamountt,
                    'cart_vat' => $cartvat,
                    'cart_gtotal' => $carttotal,
                    'cart_card' => $cartcard,
                ];

                return $outcart;
            }
        }

        function getcart_description($track, $exchange_rate, $country)
        {
            $delegatecart = DB::table('delegate_carts')->where('tracking_code', $track)->get();
            $countdelegate = $delegatecart->count();

            if ($countdelegate >= 1) {
                $countcart = DB::table('delegate_carts')
                    ->select('name', 'description', 'amount', DB::raw('SUM(amount) as total_sales'), DB::raw('count(name) as qtypercart'))
                    ->where('tracking_code', $track)
                    ->groupBy('name', 'amount', 'description')
                    ->get();

                if ($country === "Nigeria" && "DELEGATE") {
                    foreach ($countcart as $cou) {
                        $amount = $cou->amount;
                        $amounts = $amount * $exchange_rate;
                        $subcart = $cou->qtypercart;
                        $subamount = $subcart * $amounts;

                        $summary[] = [
                            'name_of_event' => $cou->description,
                            'quantity' => $cou->qtypercart,
                            'unit_amount_of_event' => $amounts,
                            'subamount' => $subamount,
                        ];
                    }
                    return $summary;
                }

                if ($country !== "Nigeria") {
                    foreach ($countcart as $cou) {
                        $amounts = $cou->amount;
                        $qty = $cou->qtypercart;
                        $subamount = $amounts * $qty;

                        $summary[] = [
                            'name_of_event' => $cou->description,
                            'quantity' => $cou->qtypercart,
                            'unit_amount_of_event' => $amounts,
                            'subamount' => $subamount,
                        ];
                    }
                    return $summary;
                }
            } else {
                $summary = [];
                return $summary;
            }

        }

        function usersummarypay($passt, $request, $country, $exchange_rate, $vipprice, $delegateprice, $visitorprice, $participantprice, $ngaprice)
        {

            if ($passt == "VIP" && $country !== "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'price' => $vipprice,
                        'email' => $request->input('email')[$key],
                        'organisation' => $request->input('organisation'),
                        'contactnumber' => $request->input('contactnumber')[$key],
                    ];
                }

                return $usersummary;
            }

            if ($passt == "VIP" && $country == "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'email' => $request->input('email')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'price' => $vipprice * $exchange_rate,
                    ];
                }
                return $usersummary;
            }

            if ($passt == "DELEGATE" && $country == "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],

                        'price' => $delegateprice * $exchange_rate,
                    ];
                }
                return $usersummary;
            }

            if ($passt == "DELEGATE" && $country !== "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],

                        'price' => $delegateprice,
                    ];
                }

                return $usersummary;
            }
            if ($passt == "VISITOR") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],
                        'price' => $visitorprice,
                    ];
                }
                return $usersummary;
            }
            if ($passt == "NGA" && $country == "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],
                        'price' => $ngaprice * $exchange_rate,
                    ];
                }
                return $usersummary;
            }
            if ($passt == "PARTICIPANT" && $country == "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],
                        'price' => $participantprice * $exchange_rate,
                    ];
                }
                return $usersummary;
            }

            if ($passt == "NGA" && $country !== "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],
                        'price' => $ngaprice,
                    ];
                }
                return $usersummary;
            }

            if ($passt == "PARTICIPANT" && $country !== "Nigeria") {
                foreach ($request->input('firstname') as $key => $value) {
                    $usersummary[] = [
                        'firstname' => $request->input('firstname')[$key],
                        'lastname' => $request->input('lastname')[$key],
                        'pass_type' => $passt,
                        'qty' => 1,
                        'email' => $request->input('email')[$key],
                        'price' => $participantprice,
                    ];
                }
                return $usersummary;
            }


        }
        //cart sum


        $locate = $request->input('location');

        $profileid = collect($profile_id)->first();

        //$amounts = passtype($passtype);
        $summary = DB::table('temp_profiles')->where('tracking_code', $track)->get();
        $exchangerate = DB::table('exchange_rate')->orderBy('created_at', 'desc')->first();



        $delegates = delegate_carts($track, $exchange_rate, $country);
        $usersum = usersummarypay($passt, $request, $country, $exchange_rate, $vipprice, $delegateprice, $visitorprice, $participantprice, $ngaprice);
        $passtypesum = passtype($passt, $qtyy, $exchange_rate, $country, $vipprice, $delegateprice, $visitorprice, $participantprice, $ngaprice);
        $cartlist = getcart_description($track, $exchange_rate, $country);
        $currencyex = convertcurrency($getcurrencynow);

        // dd($request);
        if ($request->input('type') === "PARTICIPANT") {

            $getdata = DB::table('temp_profiles')->where('tracking_code', $track)
                ->whereNotNull('firstname')
                ->get();


            foreach ($getdata as $getd) {

                $inserts[] = [
                    'project_id' => $getd->project_id,
                    'firstname' => $getd->firstname,
                    'lastname' => $getd->lastname,
                    'email' => $getd->email,
                    'contactnumber' => $getd->contactnumber,
                    'type' => $getd->type,
                    'badge_count' => 0,
                    'approval' => 1,
                    'title' => $getd->title,
                    'position' => $getd->position,
                    'organisation' => $getd->organisation,
                    'tracking_code' => $track,
                    'uuid' => Str::uuid()->toString()
                ];

                $qrCodeData = $track;
                $qrCode = QrCode::size(200)->generate($qrCodeData);
                $base64QRCode = base64_encode($qrCode);


                $user = [
                    'name' => $getd->lastname . ' ' . $getd->firstname,
                    'email' => $getd->email,
                    'base64QRCode' => $base64QRCode,
                ];

                $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));

                Mail::send([], [], function ($message) use ($user, $pdf) {
                    $message->to($user['email'])
                        ->subject('German-Nigerian Green Hydrogen Symposium 2025 Registration')
                        ->attachData($pdf->output(), 'qrcode.pdf', [
                            'mime' => 'application/pdf',
                        ]);


                });
                $end = DB::table('profiles')->insert($inserts);
                DB::table('temp_profiles')->where('tracking_code', $track)->delete();
            }
            ;

            return redirect()->action('FrontController@congrats');
        }

        if ($request->input('bankk') === "bank") {

            // $invc = new Invoice;
            // $invc->profile_id = $profile->id;
            // $invc->tracking_code = $profile->tracking_code;
            // $invc->amount = $gtotal;
            // $invc->currency = convertcurrency($getcurrencynow);
            // $invc->status = 'not Paid';
            // $invc->description = 'Bank Payment';
            // $invc->save();

            //DISABLE MAIL UNTIL FINISH

            $user = Temp_profile::find($profile->id)->toArray();
            Mail::send('emails.fix', $user, function ($message) use ($user) {
                $message->to($user['email']);
                $message->subject('DIGITAL NIGERIA 2025 REGISTRATION');
            });

            return view('frontend.invoice')
                ->with(compact('delegates'))
                ->with(compact('usersum'))
                ->with(compact('profileid'))
                ->with(compact('cartlist'))
                ->with(compact('passtypesum'))
                ->with('tracking_code', $track)
                ->with('reg_type', $request->type)
                ->with('dates', $ldate)
                ->with('location', location_pass($locate, $passt));

        } elseif ($request->input('bankk') == "card") {
            $summ = DB::table('temp_profiles')->where('tracking_code', $track)->orderBy('created_at', 'desc')->first();
            return view('frontend.summary')
                ->with(compact('summ'))
                ->with('tracking_code', $track)
                ->with('dates', $ldate)
                ->with(compact('delegates'))
                ->with(compact('profileid'))
                ->with(compact('usersum'))
                ->with(compact('currencyex'))
                ->with(compact('cartlist'))
                ->with('reg_type', $request->type)
                ->with(compact('passtypesum'))
                ->with('tracking_code', $track)
                ->with('location', location_pass($locate, $passt));
        } else {

            $shareButtons = \Share::page(
                'https://reg.nigeriaenergysummit.com/social_media.jpg',
                'Digital Nigeria 2025'
            )
                ->facebook()
                ->twitter()
                ->linkedin()
                ->telegram()
                ->whatsapp();

            return view('frontend.pre_reg_congratulations', compact('shareButtons'));
        }

    }

    public function pre_register2024(Request $request)
    {

        function randomPassword()
        {
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }

        $track = randomPassword();
        $reg_accounts = strval(implode(",", $request->reg_type));


        //dd($request->contactnumber);

        $data = new PreReg();
        $data->title = $request->title;
        $data->organisation = $request->organisation;
        $data->firstname = $request->firstname;
        $data->lastname = $request->lastname;
        $data->contactnumber = $request->contactnumber;
        $data->position = $request->position;
        $data->email = $request->email;
        $data->twitter = $request->twitter;
        $data->linkedin = $request->linkedin;
        $data->facebook = $request->facebook;
        $data->tracking_code = $track;
        $data->location = $request->location;
        $data->type = $reg_accounts;
        $data->save();

        return view('frontend.pre_reg_congratulations');
    }




















    public function summary($summ)
    {
        $profile = DB::table('temp_profiles')
            ->whereNotNull('firstname', 'lastname')
            ->where('tracking_code', $sum)
            ->get();
        return view('frontend.summary')->with('profile', $profile);
    }

    public function pre_reg(Request $request)
    {
        function randomPassword()
        {
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array(); //remember to declare $pass as an array
            $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        $track = randomPassword();


        $profile = new Temp_profile();
        $profile->title = $request->input('title');
        $profile->firstname = $request->input('firstname');
        $profile->lastname = $request->input('lastname');
        $profile->email = $request->input('email');
        $profile->type = $request->input('type');
        $profile->organisation = $request->input('organisation');
        $profile->position = $request->input('position');
        $profile->contactnumber = $request->input('contactnumber');
        $profile->approval = 0;
        $profile->location = $request->input('location');
        $profile->badge_count = 0;
        $profile->twitter = $request->input('twitter');
        $profile->facebook = $request->input('facebook');
        $profile->linkedin = $request->input('linkedin');
        $profile->project_id = 3;
        $profile->tracking_code = $track;
        $profile->save();

        $user = Temp_profile::find($profile->id)->toArray();
        Mail::send('emails.pre_reg', $user, function ($message) use ($user) {
            $message->to($user['email']);
            $message->subject('NIES 2023 PRE-REGISTRATION');
        });


        $user2 = [
            'email' => 'blessing.enakimio@brevityanderson.com',
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'tracking_code' => $user['tracking_code']
        ];

        Mail::send('emails.pre_reg', $user2, function ($message) use ($user2) {
            $message->to($user2['email']);
            $message->subject('NIES 2023 PRE-REGISTRATION');
        });

        $user3 = [
            'email' => 'inimfon.charles@brevityanderson.com',
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'tracking_code' => $user['tracking_code']
        ];

        Mail::send('emails.pre_reg', $user3, function ($message) use ($user3) {
            $message->to($user3['email']);
            $message->subject('NIES 2023 PRE-REGISTRATION');
        });

        return view('frontend.pre_reg_congratulations');
    }

    public function invoice_verify(Request $request)
    {
        $this->validate($request, [
            // 'g-recaptcha-response' => 'required'
        ]);
        $code = DB::table('invoices')->where('tracking_code', $request->input('genCode'))->count();
        if ($code == 1) {

            $getdetails = DB::table('temp_profiles')
                ->select('temp_profiles.*', 'invoices.amount', 'invoices.status', 'invoices.created_at', 'invoices.currency')
                ->join('invoices', 'invoices.profile_id', '=', 'temp_profiles.id')
                ->where('invoices.tracking_code', $request->input('genCode'))
                ->get();
            $sumamount = $code = DB::table('invoices')->where('tracking_code', $request->input('genCode'))->sum('amount');

            $summ = DB::table('temp_profiles')->where('tracking_code', $track)->orderBy('created_at', 'desc')->first();
            $vata = $sumamount * 0.075;
            $gtotal = $sumamount + $vata;

            return view('frontend.confirmed_invoice')
                ->with('vat', $vata)
                ->with('grand', $sumamount)
                ->with('status', $status)
                ->with('details', $getdetails);
        } else {
            return back()->with('success', 'Invalid Token');
        }

    }

    public function congrats_catalog()
    {
        $shareButtons = \Share::page(
            'https://reg.nigeriaenergysummit.com/social_media.jpg',
            'Nigeria International Energy Summit 2023'
        )
            ->facebook()
            ->twitter()
            ->linkedin()
            ->telegram()
            ->whatsapp();

        return view('frontend.congratulations', compact('shareButtons'));
    }

    public function bank()
    {
        return view('frontend.bank');
    }

    public function send_contact(Request $request)
    {

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company_name' => 'required|string|max:255',
        ]);


        Mail::to(env('ADMIN_EMAIL'))->send(new ContactFormMail($data));

        return redirect()->back()->with('success', 'Your message was sent. Thank you!');
    }
}
