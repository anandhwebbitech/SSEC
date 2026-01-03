@extends('frontend.app')
 @section('content')

    <div id="smooth-scroll-js">


        <div class="pages-banner-area">

            <div class="container-wrapper">

                <div class="row">

                    <div class="col-lg-7">

                        <div class="pages-title">

                            <h2>Library</h2>

                            <ul class="list-unstyled ps-0 mb-0">

                                <li class="d-inline-block">

                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>

                                <li class="d-inline-block">
                                    Library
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
                            <p>The SSEC Library stands as the intellectual cornerstone of the institution, reflecting a steadfast commitment to continuous learning, innovation, and academic excellence. Thoughtfully designed to meet the diverse needs of students, faculty, and researchers, it provides a serene, inspiring, and resource-rich environment that fosters deep study, collaborative learning, and research-oriented exploration. The Library features a spacious reading hall and an advanced digital learning zone with a seating capacity for one hundred and fifty learners, offering a comfortable, fully air-conditioned space equipped with ergonomically designed furniture, optimal lighting, and an ambiance conducive to focused study. Its carefully curated collection supports the academic, professional, and intellectual growth of the entire campus community, including over four thousand volumes of books across more than twenty-two thousand titles, over six thousand e-books, printed journals, e-journals, magazines, and newspapers, encompassing reference works, textbooks, competitive exam guides, project reports, and specialized resources for engineering, technology, and management disciplines.
                            </p>
                            <p>The Library seamlessly integrates traditional and digital learning, with all operations fully automated through modern library management software, allowing users to effortlessly search for resources by author, title, accession number, publisher, or subject heading, and to check real-time availability. A self-service KIOSK system enables students and faculty to borrow and return books independently, while the digital learning zone, with forty-eight multimedia computer systems, provides access to e-books, e-journals, CD/DVD collections, and online databases. Institutional memberships with DELNET, NPTEL, and the National Digital Library of India further enhance learning by providing inter-library loans, access to video lectures from premier institutes, and a wide range of educational content spanning multiple disciplines. The Library is monitored through RFID security gates and CCTV cameras, ensuring a safe and secure environment for all users.
                            </p>
                            <p>More than just a repository of information, the SSEC Library is a dynamic hub of knowledge and innovation, empowering students and faculty to explore, create, and excel. It offers a fully integrated environment for both independent and collaborative study, with multiple copies of key resources in the Reference and Stock Sections to ensure availability. Additional services such as photocopying, internet access, CD/DVD lending, and reference assistance make the Library a truly comprehensive academic support center. With dedicated departmental hours, a user-friendly approach, and a rich collection of national and international resources, the SSEC Library meets the intellectual, academic, and research needs of the campus community, establishing itself as a center of excellence and a cornerstone of scholarly life.
                            </p>
                            <h3 class="spl-sub-title">Library Rules & Regulations</h3>
                            <ul class="mission-list">
                                <li><strong>Membership:</strong> Users must register in the Library system to become members.</li>
                                <li><strong>Dress Code & Entry:</strong> Students must follow the prescribed dress code and sign the Gate Register before entering.</li>
                                <li><strong>Belongings:</strong> Personal items should be kept outside the Library.</li>
                                <li><strong>Note-Taking:</strong> Notes may be taken from books, journals, magazines, newspapers, and reports only on sheets provided by the Library.</li>
                                <li><strong>Silence:</strong> Strict silence must be observed. Conversations, discussions, or unnecessary chatting are prohibited.</li>
                                <li><strong>Mobile Phones:</strong> Usage of mobile phones is strictly not allowed.</li>
                                <li><strong>Search Facility:</strong> DELNET access is available for locating books.</li>
                                <li><strong>Book Care:</strong> Handle books responsibly. Marking, underlining, scribbling, tearing, or folding pages is strictly prohibited.</li>
                                <li><strong>Issue & Damage:</strong> Check books while issuing. Report damages immediately; otherwise, the borrower will be held accountable and fined.</li>
                                <li><strong>Book Recall:</strong> The Librarian may recall any book at any time.</li>
                                <li><strong>Reference Use:</strong> Reference books must be used only within the Library.</li>
                                <li><strong>Return:</strong> Replace books/journals/magazines in their proper places after use.</li>
                                <li><strong>Staff Relieving:</strong> Staff members leaving the institution must return borrowed books and clear dues. Books cannot be transferred to other members.</li>
                            </ul>
                            <h3 class="spl-sub-title">Library Services and Timings</h3>
                            <h4>Our Services</h4>
                            <ul class="mission-list">
                                <li>Book Circulation Service</li>
                                <li>Reference Service / Referral Service</li>
                                <li>Journals & General Magazines</li>
                                <li>Digital Library</li>
                                <li>Newspaper Section</li>
                            </ul>
                            <h4>Our Timings</h4>
                            <ul class="mission-list">
                                <li><strong>On All Working Days:</strong> 08:00 AM to 06:00 PM</li>
                                <li><strong>On Holidays:</strong> 09:00 AM to 04:00 PM</li>
                            </ul>
                            <h4>Library Membership Details </h4>
                            <div class="my-4">
                                <div class="groups">
                                    <div>
                                        <table class="mt-4 w-100 ">
                                            <thead>
                                                <tr>
                                                    <th>User Category</th>
                                                    <th>No. of Books Borrowing Eligibility</th>
                                                    <th>Can be Retained up to</th>
                                                    <th>Can be Renewed</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>UG Students</td>
                                                    <td>6</td>
                                                    <td>15 Days</td>
                                                    <td>Only Once</td>
                                                </tr>
                                                <tr>
                                                    <td>PG Students</td>
                                                    <td>8</td>
                                                    <td>20 Days</td>
                                                    <td>Only Once</td>
                                                </tr>
                                                <tr>
                                                    <td>Teaching Staff</td>
                                                    <td>10</td>
                                                    <td>90 Days</td>
                                                    <td>No Renewal</td>
                                                </tr>
                                                <tr>
                                                    <td>Non Teaching Staff</td>
                                                    <td>4</td>
                                                    <td>30 Days</td>
                                                    <td>No Renewal</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <h4>Statistics</h4>
                            <div class="my-4">
                                <div class="groups">
                                    <div>
                                        <table class="mt-4 w-100">
                                            <thead>
                                                <tr>
                                                    <th>S. No</th>
                                                    <th>Description</th>
                                                    <th>Available Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Total No. of Volumes (Books)</td>
                                                    <td>4112</td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>Total No. of Titles (Books)</td>
                                                    <td>22394</td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>Journals</td>
                                                    <td>105</td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>E-Journals</td>
                                                    <td>2902</td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>E-Books</td>
                                                    <td>6199</td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>Magazines</td>
                                                    <td>15</td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>News Papers</td>
                                                    <td>12</td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>Library Management Software</td>
                                                    <td>1</td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>Reading Room Seating Capacity</td>
                                                    <td>150</td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>Multi Media PC</td>
                                                    <td>48</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <h4>Open Access Journal and Links </h4>
                            <p><a href="https://www.mkce.ac.in/library.php" target="_blank">https://www.mkce.ac.in/library.php</a></p>
                            <p>use the same content in the tab Open Access Journal and Links</p>
                            <h4>Contact</h4>
                            <div class="my-4">
                                <div class="groups">
                                    <div>
                                        <table class="mt-4 w-100 table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Library Staff</th>
                                                    <th>Designation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Mr. Muthuselvam S</td>
                                                    <td>Librarian</td>
                                                </tr>
                                                <tr>
                                                    <td>Mr. Rajendran S</td>
                                                    <td>Asst. Librarian</td>
                                                </tr>
                                                <tr>
                                                    <td>Ms. Sheeba N</td>
                                                    <td>Supporting Staff</td>
                                                </tr>
                                                <tr>
                                                    <td>Ms. Kiruthika A</td>
                                                    <td>Technical Assistant</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <h3 class="spl-sub-title">Photo Gallery</h3>
                            <div class="gallery-images">
                                <div class="gallery">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/library/1.webp" alt="Image 1" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/library/2.webp" alt="Image 2" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/library/3.webp" alt="Image 3" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/library/4.webp" alt="Image 4" onclick="openLightbox(this)">
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-12">
                                            <img class="w-100 m-auto mb-3 mx-2" src="assets/img/new-images/photos/library/5.webp" alt="Image 5" onclick="openLightbox(this)">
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
