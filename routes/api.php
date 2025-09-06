<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\UserApprovalController;
use App\Http\Controllers\Api\{
    TenantController,
    GradeLevelController,
    ClassController,
    SubjectController,
    EnrollmentController,
    TeacherController,
    ExamController,
    ExamResultController,
    AttendanceController,
    NotificationController,
    FileController,
    FeeStructureController,
    InvoiceController,
    PaymentController,
    StudentBalanceController,
    QuestionController,
    QuestionOptionController,
    ExamQuestionController,
    StudentAnswerController,
    GuardianController,
    ConversationController,
    MessageController,
    AnnouncementController,
    ClassroomController,
    TimetableSlotController,
    TermDateController,
    BookController,
    BookLoanController,
    FineController,
    AttendanceSummaryController,
    ExamPerformanceSummaryController,
    BusRouteController,
    BusStopController,
    BusAssignmentController,
    HostelController,
    DormRoomController,
    RoomAssignmentController,
    FinancialReportController,
    AcademicReportController,
};

Route::middleware(['identify.tenant'])->prefix('auth')->group(function () {
    Route::post('register', [AuthController::class,'register']);
    Route::post('login', [AuthController::class,'login']);
});

// protected (token required)
Route::middleware(['identify.tenant','auth:sanctum'])->group(function() {
    Route::post('auth/logout', [AuthController::class,'logout']);
    Route::get('auth/user', function(Request $r) { return $r->user(); });
});


// All routes are tenant‑scoped:
Route::middleware('identify.tenant')->group(function () {

    // 1) AUTH
    Route::prefix('auth')->group(function () {
        // Route::post('register', [AuthController::class, 'register']);
        // Route::post('login', [AuthController::class, 'login']);
        Route::post('logout',   [AuthController::class, 'logout'])
             ->middleware('auth:sanctum');
        Route::get('user',      fn(Request $r) => $r->user())
             ->middleware('auth:sanctum');
    });

   Route::middleware(['identify.tenant','auth:sanctum'])
     ->prefix('admin')
     ->group(function(){
         Route::get('users/pending', [UserApprovalController::class,'index']);
         Route::patch('users/{user}', [UserApprovalController::class,'update']);
     });


    // 2) VERSIONING
    Route::prefix('v1')
         ->middleware('auth:sanctum')
         ->group(function () {

        // Core
        Route::apiResource('tenants',      TenantController::class);
        Route::apiResource('grade_levels', GradeLevelController::class);
        Route::apiResource('classes',      ClassController::class);
        Route::apiResource('subjects',     SubjectController::class);
        Route::apiResource('enrollments',  EnrollmentController::class);
        Route::apiResource('teachers',     TeacherController::class);
        Route::apiResource('exams',        ExamController::class);
        Route::apiResource('exam_results', ExamResultController::class);
        Route::apiResource('attendance',   AttendanceController::class);
        Route::apiResource('notifications',NotificationController::class);
        Route::apiResource('files',        FileController::class);

        // Fees
        Route::apiResource('fee_structures',   FeeStructureController::class);
        Route::apiResource('invoices',         InvoiceController::class);
        Route::apiResource('payments',         PaymentController::class);
        Route::apiResource('student_balances', StudentBalanceController::class);

        // Question bank & messaging
        Route::apiResource('questions',        QuestionController::class);
        Route::apiResource('question_options', QuestionOptionController::class);
        Route::apiResource('exam_questions',   ExamQuestionController::class)
             ->only(['store','destroy']);
        Route::apiResource('student_answers',  StudentAnswerController::class);
        Route::apiResource('guardians',        GuardianController::class);
        Route::apiResource('conversations',    ConversationController::class);
        Route::apiResource('messages',         MessageController::class);
        Route::apiResource('announcements',    AnnouncementController::class);

        // Scheduling, library & analytics
        Route::apiResource('classrooms',           ClassroomController::class);
        Route::apiResource('timetable_slots',      TimetableSlotController::class);
        Route::apiResource('term_dates',           TermDateController::class);
        Route::apiResource('books',                BookController::class);
        Route::apiResource('book_loans',           BookLoanController::class);
        Route::apiResource('fines',                FineController::class);
        Route::apiResource('attendance_summaries', AttendanceSummaryController::class);
        Route::apiResource('exam_performance_summaries', ExamPerformanceSummaryController::class);

        // Transport, hostel & reports
        Route::apiResource('bus_routes',        BusRouteController::class);
        Route::apiResource('bus_stops',         BusStopController::class);
        Route::apiResource('bus_assignments',   BusAssignmentController::class);
        Route::apiResource('hostels',           HostelController::class);
        Route::apiResource('dorm_rooms',        DormRoomController::class);
        Route::apiResource('room_assignments',  RoomAssignmentController::class);
        Route::apiResource('financial_reports', FinancialReportController::class);
        Route::apiResource('academic_reports',  AcademicReportController::class);
    });
});
