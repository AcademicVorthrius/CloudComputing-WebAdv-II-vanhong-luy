<?php

use App\Http\Controllers\API\Backend\CertificateApiController;
use App\Http\Controllers\API\Backend\GrammarTestApiController;
use App\Http\Controllers\API\Backend\ListeningTestApiController;
use App\Http\Controllers\API\Backend\ReadingTestApiController;
use App\Http\Controllers\API\Backend\ResultApiController;
use App\Http\Controllers\API\Backend\UserApiController;
use App\Http\Controllers\API\Backend\WritingTestApiController;

use App\Http\Controllers\API\Frontend\GrammarAnswerApiController;
use App\Http\Controllers\API\Frontend\ReadingAnswerApiController;
use App\Http\Controllers\API\Frontend\ListeningAnswerApiController;
use App\Http\Controllers\API\Frontend\WritingAnswerApiController;

use Illuminate\Support\Facades\Route;

//BACKEND BLOCK
///use something like this to access API api/backend/grammar/questions

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});

Route::prefix('backend')->group(function () {

//Grammar
Route::prefix('grammar')->group(function () {
    Route::get('/questions/', [GrammarTestApiController::class, 'index']);
    Route::get('/questions/{question}', [GrammarTestApiController::class, 'show']);
    Route::delete('/delete-questions/{question}', [GrammarTestApiController::class, 'delete']);
});


//Listening
Route::prefix('listening')->group(function () {
    //Questions
    Route::get('/questions/', [ListeningTestApiController::class, 'index']);
    Route::get('/questions/{question}', [ListeningTestApiController::class, 'show']);
    Route::delete('/delete-questions/{question}', [ListeningTestApiController::class, 'delete']);

    //Audios
    Route::get('/audios/', [ListeningTestApiController::class, 'index_audio']);
    Route::get('/audios/{audio}', [ListeningTestApiController::class, 'show_audio']);
    Route::delete('/delete-questions/{question}', [ListeningTestApiController::class, 'delete']);
});



//Reading
Route::prefix('reading')->group(function () {
    // Questions
    Route::get('/questions', [ReadingTestApiController::class, 'index']);
    Route::get('/questions/{question}', [ReadingTestApiController::class, 'show']);
    Route::delete('/delete-questions/{question}', [ReadingTestApiController::class, 'delete']);

    // Passages
    Route::get('/passages', [ReadingTestApiController::class, 'index_passage']);
    Route::get('/passages/{passage}', [ReadingTestApiController::class, 'show_passage']);
    Route::delete('/delete-questions/{question}', [ReadingTestApiController::class, 'delete']);
});

//Writing
Route::prefix('writing')->group(function () {
    //Questions
    Route::get('/paragraphs', [WritingTestApiController::class, 'index']);
    Route::get('/paragraphs/{paragraph}', [WritingTestApiController::class, 'show']);
    Route::delete('/delete-questions/{question}', [ReadingTestApiController::class, 'delete']);

    //Answers
    Route::get('/answers', [WritingTestApiController::class, 'index_answer']);
    Route::get('/answers/{answer}', [WritingTestApiController::class, 'show_answer']);
    Route::delete('/delete-questions/{question}', [WritingTestApiController::class, 'delete']);
});


//Certificate
Route::get('/certificates', [CertificateApiController::class, 'index']);
Route::get('/certificates/{certificate}', [CertificateApiController::class, 'show']);
Route::delete('/delete-certificate/{certificate}', [CertificateApiController::class, 'delete']);

//Users
Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{user}', [UserApiController::class, 'show']);
Route::delete('/delete-user/{user}', [UserApiController::class, 'delete']);

//Results
Route::get('/results', [ResultApiController::class, 'index']);
Route::get('/results/{result}', [ResultApiController::class, 'show']);
Route::delete('/delete-result/{result}', [ResultApiController::class, 'delete']);

});
//END OF BACKEND BLOCK

//FRONTEND BLOCK
Route::prefix('frontend')->group(function () {

    //Grammar
    Route::prefix('grammar')->group(function () {
        Route::get('/answers', [GrammarAnswerApiController::class, 'index']);
        Route::get('/answers/{question}', [GrammarAnswerApiController::class, 'show']);
    });

    //Reading
    Route::prefix('reading')->group(function () {
        Route::get('/answers', [ReadingAnswerApiController::class, 'index']);
        Route::get('/answers/{question}', [ReadingAnswerApiController::class, 'show']);
    });

    //Listening
    Route::prefix('listening')->group(function () {
        Route::get('/answers', [ListeningAnswerApiController::class, 'index']);
        Route::get('/answers/{question}', [ListeningAnswerApiController::class, 'show']);
    });

    //Writing
    Route::prefix('writing')->group(function () {
        Route::get('/answers', [WritingAnswerApiController::class, 'index']);
        Route::get('/answers/{paragraph}', [WritingAnswerApiController::class, 'show']);
    });
});

//END OF FRONTEND BLOCK
