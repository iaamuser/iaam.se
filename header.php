<?php
// $siteurl = 'http://localhost/iaamsenewdesign/';
$siteurl = 'https://www.iaam.se/';
$url = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//echo $url;
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-N26BJHB');
    </script>
    <!-- End Google Tag Manager -->
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="img/logo.svg" />
    <!-- FontAwesome CSS -->

    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap Close -->

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css" /> -->
    <link rel="stylesheet" href="css/animate.min.css" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" /> -->
    <link rel="stylesheet" href="css/owl.carousel.min.css" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" /> -->
    <link rel="stylesheet" href="css/owl.theme.default.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,400;0,600;1,600&family=Playfair+Display:ital,wght@0,400;0,600;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/fontawesome.min.css" />
    <link href="css/megamenu.css" rel="stylesheet">
    <link href="css/captcha.css" rel="stylesheet">
    <link href="css/cookie.css" rel="stylesheet">
    <link href="scss/style.css" rel="stylesheet">
    <?php
    if ($_SERVER['REQUEST_URI'] == "/how-we-work.php") {
        echo '<title>How Institute Of Advanced Materials Work</title>
        <meta name="title" content="How Institute Of Advanced Materials Work">
        <meta name="description" content="Institute of Advanced Materials works in different fields and offers a wide range of services to support businesses and solve challenges that the business communities around the world face right now.">
        
        <link rel="Canonical" href="https://www.iaam.se/how-we-work.php" />
        
        <meta property="og:url" content="https://www.iaam.se/how-we-work.php" />
        <meta property="og:title" content="How Institute Of Advanced Materials Work" />
        <meta property="og:description" content="Institute of Advanced Materials works in different fields and offers a wide range of services to support businesses and solve challenges that the business communities around the world face right now." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/How%20We%20Work/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/how-we-work.php" />
        <meta property="twitter:title" content="How Institute Of Advanced Materials Work" />
        <meta property="twitter:description" content="Institute of Advanced Materials works in different fields and offers a wide range of services to support businesses and solve challenges that the business communities around the world face right now." />
        <meta property="twitter:image" content="https://www.iaam.se/img/How%20We%20Work/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/about-us") {
        echo '<title>About Us | Institute Of Advanced Materials, IAAM</title>
        <meta name="title" content="About Us | Institute Of Advanced Materials, IAAM">
        <meta name="description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden.">
        
        <link rel="Canonical" href="https://www.iaam.se/about-us" />
        
        <meta property="og:url" content="https://www.iaam.se/about-us" />
        <meta property="og:title" content="About Us | Institute Of Advanced Materials, IAAM" />
        <meta property="og:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/About%20Page/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/about-us" />
        <meta property="twitter:title" content="About Us | Institute Of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="twitter:image" content="https://www.iaam.se/img/About%20Page/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/AI-sustainability-camp") {
        echo '<title>Artificial Intelligence & Sustainability | Artificial Intelligence & Sustainability Youth Camp</title>
        <meta name="title" content="Artificial Intelligence & Sustainability | Artificial Intelligence & Sustainability Youth Camp">
        <meta name="description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden.">
        
        <link rel="Canonical" href="https://iaam.se/AI-sustainability-camp" />
        
        <meta property="og:url" content="https://iaam.se/AI-sustainability-camp" />
        <meta property="og:title" content="Artificial Intelligence & Sustainability | Artificial Intelligence & Sustainability Youth Camp" />
        <meta property="og:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://iaam.se/img/training%20courses/AI/AI%20&%20Sustainability-Banner2%20(2)%20(1).jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://iaam.se/AI-sustainability-camp" />
        <meta property="twitter:title" content="Artificial Intelligence & Sustainability | Artificial Intelligence & Sustainability Youth Camp" />
        <meta property="twitter:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="twitter:image" content="https://iaam.se/img/training%20courses/AI/AI%20&%20Sustainability-Banner2%20(2)%20(1).jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/biomedical-materials-and-diagnostic-devices") {
        echo '<title>Biomedical Materials and Diagnostic Devices</title>
        <meta name="title" content="Biomedical Materials and Diagnostic Devices">
        <meta name="description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden.">
        
        <link rel="Canonical" href="https://iaam.se/biomedical-materials-and-diagnostic-devices" />
        
        <meta property="og:url" content="https://iaam.se/biomedical-materials-and-diagnostic-devices" />
        <meta property="og:title" content="Biomedical Materials and Diagnostic Devices" />
        <meta property="og:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://iaam.se/img/training%20courses/Biomedical%20Materials%20and%20Diagnostic%20Devices/banner%20img%20=%201903%20X%20550px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://iaam.se/AI-sustainability-camp" />
        <meta property="twitter:title" content="Biomedical Materials and Diagnostic Devices" />
        <meta property="twitter:description" content="The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI and International Association of Advanced Materials (IAAM), Sweden." />
        <meta property="twitter:image" content="https://iaam.se/img/training%20courses/Biomedical%20Materials%20and%20Diagnostic%20Devices/banner%20img%20=%201903%20X%20550px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/nano-glasses") {
        echo '
        <title>Nano-Glasses Translational Research Innovation Cooperation | IAAM</title>
        <meta name="title" content="Nano-Glasses Translational Research Innovation Cooperation | IAAM">
        <meta name="description" content="The TRIC Nano-Glasses Consortium creating intellectual and business partners from 50 nations to make distinct competencies through facilitating cooperation between its allies to enhance the technologies.">    
        <link rel="Canonical" href="https://www.iaam.se/nano-glasses" />     
        <meta property="og:url" content="https://www.iaam.se/nano-glasses" />
        <meta property="og:title" content="Nano-Glasses Translational Research Innovation Cooperation | IAAM" />
        <meta property="og:description" content="The TRIC Nano-Glasses Consortium creating intellectual and business partners from 50 nations to make distinct competencies through facilitating cooperation between its allies to enhance the technologies." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/nano-glasses/Nano-glasses%20banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />        
        <meta property="twitter:url" content="https://www.iaam.se/nano-glasses" />
        <meta property="twitter:title" content="Nano-Glasses Translational Research Innovation Cooperation | IAAM" />
        <meta property="twitter:description" content="The TRIC Nano-Glasses Consortium creating intellectual and business partners from 50 nations to make distinct competencies through facilitating cooperation between its allies to enhance the technologies." />
        <meta property="twitter:image" content="https://www.iaam.se/img/nano-glasses/Nano-glasses%20banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/smart-materials-and-methods") {
        echo '
        <title>Certificate Course on Smart Materials and Methods | IAAM</title>
        <meta name="title" content="Certificate Course on Smart Materials and Methods | IAAM">
        <meta name="description" content="The Institute of Advanced Materials, IAAM drives advanced education and training programs for career growth of young minds. We leverage high-end courses to stimulate understanding of new-edge research and innovation in Health, Energy and Environment.">    
        <link rel="Canonical" href="https://iaam.se/smart-materials-and-methods" />     
        <meta property="og:url" content="https://iaam.se/smart-materials-and-methods" />
        <meta property="og:title" content="The Institute of Advanced Materials, IAAM drives advanced education and training programs for career growth of young minds. We leverage high-end courses to stimulate understanding of new-edge research and innovation in Health, Energy and Environment." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://iaam.se/img/training%20courses/smart-materials-and-methods/banner%20img%20=%201903%20X%20550px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />        
        <meta property="twitter:url" content="https://iaam.se/smart-materials-and-methods" />
        <meta property="twitter:title" content="The Institute of Advanced Materials, IAAM drives advanced education and training programs for career growth of young minds. We leverage high-end courses to stimulate understanding of new-edge research and innovation in Health, Energy and Environment." />
        <meta property="twitter:image" content="https://iaam.se/img/training%20courses/smart-materials-and-methods/banner%20img%20=%201903%20X%20550px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';

    } else if ($_SERVER['REQUEST_URI'] == "/innovation-sustainability") {
        echo '<title>Innovation Sustainability | Innovation for Sustainable Development</title>
        <meta name="title" content="Innovation Sustainability | Innovation for Sustainable Development">
        <meta name="description" content="This is the age where the innovation sustainability and the capability of an organization to keep on evolving derive its success in the market.">
        
        <link rel="Canonical" href="https://www.iaam.se/innovation-sustainability" />
        <meta property="og:url" content="https://www.iaam.se/innovation-sustainability" />
        <meta property="og:title" content="Innovation Sustainability | Innovation for Sustainable Development" />
        <meta property="og:description" content="This is the age where the innovation sustainability and the capability of an organization to keep on evolving derive its success in the market." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Innovation%20Sustainability/The%20need%20for%20Innovation%20Sustainability.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/innovation-sustainability" />
        <meta property="twitter:title" content="Innovation Sustainability | Innovation for Sustainable Development" />
        <meta property="twitter:description" content="This is the age where the innovation sustainability and the capability of an organization to keep on evolving derive its success in the market." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Innovation%20Sustainability/The%20need%20for%20Innovation%20Sustainability.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />
        ';
    } else if ($_SERVER['REQUEST_URI'] == "/industrial-training-education") {
        echo '<title>Industrial Training and Education | IAAM</title>
        <meta name="title" content="Industrial Training and Education| IAAM">
        <meta name="description" content="The industrial training programs of IAM offer world-class opportunities to individuals. As a trainee in one of IAM programs, you get to participate and work on live projects for our clients from around the world.">
        
        <link rel="Canonical" href="https://www.iaam.se/industrial-training-education" />
        
        <meta property="og:url" content="https://www.iaam.se/industrial-training-education" />
        <meta property="og:title" content="Industrial Training and Education| IAAM" />
        <meta property="og:description" content="The industrial training programs of IAM offer world-class opportunities to individuals. As a trainee in one of IAAM programs, you get to participate and work on live projects for our clients from around the world." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Industry%20Training%20&%20Education/Banner%201920x650%20px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/industrial-training-education" />
        <meta property="twitter:title" content="Industrial Training and Education | IAAM" />
        <meta property="twitter:description" content="The industrial training programs of IAAM offer world-class opportunities to individuals. As a trainee in one of IAAM programs, you get to participate and work on live projects for our clients from around the world." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Industry%20Training%20&%20Education/Banner%201920x650%20px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/global-consultancy") {
        echo '<title>Global Consultancy Services and Solutions |  IAAM</title>
        <meta name="title" content="Global Consultancy Services and Solutions |  IAAM">
        <meta name="description" content="With our global consultancy services, we help startups, low scale businesses, and entrepreneurs execute activities and practices that bring about growth.">
        
        <link rel="Canonical" href="https://www.iaam.se/global-consultancy" />
        
        <meta property="og:url" content="https://www.iaam.se/global-consultancy" />
        <meta property="og:title" content="Global Consultancy Services and Solutions |  IAAM" />
        <meta property="og:description" content="With our global consultancy services, we help startups, low scale businesses, and entrepreneurs execute activities and practices that bring about growth." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Global%20Consultancy/Practical%20Solutions%20and%20Consultancy.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/global-consultancy" />
        <meta property="twitter:title" content="Global Consultancy Services and Solutions |  IAAM" />
        <meta property="twitter:description" content="With our global consultancy services, we help startups, low scale businesses, and entrepreneurs execute activities and practices that bring about growth." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Global%20Consultancy/Practical%20Solutions%20and%20Consultancy.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/translational-research") {
        echo '<title>Translational Research | IAAM</title>
        <meta name="title" content="Translational Research | IAAM">
        <meta name="description" content="Our Translational Research and Innovation services including Materials Formulation, Architecturing, asnd Development are focused on enhancing new tools and technologies.">
        
        <link rel="Canonical" href="https://www.iaam.se/translational-research" />
        
        <meta property="og:url" content="https://www.iaam.se/translational-research" />
        <meta property="og:title" content="Translational Research | IAAM" />
        <meta property="og:description" content="Our Translational Research and Innovation services including Materials Formulation, Architecturing, asnd Development are focused on enhancing new tools and technologies." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Transational%20Research/Our%20motive%20for%20translational%20research.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/translational-research" />
        <meta property="twitter:title" content="Translational Research | IAAM" />
        <meta property="twitter:description" content="Our Translational Research and Innovation services including Materials Formulation, Architecturing, asnd Development are focused on enhancing new tools and technologies." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Transational%20Research/Our%20motive%20for%20translational%20research.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/aims-objectives") {
        echo '<title>Aims and Objectives | IAAM</title>
        <meta name="title" content="Aims and Objectives | IAAM">
        <meta name="description" content="Institute of Advanced Materials helps startups and large scale companies with all their commercialization projects.">
        
        <link rel="Canonical" href="https://www.iaam.se/aims-objectives" />
        
        <meta property="og:url" content="https://www.iaam.se/aims-objectives" />
        <meta property="og:title" content="Aims and Objectives | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials helps startups and large scale companies with all their commercialization projects." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Aims%20and%20Objectives/Aims%20and%20Objectives%20banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/aims-objectives.php" />
        <meta property="twitter:title" content="Aims and Objectives | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials helps startups and large scale companies with all their commercialization projects." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Aims%20and%20Objectives/Aims%20and%20Objectives%20banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/our-vision-mission") {
        echo '<title>Our Vision and Mission | IAAM</title>
        <meta name="title" content="Our Vision and Mission | IAAM">
        <meta name="description" content="Institute of Advanced Materials, a renowned organization, strives to promote translational research and bring it to different fields of businesses to help them grow in a positive manner.">
        
        <link rel="Canonical" href="https://www.iaam.se/our-vision-mission" />
        
        <meta property="og:url" content="https://www.iaam.se/our-vision-mission" />
        <meta property="og:title" content="Our Vision and Mission | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials, a renowned organization, strives to promote translational research and bring it to different fields of businesses to help them grow in a positive manner." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Our%20Vision%20&%20Mission/Pic%201%20-%20640%20X%20426px%20Vision.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/our-vision-mission" />
        <meta property="twitter:title" content="Our Vision and Mission | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials, a renowned organization, strives to promote translational research and bring it to different fields of businesses to help them grow in a positive manner." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Our%20Vision%20&%20Mission/Pic%201%20-%20640%20X%20426px%20Vision.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/health") {
        echo '<title>Health Service | IAAM</title>
        <meta name="title" content="Health Service | IAAM">
        <meta name="description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Health sector.">
        
        <link rel="Canonical" href="https://www.iaam.se/health" />
        
        <meta property="og:url" content="https://www.iaam.se/health" />
        <meta property="og:title" content="Health Service | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Health sector." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Health/Health%20Banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/health" />
        <meta property="twitter:title" content="Health Service | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Health sector." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Health/Health%20Banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/energy") {
        echo '<title>Energy Service | IAAM</title>
        <meta name="title" content="Energy Service | IAAM">
        <meta name="description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Energy sector.">
        
        <link rel="Canonical" href="https://www.iaam.se/energy" />
        
        <meta property="og:url" content="https://www.iaam.se/energy" />
        <meta property="og:title" content="Energy Service | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Energy sector." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Energy/Banner%20Energy.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/energy" />
        <meta property="twitter:title" content="Energy Service | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials offers a wide range of services to its clients working in the Energy sector." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Energy/Banner%20Energy.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/innovation-startups") {
        echo '<title>Innovation and Startups | Institute Of Advanced Materials, IAAM</title>
        <meta name="title" content="Innovation and Startups | Institute Of Advanced Materials, IAAM">
        <meta name="description" content="The Institute of Advanced Materials offers its services to help companies become more innovative in their processes. ">
        
        <link rel="Canonical" href="https://www.iaam.se/innovation-startups" />
        
        <meta property="og:url" content="https://www.iaam.se/innovation-startupsp" />
        <meta property="og:title" content="Innovation and Startups | Institute Of Advanced Materials, IAAM" />
        <meta property="og:description" content="The Institute of Advanced Materials offers its services to help companies become more innovative in their processes. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Innovation%20and%20Startups/banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/innovation-startups" />
        <meta property="twitter:title" content="Innovation and Startups | Institute Of Advanced Materials" />
        <meta property="twitter:description" content="The Institute of Advanced Materials offers its services to help companies become more innovative in their processes. " />
        <meta property="twitter:image" content="https://www.iaam.se/img/Innovation%20and%20Startups/banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />
        ';
    } else if ($_SERVER['REQUEST_URI'] == "/environment") {
        echo '<title>Environment Sector | Institute Of Advanced Materials, IAAM</title>
        <meta name="title" content="Environment Sector | Institute Of Advanced Materials, IAAM">
        <meta name="description" content="At Institute of Advanced Materials, IAAM, we help our customers from the Environment sector meet all the current and future needs of the market.">
        
        <link rel="Canonical" href="https://www.iaam.se/environment" />
        
        <meta property="og:url" content="https://www.iaam.se/environment" />
        <meta property="og:title" content="Environment Sector | Institute Of Advanced Materials, IAAM" />
        <meta property="og:description" content="At Institute of Advanced Materials, IAAM, we help our customers from the Environment sector meet all the current and future needs of the market. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Environment/Banner%20-%20Enviornment.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/environment" />
        <meta property="twitter:title" content="Environment Sector | Institute Of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="At Institute of Advanced Materials, IAAM, we help our customers from the Environment sector meet all the current and future needs of the market." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Environment/Banner%20-%20Enviornment.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/objective-sustainability") {
        echo '<title>Objective of Sustainability | Institute Of Advanced Materials, IAAM</title>
        <meta name="title" content="Objective of Sustainability | Institute Of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials has always been concerned about the major challenges that our planet faces right now. It is no secret that climate change and the deterioration of the environment is perhaps the biggest challenges that humankind has ever faced. ">
        <link rel="Canonical" href="https://www.iaam.se/objective-sustainability" />
        <meta property="og:url" content="https://www.iaam.se/objective-sustainability" />
        <meta property="og:title" content="Objective of Sustainability | Institute Of Advanced Materials, IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials has always been concerned about the major challenges that our planet faces right now. It is no secret that climate change and the deterioration of the environment is perhaps the biggest challenges that humankind has ever faced. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Objective%20of%20Sustainability/Banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/objective-sustainability" />
        <meta property="twitter:title" content="Objective of Sustainability | Institute Of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials has always been concerned about the major challenges that our planet faces right now. It is no secret that climate change and the deterioration of the environment is perhaps the biggest challenges that humankind has ever faced. " />
        <meta property="twitter:image" content="https://www.iaam.se/img/Objective%20of%20Sustainability/Banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials, IAAM" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/ashutosh-tiwari-director") {
        echo '<title>Ashutosh Tiwari | Director | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Ashutosh Tiwari | Director | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Professor Ashutosh Tiwari is the Director at the Institute of Advanced Materials (IAM), the Secretary-General of the International Association of Advanced Materials (IAAM), Chairman and Managing Director of the Vinoba Bhave Research Institute (VBRI). ">
        <link rel="Canonical" href="https://www.iaam.se/ashutosh-tiwari-director" />
        <meta property="og:url" content="https://www.iaam.se/ashutosh-tiwari-director" />
        <meta property="og:title" content="Ashutosh Tiwari | Director | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Professor Ashutosh Tiwari is the Director at the Institute of Advanced Materials (IAM), the Secretary-General of the International Association of Advanced Materials (IAAM), Chairman and Managing Director of the Vinoba Bhave Research Institute (VBRI). " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/directorBanner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/ashutosh-tiwari-director" />
        <meta property="twitter:title" content="Ashutosh Tiwari | Director | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Professor Ashutosh Tiwari is the Director at the Institute of Advanced Materials (IAM), the Secretary-General of the International Association of Advanced Materials (IAAM), Chairman and Managing Director of the Vinoba Bhave Research Institute (VBRI)." />
        <meta property="twitter:image" content="https://www.iaam.se/img/directorBanner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/training-courses") {
        echo '
        <title>Training & Courses | Institute Of Advanced Materials | IAAM</title>
        <meta name="title" content="Training & Courses | Institute Of Advanced Materials | IAAM">
        <meta name="description" content="IAM offers a range of robust Training & Education programs to individuals and company resources in all stages of their professional careers. .">
        <link rel="Canonical" href="https://www.iaam.se/training-courses" />
        <meta property="og:url" content="https://www.iaam.se/training-courses" />
        <meta property="og:title" content="Training & Courses | Institute Of Advanced Materials | IAAM" />
        <meta property="og:description" content="IAM offers a range of robust Training & Education programs to individuals and company resources in all stages of their professional careers." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/training%20courses/Training%20&%20Courses%20Banner%201920x650px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/training-courses" />
        <meta property="twitter:title" content="Training & Courses | Institute Of Advanced Materials | IAAM" />
        <meta property="twitter:description" content="IAM offers a range of robust Training & Education programs to individuals and company resources in all stages of their professional careers." />
        <meta property="twitter:image" content="https://www.iaam.se/img/training%20courses/Training%20&%20Courses%20Banner%201920x650px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/flexible-wearable-electronics") {
        echo '<title>Flexible and Wearable Electronics | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Flexible and Wearable Electronics | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials, IAAM, organizes consortium to discuss the wide field of Flexible and Wearable Electronics.">
        <link rel="Canonical" href="https://www.iaam.se/flexible-wearable-electronics" />
        <meta property="og:url" content="https://www.iaam.se/flexible-wearable-electronics" />
        <meta property="og:title" content="Flexible and Wearable Electronics | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials, IAAM, organizes consortium to discuss the wide field of Flexible and Wearable Electronics." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Flexible%20and%20Wearable/Flexible%20and%20Wearable%20Electronics%20banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/flexible-wearable-electronics" />
        <meta property="twitter:title" content="Flexible and Wearable Electronics | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials, IAAM, organizes consortium to discuss the wide field of Flexible and Wearable Electronics." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Flexible%20and%20Wearable/Flexible%20and%20Wearable%20Electronics%20banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/sustainable-materials") {
        echo '<title>Sustainable Materials | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Sustainable Materials | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials has constituted a consortium on the extremely important area of Sustainable Materials and Circular Economy.">
        <link rel="Canonical" href="https://www.iaam.se/sustainable-materials" />
        <meta property="og:url" content="https://www.iaam.se/sustainable-materials" />
        <meta property="og:title" content="Sustainable Materials | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials has constituted a consortium on the extremely important area of Sustainable Materials and Circular Economy." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Sustainable%20Materials/Banner%20Sustainable%20Materials.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/sustainable-materials" />
        <meta property="twitter:title" content="Sustainable Materials | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials has constituted a consortium on the extremely important area of Sustainable Materials and Circular Economy." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Sustainable%20Materials/Banner%20Sustainable%20Materials.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/innovation-startups") {
        echo '<title>Innovation and Startups| Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Innovation and Startups| Institute of Advanced Materials, IAAM">
        <meta name="description" content=" Innovation and translational research is the way forward for the world. Our innovation services help business, startups, and sectors around the world increase their innovation quotient and capitalize on opportunities.">
        <link rel="Canonical" href="https://www.iaam.se/innovation-startups" />
        <meta property="og:url" content="https://www.iaam.se/innovation-startups" />
        <meta property="og:title" content="Innovation and Startups| Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content=" Innovation and translational research is the way forward for the world. Our innovation services help business, startups, and sectors around the world increase their innovation quotient and capitalize on opportunities." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Innovation%20and%20Startups/banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/innovation-startups" />
        <meta property="twitter:title" content="Innovation and Startups| Institute of Advanced Materials" />
        <meta property="twitter:description" content=" Innovation and translational research is the way forward for the world. Our innovation services help business, startups, and sectors around the world increase their innovation quotient and capitalize on opportunities." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Innovation%20and%20Startups/banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/ai-smart-healthcare") {
        echo '<title>AI Enabled Smart Healthcare | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="AI Enabled Smart Healthcare | Institute of Advanced Materials, IAAM">
        <meta name="description" content=" The combination of Artificial Intelligence and other smart technologies has resulted in healthcare facilities and processes becoming more efficient and feasible.">
        <link rel="Canonical" href="https://www.iaam.se/ai-smart-healthcare" />
        <meta property="og:url" content="https://www.iaam.se/ai-smart-healthcare" />
        <meta property="og:title" content="AI Enabled Smart Healthcare | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="The combination of Artificial Intelligence and other smart technologies has resulted in healthcare facilities and processes become more efficient and feasible. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Al-enabled%20smart%20Healthcare/Banner%20AI%20in%20Smart%20Healthcare.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/ai-smart-healthcare" />
        <meta property="twitter:title" content="AI Enabled Smart Healthcare | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="The combination of Artificial Intelligence and other smart technologies has resulted in healthcare facilities and processes become more efficient and feasible. " />
        <meta property="twitter:image" content="https://www.iaam.se/img/Al-enabled%20smart%20Healthcare/Banner%20AI%20in%20Smart%20Healthcare.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/commercializing-technology") {
        echo '<title>Commercializing Technology | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Commercializing Technology | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials is in the business of finding solutions to problems. It is our belief that technology is the way forward for the world.">
        <link rel="Canonical" href="https://www.iaam.se/commercializing-technology" />
        <meta property="og:url" content="https://www.iaam.se/commercializing-technology" />
        <meta property="og:title" content="Commercializing Technology | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials is in the business of finding solutions to problems. It is our belief that technology is the way forward for the world." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Commercializing%20Technology/Banner.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/commercializing-technology" />
        <meta property="twitter:title" content="Commercializing Technology | Institute of Advanced Materials" />
        <meta property="twitter:description" content="Institute of Advanced Materials is in the business of finding solutions to problems. It is our belief that technology is the way forward for the world." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Commercializing%20Technology/Banner.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/projects-consortiums") {
        echo '<title>Projects and Consortiums | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Projects and Consortiums | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials is in the business of finding solutions to problems. It is our belief that technology is the way forward for the world.">
        <link rel="Canonical" href="https://www.iaam.se/projects-consortiums" />
        <meta property="og:url" content="https://www.iaam.se/projects-consortiums" />
        <meta property="og:title" content="Projects and Consortiums | Institute of Advanced Materials" />
        <meta property="og:description" content="Institute of Advanced Materials, IAAM, constitutes consortia and projects for academic disciplines and business areas that hold potential to transform future. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Projects%20and%20consortium/Banner-%20Projects%20and%20consortium.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/projects-consortiums" />
        <meta property="twitter:title" content="Projects and Consortiums | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials, IAAM, constitutes consortia and projects for academic disciplines and business areas that hold potential to transform future." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Projects%20and%20consortium/Banner-%20Projects%20and%20consortium.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/renewable-energy") {
        echo '<title>Renewable Energy | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Renewable Energy | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Renewable Energy is on its way to become the main energy source for the world in this decade. With the rising awareness about the need to conserve environment, renewable sources of energy will satisfy a major share of energy consumption in the time to come.">
        
        <link rel="Canonical" href="https://www.iaam.se/renewable-energy" />
        
        <meta property="og:url" content="https://www.iaam.se/renewable-energy" />
        <meta property="og:title" content="Renewable Energy | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Renewable Energy is on its way to become the main energy source for the world in this decade. With the rising awareness about the need to conserve environment, renewable sources of energy will satisfy a major share of energy consumption in the time to come. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Renewable%20Energy/Banner%20-%20Renewable%20Energy.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/renewable-energy" />
        <meta property="twitter:title" content="Renewable Energy | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Renewable Energy is on its way to become the main energy source for the world in this decade. With the rising awareness about the need to conserve environment, renewable sources of energy will satisfy a major share of energy consumption in the time to come." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Renewable%20Energy/Banner%20-%20Renewable%20Energy.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/sustainable-battery-systems") {
        echo '<title>Sustainable Battery Systems | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Sustainable Battery Systems | Institute of Advanced Materials, IAAM">
        <meta name="description" content="The sustainable battery industry is being led by the circular battery. The system of lead ecological batteries is setting new standards for other industries to follow.">
        
        <link rel="Canonical" href="https://www.iaam.se/sustainable-battery-systems" />
        
        <meta property="og:url" content="https://www.iaam.se/sustainable-battery-systems" />
        <meta property="og:title" content="Sustainable Battery Systems | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="The sustainable battery industry is being led by the circular battery. The system of lead ecological batteries is setting new standards for other industries to follow." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Sustainable%20Battery%20Systems/banner%20-%20Sustainable%20Battery%20Systems.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/sustainable-battery-systems" />
        <meta property="twitter:title" content="Sustainable Battery Systems | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="The sustainable battery industry is being led by the circular battery. The system of lead ecological batteries is setting new standards for other industries to follow." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Sustainable%20Battery%20Systems/banner%20-%20Sustainable%20Battery%20Systems.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/covid-Science-and-Technology") {

        echo '<title>COVID Science and Technology</title>
        <meta name=“COVID Science and Technology">
        <meta name="description" content="The COVID Science and Technology Consortium is a dedicated forum for discussing fundamental to advanced R&D related to the novel coronavirus. It is a platform to devise new methods related to diagnostics, treatment, drug development, clinical study, diseaasize the broad aspects of fundamental understanding and latest developments of the nanoglasses and its emerging applications.">
        <link rel="canonical" href="https://www.iaam.se/covid-Science-and-Technology" />
        <meta property="og:url" content="https://www.iaam.se/covid-Science-and-Technology" />
        <meta property="og:title" content="COVID Science and Technology" />
        <meta property="og:description" content="The COVID Science and Technology Consortium is a dedicated forum for discussing fundamental to advanced R&D related to the novel coronavirus. It is a platform to devise new methods related to diagnostics, treatment, drug development, clinical study, diseaasize the broad aspects of fundamental understanding and latest developments of the nanoglasses and its emerging applications." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/covidScience/After%20banner%20=%20555%20X%20400.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="COVID Science and Technology" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/covid-Science-and-Technology" />
        <meta property="twitter:title" content="COVID Science and Technology" />
        <meta property="twitter:description" content="The COVID Science and Technology Consortium is a dedicated forum for discussing fundamental to advanced R&D related to the novel coronavirus. It is a platform to devise new methods related to diagnostics, treatment, drug development, clinical study, diseaasize the broad aspects of fundamental understanding and latest developments of the nanoglasses and its emerging applications." />
        <meta property="twitter:image" content="https://www.iaam.se/img/covidScience/After%20banner%20=%20555%20X%20400.jpg" />
        <meta property="twitter:domain" content="COVID Science and Technology" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/area-focus") {
        echo '<title>Areas of Focus | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Areas of Focus | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Institute of Advanced Materials offers its wide range of services across different industries and areas. Our client base and work spans across different business spheres such as :">
        
        <link rel="Canonical" href="https://www.iaam.se/area-focus" />
        
        <meta property="og:url" content="https://www.iaam.se/area-focus" />
        <meta property="og:title" content="Areas of Focus | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials offers its wide range of services across different industries and areas. Our client base and work spans across different business spheres such as :" />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/menu%20banner/Areas%20of%20Focus.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/area-focus" />
        <meta property="twitter:title" content="Areas of Focus | Institute of Advanced Materials" />
        <meta property="twitter:description" content="Institute of Advanced Materials offers its wide range of services across different industries and areas. Our client base and work spans across different business spheres such as :" />
        <meta property="twitter:image" content="https://www.iaam.se/img/menu%20banner/Areas%20of%20Focus.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/energy-innovation-technology") {
        echo '<title>Energy Innovation and Technology | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Energy Innovation and Technology | Institute of Advanced Materials, IAAM">
        <meta name="description" content="The Energy sector is being reshaped by innovative and emerging technologies at a rapid pace. ">
        
        <link rel="Canonical" href="https://www.iaam.se/energy-innovation-technology" />
        
        <meta property="og:url" content="https://www.iaam.se/energy-innovation-technology" />
        <meta property="og:title" content="Energy Innovation and Technology | Institute of Advanced Materials" />
        <meta property="og:description" content="The Energy sector is being reshaped by innovative and emerging technologies at a rapid pace. " />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Energy%20Innovation%20&%20Technology/Banner%20-%20Energy%20Innovation%20&%20Technology.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/energy-innovation-technology" />
        <meta property="twitter:title" content="Energy Innovation and Technology | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="The Energy sector is being reshaped by innovative and emerging technologies at a rapid pace. " />
        <meta property="twitter:image" content="https://www.iaam.se/img/Energy%20Innovation%20&%20Technology/Banner%20-%20Energy%20Innovation%20&%20Technology.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/portable-diagnostics-mhealth") {
        echo '<title>Portable Diagnostics & mHealth | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Portable Diagnostics & mHealth | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Portable and Digital Diagnostics are nothing short of revolutionary for resource-limited regions.">
        
        <link rel="Canonical" href="https://www.iaam.se/portable-diagnostics-mhealth" />
        
        <meta property="og:url" content="https://www.iaam.se/portable-diagnostics-mhealth" />
        <meta property="og:title" content="Portable Diagnostics & mHealth | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Portable and Digital Diagnostics are nothing short of revolutionary for resource-limited regions." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Portable%20Diagnostics%20&%20mHealth/Banner%20-%20Portable%20Diagnostics%20&%20mHealth.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/portable-diagnostics-mhealth" />
        <meta property="twitter:title" content="Portable Diagnostics & mHealth | Institute of Advanced Materials" />
        <meta property="twitter:description" content="Portable and Digital Diagnostics are nothing short of revolutionary for resource-limited regions." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Portable%20Diagnostics%20&%20mHealth/Banner%20-%20Portable%20Diagnostics%20&%20mHealth.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/contact-us") {
        echo '<title>Contact Us | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Contact Us | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Contact Us - If you have a question or a comment, please call us on (+46) 1313-2424, mail us contact@iaam.se and fill out the contact us form.">
        
        <link rel="Canonical" href="https://www.iaam.se/contact-us" />
        
        <meta property="og:url" content="https://www.iaam.se/contact-us" />
        <meta property="og:title" content="Contact Us | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Contact Us - If you have a question or a comment, please call us on (+46) 1313-2424, mail us contact@iaam.se and fill out the contact us form." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/menu%20banner/Projects%20&%20Consotiums.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/contact-us" />
        <meta property="twitter:title" content="Contact Us | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Contact Us - If you have a question or a comment, please call us on (+46) 1313-2424, mail us contact@iaam.se and fill out the contact us form." />
        <meta property="twitter:image" content="https://www.iaam.se/img/menu%20banner/Projects%20&%20Consotiums.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/anshuman-mishra") {
        echo '<title>Anshuman Mishra | Group Leader | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Anshuman Mishra | Group Leader | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Dr. Anshuman Mishra is Prof. Herbert Gleiter Fellow and Group Leader at Translational Research & Sustainable Healthcare Management, Institute of Advanced Materials, IAAM.">
                
        <link rel="Canonical" href="https://www.iaam.se/anshuman-mishra" />
                
        <meta property="og:url" content="https://www.iaam.se/anshuman-mishra" />
        <meta property="og:title" content="Anshuman Mishra | Group Leader | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Dr. Anshuman Mishra is Prof. Herbert Gleiter Fellow and Group Leader at Translational Research & Sustainable Healthcare Management, Institute of Advanced Materials, IAAM." />
         <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/anshuman/Profile%20pic%202.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
                
        <meta property="twitter:url" content="https://www.iaam.se/anshuman-mishra" />
        <meta property="twitter:title" content="Anshuman Mishra | Group Leader | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Dr. Anshuman Mishra is Prof. Herbert Gleiter Fellow and Group Leader at Translational Research & Sustainable Healthcare Management, Institute of Advanced Materials, IAAM." />
        <meta property="twitter:image" content="https://www.iaam.se/img/anshuman/Profile%20pic%202.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/partnerships-for-grant-applications") {
        echo '<title>Partnerships for Grant Applications | IAAM</title>
        <meta name="title" content="Partnerships for Grant Applications | IAAM">
        <meta name="description" content="Institute of Advanced Materials, IAAM is engaging in sustainable collaborations for EU projects funding.">
        
        <link rel="Canonical" href="https://www.iaam.se/partnerships-for-grant-applications" />
        
        <meta property="og:url" content="https://www.iaam.se/partnerships-for-grant-applications" />
        <meta property="og:title" content="Partnerships for Grant Applications | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials, IAAM is engaging in sustainable collaborations for EU projects funding." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/partnerships-for-grant-applications/banner%20=%201920%20X%20650.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/partnerships-for-grant-applications" />
        <meta property="twitter:title" content="Partnerships for Grant Applications | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials, IAAM is engaging in sustainable collaborations for EU projects funding." />
        <meta property="twitter:image" content="https://www.iaam.se/img/partnerships-for-grant-applications/banner%20=%201920%20X%20650.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/mikael-syvajarvi") {
        echo '<title>Mikael Syvajarvi | Coordinator | Institute of Advanced Materials, IAAM</title>
        <meta name="title" content="Mikael Syvajarvi | Coordinator | Institute of Advanced Materials, IAAM">
        <meta name="description" content="Dr. Mikael Syväjärvi, facilitating research and innovation capacity from advanced materials, is a scientist, innovator, entrepreneur, and platform builder.">
        <link rel="Canonical" href="https://www.iaam.se/mikael-syvajarvi" />
                
        <meta property="og:url" content="https://www.iaam.se/mikael-syvajarvi" />
        <meta property="og:title" content="Mikael Syvajarvi | Coordinator | Institute of Advanced Materials, IAAM" />
        <meta property="og:description" content="Dr. Mikael Syväjärvi, facilitating research and innovation capacity from advanced materials, is a scientist, innovator, entrepreneur, and platform builder." />
         <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/mikael/Mikael-Syv%C3%A4j%C3%A4rvi-Sweden.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
                
        <meta property="twitter:url" content="https://www.iaam.se/mikael-syvajarvi" />
        <meta property="twitter:title" content="Mikael Syvajarvi | Coordinator | Institute of Advanced Materials, IAAM" />
        <meta property="twitter:description" content="Dr. Mikael Syväjärvi, facilitating research and innovation capacity from advanced materials, is a scientist, innovator, entrepreneur, and platform builder." />
        <meta property="twitter:image" content="https://www.iaam.se/img/mikael/Mikael-Syv%C3%A4j%C3%A4rvi-Sweden.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/the-team") {
        echo '<title>The Team Member of Institute Of Advanced Materials | IAAM</title>
        
        <meta name="title" content="The Team Member of Institute Of Advanced Materials | IAAM">
        <meta name="description" content="Get the detailed list of Team Member of Institute Of Advanced Materials, IAAM.">
        
        <link rel="Canonical" href="https://www.iaam.se/the-team" />
        
        <meta property="og:url" content="https://www.iaam.se/the-team" />
        <meta property="og:title" content="The Team Member of Institute Of Advanced Materials | IAAM" />
        <meta property="og:description" content="Get the detailed list of Team Member of Institute Of Advanced Materials, IAAM." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/team/Team%20banner%20(1).jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        
        <meta property="twitter:url" content="https://www.iaam.se/the-team" />
        <meta property="twitter:title" content="The Team Member of Institute Of Advanced Materials | IAAM" />
        <meta property="twitter:description" content="Get the detailed list of Team Member of Institute Of Advanced Materials, IAAM." />
        <meta property="twitter:image" content="https://www.iaam.se/img/team/Team%20banner%20(1).jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/publication") {
        echo '<title>List of Publication | Institute Of Advanced Materials | IAAM</title>
        <meta name="title" content="List of Publication | Institute Of Advanced Materials | IAAM">
        <meta name="description" content="The research area of publication mainly includes Healthcare Management & Technology, Programmable Nanotechnology, Dynamic Bioelectronics, Energy Devices and many more.">
        <link rel="Canonical" href="https://www.iaam.se/publication" />
        <meta property="og:url" content="https://www.iaam.se/publication" />
        <meta property="og:title" content="List of Publication | Institute Of Advanced Materials | IAAM" />
        <meta property="og:description" content="The research area of publication mainly includes Healthcare Management & Technology, Programmable Nanotechnology, Dynamic Bioelectronics, Energy Devices and many more." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/publication/research%20banner%20(1).jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />
        <meta property="twitter:url" content="https://www.iaam.se/publication" />
        <meta property="twitter:title" content="List of Publication | Institute Of Advanced Materials | IAAM" />
        <meta property="twitter:description" content="The research area of publication mainly includes Healthcare Management & Technology, Programmable Nanotechnology, Dynamic Bioelectronics, Energy Devices and many more." />
        <meta property="twitter:image" content="https://www.iaam.se/img/publication/research%20banner%20(1).jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/R&D-world") {
        echo '<title>R&D World Links and Decentralized Facilities | Institute Of Advanced Materials</title>
        <meta name="title" content="R&D World Links and Decentralized Facilities | Institute Of Advanced Materials">
        <meta name="description" content="Our world R&D decentralized initiatives are based on the belief that collaborations inspire translational innovation by enhancing new methods and technologies in materials sustainability, health, energy, and environment.">  
        <link rel="Canonical" href="https://www.iaam.se/R&D-world" /> 

        <meta property="og:url" content="https://www.iaam.se/R&D-world" />
        <meta property="og:title" content="R&D World Links and Decentralized Facilities | Institute Of Advanced Materials" />
        <meta property="og:description" content="Our world R&D decentralized initiatives are based on the belief that collaborations inspire translational innovation by enhancing new methods and technologies in materials sustainability, health, energy, and environment." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/RandD/Banner%20-%20R&D%20world%20Links%20and%20Decentralized%20Facilities%201920x650px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" /> 
 
        <meta property="twitter:url" content="https://www.iaam.se/R&D-world" />
        <meta property="twitter:title" content="R&D World Links and Decentralized Facilities | Institute Of Advanced Materials" />
        <meta property="twitter:description" content="Our world R&D decentralized initiatives are based on the belief that collaborations inspire translational innovation by enhancing new methods and technologies in materials sustainability, health, energy, and environment." />
        <meta property="twitter:image" content="https://www.iaam.se/img/RandD/Banner%20-%20R&D%20world%20Links%20and%20Decentralized%20Facilities%201920x650px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    } else if ($_SERVER['REQUEST_URI'] == "/dana-cristina-toncu") {
        echo '<title> Dr. Dana Cristina Toncu | R&D Manager | IAAM </title>
        <meta name="description" content=“Dr. Dana Cristina Toncu is a PhD in Chemical Engineering from Oil & Gas University of Ploiesti & she has a more than 10 years of research experience in the designing and developments. ">
        <link rel="canonical" href="https://www.iaam.se/dana-cristina-toncu " />
        <meta property="og:image" content="https://www.iaam.se/img/Dana%20Cristina%20Toncu/after%20banner%20=%20555%20X%20400.jpg" />
        <meta property="twitter:image" content="https://www.iaam.se/img/Dana%20Cristina%20Toncu/after%20banner%20=%20555%20X%20400.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        ';
    } else if ($_SERVER['REQUEST_URI'] == "/robabeh-motaghed-mazhabi") {
        echo '<title>Dr. Robabeh Motaghed Mazhabi | Group Leader | IAAM  </title>
        <meta name="description" content=“Dr. Robabeh Motaghed Mazhabi is a Junior Group Leader at the Institute of Advanced Materials. She research focuses on biomaterial engineering, nanotechnology, and bioelectronics for sensing etc.">
        <link rel="canonical" href=“https://www.iaam.se/robabeh-motaghed-mazhabi " />
        <meta property="og:image" content="https://www.iaam.se/img/robabeh%20motaghed%20mazhabi/after%20banner%20=%20555%20X%20300.jpg" />
        <meta property="twitter:image" content="https://www.iaam.se/img/robabeh%20motaghed%20mazhabi/after%20banner%20=%20555%20X%20300.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />';
    } else {
        echo '<title>Institute Of Advanced Materials | Translational Research | IAAM</title>
        <meta name="title" content="Institute Of Advanced Materials | Translational Research | IAAM">
        <meta name="description" content="Institute of Advanced Materials is a renowned international organization that works to promote translational research & innovations in the sectors of energy, environment, health, and many more.">  
        <meta name="google-site-verification" content="GnrKZSpnk0ZE2Fn-ExjwQ3N88OVvHCJP99viqPIFGRo" />
        <link rel="Canonical" href="https://www.iaam.se/" /> 
        <meta property="og:url" content="https://www.iaam.se/" />
        <meta property="og:title" content="Institute Of Advanced Materials | Translational Research | IAAM" />
        <meta property="og:description" content="Institute of Advanced Materials is a renowned international organization that works to promote translational research & innovations in the sectors of energy, environment, health, and many more." />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="https://www.iaam.se/img/Home%20Page/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="og:image:width" content="500" />
        <meta property="og:image:type" content="image/jpeg" />
        <meta property="og:site_name" content="Institute Of Advanced Materials" />
        <meta property="og:locale" content="en_US" />  
        <meta property="twitter:url" content="https://www.iaam.se/" />
        <meta property="twitter:title" content="Institute Of Advanced Materials | Translational Research | IAAM" />
        <meta property="twitter:description" content="Institute of Advanced Materials is a renowned international organization that works to promote translational research & innovations in the sectors of energy, environment, health, and many more." />
        <meta property="twitter:image" content="https://www.iaam.se/img/Home%20Page/banner%20size%20=%201920%20X%20650px.jpg" />
        <meta property="twitter:domain" content="Institute Of Advanced Materials" />
        <meta property="twitter:card" content="summary" />';
    }
    ?>

</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns?id=GTM-N26BJHB" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="container-fluid headerStrip">
        <!-- <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <p>
            <a href="#"><i class="fa fa-home"></i></a>
            <a href="#">Blog</a>
            <a href="#">Dummy Text</a>
          </p>
        </div>
        <div class="col-lg-6">
          <p class="text-right">
            <a href="#">Lorem Ipsum</a>
            <a href="#">Lorem Ipsum</a>
            <a href="#">Lorem Ipsum</a>
          </p>
        </div>
      </div>
    </div> -->
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $siteurl; ?>"><img src="img/logo.svg" class="img-fluid"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle howWeWork" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            How we Work
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 menu_content">
                                        <h4>How We Work</h4>
                                        <p>Institute of Advanced Materials works in different fields and offers a wide range...</p>
                                        <a href="https://www.iaam.se/how-we-work.php" class="menu_btn">View More</a>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>translational-research.php">Translational Research and Innovation</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>innovation-startups.php">Innovation and Startups</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>industrial-training-education.php">Industrial Training and Education</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>global-consultancy.php">Global Consultancy</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>innovation-sustainability.php">Innovation Sustainability</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>R&D-world.php">R&D World Links and Decentralized Facilities</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <img src="img/menu banner/How we work 2.jpg" class="img-fluid navbar_img" />
                                        <p class="navbar_txt"><a href="<?php echo $siteurl; ?>area-focus.php" class="text-white">Offering services across industries and verticals</a></p>
                                    </div>
                                    <!-- /.col-md-3  -->
                                </div>
                            </div>
                            <!--  /.container  -->
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle projectConsotiums" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Projects & Consortiums
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 menu_content">
                                        <h4>Project & Consortiums</h4>
                                        <p>IAM consortiums are focused on determining the best path and approach for a problem domain inside an industry...</p>
                                        <a href="<?php echo $siteurl; ?>projects-consortiums.php" class="menu_btn">View More</a>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>flexible-wearable-electronics.php">Flexible and Wearable Electronics</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>ai-smart-healthcare.php">AI-Enabled Smart Healthcare</a>
                                            </li>


                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>sustainable-battery-systems.php">Sustainable Battery Systems</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>energy-innovation-technology.php">Energy Innovation and Technology</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>covid-Science-and-Technology.php">COVID Science and Technology</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>sustainable-materials.php">Sustainable Materials</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>renewable-energy.php">Renewable Energy</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>portable-diagnostics-mhealth.php">Portable Diagnostics & mHealth</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>nano-glasses.php">Nano Glasses</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <img src="img/menu banner/Projects & Consotiums.jpg" class="img-fluid navbar_img" />
                                        <p class="navbar_txt"><a href="<?php echo $siteurl; ?>partnerships-for-grant-applications.php" class="text-white">Partnerships for Grant Applications</a></p>
                                    </div>
                                    <!-- /.col-md-3  -->
                                </div>
                            </div>
                            <!--  /.container  -->
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle AreasOfFocus" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Areas of Focus
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 menu_content">
                                        <h4>Areas of Focus</h4>
                                        <p>Institute of Advanced Materials offers its wide range of services across different industries and areas. </p>
                                        <a href="https://www.iaam.se/area-focus.php" class="menu_btn">View More</a>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>energy.php">Energy</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>environment.php">Environment</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>health.php">Health</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-3">
                                        <img src="img/menu banner/Areas of Focus.jpg" class="img-fluid navbar_img" />
                                        <p class="navbar_txt"><a href="<?php echo $siteurl; ?>how-we-work.php" class="text-white">Offering a Wide Range of Quality Services </a></p>
                                    </div>
                                    <!-- /.col-md-3  -->
                                </div>
                            </div>
                            <!--  /.container  -->
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle AimsObjectives" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Aims and Objectives
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 menu_content">
                                        <h4>Aims and Objectives</h4>
                                        <p>Institute of Advanced Materials offers services like Translational Research & Innovation... </p>
                                        <a href="https://www.iaam.se/aims-objectives.php" class="menu_btn">View More</a>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>commercializing-technology.php">Commercializing Technology</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="https://iaam.se/the-team/institute-of-advanced-materials-booklet-english">Institute Booklet (English)</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>Directors-Desk-(English).php">Director’s Desk (English)</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>objective-sustainability.php">Objective of Sustainability</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="https://iaam.se/the-team/Institute-of-Advanced-Materials-Booklet-Swedish">Institute Booklet (Swedish)</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>Directors-Desk-(Swedish).php">Director’s Desk (Swedish)</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <img src="img/menu banner/Aims and Objective.jpg" class="img-fluid navbar_img" />
                                        <p class="navbar_txt"><a href="<?php echo $siteurl; ?>our-vision-mission.php" class="text-white">Driving Innovation Across Industries and Business Spheres </a></p>
                                    </div>
                                    <!-- /.col-md-3  -->
                                </div>
                            </div>
                            <!--  /.container  -->
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Find More
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 menu_content">
                                        <h4>About IAM</h4>
                                        <p>The Institute of Advanced Materials (IAM) was founded in the year 2015 in association with VBRI... </p>
                                        <a href="https://www.iaam.se/about-us.php" class="menu_btn">View More</a>
                                    </div>
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>about-us.php">About IAM</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>our-vision-mission.php">Vision and Mission</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>executive-board.php">Executive Board</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>training-courses.php">Training &amp; Courses</a>
                                            </li>
                                        </ul>
                                    </div>


                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link" href="https://www.iaam.se/ashutosh-tiwari-director.php">Director</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>the-team.php">The Team</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>publication.php">Publication</a>
                                                <!-- <a class="nav-link" href="#">Publication</a> -->
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?php echo $siteurl; ?>research-coordinator-desk.php">R&I Coordinator’s Desk</a>
                                                <!-- <a class="nav-link" href="#">Publication</a> -->
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- /.col-md-3  -->
                                    <div class="col-md-3">
                                        <img src="img/menu banner/Find more.jpg" class="img-fluid navbar_img" />
                                        <p class="navbar_txt"><a href="<?php echo $siteurl; ?>translational-research.php" class="text-white">Utilizing Research to Stimulate Innovation</a></p>
                                    </div>
                                    <!-- /.col-md-3  -->
                                </div>
                            </div>
                            <!--  /.container  -->
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>