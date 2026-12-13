
<?php

use Illuminate\Support\Facades\Route;

Route::get('/v1/health', function () {
    return response()->json([
        'success' => true,
        'application' => 'TechBizGuide API',
        'version' => '1.0.0',
        'message' => 'API is running successfully.',
    ]);
});
