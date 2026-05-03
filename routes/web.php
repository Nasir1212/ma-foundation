<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\EventPageController;
use App\Http\Controllers\CareerPageController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DonationPaymentController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\CareersController;
use App\Http\Controllers\admin\ProjectController;
use App\Http\Controllers\admin\PurposeController;
use App\Http\Controllers\admin\AdminDonation;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\user\ProfileController;
use Illuminate\Support\Facades\Mail;

Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/contact-us', function () {
    return view('pages.contact-us');
})->name('contact-us');
Route::get('/appeal', function () {
    return view('pages.appeal');
})->name('appeal');
Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about-us');
Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');



Route::get('/donation', [DonationPaymentController::class, 'donation'])->name('donation');

Route::get('/volunteer', function () {
    return view('pages.volunteer');
})->name('volunteer');



Route::get('/donation-disclosure', function () {
    return view('pages.donation-disclosure');
})->name('donation-disclosure');

Route::get('/team', function () {
    return view('pages.team');
})->name('team');

Route::get('/blogs',[BlogController::class, 'index'])->name('blogs');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/show/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/signin', function () {
    return view('pages.signin');
})->name('signin');

Route::get('/login', function () {
    return view('pages.signin');
})->name('login');

Route::get('/signup', function () {
    return view('pages.signup');
})->name('signup');

Route::get('/career',[CareerPageController::class, 'career'])->name('career');
Route::post('/career/apply', [CareerPageController::class, 'apply'])->name('career.apply');
Route::get('/events',[EventPageController::class, 'index'])->name('events');
Route::post('/event-register',[EventPageController::class, 'register'])->name('event.register');



Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/programs', [ProjectController::class,'programs'])->name('programs');

Route::get('/member', function () {
    return view('pages.member');
})->name('member');

Route::get('/get-rates', [CurrencyController::class, 'getExchangeRates'])->name('get_rates');

// Route::get('/signup', fn () => view('auth.signup'))->name('signup');

Route::post('/signup', [RegisterController::class, 'store'])->name('signup.store');

Route::middleware('guest')->group(function () {
    // Route::get('/signin', [AuthController::class, 'showSignin'])->name('signin');
    Route::post('/signin', [AuthController::class, 'login'])->name('signin.store');
});

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->name('newsletter.subscribe');
Route::post('/volunteer-submit', [VolunteerController::class, 'store'])
    ->name('volunteer.store');
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::post('/member-submit', [MemberController::class, 'store'])->name('member.store');

Route::post('/appeal-submit', [AppealController::class, 'store'])->name('appeal.store');

// Admin routes group
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function() {
    
    // Dashboard route
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Redirect /admin → /admin/dashboard
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });

    // অন্যান্য admin routes
    // Route::get('donations', [AdminController::class, 'donations'])->name('donations');
    // Route::get('users', [AdminController::class, 'users'])->name('users');
    // Route::get('campaigns', [AdminController::class, 'campaigns'])->name('campaigns');


    Route::get('/newsletters', [NewsletterController::class, 'index'])
        ->name('newsletters.index');

    Route::get('/newsletters/create', [NewsletterController::class, 'create'])
        ->name('newsletters.create');

    Route::post('/newsletters/send', [NewsletterController::class, 'send'])
        ->name('newsletters.send');

    Route::delete('/newsletters/{id}', [NewsletterController::class, 'destroy'])
        ->name('newsletters.destroy');
      
    Route::get('/volunteers', [VolunteerController::class, 'index'])->name('volunteers');
    Route::get('/volunteers/{id}', [VolunteerController::class, 'show'])->name('volunteers.show');
    Route::post('/volunteers/{id}/status', [VolunteerController::class, 'status'])->name('volunteers.status');
    Route::get('/appeals', [AppealController::class, 'index'])->name('appeals.index');
    Route::get('/appeals/{appeal}', [AppealController::class, 'show'])->name('appeals.show');
    Route::resource('events', EventController::class)->names('events');
    Route::get('event-registrations', [EventController::class,'registrations'])->name('events.registrations');
    Route::resource('careers', CareersController::class)->names('careers');
    Route::resource('projects', ProjectController::class)->names('projects');
    Route::get('careers/applied/{job_id}', [CareersController::class, 'applied'])->name('careers.applied');
    Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact.index');
    Route::resource('posts', \App\Http\Controllers\Admin\AdminPostController::class)->names('posts');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->names('categories');

    Route::get('/purposes', [PurposeController::class, 'index'])->name('purposes.index');
    Route::post('/purposes', [PurposeController::class, 'store'])->name('purposes.store');
    Route::delete('/purposes/{id}', [PurposeController::class, 'destroy'])->name('purposes.destroy');
    Route::patch('/purposes/{id}/status', [PurposeController::class, 'toggleStatus'])->name('purposes.status');
    Route::get('/donation', [AdminDonation::class, 'index'])->name('donations.index');
    Route::get('/donation/{id}', [AdminDonation::class, 'show'])->name('donations.show');
    Route::post('/donation/{id}/status', [AdminDonation::class, 'updateStatus'])->name('donation.status');
});


//user 

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

//pay

  Route::post('/paypal-success', [DonationPaymentController::class, 'paypalSuccess'])->name('paypal.success');
  Route::get('/paypal-cancel', [DonationPaymentController::class, 'paypalCancel'])->name('paypal.cancel');
  Route::post('/bankpayment-submit-details', [DonationPaymentController::class, 'submitBankDetails'])->name('bankpayment.submit.details');
  Route::post('/usmfs-payment-submit', [DonationPaymentController::class, 'submitUsMfsPayment'])->name('usmfs.payment.submit');
  Route::get('/pay', [DonationPaymentController::class, 'pay'])->name('pay');
  Route::post('/stripe-process', [DonationPaymentController::class, 'stripe_process'])->name('stripe_process');


  Route::get('/link-storage', function () {
    Artisan::call('storage:link');
    return "Storage linked successfully!";
});

Route::get('forgot-password', [AuthController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');


Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('reset-password', [AuthController::class, 'reset'])
    ->name('password.update');


Route::get('/clear-all', function() {
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('view:clear');
    $exitCode = Artisan::call('route:clear');
    $exitCode = Artisan::call('config:clear');
    $exitCode = Artisan::call('optimize:clear');
    $exitCode = Artisan::call('optimize');
    echo "clear";
    // return what you want
});



Route::get('/test-mail', function () {
    try {
        Mail::raw('This is a test email from Laravel SMTP.', function ($message) {
            $message->to('nnasiruddin1996@gmail.com')
                    ->subject('SMTP Test Email');
        });

        return "Email sent successfully! Check your inbox.";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});
