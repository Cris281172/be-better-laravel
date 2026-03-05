<?php

use App\Http\Controllers\ExerciseSetController;
use App\Http\Controllers\FitnessGoalController;
use App\Http\Controllers\FoodCategoryController;
use App\Http\Controllers\GoalCompletionController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\MealController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\GoalCompletions;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ChallengeCompletionController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\ExerciseSetCompletionController;
use App\Http\Controllers\UserChallengeController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\BodyMeasurementController;

//Route::post('/tokens/create', function (Request $request) {
//    $token = $request->user()->createToken($request->token_name);
//    return ['token' => $token->plainTextToken];
//});
//
//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
//

Route::group(['prefix' => 'auth'], function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/resend-code', [AuthController::class, 'resendCode']);
});


Route::group(['middleware' => 'auth:sanctum'], function () {

    Route::group(['prefix' => 'auth'], function () {
        Route::get('/get-user', [AuthController::class, 'getUser']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    Route::group(['prefix' => 'dashboard'], function () {

        Route::group(['prefix' => 'goals'], function () {

            Route::get('/', [GoalController::class, 'index']);
            Route::post('/', [GoalController::class, 'store']);
            Route::delete('/{id}', [GoalController::class, 'destroy']);
            Route::post('/completions', [GoalCompletionController::class, 'store']);

        });

        Route::group(['prefix' => 'challenges'], function () {

            Route::get('/', [ChallengeController::class, 'index']);
            Route::post('/', [ChallengeController::class, 'store']);
            Route::get('/completed', [ChallengeController::class, 'completed']);
            Route::get('/suggestion', [ChallengeController::class, 'suggestion']);

            Route::post('/completions', [ChallengeCompletionController::class, 'store']);
            Route::delete('/completions/{id}', [ChallengeCompletionController::class, 'destroy']);

            Route::group(['prefix' => 'user'], function () {
                Route::get('/', [UserChallengeController::class, 'index']);
                Route::post('/', [UserChallengeController::class, 'store']);
                Route::delete('/{id}', [UserChallengeController::class, 'destroy']);
                Route::get('/completed', [UserChallengeController::class, 'completed']);
            });
        });

        Route::group(['prefix' => 'trainings'], function () {

            Route::get('/', [TrainingController::class, 'index']);
            Route::post('/', [TrainingController::class, 'store']);
            Route::delete('/{id}', [TrainingController::class, 'destroy']);
            Route::get('/{id}', [TrainingController::class, 'show']);

            Route::group(['prefix' => '/exercises'], function () {
                Route::post('/', [ExerciseController::class, 'store']);
                Route::group(['prefix' => '/sets'], function () {
                    Route::put('/update-sets', [ExerciseSetController::class, 'updateSets']);
                });
            });

        });

        Route::group(['prefix' => 'training-sessions'], function () {

            Route::get('/', [TrainingSessionController::class, 'index']);
            Route::post('/', [TrainingSessionController::class, 'store']);
            Route::get('/{id}', [TrainingSessionController::class, 'show']);
            Route::delete('/{id}', [TrainingSessionController::class, 'destroy']);
            Route::put('/{id}/finish', [TrainingSessionController::class, 'finish']);
            Route::put('/exercise-set-completions/{id}', [ExerciseSetCompletionController::class, 'update']);

        });

        Route::group(['prefix' => 'food'], function () {

            Route::get('/', [FoodController::class, 'index']);

            Route::post('/', [FoodController::class, 'store']);

            Route::group(['prefix' => 'categories'], function () {

                Route::get('/', [FoodCategoryController::class, 'index']);

            });

        });

        Route::group(['prefix' => 'meals'], function () {

            Route::get('/', [MealController::class, 'index']);

            Route::get('/user', [MealController::class, 'userMeals']);

            Route::put('/{id}', [MealController::class, 'update']);

            Route::get('/quick', [MealController::class, 'storeQuickMeal']);

            Route::post('/', [MealController::class, 'store']);

            Route::get('/{id}', [MealController::class, 'show']);

            Route::delete("/{id}", [MealController::class, 'destroy']);

        });

        Route::group(['prefix' => 'body-measurements'], function () {

            Route::get('/', [BodyMeasurementController::class, 'index']);
            Route::post('/', [BodyMeasurementController::class, 'store']);

        });

        Route::group(['prefix' => 'fitness-goals'], function () {

            Route::get('/', [FitnessGoalController::class, 'index']);
            Route::post('/', [FitnessGoalController::class, 'store']);

        });
    });

});
