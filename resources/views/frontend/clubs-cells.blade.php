@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Clubs and Cells</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Clubs and Cells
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

        <div class="overiview-sec ptb-30">
            <div class="container-wrapper">
                <div class="row">

                    <div class="col-md-8 order-md-0 order-1 ">
                        <div class="food-court">
                            <h3 class="spl-sub-title">Clubs and Cells </h3>
                            <h5 class="text-bold">Overview</h5>
                            <p>SSEC provides a vibrant ecosystem of clubs and cells that empower students to explore their passions, develop diverse skills, and engage in creative, intellectual, and social pursuits. These platforms are designed to foster collaboration, teamwork, and leadership, encouraging students to step beyond their comfort zones and achieve holistic personal and professional growth. Coordinators actively mentor and guide students, promoting active participation and ensuring that each student can make the most of these opportunities.
                            </p>
                            <h3 class="spl-sub-title">Prominent Clubs: </h3>
                            <ul>
                                <li>Podcast Club </li>
                                <li>Gen Alpha Coders </li>
                                <li>Code Chase Club </li>
                                <li>Goal Setter Club </li>
                                <li>Fusion Frame Club </li>
                                <li>Entrepreneurship Club </li>
                                <li>Cultural Club – Sree Sakthi Sync’d Souls Cultural Academy </li>
                            </ul>
                            <h3 class="spl-sub-title">Prominent Cells: </h3>
                            <ul>
                                <li>Women Empowerment Cell</li>
                                <li>Knowledge Hunt </li>
                                <li>National Service Scheme (NSS)</li>
                            </ul>
                            <p>These clubs and cells act as vibrant hubs of creativity, innovation, leadership, and social responsibility. They organize workshops, competitions, awareness programs, and community outreach initiatives, bridging the campus with society. Participation in these platforms ensures holistic development, enabling students to pursue their passions, strengthen their skills, and contribute meaningfully to both the college and the wider community.
                            </p>
                            <h3 class="spl-sub-title"> Road Map</h3>
                            <h5 class="ms-3">Clubs</h5>
                            <div class="groups">
                                <div class="fees_structure">
                                    <table class="my-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Details</th>
                                                <th>Download</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Clubs -->
                                            <tr>
                                                <td>1</td>
                                                <td>PODCAST CLUB</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_2.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td>Goal Setters Club </td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_3.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td>Goal Setters Club</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_4.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td>CODE CHASE CLUB </td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_5.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>5</td>
                                                <td>CODE CHASE CLUB</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_6.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>6</td>
                                                <td>GEN ALPHA CODERS</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_7.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>7</td>
                                                <td>Fusion Frame Club</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_8.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>8</td>
                                                <td>ENTREPRENEURSHIP CLUB</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_9.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>9</td>
                                                <td>ENTREPRENEURSHIP CLUB</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_10.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <h5 class="ms-3">cell</h5>
                            <div class="groups">
                                <div class="fees_structure">
                                    <table class="my-4" border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse; text-align:center;">
                                        <thead>
                                            <tr>
                                                <th>S.No</th>
                                                <th>Details</th>
                                                <th>Download</th>
                                            </tr>
                                        </thead>
                                        <tbody> 
                                            <!-- Cell -->
                                            <tr>
                                                <td>10</td>
                                                <td>Women Empowerment Cell</td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_12.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>11</td>
                                                <td>NATIONAL SERVICE SCHEME </td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_13.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr>
                                            <tr>
                                                <td>12</td>
                                                <td>KNOWLEDGE HUNT </td>
                                                <td><a href="{{ asset('assets/documents/clubs-cell/Club_2025_Page_14.pdf')}}" target="_blank"><i class="fa-solid fa-eye"></i>PDF</td>
                                            </tr> 
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <h3 class="spl-sub-title">Photo gallery </h3>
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
