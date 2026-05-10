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

<!-- <section class="internalBanner">
    <div class="container-fluid p-0">
        <div class="overlay"></div>
        <img class="img-fluid w-100" src="img/About Page/banner size = 1920 X 650px.jpg" alt="About us">
        <div class="bannerContent">
            <div class="mainContent">
                <h1>Driving Innovation, Inspiring Growth</h1>
                <p>We leverage high-end innovation to stimulate growth for your organization</p>
            </div>
        </div>
    </div>
</section> -->

<section class="aboutPage">
    <div class="container">
        <div class="titleTxt">Contact Us</div>
        <hr class="horizontal-lines">
    </div>
</section>
<!-- OurDomains section -->
<section class="OurActivities contact_icon mt-lg-1 pt-lg-2">
    <div class="container-fluid">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="card shadow bg-white rounded">
                        <div class="card-body">
                            <i class="fas fa-map-marker-alt"></i>
                            <h5>Office Address</h5>
                            <p>Gammalkilsvägen 18, Ulrika 590 53, Sweden</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="card shadow bg-white rounded">
                        <div class="card-body">
                            <i class="fas fa-phone-square-alt"></i>
                            <h5>Phone Number</h5>
                            <p><a href="#">(+46) 1313-2424</a></p>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="card shadow bg-white rounded">
                        <div class="card-body">
                            <i class="fas fa-envelope"></i>
                            <h5>Email</h5>
                            <p><a href="mailto:contact@iaam.se">contact@iaam.se</a></p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- OurDomains section End -->

<section class="contact_form">
    <div class="container">
        <div class="row">
            <script>
                Vue.use(VeeValidate); // good to go.
            </script>
            <div class="col-lg-8 offset-lg-2" id="contact-us-form">
                <div class="titleTxt">Get In Touch With Us</div>
                <hr class="horizontal-lines-2 mb-lg-2 mt-lg-2">
                <p class="text-center">To avail our services, collaborate with us, participate in our consortiums, and much more, fill out the form below.</p>
                <form class="mt-30" @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted">



                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group" :class="{'has-error': errors.has('title') }">
                                <select v-model="title" v-validate.initial="title" data-rules="required" class="form-control">
                                    <option value="">Please select title</option>
                                    <option value="Professor">Professor</option>
                                    <!-- <option value="Assoc. Prof.">Assoc. Prof.</option> -->
                                    <!-- <option value="Assist. Prof.">Assist. Prof.</option> -->
                                    <option value="Dr.">Dr.</option>
                                    <!-- <option value="Technician">Technician</option> -->
                                    <!-- <option value="Engineer">Engineer</option> -->
                                    <option value="Mr.">Mr.</option>
                                    <option value="Ms.">Ms.</option>
                                    <option value="Mrs.">Mrs.</option>
                                </select>
                                <p class="text-danger" v-if="errors.has('title')">{{ errors.first('title') }}</p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group" :class="{'has-error': errors.has('subject') }">
                                <select data-rules="required" v-validate.initial="subject" v-model="subject" class="form-control">
                                    <option value="">Please select subject</option>
                                    <option value="Event proposal">Training & Education</option>
                                    <option value="Event proposal">Translational Research</option>
                                    <option value="Special issue proposal">Technology Transfer</option>
                                    <option value="Nomination for awards">Infrastructure Developments</option>
                                    <option value="Membership">Consortium Proposal</option>
                                    <option value="Project Proposal">Project Proposal</option>
                                    <option value="Consultancy">Consultancy</option>
                                    <option value="Industrial Training">Industrial Training</option>
                                    <option value="Career">Career</option>

                                </select>
                                <p class="text-danger" v-if="errors.has('subject')">{{ errors.first('subject') }}</p>
                            </div>
                        </div>



                        <div class="col-lg-6">
                            <div class="form-group" :class="{'has-error': errors.has('first_name') }">
                                <input type="text" class="form-control" data-rules="required" v-validate.initial="first_name" v-model="first_name" placeholder="First Name*">
                                <p class="text-danger" v-if="errors.has('first_name')">{{ errors.first('first_name') }}</p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group" :class="{'has-error': errors.has('last_name') }">
                                <input type="text" class="form-control" data-rules="required" v-validate.initial="last_name" v-model="last_name" placeholder="Last Name*">
                                <p class="text-danger" v-if="errors.has('last_name')">{{ errors.first('last_name') }}</p>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" class="form-control" v-model="affiliation" placeholder="Affiliation">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group" :class="{'has-error': errors.has('email') }">
                                <input type="text" v-validate.initial="email" data-rules="required|email" class="form-control " v-model="email" placeholder="Email Address*" autocomplete="off">
                                <p class="text-danger" v-if="errors.has('email')">{{ errors.first('email') }}</p>
                            </div>
                        </div>

                    </div>



                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <textarea class="form-control" v-model="message" placeholder="Write A Message..."></textarea>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <!-- <label>Enter Captcha</label> -->
                                <input type="text" data-rules="required"
                                placeholder="please enter security code"
                                 v-validate.initial="captcha" v-model="captcha" class="form-control" name="captcha" id="captcha">
                                <p class="text-danger" v-if="errors.has('captcha')">{{ errors.first('captcha') }}</p>
                                <p class="text-danger" v-if="formCaptchaError">Captcha is invalid.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <!-- <label>Captcha Code</label> -->
                                <img src="captcha.php" class="captcha-image"><i class="fas fa-redo refresh-captcha"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">



                        <!-- <div class="elem-group">
                            <label for="captcha">Please Enter the Captcha Text</label>
                            <img src="captcha.php" alt="CAPTCHA" class="captcha-image"><i class="fas fa-redo refresh-captcha"></i>
                            <br>
                            <input type="text" id="captcha" name="captcha_challenge" pattern="[A-Z]{6}">
                        </div> -->

                        <div class="col-lg-12 mt-3">
                            <div class="form-group">
                                <!-- <label class="submit__control"> -->
                                <!-- <div class="submit__generated">
                                    </div> -->
                                <!-- <i class="fas fa-sync-alt"></i> -->
                                <!-- <span class="submit__error hide">Incorrect value</span>
                                    <span class="submit__error--empty hide">Required field cannot be left blank</span> -->
                                <!-- </label> -->
                                <input type="submit" name="send" value="Send" class="btn btn-primary">

                                <!-- <div class="submit__overlay"></div> -->
                            </div>
                            <!-- <button class="btn">Submit</button> -->
                        </div>
                    </div>


                </form>
                <div v-else>

                    <div class="alert alert-success fade show alert-dismissible" role="alert">
                        <strong><i class="fa fa-check-circle" aria-hidden="true"></i></strong> Form submitted <b>successfully</b>!.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="contact_map">
    <div class="container-fluid p-0">

        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d8427.216026575985!2d15.433931!3d58.1265351!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xd9aea0e93851d560!2sInstitute%20of%20Advanced%20Materials!5e0!3m2!1sen!2sin!4v1608982546313!5m2!1sen!2sin" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
</section>
<!-- Banner Close layout  -->

<script>
    Vue.use(VeeValidate)


    var contact_us = new Vue({
        el: '#contact-us-form',
        data: {
            title: '',
            subject: '',
            email: '',
            last_name: '',
            first_name: '',
            affiliation: '',
            message: '',
            captcha: '',
            formSubmitted: false,
            formCaptchaError: false
        },
        methods: {
            validateBeforeSubmit(e) {
                this.$validator.validateAll();
                if (!this.errors.any()) {
                    this.submitForm()
                }
            },
            submitForm() {
                var postForm = { //Fetch form data
                    'captcha': this.captcha,
                    'last_name': this.last_name,
                    'title': this.title,
                    'subject': this.subject,
                    'email': this.email,
                    'affiliation': this.affiliation,
                    'message': this.message,
                    'first_name': this.first_name,
                    'contact_us_url': 'https://iaam.se/contact-us',
                    'send': 'send',
                    'form_type': 'contact-us',
                };

                $.ajax({ //Process the form using $.ajax()
                    type: 'GET', //Method type
                    url: 'request.php', //Your form processing file URL
                    data: postForm, //Forms name
                    dataType: 'json',
                    success: function(data) {

                        if (data.status === "success") {
                            contact_us.formSubmitted = true;
                        } else if (data.status === "captcha") {
                            contact_us.formCaptchaError = true;
                        }


                    }
                });

            }
        }
    })
    var refreshButton = document.querySelector(".refresh-captcha");
    refreshButton.onclick = function() {
        document.querySelector(".captcha-image").src = 'captcha.php?' + Date.now();
    }
</script>

<?php include("footer.php"); ?>