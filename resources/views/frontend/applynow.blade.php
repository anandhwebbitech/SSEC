 @extends('frontend.app')
 @section('content')
 <style>

 </style>
 <div class="pages-banner-area">

     <div class="container-wrapper">

         <div class="row">

             <div class="col-lg-7">

                 <div class="pages-title">

                     <h2>Apply Now</h2>

                     <ul class="list-unstyled ps-0 mb-0">

                         <li class="d-inline-block">

                             <a class="text-decoration-none" href="{{ route('sakthiindex') }}">

                                 Home

                             </a>

                         </li>

                         <li class="d-inline-block">

                             Apply Now

                         </li>

                     </ul>

                 </div>

             </div>

             <div class="col-lg-5">

                 <div class="pages-image">

                     <img src="{{ asset('assets/img/pages/pages-1.jpg')}}" alt="pages-image">

                 </div>

             </div>

         </div>

     </div>



 </div>

 <div class="apply-now ptb-30">
     <div class="container-wrapper">
         <div class="row">
             <div class="col-md-6 apply-form-content col-12">
                 <h2>Why SSEC?</h2>
                 <div class="mt-4">
                     <div class="info-grid">

                         <div class="info-card">
                             <h4 class="check-title" style="font-family: math !importent;">Industry Integrated Institute
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">Flexible, Industry–Supported Curriculum
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">Excellent Academic Achievements
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">State-of-the-Art Laboratories
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">Industry-Powered Centres of Excellence
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">Real-Time, Project-Based Learning
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">Excellence in Research & Innovation
                             </h4>
                         </div>

                         <div class="info-card">
                             <h4 class="check-title">24/7 Library Access</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Student-Driven Technical, Social & Cultural Clubs</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Fully WiFi-Enabled Campus</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Gym, Indoor & Outdoor Sports Facilities</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Vibrant Campus Life</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Safe, Secure On-Campus Accommodation</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Multi-Cuisine Food Court</h4>
                         </div>
                         <div class="info-card">
                             <h4 class="check-title">Active Global Alumni Network</h4>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-md-6 col-12">

                 <div class="apply-modal" id="">
                     <div class="apply-modal-content">

                         <h3>Application Form</h3>


                         <form id="applyForm" class="row">
                             @csrf

                             <div class="form-group col-sm-6 col-12">
                                 <label>Name *</label>
                                 <input type="text" name="name" required placeholder="Enter Name">
                             </div>

                             <div class="form-group col-sm-6 col-12">
                                 <label>Father name *</label>
                                 <input type="tel" name="fathername" required placeholder="Enter Father Name">
                             </div>
                             <div class="form-group col-sm-6 col-12">
                                 <label>Date of Birth *</label>
                                 <input type="date" name="dob" required>
                             </div>

                             <div class="form-group col-sm-6 col-12">
                                 <label>Whatsapp Number *</label>
                                 <input type="tel" name="whatsapp" required placeholder="Enter WhatsApp number">
                             </div>

                             <div class="form-group col-sm-6 col-12">
                                 <label>District</label>
                                 <input type="text" name="district">
                             </div>

                             <div class="form-group col-sm-6 col-12">
                                 <label>Community *</label>
                                 <input type="text" name="community" required>
                             </div>
                             <div class="form-group col-sm-12 col-12">
                                 <label>Email*</label>
                                 <input type="text" name="email" required placeholder="Enter Email">
                             </div>
                             <div class="form-group">
                                 <label>Degree *</label>
                                 <select name="degree" id="degree" required>
                                     <option value="">Select Course</option>
                                     <option value="UG">UG</option>
                                     <option value="PG">PG</option>
                                     <option value="Diploma">Diploma</option>
                                 </select>
                             </div>

                             <div class="form-group">
                                 <label>Desired Program *</label>
                                 <select name="program" id="program" required>
                                     <option value="">Select Program</option>
                                 </select>
                             </div>

                             <div class="form-group">
                                 <label>Name of the person referred</label>
                                 <input type="text" name="referred_by">
                             </div>

                             <button type="submit" class="primary-btn w-max m-auto submi">Submit Application</button>
                         </form>
                     </div>
                 </div>

             </div>
         </div>
     </div>
 </div>

 
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script>
    // document.addEventListener("DOMContentLoaded", function() {

    //     const degreeSelect = document.getElementById("degree");
    //     const programSelect = document.getElementById("program");

    //     const courses = {
    //         UG: [
    //             "B.E. Artificial Intelligence and Machine Learning",
    //             "B.E. Computer Science and Engineering",
    //             "B.E. Civil Engineering",
    //             "B.E. Cyber Security",
    //             "B.E. Electronics and Communication Engineering",
    //             "B.E. Electrical and Electronics Engineering",
    //             "B.E. Mechanical Engineering",
    //             "B.E. Mechatronics Engineering",
    //             "B.Tech. Artificial Intelligence and Data Science",
    //             "B.Tech. Information Technology"
    //         ],
    //         PG: [
    //             "M.E. Computer Science Engineering",
    //             "M.E. VLSI Design"
    //         ],
    //         Diploma: [
    //             "Automobile Engineering",
    //             "Computer Science Engineering",
    //             "Electronics and Communication Engineering",
    //             "Electrical and Electronics Engineering",
    //             "Mechanical Engineering"
    //         ]
    //     };

    //     degreeSelect.addEventListener("change", function() {
    //         const selectedDegree = this.value;

    //         // Reset program dropdown
    //         programSelect.innerHTML = '<option value="">Select Program</option>';

    //         if (courses[selectedDegree]) {
    //             courses[selectedDegree].forEach(course => {
    //                 const option = document.createElement("option");
    //                 option.value = course;
    //                 option.textContent = course;
    //                 programSelect.appendChild(option);
    //             });
    //         }
    //     });

    // });
    // const openBtn = document.getElementById('openApplyForm');
    // const closeBtn = document.getElementById('closeApplyForm');
    // const modal = document.getElementById('applyModal');


    // openBtn.onclick = () => modal.classList.add('show');
    // closeBtn.onclick = () => modal.classList.remove('show');


    // window.onclick = (e) => {
    //     if (e.target === modal) {
    //         modal.classList.remove('show');
    //     }
    // };
    // $(document).on('submit', '#applyForm', function(e) {
    //     e.preventDefault();

    //     let formData = $(this).serialize();

    //     $.ajax({
    //         url: "{{ route('apply.send') }}",
    //         type: "POST",
    //         data: formData,
    //         beforeSend: function() {
    //             $('.primary-btn').text('Sending...').prop('disabled', true);
    //         },
    //         success: function(response) {
    //             alert('Application submitted successfully!');
    //             $('#applyForm')[0].reset();
    //             $('#closeApplyForm').click();
    //         },
    //         error: function(xhr) {
    //             alert('Something went wrong. Please try again.');
    //         },
    //         complete: function() {
    //             $('.primary-btn').text('Submit Application').prop('disabled', false);
    //         }
    //     });
    // });
</script>
 @endsection