<?php include("header.php"); ?>
<script src="js/vue.min.js"></script>
<script src="js/vee-validate@2.0.0-beta.14.js"></script>
<style>
    .error {
        color: red;
        font-size: 13px;
    }

    .alert-success {
        padding: 24px;
    }

    .alert-dismissible .close {
        top: 15px;
    }
</style>
<!-- Banner Start layout -->


<style>
    .featured-icon-box .ttm-icon {
        margin-bottom: 0px;
    }

    .spacing-10 {
        padding: 80px 80px 80px 40px;
    }

    .ttm-icon.ttm-icon_element-style-round {
        border-radius: 50%;
    }

    .ttm-icon.ttm-icon_element-size-md {
        height: 56px;
        width: 56px;
        line-height: 56px;
    }

    .ttm-bgcolor-grey {
        background-color: #a0b9fb !important;
    }

    .ttm-bgcolor-grey {
        background-color: #eaf0fe !important;
    }

    .fa-map-marker-alt,
    .fa-phone-square-alt,
    .fa-envelope {
        margin-right: 10px;
        font-size: 20px;
    }

    .contact_title {
        margin-bottom: 0px !important;
        font-size: 20px !important;
        margin-top: 15px;
    }

    hr {
        margin-top: 0rem;
    }

    .sec {
        background-color: #a0b9fb38;
        padding: 1px 10px 10px 10px;
    }

    .select2-results__option--selectable {
        display: block;
    }

    .pos-relative {
        position: relative;
    }

    .img-left {
        float: left;
        margin-right: 20px;
        margin-bottom: 20px;
        width: 40%;
        border-radius: 20px;
    }

    .img-center {

        margin: 20px 0px;
        width: 100%;
        border-radius: 20px;
    }

    .section-title.with-desc .title-header {
        margin-bottom: 32px;
    }

    .mb-50 {
        margin-bottom: 50px !important;
    }

    ::placeholder {
        /* Chrome, Firefox, Opera, Safari 10.1+ */
        color: #cfcfcf !important;
        opacity: 0.7 !important;
        /* Firefox */
    }

    .place_holder {
        color: #cfcfcf !important;
        opacity: 0.7 !important;
        /* Firefox */
    }

    .ttm-quote-form .form-group {
        margin-bottom: 5px;
    }

    [v-cloak] {
        display: none;
    }

    /*  */
    .custom-control-label::before {
        top: 0.1rem;
        /* left: 1.5rem; */
        left: -1.5rem;
        width: 1.5rem;
        height: 1.5rem;
        background-color: #fff;
        border: 2px solid #007bff;
    }

    .custom-radio .custom-control-input:checked~.custom-control-label::before {
        background-color: #fff;
        border: 2px solid #007bff;
    }

    .custom-radio .custom-control-label:hover.custom-control-label::before {
        box-shadow: 0px 2px 5px rgba(0, 117, 201, 0.6);
    }

    .custom-radio .custom-control-label::after {
        top: 0.4rem;
        left: -1.25rem;
        width: 1rem;
        height: 1rem;
    }

    .custom-radio .custom-control-input:checked~.custom-control-label::after {
        background-image: none;
        background-color: #007bff;
        border-radius: 50%;
        border: 2px solid white;
    }

    .custom-radio .custom-control-input:disabled~.custom-control-label::before {
        background-color: #e9ecef;
        border: 2px solid #dee2e6;
    }

    .custom-radio .custom-control-input:disabled:checked~.custom-control-label::before {
        background-color: #e9ecef;
    }

    .custom-radio .custom-control-input:disabled:checked~.custom-control-label::after {
        background-color: #9ca0b1;
        background-image: none;
        border-radius: 50%;
        border: 2px solid #e9ecef;
    }

    .custom-radio {
        display: inline-block;
    }

    .custom-control-label {
        margin-bottom: 0.5rem;
        padding-left: 5px;
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
        background-color: #fff;
        border: 2px solid #007bff;
    }

    .custom-checkbox .custom-control-label:hover.custom-control-label::before {
        box-shadow: 0px 2px 5px rgba(0, 117, 201, 0.6);
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::after {
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='25.412' height='19.855' viewBox='0 0 25.412 19.855'%3e%3cpath id='check' d='M22.6,3.8,8,19.4,1.4,11.7,0,12.9l7.9,9.3L24,5.1Z' transform='translate(0.703 -3.095)' fill='%23007bff' stroke='%23007bff' stroke-width='1'/%3e%3c/svg%3e ");
    }

    .custom-checkbox .custom-control-label::after {
        top: -0.1rem;
        /* left: 1.25rem; */
        left: -1.75rem;
        width: 2rem;
        height: 2rem;
    }

    .custom-checkbox .custom-control-input:disabled~.custom-control-label::before {
        background-color: #e9ecef;
        border: 2px solid #dee2e6;
    }

    .custom-checkbox .custom-control-input:disabled:checked~.custom-control-label::before {
        background-color: #e9ecef;
    }

    .custom-checkbox .custom-control-input:disabled:checked~.custom-control-label::after {
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='25.412' height='19.855' viewBox='0 0 25.412 19.855'%3e%3cpath id='check' d='M22.6,3.8,8,19.4,1.4,11.7,0,12.9l7.9,9.3L24,5.1Z' transform='translate(0.703 -3.095)' fill='%239ca0b1' stroke='%239ca0b1' stroke-width='1'/%3e%3c/svg%3e ");
    }

    /*  */

    .placeholder1 {
        color: #cfcfcf !important;
        opacity: 0.7 !important;
        /* Firefox */
    }

    select option:first-child {
        color: grey;
        display: none;
    }

    select option {
        color: #555;
    }

    .error_required {
        border: 1px solid red !important;
    }

    .mainheading .titleTxt {
        margin-bottom: 28px;
        font-size: 35px;
    }

    .custom-control {
        padding-left: 0.5rem;
    }

    .ml-7 {
        margin-left: 7px !important;
    }

    .ml-30 {
        margin-left: 30px !important;
    }
</style>

<section class="mainheading">
    <div class="container">
        <h1 class="titleTxt mb-3">Training & Courses</h1>
        <hr class="horizontal-lines-2">
        <div class="subTitle text-right"><strong>Training and Course Registration Form</strong></div>
    </div>
</section>

<!-- 
<section class="mainheading">
    <div class="container">
        <h2 class="titleTxt">Training & Courses</h2>
        <p class="titleTxt text-left d-none d-sm-block d-md-block">Training and Course Registration Form</p>
        <p class="text-center">Training and Course Registration Form</p>
    </div>
   
</section> -->
<section class="ForAll clearfix">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img src="img/training courses/after banner = 504 X 460.jpg" class="img-fluid img-center img-thumbnail" alt="Training & Courses">
                <div class="text-justify">
                    <!-- <hr class="horizontal-lines"> -->
                    <div class="subTitle">IAM offers a range of robust Training & Education programs to individuals and company resources in all stages of their professional careers. We offer adequate training programs with upgraded pedagogy, methods, and tools to help company and professionals upgrade in their professional journey. Our programs and collaborative teaching methods are jointly created by disciplinary experts with a focus on delivering sustainability related learning and education. </div>

                    <p>In line with our focus on Sustainability, our Training & Education programs offer resources, content, and training opportunities related to sustainability principles and education. IAM understands that there is a critical need for professionals to develop skills, talent, and motivation to work towards sustainability. Our programs are meant for policymakers, professionals, young researchers, students, and industry experts.
                    </p>
                    <p>IAM offers continually evolving and customized sustainability education programs with carefully designed pedagogies. These programs are a method for IAM to break beyond conventional curriculum. We create interdisciplinary programs that combine multiple subject areas and subjects with a special focus on sustainability. These programs are designed and developed fundamentally to promote sustainability education and stimulate a deeper collaboration and partnerships among civil society, academia, and the economic structures of the nation.
                    </p>
                </div>
            </div>


            <div class="col-md-6" style="border-left: 2px solid #eeeeee;">
                <!-- start form -->
                <h2 class="titleTxt text-left d-block d-sm-none ">Training and Course Registration Form</h2>
                <div class="">
                    <script>
                        Vue.use(VeeValidate); // good to go.
                    </script>
                    <div id="training_courses" class="" v-cloak>

                        <!-- <div class="ttm-col-wrapper-bg-layer ttm-bg-layer">
                <div class="ttm-bg-layer-inner"></div>
            </div> -->
                        <!-- section title -->

                        <!-- section title end -->
                        <form id="" class="row ttm-quote-form clearfix" method="post" @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted">
                            <div class="col-sm-12 col-md-12">
                                <!-- <h6 class="contact_title">Personal Information</h6>  -->
                                <hr />
                            </div>
                            <div class="col-sm-6 col-md-12">
                                <!-- <label><input type="radio" name="category_id" @change="onChange($event)" class="form-control" value="1"> Laravel</label>
                    <label><input type="radio" name="category_id" @change="onChange($event)" class="form-control" value="2"> Codeigniter</label>
                    <label><input type="radio" name="category_id" @change="onChange($event)" class="form-control" value="3"> Vue JS</label> -->


                                <div class="col-sm-12 col-md-12">
                                    <p class="">
                                    <div class="custom-control custom-radio ml-7" style="margin-top: 11px;">
                                        <input type="radio" name="cf_977" value="Take a Course" v-model="cf_977" @change="onChange($event)" id="customCheckbox1" class="custom-control-input">
                                        <label class="custom-control-label" for="customCheckbox1">
                                            Take a Course
                                        </label>
                                    </div>

                                    <div class="custom-control custom-radio ml-30" style="margin-top: 11px;">
                                        <input type="radio" id="customCheckbox2" value="Offer a Course" v-model="cf_977" name="cf_977" @change="onChange($event)" class="custom-control-input">
                                        <label class="custom-control-label" for="customCheckbox2">
                                            Offer a Course
                                        </label>
                                    </div>
                                    <!-- {{cf_977}} -->
                                    </p>
                                    <hr />
                                </div>


                                <div class="form-group" v-if="cf_977=='Take a Course' ">

                                    <label for="">Course Title</label>
                                    <select id="cf_969" v-bind:class="{ error_required : errors.has('cf_969') }" v-validate.initial="cf_969" data-rules="required" v-model="cf_969" class="form-control placeholder1" style="" placeholder="Select Course Title">
                                        <option value="">Select Value</option>
                                        <option value="Advanced 2D Materials and Graphene">Advanced 2D Materials and Graphene</option>
                                        <option value="Advanced Bioelectronic Materials and Biomolecules">Advanced Bioelectronic
                                            Materials and Biomolecules</option>
                                        <option value="Advanced Energy Materials and Renewable Sources">Advanced Energy Materials and
                                            Renewable Sources</option>
                                        <option value="Advanced Molecularly Imprinting Materials and Technology for Sensing">Advanced
                                            Molecularly Imprinting Materials and Technology for Sensing</option>
                                        <option value="Biomedical Materials and Diagnostic Devices">Biomedical Materials and Diagnostic
                                            Devices</option>
                                        <option value="Biosensors Nanotechnology and Nanomedicine Applications">Biosensors
                                            Nanotechnology and Nanomedicine Applications</option>
                                        <option value="Biotechnology and Sustainable Environment Management">Biotechnology and
                                            Sustainable Environment Management</option>
                                        <option value="Energy and Environmental Technologies of the Future">Energy and Environmental
                                            Technologies of the Future</option>
                                        <option value="Graphene Materials and Sensors">Graphene Materials and Sensors</option>
                                        <option value="Smart Materials and Interfaces">Smart Materials and Interfaces</option>

                                    </select>

                                </div>

                            </div>

                            <div class="col-sm-12 col-md-12" v-if="cf_977=='Offer a Course' ">
                                <div class="form-group">
                                    <label for="">Propose a Course Title</label>
                                    <input v-bind:class="{ error_required : errors.has('cf_979') }" data-rules="required" v-validate.initial="cf_979" v-model="cf_979" type="text" class="form-control bg-white" placeholder="Propose a Course Title">

                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12" v-if="cf_977=='Offer a Course' ">
                                <div class="form-group">
                                    <label>Course Description</label>
                                    <textarea v-bind:class="{ error_required : errors.has('cf_975') }" v-model="cf_975" data-rules="required" v-validate.initial="cf_975" v-model="cf_975" rows="3" placeholder="Course Description" class="form-control bg-white"></textarea>

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Title</label>
                                    <select v-bind:class="{ error_required : errors.has('cf_851') }" v-model="cf_851" v-validate.initial="cf_851" data-rules="required" class="form-control bg-white placeholder1">
                                        <option value="">Please Select Title</option>
                                        <option value="Professor">Professor</option>
                                        <option value="Dr.">Dr.</option>
                                        <option value="Mr.">Mr.</option>
                                        <option value="Ms.">Ms.</option>
                                        <option value="Mrs.">Mrs.</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Gender</label>
                                    <select v-bind:class="{ error_required : errors.has('cf_877') }" name="cf_877" v-validate.initial="cf_877" data-rules="required" v-model="cf_877" data-label="label:Gender" class="form-control bg-white placeholder1">
                                        <option value="">Please Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>

                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">First Name</label>
                                    <input v-bind:class="{ error_required : errors.has('firstname') }" data-rules="required" v-validate.initial="firstname" v-model="firstname" type="text" class="form-control bg-white" placeholder="First Name">

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Last Name</label>
                                    <input v-bind:class="{ error_required : errors.has('lastname') }" data-rules="required" v-validate.initial="lastname" v-model="lastname" type="text" class="form-control bg-white" placeholder="Last Name">

                                </div>
                            </div>



                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Work Email Address</label>
                                    <input v-bind:class="{ error_required : errors.has('email') }" v-validate.initial="email" data-rules="required|email" v-model="email" type="email" placeholder="Email Address" class="form-control bg-white">

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Date of Birth</label>
                                    <input v-bind:class="{ error_required : errors.has('cf_879') }" v-validate.initial="cf_879" data-rules="required" v-model="cf_879" type="date" placeholder="Date of Birth" class="form-control bg-white">

                                </div>
                            </div>





                            <div class="col-sm-12 col-md-12">

                                <div class="form-group">
                                    <hr />
                                    <label for="">Subject Area</label>
                                    <select id="cf_937" v-bind:class="{ error_required : errors.has('cf_937') }" v-validate.initial="cf_937" data-rules="required" v-model="cf_937" class="form-control placeholder1" style="" placeholder="Select Category of Nomination">
                                        <option value="">Select Value</option>
                                        <option value="Biomaterials &amp; Biodevices">Biomaterials &amp; Biodevices</option>
                                        <option value="Catalytic Materials">Catalytic Materials</option>
                                        <option value="Composite &amp; Ceramic Materials">Composite &amp; Ceramic Materials</option>
                                        <option value="Computational Materials &amp; Modelling">Computational Materials &amp; Modelling
                                        </option>
                                        <option value="Electronic Magnetic &amp; Optical Materials">Electronic Magnetic &amp; Optical
                                            Materials</option>
                                        <option value="Energy Materials &amp; Technology">Energy Materials &amp; Technology</option>
                                        <option value="Environmental &amp; Green Materials">Environmental &amp; Green Materials</option>
                                        <option value="Functional Materials">Functional Materials</option>
                                        <option value="Nanomaterials &amp; Nanotechnology">Nanomaterials &amp; Nanotechnology</option>
                                        <option value="Polymer Science &amp; Technology">Polymer Science &amp; Technology</option>
                                        <option value="Structural &amp; Engineering Materials">Structural &amp; Engineering Materials
                                        </option>
                                        <option value="Sustainable Construction &amp; Building Materials">Sustainable Construction &amp;
                                            Building Materials</option>
                                        <option value="Thin Films Materials Surface &amp; Interface">Thin Films Materials Surface &amp;
                                            Interface</option>
                                        <option value="Other">Other</option>

                                    </select>

                                </div>

                            </div>



                            <div class="col-sm-6 col-md-6">
                            </div>

                            <div class="col-sm-6 col-md-6" v-show="cf_937 == 'Other' ">
                                <div class="form-group">
                                    <label for="">Other Subject Area</label>
                                    <input v-model="cf_939" type="text" placeholder="Other Subject Area" class="form-control bg-white placeholder1">

                                </div>
                            </div>



                            <div class="col-sm-12 col-md-12">
                                <hr />
                            </div>


                            <div class="col-sm-12 col-md-12">
                                <h6 class="contact_title">Academic Information</h6>
                                <hr />
                            </div>



                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Current Position</label>
                                    <input v-bind:class="{ error_required : errors.has('cf_881') }" v-validate.initial="cf_881" data-rules="required" v-model="cf_881" type="cf_881" placeholder="Current Position" class="form-control bg-white">

                                </div>
                            </div>


                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Affiliation</label>
                                    <input v-bind:class="{ error_required : errors.has('cf_855') }" v-validate.initial="cf_855" data-rules="required" v-model="cf_855" type="text" placeholder="Affiliation" class="form-control bg-white">

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">City</label>
                                    <input v-bind:class="{ error_required : errors.has('city') }" v-validate.initial="city" data-rules="required" v-model="city" type="text" placeholder="City" class="form-control bg-white">

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label for="">Country</label>
                                    <input v-bind:class="{ error_required : errors.has('country') }" v-validate.initial="country" data-rules="required" v-model="country" type="text" placeholder="Country" class="form-control bg-white">

                                </div>
                            </div>

                            <div class="col-sm-6 col-md-6">

                                <div class="form-group">
                                    <label for="">Highest qualification</label>
                                    <select v-bind:class="{ error_required : errors.has('cf_921') }" id="cf_921" v-validate.initial="cf_921" data-rules="required" v-model="cf_921" class="form-control placeholder1" style="" placeholder="Select Category of Membership">
                                        <option value="">Select Value</option>
                                        <option value="D. Sc">D. Sc</option>
                                        <option value="PhD">PhD</option>
                                        <option value="M.Phill">M.Phill</option>
                                        <option value="M.Tech">M.Tech</option>
                                        <option value="MS/M.Sc">MS/M.Sc</option>
                                        <option value="B.Tech">B.Tech</option>
                                        <option value="BS/B.Sc">BS/B.Sc</option>
                                        <option value="B.E">B.E</option>
                                    </select>

                                </div>

                            </div>




                            <div class="col-sm-12 col-md-12">
                                <div class="form-group">
                                    <label>Motivation Letter</label>
                                    <textarea v-bind:class="{ error_required : errors.has('cf_905') }" v-model="cf_905" data-rules="required" v-validate.initial="cf_905" v-model="cf_905" rows="3" placeholder="Motivation letter" class="form-control bg-white"></textarea>

                                </div>
                            </div>






                            <div class="col-sm-12 col-md-12" style="    padding-left: 52px;">
                                <p class="">
                                <div class="custom-control custom-checkbox" style="margin-top: 11px;">
                                    <input type="checkbox" id="customCheckbox" name="customCheck" v-model="customCheck" class="custom-control-input">
                                    <label class="custom-control-label" for="customCheckbox">
                                        I agree to the <a href="https://www.iaamonline.org/terms-conditions" target="_blank">Terms and Conditions</a> and herby certify that the information provided in this form is complete, true and correct.
                                    </label>
                                </div>

                                </p>
                                <hr />
                            </div>









                            <div class="col-lg-12">
                                <div class="form-group">

                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label>Security Code</label>
                                                <input v-bind:class="{ error_required : errors.has('captcha') }" type="text" data-rules="required" 
                                                placeholder="please enter security code"
                                                v-validate.initial="captcha" v-model="captcha" class="form-control">

                                                <p class="text-danger" v-if="formCaptchaError">Captcha is invalid.</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label style="color: white;opacity: 0;"> Security Code </label>
                                                <img src="captcha.php" class="captcha-image"><i class="fas fa-redo refresh-captcha" onclick="getCaptcha();"> </i>
                                            </div>



                                        </div>



                                    </div>

                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="text-left ">
                                    <button type="submit" :disabled='!customCheck || btn_disabled' class="btn btn-info submit_form btn-block" style="margin: 12px 0px 12px 0px;background-color: #06234a;">
                                        Submit
                                    </button>
                                </div>
                            </div>

                        </form>
                        <div v-else>

                            <div class="alert alert-success fade show alert-dismissible" role="alert">
                                <strong><i class="fa fa-check-circle" aria-hidden="true"></i></strong> Thank you for submitting your Membership Application.<br /> IAAM Office will contact you soon after primary review of your application.</b>
                                <br /><br />
                                <!-- <strong><i class="fa fa-check-circle" aria-hidden="true"></i></strong> Please note that IAAM administration and the Membership Committee are solely responsible for evaluating all the applications and decide the final verdict for the membership.</b> -->


                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end form -->





        </div>
    </div>
</section>

<section class="bgBlack">
    <div class="container-fluid">
        <div class="container">
            <h3 class="titleTxt">The Programs </h3>
            <hr class="horizontal-lines-white ml-0">
            <p>Our certificate courses help you to develop a better understanding of materials science, engineering, and technology and their extensive applications in health, energy, and environment. We offer topic-specific courses and training delivered through lecture series of multidisciplinary experts from academia and industry. The professionals, researchers, faculty, policy makers, and students can join our programs on the following topics.</p>
            <ul>
                <li>Biomedical Materials and Diagnostic Devices</li>
                <li>Graphene Materials and Sensors</li>
                <li>Advanced 2D Materials and Graphene</li>
                <li>Advanced Molecularly Imprinting Materials and Technology for Sensing</li>
                <li>Biosensors Nanotechnology and Nanomedicine Applications</li>
                <li>Advanced Bioelectronic Materials and Biomolecules</li>
                <li>Energy and Environmental Technologies of the Future</li>
                <li>Advanced Energy Materials and Renewable Sources</li>
                <li>Smart Materials and Interfaces</li>
                <li>Biotechnology and Sustainable Environment Management</li>
            </ul>
        </div>
    </div>
</section>


<script>


</script>
<script>
    // training_courses
    var training_courses = new Vue({
        el: '#training_courses',
        data: {
            cf_969: '', //course title
            cf_851: '', //title
            firstname: '',
            lastname: '',
            cf_877: '', //Gender
            email: '',
            cf_879: '', //>Date of Birth
            cf_881: '', //current position
            cf_855: '', //Your Affiliation
            // cf_901: '', //web page
            // cf_883: '', //ORCID
            // cf_885: '', //ResearcherID
            // cf_887: '', //Scopus ID
            // cf_889: '', //Google Scholar URL
            // cf_891: '', //H-Index
            // cf_893: '', //>Number of Publications
            // cf_923: '', //>Number of Publications
            // cf_897: '', //Achievements
            // cf_899: '', //5 key publications
            // cf_927: '', //Category
            cf_905: '', //Motivation letter
            // cf_909: '', //Your Email
            cf_921: '', //Your aff
            cf_937: '', //Your aff
            cf_939: '', //cf_939 other
            country: '', //Your aff
            customCheck: false, //Your aff
            cf_977: 'Take a Course', //Your aff
            cf_979: '', //Your aff
            cf_975: '', //Your aff
            // customCheck_2: false, //Your aff
            city: '', //Your aff
            // file_3_1: '', //file
            captcha: '',
            formSubmitted: false,
            formCaptchaError: false,
            btn_disabled: false,
        },
        methods: {
            onChange(event) {
                var optionText = event.target.value;
                console.log(optionText);
            },
            validateBeforeSubmit(e) {

                this.$validator.validateAll();
                if (!this.errors.any()) {
                    training_courses.btn_disabled = true;
                    this.submitForm()
                } else {

                    window.scroll({
                        behavior: 'smooth',
                        left: 0,
                        top: document.getElementById("training_courses").offsetTop + 550
                    });
                }
            },
            submitForm() {

                var postForm = { //Fetch form data
                    "cf_969": this.cf_969, //title
                    "cf_851": this.cf_851, //title
                    "firstname": this.firstname,
                    "lastname": this.lastname,
                    "cf_877": this.cf_877, //Gender
                    "email": this.email,
                    "cf_879": this.cf_879, //>Date of Birth
                    "cf_881": this.cf_881, //current position
                    "cf_855": this.cf_855, //Your Affiliation
                    // "cf_901" :  this.cf_901, //web page
                    // "cf_883" :  this.cf_883, //ORCID
                    // "cf_885" :  this.cf_885, //ResearcherID
                    // "cf_887" :  this.cf_887, //Scopus ID
                    // "cf_889" :  this.cf_889, //Google Scholar URL
                    // "cf_891" :  this.cf_891, //H-Index
                    // "cf_893" :  this.cf_893, //>Number of Publications
                    // "cf_897" :  this.cf_897, //Achievements
                    // "cf_899" :  this.cf_899, //5 key publications
                    // "cf_927" : this.cf_927, //Category
                    "cf_905": this.cf_905, //Motivation letter
                    "cf_907": this.cf_907, //Your Name As nominator
                    // "cf_909" :  this.cf_909, //Your Email
                    "cf_937": this.cf_937, //Your Email
                    "cf_921": this.cf_921, //Your Email
                    // "cf_923" :  this.cf_923, //Your Email
                    "country": this.country, //Your Email
                    "cf_939": this.cf_939, //cf_939 other subject
                    "city": this.city, //Your Email
                    // file_3_1, //file
                    "captcha": this.captcha,
                    'contact-us-url': 'https://iaam.se/training-courses',
                    'send': 'send',
                    'form_type': 'course',
                    'cf_977': this.cf_977,
                    'cf_979': this.cf_979,
                    'cf_975': this.cf_975,
                };

                $.ajax({ //Process the form using $.ajax()
                    type: 'GET', //Method type
                    url: "request.php", //Your form processing file URL
                    data: postForm, //Forms name
                    dataType: 'json',
                    success: function(data) {
                        training_courses.btn_disabled = false;
                        if (data.status === "success") {
                            window.scroll({
                                behavior: 'smooth',
                                left: 0,
                                top: document.getElementById("training_courses").offsetTop + 20
                            });
                            training_courses.formSubmitted = true;

                        } else if (data.status === "captcha") {
                            training_courses.formCaptchaError = true;
                        }
                        getCaptcha();
                    }
                });

            }
        }
    })

    function getCaptcha() {
        document.querySelector(".captcha-image").src = 'captcha.php?' + Date.now();

    }
</script>

<?php include("footer.php"); ?>