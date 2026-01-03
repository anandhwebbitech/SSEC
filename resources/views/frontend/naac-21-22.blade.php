@extends('frontend.app')
 @section('content')


    <div id="smooth-scroll-js">
        <div class="pages-banner-area">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="pages-title">
                            <h2>NAAC 2021 -2022</h2>
                            <ul class="list-unstyled ps-0 mb-0">
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('sakthiindex') }}">
                                        Home
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    <a class="text-decoration-none" href="{{ route('naac') }}">
                                        NAAC
                                    </a>
                                </li>
                                <li class="d-inline-block">
                                    NAAC 2021 -2022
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

        <div class="ptb-30 criteria-sec">
            <div class="container-wrapper">
                <div class="department">
                    <div class="row">
                        <div class="col-md-8 col-12 order-md-0 order-1 ">
                            <div class="groups">
                                <div id="criteria_1" class="mb-5 content-section w-100 active">
                                    <h3>Criterion-1</h3>
                                    <div class="fees_structure">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>ADD-ON PROGRAMS AS AGAINST THE TOTAL NUMBER OF STUDENTS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>ADD-ON PROGRAMS AS AGAINST THE TOTAL NUMBER OF STUDENTS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/2.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>CHOICE BASED CREDIT SYSTEM (CBCS) OR ELECTIVE COURSE SYSTEM</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>CONDUCT OF INTERNAL EVALUATION (CIA)</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/4.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>CURRICULLUM PLANNING & EFFECTIVE DELIVERY</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>FEEDBACK PROCESS OF THE INSTITUTION</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/6.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>INSTITUTION INTEGRATES CROSSCUTTING ISSUES RELEVANT TO PROFESSIONAL ETHICS, GENDER, HUMAN VALUES, ENVIRONMENT AND ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>INSTITUTION INTEGRATES CROSSCUTTING ISSUES RELEVANT TO PROFESSIONAL ETHICS, GENDER, HUMAN VALUES, ENVIRONMENT AND TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/8.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>INSTITUTION OBTAINS FEEDBACK ON THE SYLLABUS (STUDENTS, TEACHERS, EMPLOYERS, ALUMNI)</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/9.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>MINUTES OF RELEVANT ACADEMIC COUNCIL BOS MEETINGS two</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/10.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>MINUTES OF RELEVANT ACADEMIC COUNCIL OR BOS MEETINGS one</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/11.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER OF ADD ON CERTIFICATE PROGRAMS OFFERED TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/12.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>NUMBER OF ADD ON OR CERTIFICATE PROGRAMS OFFERED ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/13.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>NUMBER OF COURSES THAT INCLUDE EXPERIENTIAL LEARNING THROUGH PROJECT WORK OR FIELD WORK OR INTERNSHIP TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/14.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>NUMBER OF COURSES THAT INCLUDE EXPERIENTIAL LEARNING THROUGH PROJECT WORK OR FIELD WORK OR INTERNSHIP ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/15.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>NUMBER OF STUDENTS UNDERTAKING PROJECT WORK OR FIELD WORK OR INTERNSHIPS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/16.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>NUMBER OF STUDENTS UNDERTAKING PROJECT WORKFIELD WORK INTERNSHIPS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/17.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>18</td>
                                                    <td>TEACHERS PARTICIPATION IN CURRICULUM DEVELOPMENT & ASSESSMENT OF AFFILIATING UNIVERSITY-1</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/18.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>19</td>
                                                    <td>TEACHERS PARTICIPATION IN CURRICULUM DEVELOPMENT & ASSESSMENT OF AFFILIATING UNIVERSITY-two</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-1/19.xlsx" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_2" class="mb-5 content-section w-100">
                                    <h3>Criterion-2</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>ATTAINMENT OF PROGRAMME OUTCOMES AND COURSE OUTCOMES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>ENROLLMENT NUMBER ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/2.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>ENROLLMENT NUMBER</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/3.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>MECHANISM OF INTERNAL ASSESSMENT IS TRANSPARENT</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/4.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>MECHANISM TO DEAL WITH INTERNAL EXAMINATION RELATED GRIEVANCES IS TRANSPARENT</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>MENTOR OR MENTEE RATIO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/6.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>NUMBER OF FULL TIME TEACHERS AGAINST SANCTIONED POSTS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>NUMBER OF FULL TIME TEACHERS AGAINST SANCTIONED POSTS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/8.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>NUMBER OF FULL TIME TEACHERS WITH PH.D ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/9.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>NUMBER OF FULL TIME TEACHERS WITH PH.D TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/10.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>NUMBER OF SEATS FILLED AGAINST SEATS RESERVED FOR VARIOUS CATEGORIES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/11.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER OF YEARS OF TEACHING EXPERIENCE OF FULL TIME TEACHERS IN THE SAME INSTITUTION ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/12.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>NUMBER OF YEARS OF TEACHING EXPERIENCE OF FULL TIME TEACHERS IN THE SAME INSTITUTION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/13.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>PASS PERCENTAGE OF STUDENTS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/14.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>PASS PERCENTAGE OF STUDENTS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/15.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>PROGRAMME AND COURSE OUTCOMES FOR ALL PROGRAMMES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/16.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>RATIO OF MENTOR TO STUDENTS FOR ACADEMIC AND OTHER RELATED ISSUES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/17.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>18</td>
                                                    <td>STUDENT – FULL TIME TEACHER RATIO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/18.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>19</td>
                                                    <td>STUDENT CENTRIC METHODS EXPERIENTIAL LEARNING, PARTICIPATIVE LEARNING</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/19.pdf" target="_blank">View</a></td>
                                                </tr>

                                                <tr>
                                                    <td>20</td>
                                                    <td>TEACHERS USE ICT ENABLED TOOLS FOR EFFECTIVE TEACHING- LEARNING PROCESS</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/20.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>21</td>
                                                    <td>THE INSTITUTION ASSESSES THE LEARNING LEVELS OF THE STUDENTS AND ORGANIZES SPECIAL PROGRAMMES FOR ADVANCED LEARNERS AND SLOW LEARNERS</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-2/21.pdf" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_3" class="mb-5 content-section w-100">
                                    <h3>Criterion-3</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>EXTENSION ACTIVITIES ARE CARRIED OUT IN THE NEIGHBORHOOD COMMUNITY</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>GRANTS RECEIVED FROM GOVERNMENT AND NON-GOVERNMENTAL AGENCIES FOR RESEARCH PROJECTS ENDOWMENTS IN THE INSTITUTION DURING THE YEAR (INR IN LAKHS)</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/2.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>INSTITUTION HAS CREATED AN ECOSYSTEM FOR INNOVATIONS</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>NUMBER OF AWARDS AND RECOGNITIONS RECEIVED FOR EXTENSION ACTIVITIES FROM GOVERNMENT GOVERNMENT RECOGNIZED BODIES TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/4.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>NUMBER OF AWARDS AND RECOGNITIONS RECEIVED FOR EXTENSION ACTIVITIES FROM GOVERNMENT OR GOVERNMENT RECOGNIZED BODIES ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>NUMBER OF BOOKS AND CHAPTERS IN EDITED VOLUMESBOOKS PUBLISHED AND PAPERS PUBLISHED IN NATIONAL INTERNATIONAL CONFERENCE PROCEEDINGS PER TEACHER DURING LAST FIVE YEARS (10)</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/6.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>NUMBER OF COLLABORATIVE ACTIVITIES FOR RESEARCH, FACULTY EXCHANGE, STUDENT EXCHANGE INTERNSHIP TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/7.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>NUMBER OF COLLABORATIVE ACTIVITIES FOR RESEARCH, FACULTY EXCHANGE, STUDENT EXCHANGE OR INTERNSHIP ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/8.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>NUMBER OF DEPARTMENTS HAVING RESEARCH PROJECTS FUNDED BY GOVERNMENT AND NON GOVERNMENT AGENCIES DURING THE YEAR</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/9.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>NUMBER OF EXTENSION AND OUTREACH PROGRAMMES CONDUCTED BY THE INSTITUTION THROUGH NSS NCC TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/10.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>NUMBER OF EXTENSION AND OUTREACH PROGRAMMES CONDUCTED BY THE INSTITUTION THROUGH NSS OR NCC ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/11.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER OF PH.DS REGISTERED PER ELIGIBLE TEACHER</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/12.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>NUMBER OF RESEARCH PAPERS PER TEACHERS IN THE JOURNALS NOTIFIED ON UGC WEBSITE ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/13.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>NUMBER OF RESEARCH PAPERS PER TEACHERS IN THE JOURNALS NOTIFIED ON UGC WEBSITE TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/14.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>NUMBER OF STUDENTS PARTICIPATING IN EXTENSION ACTIVITIES ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/15.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>NUMBER OF STUDENTS PARTICIPATING IN EXTENSION ACTIVITIES TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/16.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>NUMBER OF TEACHERS RECOGNIZED AS RESEARCH GUIDES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/17.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>18</td>
                                                    <td>NUMBER OF WORKSHOP TWO SEMINARS CONDUCTED ON RESEARCH METHODOLOGY, INTELLECTUAL PROPERTY RIGHTS (IPR) AND ENTREPRENEURSHIP ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/18.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>19</td>
                                                    <td>NUMBER OF WORKSHOPSSEMINARS CONDUCTED ON RESEARCH METHODOLOGY, INTELLECTUAL PROPERTY RIGHTS (IPR) AND ENTREPRENEURSHIP TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-3/19.xlsx" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_4" class="mb-5 content-section w-100">
                                    <h3>Criterion-4</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>BANDWIDTH OF INTERNET CONNECTION IN THE INSTITUTION</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>ESTABLISHED SYSTEMS AND PROCEDURES FOR MAINTAINING AND UTILIZING PHYSICAL, ACADEMIC AND SUPPORT FACILITIES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/2.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>EXPENDITURE FOR PURCHASE OF BOOKS OR E-BOOKS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>EXPENDITURE FOR PURCHASE OF BOOKSE-BOOKS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/4.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>EXPENDITURE INCURRED ON MAINTENANCE OF INFRASTRUCTURE TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/5.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>EXPENDITURE INCURRED ON MAINTENANCE OF INFRASTRUCTURE ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/6.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>EXPENDITURE, EXCLUDING SALARY FOR INFRASTRUCTURE AUGMENTATION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>INSTITUTION FREQUENTLY UPDATES ITS IT FACILITIES INCLUDING WI-FI</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/8.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>LIBRARY IS AUTOMATED USING INTEGRATED LIBRARY MANAGEMENT SYSTEM</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/9.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>NUMBER OF CLASSROOMS AND SEMINAR HALLS WITH ICT ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/10.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>NUMBER OF CLASSROOMS AND SEMINAR HALLS WITH ICT TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/11.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER PER DAY USAGE OF LIBRARY BY TEACHERS AND STUDENTS</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/12.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>STUDENT – COMPUTER RATIO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/13.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>THE INSTITUTION HAS ADEQUATE FACILITIES FOR CULTURAL ACTIVITIES, SPORTS, GAMES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/14.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>THE INSTITUTION HAS ADEQUATE INFRASTRUCTURE AND PHYSICAL FACILITIES FOR TEACHING- LEARNING</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/15.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>THE INSTITUTION HAS SUBSCRIPTION FOR E-RESOURCES ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/16.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>THE INSTITUTION HAS SUBSCRIPTION FOR E-RESOURCES TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-4/17.pdf" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_5" class="mb-5 content-section w-100">
                                    <h3>Criterion-5</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>ALUMNI ASSOCIATION THAT CONTRIBUTES SIGNIFICANTLY TO THE DEVELOPMENT OF THE INSTITUTION</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>ALUMNI CONTRIBUTION</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/2.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>CAPACITY BUILDING AND SKILLS ENHANCEMENT INITIATIVES TAKEN BY THE INSTITUTION ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>CAPACITY BUILDING AND SKILLS ENHANCEMENT INITIATIVES TAKEN BY THE INSTITUTION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/4.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>COMMITTEE, SEXUAL HARASSMENT COMMITTEE MINUTES OF THE MEETINGS OF STUDENT REDRESSAL COMMITTEE, & ANTI RAGGING COMMITTEE PREVENTION OF SEXUAL HARASSMENT COMMITTEE AND ANTI RAGGING COMMITTEE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>DETAILS OF STUDENT GRIEVANCES INCLUDING SEXUAL HARASSMENT AND RAGGING CASES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/6.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>INSTITUTION FACILITATES STUDENTS’ REPRESENTATION AND ENGAGEMENT</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>NUMBER OF AWARDS OR MEDALS FOR OUTSTANDING PERFORMANCE IN SPORTS CULTURAL ACTIVITIES AT UNIVERSITY STATE NATIONAL INTERNATIONAL LEVEL</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/8.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>NUMBER OF AWARDSMEDALS FOR OUTSTANDING PERFORMANCE IN SPORTS CULTURAL ACTIVITIES AT UNIVERSITY STATE NATIONAL INTERNATIONAL LEVEL TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/9.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>NUMBER OF SPORTS AND CULTURAL EVENTS COMPETITIONS IN WHICH STUDENTS OF THE INSTITUTION PARTICIPATED ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/10.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>NUMBER OF SPORTS AND CULTURAL EVENTS COMPETITIONS IN WHICH STUDENTS OF THE INSTITUTION PARTICIPATED TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/11.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER OF STUDENTS BENEFITED BY SCHOLARSHIPS AND FREE SHIPS PROVIDED BY THE GOVERNMENT ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/12.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>NUMBER OF STUDENTS BENEFITED BY SCHOLARSHIPS AND FREE SHIPS PROVIDED BY THE GOVERNMENT TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/13.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>NUMBER OF STUDENTS BENEFITTED BY GUIDANCE FOR COMPETITIVE EXAMINATIONS AND CAREER COUNSELING ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/14.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>NUMBER OF STUDENTS BENEFITTED BY GUIDANCE FOR COMPETITIVE EXAMINATIONS AND CAREER COUNSELING TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/15.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>NUMBER OF STUDENTS PROGRESSING TO HIGHER EDUCATION ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/16.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>NUMBER OF STUDENTS PROGRESSING TO HIGHER EDUCATION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/17.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>18</td>
                                                    <td>NUMBER OF STUDENTS QUALIFYING IN STATE OR NATIONAL OR INTERNATIONAL LEVEL EXAMINATIONS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/18.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>19</td>
                                                    <td>NUMBER OF STUDENTS QUALIFYING IN STATENATIONAL INTERNATIONAL LEVEL EXAMINATIONS TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-5/19.xlsx" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_6" class="mb-5 content-section w-100">
                                    <h3>Criterion-6</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>AVERAGE PERCENTAGE OF TEACHERS UNDERGOING ONLINE FACE-TO-FACE FACULTY DEVELOPMENT PROGRAMMES TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/1.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>AVERAGE PERCENTAGE OF TEACHERS UNDERGOING ONLINE OR FACE-TO-FACE FACULTY DEVELOPMENT PROGRAMMES ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/2.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>FUNDS OR GRANTS RECEIVED FROM NON-GOVERNMENT BODIES, INDIVIDUALS, PHILANTHROPERS</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>HANDBOOK</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/4.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>IMPLEMENTATION OF E-GOVERNANCE IN AREAS OF OPERATION ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>IMPLEMENTATION OF E-GOVERNANCE IN AREAS OF OPERATION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/6.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>INSTITUTION CONDUCTS INTERNAL AND EXTERNAL FINANCIAL AUDITS REGULARLY</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>INSTITUTIONAL STRATEGIES FOR MOBILISATION OF FUNDS AND THE OPTIMAL UTILISATION OF RESOURCES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/8.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>INSTITUTIONS PERFORMANCE APPRAISAL SYSTEM FOR TEACHING AND NON- TEACHING STAFF</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/9.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>INTERNAL QUALITY ASSURANCE CELL (IQAC) HAS CONTRIBUTED SIGNIFICANTLY FOR INSTITUTIONALIZING THE QUALITY ASSURANCE STRATEGIES AND PROCESSES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/10.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>11</td>
                                                    <td>IQAC REPORT SUMMARY</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/11.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>12</td>
                                                    <td>NUMBER OF PROFESSIONAL DEVELOPMENT ADMINISTRATIVE TRAINING PROGRAMS ORGANIZED BY THE INSTITUTION TWO</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/12.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>13</td>
                                                    <td>NUMBER OF PROFESSIONAL DEVELOPMENT OR ADMINISTRATIVE TRAINING PROGRAMS ORGANIZED BY THE INSTITUTION ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/13.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>14</td>
                                                    <td>NUMBER OF TEACHERS PROVIDED WITH FINANCIAL SUPPORT TO ATTEND CONFERENCES OR WORKSHOPS ONE</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/14.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>15</td>
                                                    <td>QUALITY ASSURANCE INITIATIVES OF THE INSTITUTION INCLUDE REGULAR MEETING OF INTERNAL QUALITY ASSURANCE CELL (IQAC); FEEDBACK COLLECTED, ANALYZED AND USED FOR IMPROVEMENTS COLLABORATIVE QUALITY INITIATIVES WITH O</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/15.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>16</td>
                                                    <td>SSEC-ORGANOGRAM</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/16.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>17</td>
                                                    <td>THE EFFECTIVE LEADERSHIP IS VISIBLE IN VARIOUS INSTITUTIONAL PRACTICES</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/17.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>18</td>
                                                    <td>THE GOVERNANCE OF THE INSTITUTION IS REFLECTIVE OF AND IN TUNE WITH THE VISION AND MISSION OF THE INSTITUTION</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/18.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>19</td>
                                                    <td>THE INSTITUTION HAS EFFECTIVE WELFARE MEASURES FOR TEACHING AND NON-TEACHING STAFF</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/19.pdf" target="_blank">View</a></td>
                                                </tr>

                                                <tr>
                                                    <td>20</td>
                                                    <td>THE INSTITUTION REVIEWS ITS TEACHING LEARNING PROCESS, STRUCTURES & METHODOLOGIES OF OPERATIONS AND LEARNING OUTCOMES AT PERIODIC INTERVALS THROUGH IQAC SET UP AS PER NORM</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/20.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>21</td>
                                                    <td>THE INSTITUTION REVIEWS ITS TEACHING LEARNING PROCESS, STRUCTURES & METHODOLOGIES OF OPERATIONS AND LEARNING OUTCOMES AT PERIODIC INTERVALS THROUGH IQAC SET UP AS PER NORMS AND RECORDED THE INCREMENTAL IMPROVEME</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/21.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>22</td>
                                                    <td>THE INSTITUTIONAL STRATEGIC OR PERSPECTIVE PLAN IS EFFECTIVELY DEPLOYED</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-6/22.pdf" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="criteria_7" class="mb-5 content-section w-100">
                                    <h3>Criterion-7</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>7.1.2</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.2.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>7.1.3</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.3.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>7.1.4</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.4.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>7.1.5</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>7.1.6</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.6.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>7.1.7</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.7.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>7.1.9</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.9.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>8</td>
                                                    <td>7.1.10</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.1.10.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>9</td>
                                                    <td>7.2.1</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.2.1.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>10</td>
                                                    <td>7.3.1</td>
                                                    <td><a href="assets/documents/naac21-22/criterion-7/7.3.1.pdf" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div id="extend_profile" class="mb-5 content-section w-100">
                                    <h3>Extend Profile</h3>
                                    <div class="fees_structure ">
                                        <table class="mt-4">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Programs</th>
                                                    <th>Brochure</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1</td>
                                                    <td>NUMBER OF COURSES OFFERED BY THE INSTITUTION ACROSS ALL PROGRAMS DURING THE YEAR</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/1.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>2</td>
                                                    <td>NUMBER OF FULL TIME TEACHERS DURING THE YEAR</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/2.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>3</td>
                                                    <td>NUMBER OF OUTGOING FINAL YEAR STUDENTS DURING THE YEAR</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/3.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>4</td>
                                                    <td>NUMBER OF SANCTIONED POSTS DURING THE YEAR TWO</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/4.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>5</td>
                                                    <td>NUMBER OF SEATS EARMARKED FOR RESERVED CATEGORY AS PER GOI ONE</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/5.pdf" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>6</td>
                                                    <td>NUMBER OF SEATS EARMARKED FOR RESERVED CATEGORY AS PER GOI TWO</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/6.xlsx" target="_blank">View</a></td>
                                                </tr>
                                                <tr>
                                                    <td>7</td>
                                                    <td>NUMBER OF STUDENTS DURING THE YEAR</td>
                                                    <td><a href="assets/documents/naac21-22/extend-profile/7.xlsx" target="_blank">View</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 order-md-1 order-0 mb-md-0 mb-3">
                            <div class="list-sec">

                                <h3 class="text-center">NAAC 21-22</h3>

                                <ul id="menu-list">

                                    <li class="active"><a onclick="showSection('criteria_1')">Criterion 1</a></li>

                                    <li><a onclick="showSection('criteria_2')">Criterion 2</a></li>

                                    <li><a onclick="showSection('criteria_3')">Criterion 3</a></li>

                                    <li><a onclick="showSection('criteria_4')">Criterion 4</a></li>

                                    <li><a onclick="showSection('criteria_5')">Criterion 5</a></li>

                                    <li><a onclick="showSection('criteria_6')">Criterion 6</a></li>

                                    <li><a onclick="showSection('criteria_7')">Criterion 7</a></li>

                                    <li><a onclick="showSection('extend_profile')">Extend Profile</a></li>
 
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    @endsection