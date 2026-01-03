@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Hostel</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Hostel
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="pages-image">
                            <img src="assets/img/pages/pages-1.jpg" alt="pages-image">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="overiview-sec ptb-30">
            <div class="container-wrapper">
                <div class="row">

                    <div class="col-md-8 library order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">Library</h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>SSEC provides well-structured and comfortable hostel facilities for both boys and girls in separate buildings, ensuring privacy and a secure living environment. Each hostel room allows students to use their own computers and access high-speed Wi-Fi, supporting both academic and personal needs. The hostels feature a spacious mess with a modern dining hall and kitchen, offering separate seating arrangements for boys and girls. To enhance convenience, all hostels are equipped with solar water heaters, ensuring a steady supply of hot water throughout the day. The campus also emphasizes safety, cleanliness, and a supportive community atmosphere, making the hostel experience both comfortable and enriching for all students.
                            </p>
                            <h4>Boys Hostel </h4>
                            <div class="my-4">
                                <div class="groups">
                                    <div>
                                        <table class="mt-4 w-100">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Room Type</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>4 sharing room</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>6 sharing room</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>3 sharing room for staff members</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <p><strong class="text-dark">Note : </strong>Two majestic buildings are there in A & B Blocks in which 42 rooms allocated for students and 3 rooms for
                                staff members in A-Block & in B-Block, 84 rooms for students and 5 rooms for staff members. Rooms with AC facility are also available in A Block.
                            </p>

                            <h4>Girls Hostel</h4>
                            <div class="my-4">
                                <div class="groups">
                                    <div>
                                        <table class="mt-4 w-100">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Room Type</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>4 sharing room</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>3 sharing room for staff members</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <p><strong class="text-dark">Note : </strong>A vast building with 41 rooms allocated for students and 3 rooms for staff members.
                            </p>


                            <p class="mb-1"><strong class="text-dark">Hostel Rules and Regulations – SSEC</strong></p>
                            <ul>
                                <li>All residents must return to the hostel on the college reopening date.</li>
                                <li>Only allotted residents are permitted inside the hostel; no outsiders are allowed.</li>
                                <li>Residents who allow outsiders into their rooms without permission will face strict disciplinary action, including possible expulsion from the hostel.</li>
                                <li>Students must occupy only the rooms allotted to them and are not permitted to transfer or exchange rooms with other residents.</li>
                                <li>Residents must not sleep in rooms assigned to others.</li>
                                <li>Students are advised to keep only minimal cash and low-value items in their rooms to prevent theft.</li>
                                <li>The hostel authorities are not responsible for any loss or theft of personal belongings. Residents must take necessary precautions to secure their items.</li>
                                <li>Day scholars are strictly prohibited from entering the hostel. Residents who allow day scholars inside their rooms will face disciplinary action.</li>
                                <li>Every hostel resident will be issued a Hostel Identity Card, which must be carried at all times and produced when requested by security or hostel officials.</li>
                                <li>Residents should avoid keeping expensive or valuable items inside the hostel premises.</li>
                                <li>Residents are expected to maintain decency in their attire at all times within the hostel.</li>
                            </ul>

                            <h5><strong>EMERGENCY</strong></h5>
                            <P>In case of emergency, residents are informed to contact Warden / Dean / CEO for immediate assistance </P>
                            <p>Anyone falling sick is advised to inform Warden / Dean / CEO for immediate assistance before going to Hospital </p>

                            <h5><strong>MESS FACILITIES</strong></h5>
                            <p class="mb-1"><strong class="text-dark">Hostel Mess Rules – SSEC</strong></p>
                            <ul>
                                <li>Mess charges will be calculated on a sharing/dividing system.</li>
                                <li>Residents and their guests are not allowed to enter the kitchen without prior permission.</li>
                                <li>Residents must take their meals only in the mess allotted to them and strictly adhere to the prescribed mess timings.</li>
                                <li>Residents who waste food will be liable to a fine.</li>
                                <li>Residents leaving the hostel for Industrial Visits of three days or more will be eligible for a reduction in mess charges.</li>
                                <li>In case of emergency leave, residents must inform their absence either personally or through their parents via phone to the hostel information service. This enables the mess supervisor to apply for appropriate mess fee reduction. Upon return, a copy of the medical certificate and the college leave application form (duly signed by the class tutor) must be submitted to the hostel administration office.</li>
                                <li>Residents must obtain a token for any extra side dishes such as chicken, mutton, chilli gobi, omelet, egg, or mushroom fry.</li>
                                <li>Residents are not permitted to bring food from outside into the hostel.</li>
                            </ul>
                            <p class="mb-1"><strong class="text-dark">Mess Timings:</strong></p>
                            <ul>
                                <li>Morning Tea: 6:00 am – 6:30 am</li>
                                <li>Breakfast: 7:30 am – 8:30 am</li>
                                <li>Lunch: 12:30 pm – 1:30 pm</li>
                                <li>Evening Tea: 5:00 pm – 5:45 pm</li>
                                <li>Dinner: 8:00 pm – 9:00 pm</li>
                            </ul>
                            <p class="mb-1"><strong class="text-dark">Note: Non-vegetarian food is served three times a week, including Sundays. </strong></p>

                            <h5><strong>Medical Center </strong></h5>
                            <p>SSEC Medical Centre within the campus provides comprehensive care and emergency services for students and staff members. It is well-equipped with all necessary medical aids and a team of skilled Medical officer and Staff nurse are available 24/7, ready to tackle any health challenge that comes the way. The facility is rightly placed for quick accessibility, benefitting hostel dwellers as well as dayscholars. With utmost care, the Centre ensures immediate attention in times of crisis.</p>
                            <p class="mb-1"><strong class="text-dark">Working Hours : 8.00 am to 8.00 pm </strong></p>
                            <h4 class="spl-sub-title mt-4">Photo Gallery </h4>

                            <div class="gallery-images">
                                <div class="gallery">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/1.webp" alt="Image 1" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/2.webp" alt="Image 2" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/3.webp" alt="Image 3" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/4.webp" alt="Image 4" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/5.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/6.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/7.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/8.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/hostel/9.webp" alt="Image 5" onclick="openLightbox(this)">
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <div class="col-md-4 order-md-1 order-0 mb-md-0 mb-3">
                        @include('frontend.campus-life')

                    </div>

                </div>
            </div>
        </div>


    </div>
 @endsection
