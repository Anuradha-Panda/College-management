<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\AreaManagmentController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AttendanceReportController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\BtechFeeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DiplomaController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\ExpenseReportController;
use App\Http\Controllers\Admin\FeeListController;
use App\Http\Controllers\Admin\FeeStructureController;
use App\Http\Controllers\Admin\MBAController;
use App\Http\Controllers\Admin\PlusTwoController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Admin\PurchaseSourceController;
use App\Http\Controllers\Admin\RackManagmentController;
use App\Http\Controllers\Admin\ShelfManagmentController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\VehicleExpenseController;
use App\Http\Controllers\Admin\VisitorInquiryController;
use App\Http\Controllers\Admin\VisitorInquiryDetailsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('admin.login');
});

Route::prefix('admin')->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    // protected dashboard
    Route::middleware(['auth.admin'])->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('academic-years', AcademicYearController::class);
        Route::resource('course', CourseController::class);
        Route::post('/get-branches', [CourseController::class, 'getSections'])->name('admin.Fetchsections');
        Route::resource('branch', BranchController::class);
        Route::resource('teacher', TeacherController::class);
        Route::get('/teaher-detail/{teacher}', [TeacherController::class, 'teacher_details'])->name('teacher_details');
        Route::resource('staff', StaffController::class);
        Route::get('/staff-detail/{staff}', [StaffController::class, 'staff_details'])->name('staff_details');
        Route::resource('sub-admin', SubAdminController::class);
        Route::resource('attendance', AttendanceController::class);
        Route::resource('report-attendance', AttendanceReportController::class);
        Route::get('/get-employees', [AttendanceReportController::class, 'getEmployeesByType'])->name('getEmployeesByType');
        Route::resource('visitor-inquiry', VisitorInquiryController::class);
        Route::resource('visitor-inquiry-details', VisitorInquiryDetailsController::class);
        Route::resource('vehicle', VehicleController::class);
        Route::resource('driver', DriverController::class);
        Route::resource('vehicle-expenses', VehicleExpenseController::class);
        Route::resource('expenses-report', ExpenseReportController::class);
        Route::resource('agent', AgentController::class);
        Route::resource('area-managment', AreaManagmentController::class);
        Route::resource('rack-managment', RackManagmentController::class);
        Route::resource('shelf-managment', ShelfManagmentController::class);
        Route::resource('purchase-source', PurchaseSourceController::class);
        Route::resource('publisher', PublisherController::class);
        Route::resource('author', AuthorController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('book', BookController::class);
        Route::post('/filter-book', [BookController::class, 'book_filter'])->name('filter');
        Route::get('/book-detail/{book}', [BookController::class, 'book_details'])->name('book_details');
        Route::resource('fee-structure', FeeStructureController::class);
        Route::resource('btech-fee-structure', BtechFeeController::class);
        Route::resource('diploma-fee-structure', DiplomaController::class);
        Route::resource('mba-fee-structure', MBAController::class);
        Route::resource('plus-two-fee-structure', PlusTwoController::class);
        Route::resource('fee-list', FeeListController::class);
        Route::get('mba-fee-details/{id}', [FeeListController::class, 'mba_fee'])->name('mba_fee');
        Route::get('plus-two-fee-details/{id}', [FeeListController::class, 'plus_two_fee'])->name('plus_two_fee');
        Route::get('btech-fee-details/{id}', [FeeListController::class, 'btech_fee'])->name('btech_fee');
        Route::get('diploma-fee-details/{id}', [FeeListController::class, 'diploma_fee'])->name('diploma_fee');

        Route::resource('student', StudentController::class);
        Route::post('total-fee', [CourseController::class, 'calculateTotalFee'])->name('admin.totalFee');

        Route::get('/student/mba-total-fee/{course_id}', [StudentController::class, 'getMbaTotalFee'])
            ->name('student.mba.total.fee');

        Route::get('/student/plus-two-total-fee/{course_id}', [StudentController::class, 'getPlustwoTotalFee'])
            ->name('student.plus.two.total.fee');

        Route::get(
            '/student/btech-regular-total-fee/{course_id}',
            [StudentController::class, 'getBtechRegularTotalFee']
        )->name('student.btech.regular.total.fee');
        Route::get(
            '/student/diploma-regular-total-fee/{course_id}',
            [StudentController::class, 'getDiplomaRegularTotalFee']
        )->name('diploma.regular.total.fee');
    });
});
