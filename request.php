<?php
    session_start();
    // print_r($_GET);die;
    if(!empty($_GET["send"]) && $_GET['form_type']=='contact-us' ) {
       
      $captcha = $_REQUEST['captcha'];
      $captchaUser = filter_var($captcha, FILTER_SANITIZE_STRING);
      $last_name = $_REQUEST['last_name'];
      $title = $_REQUEST['title'];
      $subject = $_REQUEST['subject'];
      $first_name = $_REQUEST['first_name'];
      $affiliation = $_REQUEST['affiliation'];
      $email = $_REQUEST['email'];
      $message = $_REQUEST['message'];
      $contact_us_url = $_REQUEST['contact_us_url'];
      $ticketstatus = 'Open';
      $ticketpriorities = 'Normal';
      $ticket_title = substr($message, 0, 50) . '...';

      if(empty($captcha)) {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Please enter the captcha."
        );
      }
      else if($_SESSION['CAPTCHA_CODE'] == $captchaUser){

        $ch = curl_init();

      curl_setopt($ch, CURLOPT_URL,"https://crm.iaamonline.org/modules/Webforms/capture.php");
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS,"__vtrftk=sid:4a7d32bee911dfa8cb97100df375ef8fcdd81739,1718618772&publicid=8e0881ffb32c4b0ed6da110f11248a1b&urlencodeenable=1&cf_1133=".$last_name."&cf_1127=".$title."&cf_1129=".$subject."&cf_1131=".$first_name."&cf_1135=".$affiliation."&cf_1139=".$email."&description=".$message."&cf_1137=".$contact_us_url."&ticketstatus=".$ticketstatus."&ticketpriorities=".$ticketpriorities."&ticket_title=".$ticket_title);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// In real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, 
//          http_build_query(array('postvar1' => 'value1')));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);
$res = json_decode($server_output);

curl_close ($ch);

// Further processing ...
if ($res->success == 1 && $res->result=='ok') {
    $captchaError = array(
        "status" => "success",
        "message" => "Your form has been submitted successfuly."
      );

 } else { $captchaError = array(
    "status" => "danger",
    "message" => " Your form has been submitted with Error."
  ); }
        
      } else {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Captcha is invalid."
        );
      }
      

      echo json_encode($captchaError);

    }else if(!empty($_GET["send"]) && $_GET['form_type']=='course' ) {
   

      $captcha = $_GET["captcha"];
      $captchaUser = filter_var($captcha, FILTER_SANITIZE_STRING);
      $lastname = $_GET['lastname'];
      $cf_851 = $_GET['cf_851'];
      $firstname = $_GET['firstname'];
      $cf_877 = $_GET['cf_877'];
      $email = $_GET['email'];
      $cf_879 = $_GET['cf_879'];
      $cf_881 = $_GET['cf_881'];
      $cf_855 = $_GET['cf_855'];
      $cf_905 = $_GET['cf_905'];
      $cf_937 = $_GET['cf_937'];
      $cf_921 = $_GET['cf_921'];
      $country = $_GET['country'];
      $cf_939 = $_GET['cf_939'];
      $city = $_GET['city'];
      $cf_977 = $_GET['cf_977'];
      $cf_969 = $_GET['cf_969'];
      $cf_979 = $_GET['cf_979'];
      $cf_975 = $_GET['cf_975'];
      $cf_915 = 'Course Registration ';
      $contact_us_url = $_GET['contact-us-url'];
      if(empty($captcha)) {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Please enter the captcha."
        );
      }
      else if($_SESSION['CAPTCHA_CODE'] == $captchaUser){

        $ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"https://crm.advancedmaterialscongress.org/modules/Webforms/capture.php");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"__vtrftk=sid:2331bfc52cca2a998e1ed06dbde8273dd950eecc,1645126433&publicid=505c8204c11e8b2328b34ed764479ff2&urlencodeenable=1&lastname=".$lastname."&cf_851=".$cf_851."&cf_937=".$cf_937."&firstname=".$firstname."&cf_877=".$cf_877."&email=".$email."&cf_879=".$cf_879."&cf_881=".$cf_881."&cf_855=".$cf_855."&cf_905=".$cf_905."&cf_921=".$cf_921."&country=".$country."&cf_939=".$cf_939."&city=".$city."&cf_859=".$contact_us_url."&cf_977=".$cf_977."&cf_979=".$cf_979."&cf_975=".$cf_975."&cf_915=".$cf_915."&cf_969=".$cf_969);

// In real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, 
//          http_build_query(array('postvar1' => 'value1')));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);
$res = json_decode($server_output);
// print_r($res);die;

curl_close ($ch);

// Further processing ...
if ($res->success == 1 && $res->result=='ok') {
    $captchaError = array(
        "status" => "success",
        "message" => "Your form has been submitted successfuly."
      );

 } else { $captchaError = array(
    "status" => "danger",
    "message" => " Your form has been submitted with Error."
  ); }
        
      } else {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Captcha is invalid."
        );
      }
      

      echo json_encode($captchaError);
      
    }else if(!empty($_GET["send"]) && $_GET['form_type']=='aicamp' ) {


      $captcha = $_GET["captcha"];
      $captchaUser = filter_var($captcha, FILTER_SANITIZE_STRING);
      
      $cf_915 = 'AI Camp';
      $lastname = $_GET['lastname'];
      $firstname = $_GET['firstname'];
      $contact_us_url = $_GET['contact-us-url'];
      $cf_877 = $_GET['cf_877'];
      $email = $_GET['email'];
      $mobile = $_GET['mobile'];
      $date_of_birdth = $_GET['cf_879'];
      $postal_code = $_GET['code'];
      $city = $_GET['city'];
      $country = $_GET['country'];
      $motivationletter = $_GET['cf_905'];
      $lane = $_GET['lane'];
      $cf_983 = $_GET['cf_983'];

      if(empty($captcha)) {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Please enter the captcha."
        );
      }
      else if($_SESSION['CAPTCHA_CODE'] == $captchaUser){

        $ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"https://crm.advancedmaterialscongress.org/modules/Webforms/capture.php");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS,"__vtrftk=sid:9bd725772b4663439152501a82bae6a111852412,1648589009&publicid=9bf63cca5db5c12ab38a7ae6ebef91e2&urlencodeenable=1&name='AI Camp'&lastname=".$lastname."&firstname=".$firstname."&email=".$email."&country=".$country."&city=".$city."&cf_859=".$contact_us_url."&cf_877=".$cf_877."&mobile=".$mobile."&cf_879=".$date_of_birdth."&code=".$postal_code."&city=".$city."&country=".$country."&cf_905=".$motivationletter."&lane=".$lane."&cf_983=".$cf_983."&cf_915=".$cf_915);

// In real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, 
//          http_build_query(array('postvar1' => 'value1')));

// Receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$server_output = curl_exec($ch);
$res = json_decode($server_output);
// print_r($res);die;

curl_close ($ch);

// Further processing ...
if ($res->success == 1 && $res->result=='ok') {
    $captchaError = array(
        "status" => "success",
        "message" => "Your form has been submitted successfuly."
      );

 } else { $captchaError = array(
    "status" => "danger",
    "message" => " Your form has been submitted with Error."
  ); }
        
      } else {
        $captchaError = array(
          "status" => "captcha",
          "message" => "Captcha is invalid."
        );
      }
      

      echo json_encode($captchaError);


    }