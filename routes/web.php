<?php

use App\Http\Controllers\FamilyMemberController;
use Illuminate\Support\Facades\Route;

//FE
Route::get('/', function () {
    return view('dashboard');
});

Route::get('/data', function () {
    return view('data');
});

//API
Route::get(
    '/api-data', 
    [FamilyMemberController::class, 'show']
);

Route::get('/dashboard', function () {
    return response()->json([
        'data' => [
            [
                'id' => 1,
                'full_name' => 'Ahmad bin Abdullah',
                'gender' => 'Male',
                'date_of_birth' => '1950-05-12',
                'relationship' => 'Grandfather',
                'status' => 'Alive',
            ],
            [
                'id' => 2,
                'full_name' => 'Siti binti Hassan',
                'gender' => 'Female',
                'date_of_birth' => '1955-08-20',
                'relationship' => 'Grandmother',
                'status' => 'Alive',
            ],
            [
                'id' => 3,
                'full_name' => 'Mohammad bin Ahmad',
                'gender' => 'Male',
                'date_of_birth' => '1978-03-15',
                'relationship' => 'Father',
                'status' => 'Alive',
            ],
            [
                'id' => 4,
                'full_name' => 'Aminah binti Ahmad',
                'gender' => 'Female',
                'date_of_birth' => '1982-11-09',
                'relationship' => 'Mother',
                'status' => 'Alive',
            ],
            [
                'id' => 5,
                'full_name' => 'Muhammad Zaim',
                'gender' => 'Male',
                'date_of_birth' => '2000-06-18',
                'relationship' => 'Son',
                'status' => 'Alive',
            ],
            [
                'id' => 6,
                'full_name' => 'Nur Aisyah',
                'gender' => 'Female',
                'date_of_birth' => '2003-02-25',
                'relationship' => 'Daughter',
                'status' => 'Alive',
            ],
        ],
    ]);
});
