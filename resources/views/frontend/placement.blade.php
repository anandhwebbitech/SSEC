 @extends('frontend.app')
 @section('content')

    <div class="pages-banner-area">

        <div class="container-wrapper">

            <div class="row">

                <div class="col-lg-7">

                    <div class="pages-title">

                        <h2>Placements</h2>

                        <ul class="list-unstyled ps-0 mb-0">

                            <li class="d-inline-block">

                                <a class="text-decoration-none" href="{{ route('sakthiindex') }}">

                                    Home

                                </a>

                            </li>

                            <li class="d-inline-block">

                                Placements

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


    <div class="pt-60 pb-60 mb-5">
        <div class="container-wrapper">
            <div class="placement-about-section">
                <div class="">
                    <div class="paragraph">
                        <p>Career Development Centre (CDC) is an integral part of our institution. The institution has provided the complete infrastructure for effective functioning of the cell. The cell is sensitized to function all through the tenure of four years towards generating placement opportunities through training the students. The Recruitment of fresh engineering graduates by all leading manufacturing sectors, IT sectors and product companies have been focusing on "Industry 5.0".</p>
                        <p>Training activities are organized with dynamism ensuring successful efforts towards preparing the students for the talent acquisition processes of the recruiters. The Training and Placement team at SSEC centrally handles campus placement of the graduating students of our campus and provides complete support to the visiting companies at every stage of placement process.</p>
                    </div>

                    <div class="placement-tabs mt-5">
                        <!-- Tab Buttons -->
                        <div class="placement-tab-buttons">
                            <button class="placement-tab-button placement-active" data-tab="placement-training"><i class="fa-solid fa-chart-simple"></i> Training</button>
                            <button class="placement-tab-button" data-tab="placement-education"><i class="fa-solid fa-building-columns"></i> Education</button>
                            <button class="placement-tab-button" data-tab="placement-development"><i class="fa-solid fa-rocket"></i> Development</button>
                        </div>

                        <!-- Tab Contents -->
                        <div id="placement-training" class="placement-tab-content placement-active">
                            <div class="placement-title">
                                <div class="placement-feature-icon"><i class="fa-solid fa-chart-simple"></i></div>
                                <h3 class="placement-feature-title">Training</h3>
                            </div>
                            <p>Keeping in view the current trends and technologies being used by the industries, the training curriculum is designed for preparing the students as entry level Graduate Engineer Trainees. As a part of the program, integrated training (CSD) arrangements are made for all students throughout their course till they get successfully placed. The career skill development (CSD) will focus on the below training modules:</p>
                            <ul class="placement-list">
                                <li>Aptitude Test skills</li>
                                <li>GD Handling techniques</li>
                                <li>Professional development</li>
                                <li>Interview handling skills</li>
                            </ul>
                        </div>

                        <div id="placement-education" class="placement-tab-content">
                            <div class="placement-title">
                            <div class="placement-feature-icon"><i class="fa-solid fa-building-columns"></i></div>
                            <h3 class="placement-feature-title">Education</h3>
                            </div>
                            <p>Appropriate skills for the job profile are acquired by the students during the classroom sessions on Aptitude and Conceptual training.</p>
                        </div>

                        <div id="placement-development" class="placement-tab-content">
                            <div class="placement-title"> 
                            <div class="placement-feature-icon"><i class="fa-solid fa-rocket"></i></div>
                            <h3 class="placement-feature-title">Development</h3>
                            </div>
                            <p>This activity focuses upon the personality development to make the students reliable with positive attitude and right decision making. We are well equipped with ample infrastructure in terms of Testing halls, Conference Hall for Presentations, Pre-Placement Talks, Written Tests, Online Test, Group Discussions, Interviews, Video Conference facility to meet the requirement of the visiting companies.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const buttons = document.querySelectorAll(".placement-tab-button");
        const contents = document.querySelectorAll(".placement-tab-content");

        buttons.forEach(button => {
            button.addEventListener("click", () => {
                // Remove active class from all buttons & contents
                buttons.forEach(btn => btn.classList.remove("placement-active"));
                contents.forEach(content => content.classList.remove("placement-active"));

                // Add active class to clicked button and its content
                button.classList.add("placement-active");
                document.getElementById(button.dataset.tab).classList.add("placement-active");
            });
        });
    </script>
 @endsection
