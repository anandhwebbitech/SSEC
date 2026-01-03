<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Newsandevent;
use Illuminate\Http\Request;
use App\Models\Popup;
use App\Models\EventImage;




class FrontendController extends Controller
{
    //
    public function Index(){ 
        $news_and_events = Newsandevent::where('status',1)->get();
        $blog = Blog::where('status', 1)->get();
        $popup = Popup::where('status', 1) ->orderBy('id', 'desc')->first();   
        return view('frontend.index',compact('news_and_events','blog','popup')); 
    }
    public function About(){ return view('frontend.about'); }
    public function Academics(){ return view('frontend.academics'); }
    public function Placement(){ return view('frontend.placement'); }
    public function Research(){ return view('frontend.research'); }
    public function Apply(){ return view('frontend.applynow'); }

    // Department
    public function ElectronicCommunication(){ return view('frontend.electronic-communication'); }
    public function ElectricalElectronics(){ return view('frontend.electrical-electronics'); }
    public function MechanicalDepartment(){ return view('frontend.mechanical-department'); }
    public function CivilEngineering(){ return view('frontend.civil-engineering'); }
    public function ComputerScience(){ return view('frontend.computer-science'); }
    public function AiDs(){ return view('frontend.ai_ds'); }
    public function InformationTechnology(){ return view('frontend.information-technology'); }
    public function Aiml(){ return view('frontend.aiml'); }
    public function CyberSecurity(){ return view('frontend.cyber-security'); }
    public function SandH(){ return view('frontend.s_and_h'); }
    public function DiplomaCourses(){ return view('frontend.diploma_courses'); }

    // Accreditation
    public function IqacAccredi(){ return view('frontend.iqac-accredi'); }
    public function Nba(){ return view('frontend.nba'); }
    public function Naac(){ return view('frontend.naac'); }
    public function Nirf(){ return view('frontend.nirf'); }
    public function Aicte(){ return view('frontend.aicte'); }

    // COE
    public function CoeProfile(){ return view('frontend.coe-profile'); }
    public function InformationBullatien(){ return view('frontend.information-bullatien'); }
    public function CoreTeam(){ return view('frontend.core-team'); }
    public function StudentsGrievance(){ return view('frontend.students-grievance'); }
    public function CurriculmSyllabus(){ return view('frontend.curriculm-syllabus'); }
    public function ExamShedule(){ return view('frontend.exam-shedule'); }

    // Admission 
    public function CoursesIntake(){ return view('frontend.courses-intake'); }
    public function Eligiblity(){ return view('frontend.eligiblity'); }
    public function Fee(){ return view('frontend.fee'); }
    public function Scholarship(){ return view('frontend.scholarship'); }
    public function Cutoff(){ return view('frontend.cutoff'); }
    public function HowToApply(){ return view('frontend.how_to_apply'); }

    // Campus Life
    public function CampusVirtualTour(){ return view('frontend.campus-virtual-tour'); }
    public function Library(){ return view('frontend.library'); }
    public function FoodCourt(){ return view('frontend.food-court'); }
    public function Hostel(){ return view('frontend.hostel'); }
    public function Transport(){ return view('frontend.transport'); }
    public function ClubsCells(){ return view('frontend.clubs-cells'); }
    public function FitnessCentre(){ return view('frontend.fitness-centre'); }
    public function CampusSports(){ return view('frontend.campus-sports'); }
    public function Atm(){ return view('frontend.atm'); }

    // Contact Us
    public function ContactUs(){ return view('frontend.contact-us'); }
    public function FacultyGrievance(){ return view('frontend.faculty-grievance'); }
    public function ParentsGrievance(){ return view('frontend.parents-grievance'); }
    public function Alumni(){ return view('frontend.alumni'); }
    public function EmployerFeedback(){ return view('frontend.employer-feedback'); }
    public function StudentsAcademicFeedback(){ return view('frontend.students-academic-feedback'); }
    public function AicteFeedback(){ return view('frontend.aicte-feedback'); }


    public function Naacfirst(){ return view('frontend.naac-21-22'); }
    public function Naacsecound(){ return view('frontend.naac22-23'); }
    public function Naacthird(){ return view('frontend.naac23-24'); }

    public function BlogDetail(Request $request)
    {
        $blog = Blog::where('id', $request->id)
                    ->where('status', 1)
                    ->firstOrFail();

        return view('frontend.blog-detail', compact('blog'));
    }

    public function NewsDetails(){ return view('frontend.news-details'); }


    // ABout Insttitute
    public function Vision(){ return view('frontend.vision'); }
    public function GroupCompanies(){ return view('frontend.group-companies'); }
    public function CoreValues(){ return view('frontend.core-values'); }
    public function Chairman(){ return view('frontend.chairman'); }
    public function Correspondent(){ return view('frontend.correspondent'); }
    public function PricipalsMessage(){ return view('frontend.pricipals-message'); }
    public function CeoMessage(){ return view('frontend.ceo-message'); }
    public function DeansMessage(){ return view('frontend.deans-message'); }
    public function BoardOfManagement(){ return view('frontend.board-of-management'); }
    public function Committee(){ return view('frontend.committee'); }
    public function AcademicCalendar(){ return view('frontend.academic-calendar'); }
    public function AICTEStatutory(){ return view('frontend.AICTE_Statutory'); }
    public function Administration(){ return view('frontend.administration'); }
    public function Organogram(){ return view('frontend.organogram'); }

    // AICTE_Statutory
    public function ScStCommittee(){ return view('frontend.sc_st_committee'); }
    public function Iqac(){ return view('frontend.iqac'); }
    public function Grmic(){ return view('frontend.grmic'); }

    public function CentreOfExcellence(){ return view('frontend.centre-of-excellence'); }
    public function CampusMap(){ return view('frontend.campus-map'); }
    public function OnlinePayment(){ return view('frontend.online-payment'); }
    public function Policy(){ return view('frontend.policy'); }

     public function NewsExplore(Request $request){     
        $Newsandevent = NewsandEvent::where( 'id',$request->newsid)->first();
        $eventImages = EventImage::where('newsandevent_id',$request->newsid)->get();
        return view('frontend.news-explore', compact('Newsandevent','eventImages'));
    }


}
