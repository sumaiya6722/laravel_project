<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\admin\AdminController;
#use App\Http\Controllers\PetController;
use App\Http\Controllers\admin\PetController;
use App\Http\Controllers\applicationcontroller;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdoptionHistoryController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminQuestionController;
use App\Http\Controllers\VideoController;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Http\Controllers\UserQuestionController;
use App\Models\Pet;

Route::get('/',[Homecontroller::class, 'Homepage']);

Route::get('/caretips',[Homecontroller::class, 'petcare']);
Route::post('/postcaretips',[signupcontroller::class, 'storeq']);

Route::get ('/contact',[Homecontroller::class,'contact']);





// Route to display the profile page (only if the user is logged in)
Route::get('/userprofile', [ProfileController::class, 'showProfile'])->name('user.profile');
// Route to update the profile
Route::post('/update-profile', [ProfileController::class, 'updateProfile'])->name('update.profile');
Route::get('/admin',[Homecontroller::class, 'admin']);
Route::prefix('admin/pets')->name('admin.pets.')->group(function() {
    // Display all pets (Admin)
    Route::get('/', [PetController::class, 'index'])->name('index');
    // Show the form to create a new pet (Admin)
    Route::get('create', [PetController::class, 'create'])->name('create');
    // Store a newly created pet (Admin)
    Route::post('store', [PetController::class, 'store'])->name('store');
    // Route for editing a pet (Admin)
    Route::get('{id}/edit', [PetController::class, 'edit'])->name('edit');
    // Route for updating a pet (Admin)
    Route::put('{id}', [PetController::class, 'update'])->name('update');
    // Delete a pet (Admin)
    Route::delete('destroy/{id}', [PetController::class, 'destroy'])->name('destroy');
});

// Frontend Route (Non-admin)
Route::get('/pets', function () {
    $pets = Pet::all();
    return view('pets.index', compact('pets'));
});

Route::get('/pets/{id}', function ($id) {
    $pet = Pet::find($id);

    if (!$pet) {
        abort(404, 'Pet not found');
    }

    return view('pets.show', compact('pet'));
    
});
Route::get('/profile', [ProfileController::class, 'showUserDetails'])->name('user.details');

// Admin Login Routes
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);

//Route:: req applications
Route::view('req_app','req-application');
Route::post('req_app',[applicationcontroller::class,'req_app']); 


Route::post('/add-favorite', [FavoriteController::class, 'addFavorite'])->name('add.favorite');
Route::get('/favpet', [FavoriteController::class, 'showFavorites'])->name('show.favorites');


// Admin routes for managing users
Route::prefix('admin/users')->name('admin.users.')->group(function() {
    // Display all users
    Route::get('/', [AdminController::class, 'listUsers'])->name('index1'); // Changed to index1
   // Show user details
    Route::get('{id}', [AdminController::class, 'showUser'])->name('show1'); // Changed to show1
   // Delete user
    Route::delete('{id}', [AdminController::class, 'deleteUser'])->name('delete');
});

Route::get('/adoption-history', [AdoptionHistoryController::class, 'showAdoptionHistory'])->name('adoption.history');
Route::get('/adoption-success', [AdoptionController::class, 'showSuccessPage']);
Route::get('/admin/applications', [AdminController::class, 'showApplications'])->name('admin.applications');
Route::post('/admin/applications/{userid}/status', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
// massage (sumaiya)
Route::get('/messages/create', [MessageController::class, 'create'])->name('messages.create');
Route::get('/messages/success', function () {
    return view('messages.success');
})->name('messages.success');

Route::view('/question', 'messages.create');


// Route to handle the message form submission
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

// Route to display the list of messages
Route::get('/admin/messages', [AdminQuestionController::class, 'index'])->name('admin.messages.index');
Route::put('/admin/messages/{username}', [AdminQuestionController::class, 'reply'])->name('admin.messages.reply');


// resources by jisan
Route::get('/videos', [VideoController::class, 'show'])->name('videos.show');

// Route to Create, Store, Edit, Update, and Delete Videos (Accessible to everyone)
Route::get('/videos/create', [VideoController::class, 'create'])->name('videos.create');
Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
Route::get('/videos/{id}/edit', [VideoController::class, 'edit'])->name('videos.edit');
Route::put('/videos/{id}', [VideoController::class, 'update'])->name('videos.update');
Route::delete('/videos/{id}', [VideoController::class, 'destroy'])->name('videos.destroy');

Route::get('/resources', [VideoController::class, 'resources'])->name('videos.resources');





