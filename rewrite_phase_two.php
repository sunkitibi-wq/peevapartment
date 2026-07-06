<?php

$models_dir = __DIR__ . '/app/Models';
$controllers_dir = __DIR__ . '/app/Http/Controllers';

$schemas = [
    'GymMember' => ['fillable' => ['name', 'email', 'membership_type', 'status', 'joined_at'], 'casts' => ['joined_at' => 'datetime']],
    'PoolVisitor' => ['fillable' => ['guest_name', 'room_number', 'entry_time', 'exit_time'], 'casts' => ['entry_time' => 'datetime', 'exit_time' => 'datetime']],
    'RestaurantOrder' => ['fillable' => ['room_number', 'table_number', 'items', 'status', 'total_amount'], 'casts' => ['items' => 'array', 'total_amount' => 'decimal:2']],
    'FbMenuStatus' => ['fillable' => ['item_id', 'status'], 'casts' => []],
    'FinanceLedger' => ['fillable' => ['month', 'revenue', 'expense', 'profit'], 'casts' => ['revenue' => 'decimal:2', 'expense' => 'decimal:2', 'profit' => 'decimal:2']],
    'AppSetting' => ['fillable' => ['key', 'value'], 'casts' => []],
    'Announcement' => ['fillable' => ['title', 'content', 'date', 'author', 'likes'], 'casts' => ['date' => 'datetime', 'likes' => 'array']],
    'CommunityPost' => ['fillable' => ['title', 'content', 'authorName', 'authorEmail', 'date', 'likes', 'comments'], 'casts' => ['date' => 'datetime', 'likes' => 'array', 'comments' => 'array']],
    'HelpdeskTicket' => ['fillable' => ['guestName', 'guestEmail', 'subject', 'category', 'status', 'date', 'messages'], 'casts' => ['date' => 'datetime', 'messages' => 'array']],
    'CommNotification' => ['fillable' => ['type', 'message', 'targetEmail', 'isAdmin', 'read', 'date', 'relatedId'], 'casts' => ['isAdmin' => 'boolean', 'read' => 'boolean', 'date' => 'datetime']],
    'StaffAccount' => ['fillable' => ['name', 'email', 'role', 'phone', 'password_hash', 'is_active'], 'casts' => ['is_active' => 'boolean']],
    'StaffRole' => ['fillable' => ['name', 'permissions'], 'casts' => ['permissions' => 'array']],
    'LoginLog' => ['fillable' => ['email', 'role', 'status', 'ip_address', 'logged_at'], 'casts' => ['logged_at' => 'datetime']],
];

foreach ($schemas as $model => $config) {
    $fillable_str = "['" . implode("', '", $config['fillable']) . "']";
    $casts_str = "[]";
    if (!empty($config['casts'])) {
        $casts_arr = [];
        foreach ($config['casts'] as $k => $v) {
            $casts_arr[] = "'$k' => '$v'";
        }
        $casts_str = "[" . implode(", ", $casts_arr) . "]";
    }

    $modelCode = "<?php\n\nnamespace App\Models;\n\nuse Illuminate\Database\Eloquent\Factories\HasFactory;\n\nclass $model extends TenantModel\n{\n    use HasFactory;\n\n    protected \$fillable = $fillable_str;\n\n    protected \$casts = $casts_str;\n}\n";
    file_put_contents("$models_dir/$model.php", $modelCode);

    $controller = $model . 'Controller';
    $controllerCode = "<?php\n\nnamespace App\Http\Controllers;\n\nuse App\Models\\$model;\nuse Illuminate\Http\Request;\n\nclass $controller extends Controller\n{\n    public function index()\n    {\n        return response()->json($model::all());\n    }\n\n    public function store(Request \$request)\n    {\n        \$data = \$request->validate([\n";
    
    // Add simple validation rules
    foreach ($config['fillable'] as $field) {
        $controllerCode .= "            '$field' => 'nullable',\n";
    }

    $controllerCode .= "        ]);\n\n        \$item = $model::create(\$data);\n        return response()->json(\$item, 201);\n    }\n\n    public function show($model \$item)\n    {\n        return response()->json(\$item);\n    }\n\n    public function update(Request \$request, $model \$item)\n    {\n        \$data = \$request->validate([\n";
    foreach ($config['fillable'] as $field) {
        $controllerCode .= "            '$field' => 'nullable',\n";
    }
    $controllerCode .= "        ]);\n\n        \$item->update(\$data);\n        return response()->json(\$item);\n    }\n\n    public function destroy($model \$item)\n    {\n        \$item->delete();\n        return response()->json(null, 204);\n    }\n}\n";
    file_put_contents("$controllers_dir/$controller.php", $controllerCode);
}

echo "Successfully rewrote 13 Models and 13 Controllers.\n";
