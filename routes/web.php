// routes/web.php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    $data = 'adi';
    return view('home', ['data' => $data]);
});