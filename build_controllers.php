<?php
$controllers = [
    'EmployeeController' => 'Employee',
    'LeaveRequestController' => 'LeaveRequest',
    'AttendanceLogController' => 'AttendanceLog',
    'PayrollLogController' => 'PayrollLog',
    'VisitorController' => 'Visitor',
    'PreRegistrationController' => 'PreRegistration',
    'EmployeeAccessLogController' => 'EmployeeAccessLog',
    'RoomConditionController' => 'RoomCondition',
];

foreach ($controllers as $controller => $model) {
    $content = "<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\\$model;
use Illuminate\Http\Request;

class $controller extends Controller
{
    public function index()
    {
        return response()->json($model::all());
    }

    public function store(Request \$request)
    {
        return response()->json($model::create(\$request->all()), 201);
    }

    public function show(\$id)
    {
        return response()->json($model::findOrFail(\$id));
    }

    public function update(Request \$request, \$id)
    {
        \$item = $model::findOrFail(\$id);
        \$item->update(\$request->all());
        return response()->json(\$item);
    }

    public function destroy(\$id)
    {
        \$item = $model::findOrFail(\$id);
        \$item->delete();
        return response()->json(null, 204);
    }
}
";
    file_put_contents(__DIR__ . "/app/Http/Controllers/Api/$controller.php", $content);
    echo "Generated $controller\n";
}
