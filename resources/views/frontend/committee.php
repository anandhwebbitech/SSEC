@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">

        <!-- Start Pages Banner Area -->

        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>About Us</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">

                                        Home

                                    </a>

                                </li>

                                <li class="d-inline-block">

                                    About Us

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

        <!-- End Pages Banner Area -->



        <div class="overiview-sec ptb-30 mb-5">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-md-8 order-md-0 order-1 ">

                        <div class="committee-section">

                            <div class="">

                                <div class="title">

                                    <h2 class="d-flex align-items-center section-title">

                                        Committee

                                    </h2>

                                </div>

                                <!-- Planning and Evaluation Committee -->

                                <div class="committee-table p-3">

                                    <h3>360° INSTITUTIONAL CORE COMMITTEE</h3>

                                    <div class="table-responsive">

                                        <table>

                                            <thead>

                                                <tr>

                                                    <th>Sl. No.</th>

                                                    <th>Responsibility</th>

                                                    <th>Faculty Name</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <tr>

                                                    <td>1</td>

                                                    <td>Accounts Section</td>

                                                    <td>Mr.R.Dhanabalan,Accountant<br>Ms.S.Nithya,OE</td>

                                                </tr>

                                                

                                                <tr>

                                                    <td>2</td>

                                                    <td>Admission Officer</td>

                                                    <td>Mr.K.Muthuramu,AO<br>Mr.R.Naresh,AP/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>3</td>

                                                    <td>Alumni Association</td>

                                                    <td>Dr.S.Gokuldev,Dean-CSE<br>Mr.C.Karthick Senthilkumar,AP/ECE</td>

                                                </tr>

                                                <tr>

                                                    <td>4</td>

                                                    <td>Anti Ragging</td>

                                                    <td>Dr.K.Renganathan,HoD/Maths<br>Ms.M.Savitha,AP/Maths</td>

                                                </tr>

                                                <tr>

                                                    <td>5</td>

                                                    <td>CDAC</td>

                                                    <td>Dr.P.Shreenandhini,AP/DET<br>Ms.G.Akila,AP/DET</td>

                                                </tr>

                                                <tr>

                                                    <td>6</td>

                                                    <td>Central Library </td>

                                                    <td>Mr.S.Muthuselvam,CL<br>Mr.Rajendran,LE</td>

                                                </tr>

                                                <tr>

                                                    <td>7</td>

                                                    <td>Club Activities Overall Convenor</td>

                                                    <td>Dr.S.Vijayashanthy,HoD/CIVIL<br>Ms.I.Roshini,PC-CSE</td>

                                                </tr>

                                                <tr>

                                                    <td>8</td>

                                                    <td>COE-Examination Cell Coordinator</td>

                                                    <td>Dr.M.Maniraj,CoE<br>Mr.B.Logesh,DCOE</td>

                                                </tr>

                                                <tr>

                                                    <td>9</td>

                                                    <td>Computer Service and Maintenance</td>

                                                    <td>Mr.R.Kalyan Kumar,SSA<br>Mr.P.Veerakali,SA</td>

                                                </tr>

                                                <tr>

                                                    <td>10</td>

                                                    <td>Consortium Coordinator</td>

                                                    <td>Dr.K.Renganathan,HoD/Maths<br>Dr.C.Sakthivel,HoD/English</td>

                                                </tr>

                                                <tr>

                                                    <td>11</td>

                                                    <td>Corporate Mail ID In charge</td>

                                                    <td>Ms.J.Jayasathya,AP/EEE<br>Ms.T.J.Rini Elamathi,AP/EEE</td>

                                                </tr>

                                                <tr>

                                                    <td>12</td>

                                                    <td>Cultural Activities</td>

                                                    <td>Ms.R.Mohanasanthiya,AP/DET<br>Dr.C.Prema,AP/PHY</td>

                                                </tr>

                                                <tr>

                                                    <td>13</td>

                                                    <td>Diploma Courses</td>

                                                    <td>Mr.M.Srinivasan,Principal/DC<br>Mr.P.Chakaravarthy,AC/DC</td>

                                                </tr>

                                                <tr>

                                                    <td>14</td>

                                                    <td>Discipline Coordinators & Student Affairs</td>

                                                    <td>Dr.M.Karthikeyan,HoD/ECE<br>Dr.S.R.Gibin,HoD/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>15</td>

                                                    <td>Extension Activities</td>

                                                    <td>Dr.S.R.Gibin,HoD/S&H<br>Mr.P.Chakaravarthy,AC/DC</td>

                                                </tr>

                                                <tr>

                                                    <td>16</td>

                                                    <td>Food Court ,Vending Machine</td>

                                                    <td>Mr.P.Rajendran,SAO<br>Ms.R.Swetha,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>17</td>

                                                    <td>Hostel Warden - Boys</td>

                                                    <td>Mr.S.Kumaravel,AP/DET<br>Mr.R.Naresh,AP/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>18</td>

                                                    <td>Hostel Warden - Girls</td>

                                                    <td>Dr.S.Vijayashanthy,HoD/CIVIL<br>Ms.J.Sworna Jo Lijha,AP/ECE</td>

                                                </tr>

                                                <tr>

                                                    <td>19</td>

                                                    <td>ICT Academy Coordinator</td>

                                                    <td>Ms.A.Kaviya,AP/ECE<br>Dr.S.Vignesh,AP/MECH</td>

                                                </tr>

                                                <tr>

                                                    <td>20</td>

                                                    <td>ID Card</td>

                                                    <td>Mr.R.Murugan,AP/S&H<br>Mr.S.Deepak,AP/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>21</td>

                                                    <td>IIT Spoken Tutorial</td>

                                                    <td>Ms.S.Vinothini,AP/DCT<br>Ms.M.Vinodhini,AP/DCT</td>

                                                </tr>

                                                <tr>

                                                    <td>22</td>

                                                    <td>Industry Visit & Tour Coordinator</td>

                                                    <td>Mr.S.Jayandran,AP/EEE<br>Mr.G.Manoj,AP/CIVIL</td>

                                                </tr>

                                                <tr>

                                                    <td>23</td>

                                                    <td>Infrastructure Development &Transport Manager</td>

                                                    <td>Mr.P.Rajendran,SAO<br>Mr.N.Vellingiri,EO</td>

                                                </tr>

                                                <tr>

                                                    <td>24</td>

                                                    <td>Innovation Coordinator</td>

                                                    <td>Dr.Y.Aboobucker,AP/MECH<br>Mr.D.K.Jayaram,AP/CIVIL</td>

                                                </tr>

                                                <tr>

                                                    <td>25</td>

                                                    <td>Institution Stock Verification-Convenor</td>

                                                    <td>Mr.V.Antony,AP/MECH <br>Mr.M.Premkumar,AP/MECH</td>

                                                </tr>

                                                <tr>

                                                    <td>26</td>

                                                    <td>Knowledge Hunt</td>

                                                    <td>Dr.P.Tamilselvi,AP/ECE<br>Ms.S.Anusha,AP/EEE</td>

                                                </tr>

                                                <tr>

                                                    <td>27</td>

                                                    <td>Local Authority Relations</td>
                                                    <td></td>

                                                </tr>

                                                <tr>

                                                    <td>28</td>

                                                    <td>NBA & NAAC Accreditation </td>

                                                    <td>Dr.M.Vijayakumar,HoD/Mech<br>Mr.R.Shivashankar,AP/MECH</td>

                                                </tr>

                                                <tr>

                                                    <td>29</td>

                                                    <td>NPTEL Coordinator</td>

                                                    <td>Ms.M.Benitta Mary,AP/DCT<br>Mr.K.Vinothkumar,AP/ECE</td>

                                                </tr>

                                                <tr>

                                                    <td>30</td>

                                                    <td>NSS Programme Officer</td>

                                                    <td>Mr.D.Sachinkumar,AP/S&H<br>Ms.M.R.Deepa,PD</td>

                                                </tr>

                                                <tr>

                                                    <td>31</td>

                                                    <td>Oracle COE</td>

                                                    <td>Ms.R.Pavithra,PC/DCT<br>Ms.S.Keerthipriya,AP/DCT</td>

                                                </tr>

                                                <tr>

                                                    <td>32</td>

                                                    <td>PRO & Purchase</td>

                                                    <td>Dr.S.Poornima,PRO<br>Ms.M.Sakthisuganya,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>33</td>

                                                    <td>Product Design COE</td>

                                                    <td>Mr.R.Midhun,AP/MECH<br>Dr.Y.Aboobucker,AP/MECH</td>

                                                </tr>

                                                <tr>

                                                    <td>34</td>

                                                    <td>Professional Bodies</td>

                                                    <td>Dr.Vijayalakshmi,ASP/ECE<br>Dr.C.Sakthivel,HoD/English</td>

                                                </tr>

                                                <tr>

                                                    <td>35</td>

                                                    <td>Research Coordinator</td>

                                                    <td>Dr.E.Nandakumar,HoD/EEE<br>Dr.S.Ashokkumar,AP/S&H</td>

                                                </tr>



                                                <tr>

                                                    <td>36</td>

                                                    <td>Rovan ERP & Biometric Coordinator</td>

                                                    <td>Ms.M.Sakthisuganya,OE<br>Ms.R.Swetha,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>37</td>

                                                    <td>Scholarship & Approval Section</td>

                                                    <td>Ms.K.Habitha Banu,OE<br>Ms.S.Nithya,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>38</td>

                                                    <td>Seminar Hall, Convention Centre & PA Systems</td>

                                                    <td>Mr.R.Sureshkumar,AP/S&H<br>Mr.J.Samuvel,AP/EEE</td>

                                                </tr>

                                                <tr>

                                                    <td>39</td>

                                                    <td>Social Media & Digital Marketing</td>

                                                    <td>Mr.K.Muthuramu,AO<br>Mr.A.Firose,Graphic Designer</td>

                                                </tr>

                                                <tr>

                                                    <td>40</td>

                                                    <td>Staff Welfare Club</td>

                                                    <td>Mr.R.Manikandan,DCOE<br>Ms.S.Suguna,AP/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>41</td>

                                                    <td>Stationary In charge</td>

                                                    <td>Ms.S.Kalapanadevi,AP/S&H<br>Ms.N.Sheeba,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>42</td>

                                                    <td>Store In charge</td>

                                                    <td>Mr.P.Rajendran,SAO<br>Ms.A.Kiruthika,OE</td>

                                                </tr><tr>

                                                    <td>43</td>

                                                    <td>TN-Startup Pre Incubation Centre</td>

                                                    <td>Dr.S.Vijayashanthy,HoD/CIVIL<br>Mr.Sivasanthosh,AP/CIVIL</td>

                                                </tr>

                                                <tr>

                                                    <td>44</td>

                                                    <td>Training and Placement In charge</td>

                                                    <td>Ms.M.Sasikala,PT </td>

                                                </tr>

                                                <tr>

                                                    <td>45</td>

                                                    <td>UGC, AICTE , AU & ISO Coordination  </td>

                                                    <td>Mr.R.Shivasankar,AP/MECH<br>Mr.R.Sureshkumar,AP/S&H</td>

                                                </tr>

                                                <tr>

                                                    <td>46</td>

                                                    <td>Uniform In charge</td>

                                                    <td>Dr.C.S.Gomathi,AP/Maths<br>Ms.G.Bhuvaneshwari,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>47</td>

                                                    <td>Website Coordinator</td>

                                                    <td>Ms.K.Gayathree,ECR<br>Ms.M.Sakthisuganya,OE</td>

                                                </tr>

                                                <tr>

                                                    <td>48</td>

                                                    <td>Women Empowerment Cell</td>

                                                    <td>Dr.M.Pradeepa,AP/S&H<br>Dr.Jeya S Shemona,AP/ECE</td>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                                <!-- Discipline and Welfare Committee -->

                                <!-- <div class="committee-table p-3 mt-4">

                                    <h3>2. Discipline and Welfare Committee</h3>

                                    <div class="table-responsive">

                                        <table>

                                            <thead>

                                                <tr>

                                                    <th>Sl. No.</th>

                                                    <th>Name</th>

                                                    <th>Position</th>

                                                    <th>Category</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <tr>

                                                    <td>1</td>

                                                    <td>Mr. Karthik M</td>

                                                    <td>Chairman</td>

                                                    <td>Discipline Officer</td>

                                                </tr>

                                                <tr>

                                                    <td>2</td>

                                                    <td>Ms. Priya D</td>

                                                    <td>Member</td>

                                                    <td>Faculty</td>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div> -->

                                <!-- Anti Drug Committee -->

                                <!-- <div class="committee-table p-3 mt-4">

                                    <h3>3. Anti Drug Committee</h3>

                                    <div class="table-responsive">

                                        <table>

                                            <thead>

                                                <tr>

                                                    <th>Sl. No.</th>

                                                    <th>Name</th>

                                                    <th>Position (Chairman/Member)</th>

                                                    <th>Professional Designation</th>

                                                    <th>Telephone Number</th>

                                                    <th>Email</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <tr>

                                                    <td>1</td>

                                                    <td>Dr. S. Venkatesh</td>

                                                    <td>Chairman</td>

                                                    <td>Dean of Students</td>

                                                    <td>9876543210</td>

                                                    <td>venkatesh@srisakthi.edu.in</td>

                                                </tr>

                                                <tr>

                                                    <td>2</td>

                                                    <td>Mr. R. Naveen</td>

                                                    <td>Member</td>

                                                    <td>Asst. Professor</td>

                                                    <td>9865321047</td>

                                                    <td>naveen@srisakthi.edu.in</td>

                                                </tr>

                                            </tbody>

                                        </table>

                                    </div>

                                </div> -->

                            </div>

                        </div>

                    </div>



                    <div class="col-md-4  order-md-1 order-0 mb-md-0 mb-3">

                        <div class="list-sec">

                            <h4 class="text-center">About Institute</h4>

                            <div class="list-overview">

                                <ul>

                                    <li><a href="about.php">An Overview</a></li>

                                    <li><a href="vision.php">Vision & Mission</a></li>

                                    <li><a href="group-companies.php">Group of Companies</a></li>

                                    <li><a href="core-values.php">Core Values</a></li>

                                    <li><a href="chairman.php">Chairman’s Message</a></li>

                                    <li><a href="correspondent.php">Correspondent Message</a></li>

                                    <li><a href="pricipals-message.php">Principal’s Message</a></li>

                                    <li><a href="ceo-message.php">CEO’s Message</a></li>

                                    <li><a href="deans-message.php">Dean’s Message</a></li> 

                                    <li><a href="correspondent.php">Correspondent Message</a></li>

                                    <li><a href="board-of-management.php">Board of Management</a></li>

                                    <li><a href="mandatory.php">Mandatory Disclosure</a></li> 

                                    <li class="active"><a href="committee.php">Committee</a></li>

                                    <li><a href="academic-calendar.php">Academic Calendar</a></li>

                                    <li><a href="aicte.php">AICTE Statutory Committees</a></li> 

                                    <li><a href="administration.php">Administration</a></li>

                                    <li><a href="organogram.php">Organogram </a></li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>
@endsection