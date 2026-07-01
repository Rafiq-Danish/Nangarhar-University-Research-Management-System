<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\commentController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\hmisController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ResearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// public page route
Route::get('/', [PublicController::class, 'index'])->name('public');
Route::get('/public/domestic', [PublicController::class, 'domestic'])->name('public.domestic');
Route::get('/public/international', [PublicController::class, 'international'])->name('public.international');
Route::get('/public/research', [PublicController::class, 'research'])->name('public.research');
Route::get('/public/research/show/{id}', [PublicController::class, 'show'])->name('public.research.show');
// Contact routes
Route::post('/contact/send', [PublicController::class, 'send'])->name('contact.send');
// Comment route
Route::get('/research/{id}/comment/index', [commentController::class, 'index'])->name('comment.index');
Route::post('/research/{id}/comment/store', [commentController::class, 'store'])->name('comment.store');


Route::get('/home', function(){
    return view('home');
})->name('home');


// Route::get('/dashboard', function () {
//     return view('research.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Pending researches
    Route::post('/research/pendding', [ResearchController::class, 'pending'])->name('research-pending.store');
    Route::get('pending-research/{id}show', [ResearchController::class, 'pending_show'])->name('pending-research.show');

    Route::resource('research', ResearchController::class);
    // instructor and admin can access this route
    Route::resource('instructors', InstructorController::class);
    // Student and admin can access this route
    Route::resource('students', StudentController::class);

});

require __DIR__.'/auth.php';

//========================= Authentecated routes ===========================>

// Register page
Route::get('/get-departments/{faculty}', [DepartmentController::class, 'getDepartments']);
Route::get('/faculties/{faculty}/departments', function ($facultyId) {
    $departments = Department::where('faculty_id', $facultyId)->get();
    return response()->json($departments);
});

// Research Upload
Route::get('/departments/{facultyId}', [ResearchController::class, 'departmentsByFaculty']);
Route::get('/students/by-department/{deptId}', [ResearchController::class, 'studentsByDepartment']);
Route::get('/instructors/by-department/{deptId}', [ResearchController::class, 'instructorsByDepartment']);


Route::group(['middleware' => 'admin'], function(){

    //Backup route
    Route::get('/admin/backup', [BackupController::class, 'run']);
    //Restore route
    Route::post('/admin/restore', [BackupController::class, 'restore']);

    //Pending Research
    Route::get('pending-research/view', [ResearchController::class, 'view'])->name('pending-research.view');
    Route::post('/pending-research/{id}/approve', [ResearchController::class, 'approve'])->name('research.approve');
    Route::delete('/pending-research/{id}/reject', [ResearchController::class, 'reject'])->name('research.reject');

    // Generate pdf rout
    Route::get('/pdf', [ResearchController::class, 'pdf'])->name('generate.pdf');
    //Generate Excel
    // Route::get('/research/excel', [ResearchController::class, 'exportExcel'])->name('generate.excel');
    Route::get('/excel', [ResearchController::class, 'excel'])->name('generate.excel');
    Route::get('/admin/dashboard', [dashboardController::class, 'dashboard']);
    Route::get('/admin/internationalRS', [dashboardController::class, 'international'])->name('international');
    Route::get('/admin/domesticRS', [dashboardController::class, 'domestic'])->name('domestic');

    Route::resource('faculties', FacultyController::class);
    Route::get('/department/create1', [DepartmentController::class, 'create']);
    Route::resource('departments', DepartmentController::class);

    // Pending Intructors
    Route::get('/admin/pending/instructor', [AdminController::class, 'showPendingInstructors'])->name('admin.pending.instructor');
    Route::get('/admin/pending/instructor/show/{id}', [AdminController::class, 'instructorShow'])->name('instructor.show');
    // Pending Students
    Route::get('/admin/pending/students', [AdminController::class, 'showPendingStudents'])->name('admin.pending.students');
    Route::get('/admin/pending/student/show/{id}', [AdminController::class, 'studentShow'])->name('student.show');
    Route::post('/admin/pending-registrations/{id}/approve', [AdminController::class, 'approve'])->name('admin.approve');
    Route::delete('/admin/pending-registrations/{id}/reject', [AdminController::class, 'reject'])->name('admin.reject');

    // Setting routes
    Route::get('/admin/settings',[SettingController::class, 'index']);
    Route::post('/admin/settings/password', [SettingController::class, 'changePassword']);
    Route::post('/admin/settings/email', [SettingController::class, 'changeEmail']);

    // Contact Route
    Route::get('/admin/contact-messages', [AdminController::class, 'messages'])->name('admin.contact.messages');
    Route::get('/admin/message/Read/{id}', [AdminController::class, 'read'])->name('message.read');
    Route::get('/admin/message/delete/{id}', [AdminController::class, 'delete'])->name('message.delete');

    // Comment Route
    Route::get('/comment/{id}/edit', [commentController::class, 'edit'])->name('comment.edit');
    Route::post('/comment/{id}/edit', [commentController::class, 'update'])->name('comment.update');
    Route::get('/comment/{id}/destroy', [commentController::class, 'destroy'])->name('comment.destroy');

});

Route::group(['middleware' => 'instructor'], function(){

    Route::get('/instructor/dashboard', [dashboardController::class, 'dashboard']);

    // Setting routes
    Route::get('/instructor/settings',[SettingController::class, 'index']);
    Route::post('/instructor/settings/password', [SettingController::class, 'changePassword']);
    Route::delete('/instructor/settings/delete', [SettingController::class, 'deleteAccount']);

});

Route::group(['middleware' => 'student'], function(){

    Route::get('/student/dashboard', [dashboardController::class, 'dashboard']);

    // Setting routes
    Route::get('/student/settings',[SettingController::class, 'index']);
    Route::post('/student/settings/password', [SettingController::class, 'changePassword']);
    Route::delete('/student/settings/delete', [SettingController::class, 'deleteAccount']);

});
