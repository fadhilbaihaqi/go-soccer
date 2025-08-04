<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeaturesController;
use App\Http\Controllers\FixturesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JenisTurnamenController;
use App\Http\Controllers\LineUpController;
use App\Http\Controllers\MathcesController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\PointTableController;
use App\Http\Controllers\TurnamenController;
use App\Http\Controllers\TimController;
use App\Http\Controllers\MarchDetailsController;
use App\Http\Controllers\MatchEventsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\FaseGrupController;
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

// Route::get('/generate', function(){
//   symlink('/home/socceracademia1/repositories/go-soccer/storage/app/public', '/home/socceracademia1/public_html/storage');
//    echo 'ok';
// });


// ======================================================================================== //
// ==================================== START FRONTEND ==================================== //
// ======================================================================================== //


Route::get('/', [HomeController::class, 'index'])->name('/');

// ROUTES FOR AUTH
Route::get('/login', [AuthController::class, 'indexLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'indexRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// ROUTES FOR TURNAMEN FRONT END
Route::get('/turnamen_front', [TurnamenController::class, 'indexFront'])->name('turnamen.indexFront');
Route::get('/turnamen_front/{id}', [TurnamenController::class, 'turnamenDetailFront'])->name('turnamen.detailFront');
Route::get('/turnamen_going/{id}',  [TurnamenController::class, 'turnamenGoingFront'])->name('turnamen.going_front');
Route::get('/turnamen_going/detail/{id}',  [TurnamenController::class, 'turnamenGoingFrontDetail'])->name('turnamen.going_front.detail');

// POINT TABLE
Route::get('/point_table', [PointTableController::class, 'index'])->name('point_table');
Route::get('/point_table/{id}', [PointTableController::class, 'pointTableDetail'])->name('point_table.detail');
Route::get('/matchdetails', [MathcesController::class, 'matchdetails'])->name('matchdetails');
Route::get('/matchdetails/{id}', [MathcesController::class, 'matchdetailsDetail'])->name('matchdetails.detail');

// MATCHES FRONT END
Route::get('/upcomingmatch', [MathcesController::class, 'index'])->name('upcomingmatch');
Route::get('/matchresult', [MathcesController::class, 'matchresult'])->name('matchresult');


// FEATURES
Route::get('/features', [FeaturesController::class, 'index'])->name('features');
Route::get('/group', [FeaturesController::class, 'group'])->name('group');
Route::get('/knock_out', [FeaturesController::class, 'knock_out'])->name('knock_out');

// FIXTURES
Route::get('/fixtures', [FixturesController::class, 'index'])->name('fixtures');

// TIM
Route::get('/team_one', [PemainController::class, 'index'])->name('team_one');
Route::get('/staff_details', [PemainController::class, 'staff_details'])->name('staff_details');

// NEWS
Route::get('/news', [NewsController::class, 'index'])->name('news');

// CONTACT
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// ====================================================================================== //
// ==================================== END FRONTEND ==================================== //
// ====================================================================================== //



// ROUTES BILLING
Route::get('/billing/success', [BillingController::class, 'billingUpdateStatus']);
Route::get('/billing/failed', [BillingController::class, 'billingUpdateStatus']);
Route::get('/billing/error', [BillingController::class, 'billingUpdateStatus']);

// ======================================================================================= //
// ==================================== START BACKEND ==================================== //
// ======================================================================================= //


Route::group(['middleware' => 'auth'], function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/profile', [UsersController::class, 'profile'])->name('profile');
    Route::put('/profile/{id}', [UsersController::class, 'updateProfile'])->name('profile.update');


    Route::resource('/tim', TimController::class);

    //* Update Yooscout ID Start *\\
    Route::post('/tim/update_yooscout_id/{id}', [TimController::class, 'updateYooscoutId'])->name('tim.update_yooscout_id');
    Route::get('/tim/find', [TimController::class, 'find'])->name('tim.find');
    Route::put('/tim/sync/{id}', [TimController::class, 'sync'])->name('tim.sync');
    //* Update Yooscout ID End *\\

    Route::resource('/pemain', PemainController::class);
    Route::resource('jenis_turnamen', JenisTurnamenController::class);

    Route::resource('/match_detail', MarchDetailsController::class);
    Route::resource('/match_events', MatchEventsController::class);



    // TURNAMEN FRONT END //
    Route::get('/turnamen_daftar/{id}', [TurnamenController::class, 'turnamenDaftar'])->name('turnamen.turnamen_daftar');
    Route::get('/turnamen_bayar/{id}', [TurnamenController::class, 'turnamenBayar'])->name('turnamen.turnamen_bayar');
    Route::get('/turnamen_bayar_end/{id}', [TurnamenController::class, 'turnamenBayarEnd'])->name('turnamen.turnamen_bayar_end');
    Route::post('/turnamen_bayar_end/{id}', [TurnamenController::class, 'turnamenBayarEndStore'])->name('turnamen.turnamen_bayar_end_store');
    Route::post('/turnamen_batal/{id}', [TurnamenController::class, 'turnamenBatal'])->name('turnamen.turnamen_batal');
    Route::post('/turnamen_valid/{id}', [TurnamenController::class, 'turnamenValid'])->name('turnamen.turnamen_valid');



    // ROUTES FOR SUPER ADMIN //
    Route::group(['middleware' => ['role:Super Admin']], function () {
        Route::resources(['users' => UsersController::class]);
    });

    // ROUTES FOR SUPER ADMIN AND ADMIN //
    Route::group(['middleware' => ['role:Super Admin|Admin']], function () {
        /** ================START TURNAMEN ========================= */
        Route::get('/turnamen', [TurnamenController::class, 'index'])->name('turnamen.index');
        Route::post('/turnamen', [TurnamenController::class, 'store'])->name('turnamen.store');
        Route::put('/turnamen/{id}', [TurnamenController::class, 'update'])->name('turnamen.update');
        Route::delete('/turnamen/{id}', [TurnamenController::class, 'destroy'])->name('turnamen.delete');
        Route::post('/turnamen/publish/{id}', [TurnamenController::class, 'publish'])->name('turnamen.publish');
        /** ================END TURNAMEN ========================= */


        /** ================START TURNAMEN ========================= */
        Route::get('/pertandingan', [PertandinganController::class, 'index'])->name('pertandingan.index');
        Route::get('/turnamen/detail/{id}', [PertandinganController::class, 'detail'])->name('turnamen.detail');
        Route::post('/pertandingan/{id}', [PertandinganController::class, 'store'])->name('pertandingan.store');
        Route::put('/pertandingan/{id}', [PertandinganController::class, 'update'])->name('pertandingan.update');
        Route::put('/pertandingan/update/skor/{id}', [PertandinganController::class, 'updateSkor'])->name('pertandingan.update.skor');
        Route::post('/pertandingan/update/result/{id}', [PertandinganController::class, 'updateResult'])->name('pertandingan.update.result');
        Route::delete('/pertandingan/{id}', [PertandinganController::class, 'destroy'])->name('pertandingan.delete');
        Route::post('/pertandingan/publish/{id}', [PertandinganController::class, 'publish'])->name('pertandingan.publish');

        Route::put('/pertandingan/detail/{id}', [PertandinganController::class, 'updateDetail'])->name('pertandingan.update.detail');
        Route::get('/matchDetail/{id}', [MarchDetailsController::class, 'matchDetail'])->name('matchDetail.detail');
        /** ================END TURNAMEN ========================= */

        /** ================START LINEUP ========================= */
        Route::post('/lineup', [LineUpController::class, 'store'])->name('lineup.store');
        Route::put('/lineup/{id}', [LineUpController::class, 'update'])->name('lineup.update');
        /** ================END LINEUP ========================= */


        /** ================START FASE GRUP ========================= */
        Route::resource('fase_grup', FaseGrupController::class);
        Route::post('/fase_grup/tim/store', [FaseGrupController::class, 'storeToGroup'])->name('fase_grup.tim.store');
        Route::delete('/fase_grup/tim/delete/{id}', [FaseGrupController::class, 'deleteFromGroup'])->name('fase_grup.tim.destroy');
        /** ================END FASE GRUP ========================= */
    });
});
Route::get('/iframe/{id}', [PertandinganController::class, 'bagan']);

// ===================================================================================== //
// ==================================== END BACKEND ==================================== //
// ===================================================================================== //