<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\AcademyController;
use App\Http\Controllers\Student\GraphsController;
use App\Http\Controllers\Student\MathsController;
use App\Http\Controllers\Student\MonthlyQuestionsController;

Route::get('/', [AcademyController::class, 'index'])->name('index');
Route::get('/monthly-questions', [MonthlyQuestionsController::class, 'index'])->name('monthly');
Route::get('/monthly-questions/final-review', [MonthlyQuestionsController::class, 'finalReview'])->name('monthly.final');
Route::post('/monthly-questions/final-review', [MonthlyQuestionsController::class, 'submitFinalReview'])->name('monthly.final.submit');
Route::get('/monthly-questions/{month}', [MonthlyQuestionsController::class, 'show'])->whereNumber('month')->name('monthly.show');
Route::post('/monthly-questions/{month}', [MonthlyQuestionsController::class, 'submit'])->whereNumber('month')->name('monthly.submit');
// the maths lessons (App\Support\Maths)
Route::get('/maths', [MathsController::class, 'index'])->name('maths');
Route::get('/maths/{lesson}', [MathsController::class, 'lesson'])->name('maths.lesson');
Route::post('/maths/{lesson}', [MathsController::class, 'answer'])->middleware('throttle:60,1')->name('maths.answer');
// the graphs of the IB economics course (App\Support\Graphs)
Route::get('/graphs', [GraphsController::class, 'index'])->name('graphs');
Route::get('/graphs/{topic}', [GraphsController::class, 'topic'])->name('graphs.topic');
Route::post('/graphs/{topic}', [GraphsController::class, 'answer'])->middleware('throttle:60,1')->name('graphs.answer');
Route::get('/category/{category}', [AcademyController::class, 'category'])->name('category');
Route::get('/item/{item}', [AcademyController::class, 'item'])->name('item');
Route::post('/item/{item}/submit', [AcademyController::class, 'submit'])->name('item.submit');
// a real exam's password, from the tutor on the day (a few tries a minute)
Route::post('/item/{item}/unlock', [AcademyController::class, 'unlock'])->middleware('throttle:10,1')->name('item.unlock');
