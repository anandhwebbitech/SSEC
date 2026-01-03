<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;



Route::get('/', [FrontendController::class, 'Index'])->name('index');
Route::get('/index', [FrontendController::class, 'Index'])->name('sakthiindex');
Route::get('/about', [FrontendController::class, 'About'])->name('about');
Route::get('/academics', [FrontendController::class, 'Academics'])->name('academics');
Route::get('/placement', [FrontendController::class, 'Placement'])->name('placement');
Route::get('/research', [FrontendController::class, 'Research'])->name('research');
Route::get('/apply', [FrontendController::class, 'Apply'])->name('apply');

//// Department 
Route::get('/electronic-communication', [FrontendController::class, 'ElectronicCommunication'])->name('electronic-communication');
Route::get('/electrical-electronics', [FrontendController::class, 'ElectricalElectronics'])->name('electrical-electronics');
Route::get('/mechanical-department', [FrontendController::class, 'MechanicalDepartment'])->name('mechanical-department');
Route::get('/civil-engineering', [FrontendController::class, 'CivilEngineering'])->name('civil-engineering');
Route::get('/computer-science', [FrontendController::class, 'ComputerScience'])->name('computer-science');
Route::get('/ai_ds', [FrontendController::class, 'AiDs'])->name('ai_ds');
Route::get('/information-technology', [FrontendController::class, 'InformationTechnology'])->name('information-technology');
Route::get('/aiml', [FrontendController::class, 'Aiml'])->name('aiml');
Route::get('/cyber-security', [FrontendController::class, 'CyberSecurity'])->name('cyber-security');
Route::get('/s_and_h', [FrontendController::class, 'SandH'])->name('s_and_h');
Route::get('/diploma_courses', [FrontendController::class, 'DiplomaCourses'])->name('diploma_courses');

/// Accreditation

Route::get('/iqac-accredi', [FrontendController::class, 'IqacAccredi'])->name('iqac-accredi');
Route::get('/nba', [FrontendController::class, 'Nba'])->name('nba');
Route::get('/nirf', [FrontendController::class, 'Nirf'])->name('nirf');
Route::get('/aicte', [FrontendController::class, 'Aicte'])->name('aicte');
Route::get('/naac', [FrontendController::class, 'Naac'])->name('naac');


// COE
Route::get('/coe-profile', [FrontendController::class, 'CoeProfile'])->name('coe-profile');
Route::get('/information-bullatien', [FrontendController::class, 'InformationBullatien'])->name('information-bullatien');
Route::get('/core-team', [FrontendController::class, 'CoreTeam'])->name('core-team');
Route::get('/students-grievance', [FrontendController::class, 'StudentsGrievance'])->name('students-grievance');
Route::get('/curriculm-syllabus', [FrontendController::class, 'CurriculmSyllabus'])->name('curriculm-syllabus');
Route::get('/exam-shedule', [FrontendController::class, 'ExamShedule'])->name('exam-shedule');

// Admissions
Route::get('/courses-intake', [FrontendController::class, 'CoursesIntake'])->name('courses-intake');
Route::get('/eligiblity', [FrontendController::class, 'Eligiblity'])->name('eligiblity');
Route::get('/fee', [FrontendController::class, 'Fee'])->name('fee');
Route::get('/scholarship', [FrontendController::class, 'Scholarship'])->name('scholarship');
Route::get('/cutoff', [FrontendController::class, 'Cutoff'])->name('cutoff');
Route::get('/how_to_apply', [FrontendController::class, 'HowToApply'])->name('how_to_apply');

// Campus Life

Route::get('/campus-virtual-tour', [FrontendController::class, 'CampusVirtualTour'])->name('campus-virtual-tour');
Route::get('/library', [FrontendController::class, 'Library'])->name('library');
Route::get('/food-court', [FrontendController::class, 'FoodCourt'])->name('food-court');
Route::get('/hostel', [FrontendController::class, 'Hostel'])->name('hostel');
Route::get('/transport', [FrontendController::class, 'Transport'])->name('transport');
Route::get('/clubs-cells', [FrontendController::class, 'ClubsCells'])->name('clubs-cells');
Route::get('/fitness-centre', [FrontendController::class, 'FitnessCentre'])->name('fitness-centre');
Route::get('/campus-sports', [FrontendController::class, 'CampusSports'])->name('campus-sports');
Route::get('/atm', [FrontendController::class, 'Atm'])->name('atm');

// Contact Us
Route::get('/contact-us', [FrontendController::class, 'ContactUs'])->name('contact-us');
Route::get('/faculty-grievance', [FrontendController::class, 'FacultyGrievance'])->name('faculty-grievance');
Route::get('/parents-grievance', [FrontendController::class, 'ParentsGrievance'])->name('parents-grievance');
Route::get('/alumni', [FrontendController::class, 'Alumni'])->name('alumni');
Route::get('/employer-feedback', [FrontendController::class, 'EmployerFeedback'])->name('employer-feedback');
Route::get('/students-academic-feedback', [FrontendController::class, 'StudentsAcademicFeedback'])->name('students-academic-feedback');
Route::get('/aicte-feedback', [FrontendController::class, 'AicteFeedback'])->name('aicte-feedback');

// Route::get('/blog-detail', [FrontendController::class, 'BlogDetail'])->name('blog-detail');
Route::get('/news-details', [FrontendController::class, 'NewsDetails'])->name('news-details');
Route::get('/centre-of-excellence', [FrontendController::class, 'CentreOfExcellence'])->name('centre-of-excellence');
Route::get('/campus-map', [FrontendController::class, 'CampusMap'])->name('campus-map');
Route::get('/online-payment', [FrontendController::class, 'OnlinePayment'])->name('online-payment');
Route::get('/policy', [FrontendController::class, 'Policy'])->name('policy');


// ABout Insttitute
Route::get('/vision', [FrontendController::class, 'Vision'])->name('vision');
Route::get('/group-companies', [FrontendController::class, 'GroupCompanies'])->name('group-companies');
Route::get('/core-values', [FrontendController::class, 'CoreValues'])->name('core-values');
Route::get('/chairman', [FrontendController::class, 'Chairman'])->name('chairman');
Route::get('/correspondent', [FrontendController::class, 'Correspondent'])->name('correspondent');
Route::get('/pricipals-message', [FrontendController::class, 'PricipalsMessage'])->name('pricipals-message');
Route::get('/ceo-message', [FrontendController::class, 'CeoMessage'])->name('ceo-message');
Route::get('/deans-message', [FrontendController::class, 'DeansMessage'])->name('deans-message');
Route::get('/board-of-management', [FrontendController::class, 'BoardOfManagement'])->name('board-of-management');
Route::get('/committee', [FrontendController::class, 'Committee'])->name('committee');
Route::get('/academic-calendar', [FrontendController::class, 'AcademicCalendar'])->name('academic-calendar');
Route::get('/AICTE_Statutory', [FrontendController::class, 'AICTEStatutory'])->name('AICTE_Statutory');
Route::get('/administration', [FrontendController::class, 'Administration'])->name('administration');
Route::get('/organogram', [FrontendController::class, 'Organogram'])->name('organogram');
// 
// AICTE_Statutory
Route::get('/sc_st_committee', [FrontendController::class, 'ScStCommittee'])->name('sc_st_committee');
Route::get('/iqac', [FrontendController::class, 'Iqac'])->name('iqac');
Route::get('/grmic', [FrontendController::class, 'Grmic'])->name('grmic');

Route::post('/newsexplore', [FrontendController::class, 'NewsExplore'])->name('newsexplore');
Route::get('/blog-detail', [FrontendController::class, 'BlogDetail'])->name('blog-detail');


Route::get('/naac-21', [FrontendController::class, 'Naacfirst'])->name('naac-21');
Route::get('/naac-22', [FrontendController::class, 'Naacsecound'])->name('naac-22');
Route::get('/naac-23', [FrontendController::class, 'Naacthird'])->name('naac-23');


Route::post('/apply/send', [HomeController::class, 'sendApplication'])
    ->name('apply.send');
// Admin
//Admin
Route::get('/admin/login', [AuthController::class, 'login'])->name('admin.login');

Route::post('/admin/login/check', [AuthController::class, 'loginCheck'])->name('login.check');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/newsandevent', [HomeController::class, 'BannerForm'])->name('newsandevent');
    Route::post('/newsstore', [HomeController::class, 'NewsStore'])->name('newsstore');
    Route::get('/getnews', [HomeController::class, 'getNewsData']) ->name('getnewsdata');
    Route::put('/news/update/{id}', [HomeController::class, 'NewsUpdate'])->name('newsupdate');
    Route::delete('/news/delete/{id}', [HomeController::class, 'NewsDestroy'])->name('newsdelete');

    //  Blog's
    Route::get('/Blog', [HomeController::class, 'BlogForm'])->name('blogs');
    Route::post('/blogstore', [HomeController::class, 'BlogStore'])->name('blogstore');
    Route::get('/getbolg', [HomeController::class, 'getBlogData']) ->name('getblogdata');
    Route::put('/blog/update/{id}', [HomeController::class, 'BlogUpdate'])->name('blogupdate');
    Route::delete('/blog/delete/{id}', [HomeController::class, 'BlogDestroy'])->name('blogdelete');

      // Pop Up
    Route::get('/popup', [HomeController::class, 'PopupForm'])->name('popup');
    
    Route::post('/popupstore', [HomeController::class, 'PopupStore'])->name('popupstore');
    Route::get('/getpopup', [HomeController::class, 'getPopupData']) ->name('getpopupdata');
    
    Route::put('/popup/update/{id}', [HomeController::class, 'PopupUpdate'])
            ->name('popupupdate');
    Route::delete('/popup/delete/{id}', [HomeController::class, 'PopupDestroy'])->name('popupdelete');
       Route::get('event-images/{id}', [HomeController::class, 'getEventImages'])
        ->name('event.images');

    Route::delete('event-image/{id}', [HomeController::class, 'deleteEventImage'])
        ->name('eventimage.delete');

});
