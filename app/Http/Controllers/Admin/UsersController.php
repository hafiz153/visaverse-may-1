<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\QueryTraits;
use App\Models\ActivityLog as ModelsActivityLog;
use App\Models\Page;
use App\Models\Password;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Silber\Bouncer\Bouncer;
use Yajra\DataTables\DataTables;


class UsersController extends Controller
{
    use QueryTraits;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if (userHasAbility('create', 'App\Models\User') || userid() == 1) {
            try {
                // Get all users except current user and user with ID 1
                $data['users'] = User::with(['roles', 'submissions'])
                    ->where('id', '!=', Auth::user()->id)
                    ->where('id', '!=', 1)
                    ->withCount(['submissions', 'submissions as purchases_count' => function($query) {
                        $query->whereHas('purchases');
                    }])
                    ->get();

                // If no users found, create empty collection to avoid errors
                if ($data['users']->isEmpty()) {
                    $model = new User();
                } else {
                    $model = $data['users']->first();
                }

                // dd($data);

                $data['user'] = $this->getUser();
                $data['username'] = $this->getUserName();
            } catch (\Exception $e) {
                return response()->json([
                    'error' => true,
                    'message' => 'Error retrieving user data: ' . $e->getMessage()
                ], 500);
            }
            return view('admin.user.index', $data)->withModel($model);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function verifyPassword(Request $request)
    {
        // Validate the input password
        $request->validate([
            'password' => 'required|string',
        ]);

        // dd($request->all());

        // Get the authenticated user
        $user = Auth::user();

        // Check if the password is correct
        if (Hash::check($request->password, $user->password)) {
            return response()->json(['success' => true], 200);
        } else {
            return response()->json(['success' => false, 'message' => 'Incorrect password']);
        }
    }

    public function getuserw(Request $request)
    {
        $uu = User::where('id', '!=', $request->user_id)->select('id', 'name')->get();
        return response()->json(
            [
                'status' => true,
                'uu' => $uu
            ]
        );
    }

    function getUseractivity()
    {
        $teams          = DataTables::of(ModelsActivityLog::all())
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('F j, Y, g:i a'); // human readable format
            })

            ->addColumn('details', function (ModelsActivityLog $ActivityLog) {
                $details = $ActivityLog->getOriginal();
                unset($details['id']);
                unset($details['user_id']);
                unset($details['user_name']);
                unset($details['title']);
                unset($details['method']);
                unset($details['path']);
                unset($details['ip_address']);
                unset($details['user_agent']);
                unset($details['updated_at']);
                $details = json_decode($details['details'], true);
                $details = array_merge($details['attributes'], $details['original']);
                unset($details['content']);
                unset($details['content_html']);
                $str = '';
                foreach ($details as $key => $value) {
                    $str .= "$key: $value<br>";
                }
                return $str;
            })

            ->rawColumns(['details'])
            ->make(true);

        return $teams;
    }

    public function userActivity()
    {
        if (userHasAbility('create', 'App\Models\ActivityLog') || userid() == 1) {

            $model = new User;
            $data['users']          = User::with('roles')->get();
            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();
            return view('admin.user.useractivity', $data)->withModel($model);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function events()
    {
        $csvFileName = storage_path('app/public/event_registrations.csv');

        if (!file_exists($csvFileName)) {
            return redirect()->back()->with('error', 'No event registration data available.');
        }

        $content = file_get_contents($csvFileName);

        return response($content)
            ->withHeaders([
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename=event_registrations.csv',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ]);
    }

    public function getOptions()
    {
        $models = scandir(app_path('Models'));

        // Remove the '.' and '..' directories
        $models = array_diff($models, ['.', '..']);

        // Convert the file names to class names
        $models = array_map(function ($model) {
            return ucfirst(str_replace('.php', '', $model));
        }, $models);

        // dd($tablesName);
        return response()->json($models);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (userHasAbility('create', 'App\Models\User') || userid() == 1) {
            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();
            $data['roles']          = Role::pluck('title', 'id');

            // Get list of model classes dynamically
            $modelPath = app_path('Models');
            $modelFiles = glob($modelPath . '/*.php');
            $models = [];

            foreach ($modelFiles as $file) {
                $className = basename($file, '.php');
                // Skip abstract classes and interfaces
                if (
                    !class_exists("App\\Models\\$className") ||
                    (new \ReflectionClass("App\\Models\\$className"))->isAbstract()
                ) {
                    continue;
                }
                $models[$className] = $className;
            }

            // Filter out Cart and CmsBlock models
            $data['models'] = array_filter($models, function($model) {
                return !in_array($model, ['Cart', 'CmsBlock', 'FormBuilder', 'Order', 'OrderItem', 'Password', 'Payment', 'Post', 'Purchase', 'Submissions', 'UserForm']);
            });

            // Get RCIC users from teams
            $data['rcics'] = Team::where('category_id', '!=', 13)->get();

            return view('admin.user.create', $data);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        if (userHasAbility('create', 'App\Models\User') || userid() == 1) {
            try {
                $validator = Validator::make($request->all(), [
                    'name'      => 'required',
                    'email'    => 'required|string|email|max:255|unique:users',
                    'password' => [
                        'required',
                        'string',
                        'min:12',
                        'regex:/[0-9]/', // At least one number
                        'regex:/[A-Z]/', // At least one uppercase letter
                        'regex:/[a-z]/', // At least one lowercase letter
                        'regex:/[@$!%*#?&]/', // At least one special character
                        function ($attribute, $value, $fail) use ($request) {
                            if (stripos($value, $request->name) !== false) {
                                $fail('The password should not contain the username.');
                            }
                        },
                    ],
                    'role'      => 'required',
                    'team_id' => 'required_if:role,5'
                ], [
                    'name.required'     => 'Name is required',
                    'email.required'    => 'Email is required',
                    'email.email'       => 'Email is not valid',
                    'email.unique'      => 'Email is already taken',
                    'password.required' => 'Password is required',
                    'password.min'      => 'Password must be at least 12 characters',
                    'role.required'     => 'Role is required',
                    'team_id.required_if' => 'RCIC is required',
                    'password.regex'    => 'Password must contain at least one number, one uppercase letter, one lowercase letter, and one special character',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'message' => $validator->errors(),
                    ], 400);
                }

                // Create a SHA-256 hash of the password
                $passwordHash = hash('sha256', $request->password);

                // Check if this password hash already exists
                $existingPassword = DB::table('user_password')->where('password', $passwordHash)->select('user_id')->first();

               

                $user               = new User;
                $user->name         = $request->input('name');
                $user->email        = $request->input('email');
                $user->password     = bcrypt($request->password);
                $user->type = $request->get('role', []) == 5 ? 'rcic' : 'client';
                $user->team_id = $request->input('team_id');
                $user->status = $request->get('status', 1);
                $user->save();

                $password = new Password;
                $password->user_id = $user->id;
                $password->password = $passwordHash; // Store the SHA-256 hash
                $password->save();
                $user->roles()->sync($request->get('role', []));

                if ($request->get('role', []) != 5) {
                    // Handle abilities/permissions from the form
                    if ($request->has('permissions')) {
                        // Remove all abilities first (optional, depends on your logic)
                        $bouncer = app(Bouncer::class);
                        $bouncer->sync($user)->abilities([]);

                        foreach ($request->input('permissions') as $model => $actions) {
                            $modelClass = 'App\\Models\\' . $model;
                            foreach ($actions as $action => $value) {
                                if ($value) {
                                    $bouncer->allow($user)->to($action, $modelClass);
                                }
                            }
                        }
                    }
                }

                return response()->json([
                    'user'          => $user,
                    'success'       => 1,
                    'message'       => 'You have created user successfully',
                    'short_message' => 'New User Created'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'error'       => true,
                    'message'       => $e->getMessage(),
                ], 400);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {

        if (userHasAbility('edit', 'App\Models\User') || userid() == 1) {

            $user = User::find($id);
            if (!$user) {
                abort(404);
            }

            $data = [
                'user' => $this->getUser(),
                'username' => $this->getUserName(),
                'pages' => $this->getOptions(),
                'userInfo' => User::with('roles')->find($id),
                'roles' => Role::pluck('title', 'id')
            ];

            $data['permissions'] = $user->getAbilities();

            // Get list of model classes dynamically
            $modelPath = app_path('Models');
            $modelFiles = glob($modelPath . '/*.php');
            $models = [];

            foreach ($modelFiles as $file) {
                $className = basename($file, '.php');
                // Skip abstract classes and interfaces
                if (
                    !class_exists("App\\Models\\$className") ||
                    (new \ReflectionClass("App\\Models\\$className"))->isAbstract()
                ) {
                    continue;
                }
                $models[$className] = $className;
            }

            // Filter out Cart and CmsBlock models
            $data['models'] = array_filter($models, function($model) {
                return !in_array($model, ['Cart', 'CmsBlock', 'FormBuilder', 'Order', 'OrderItem', 'Password', 'Payment', 'Post', 'Purchase', 'Submissions', 'UserForm']);
            });

            $data['rcics'] = Team::where('category_id', '!=', 13)->get();

            // dd($data);

            return view('admin.user.edit', $data);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, $id)
    {
        if (userHasAbility('edit', 'App\Models\User') || userid() == 1) {
            try {
                // Validate base fields
                $validator = Validator::make($request->all(), [
                    'name'  => 'required',
                    'email' => 'required|string|email|max:255',
                ], [
                    'name.required'  => 'Name is required',
                    'email.required' => 'Email is required',
                    'email.email'    => 'Email is not valid',
                ]);

                // If updating profile, validate secret question/answer
                if (strpos(url()->previous(), 'profile') !== false) {
                    $validator = Validator::make($request->all(), [
                        'question' => 'required',
                        'answer'   => 'required',
                    ], [
                        'question.required' => 'Secret question is required',
                        'answer.required'   => 'Secret answer is required',
                    ]);
                }

                // If password is being updated, validate password
                if ($request->filled('password')) {
                    $validator = Validator::make($request->all(), [
                        'password' => [
                            'string',
                            'min:12',
                            'regex:/[0-9]/', // At least one number
                            'regex:/[A-Z]/', // At least one uppercase letter
                            'regex:/[a-z]/', // At least one lowercase letter
                            'regex:/[@$!%*#?&]/', // At least one special character
                            function ($attribute, $value, $fail) use ($request) {
                                if (stripos($value, $request->name) !== false) {
                                    $fail('The password should not contain the username.');
                                }
                            },
                        ],
                    ], [
                        'password.min'   => 'Password must be at least 12 characters',
                        'password.regex' => 'Password must contain at least one number, one uppercase letter, one lowercase letter, and one special character.',
                    ]);
                }

                if ($validator->fails()) {
                    return response()->json([
                        'error'   => true,
                        'message' => $validator->errors(),
                    ], 400);
                }

                $user = User::find($id);
                if (!$user) {
                    return response()->json([
                        'error'   => true,
                        'message' => 'User not found.',
                    ], 404);
                }

                $user->name = $request->input('name');
                $user->email = $request->input('email');

                if ($request->filled('password')) {
                    $minPasswordAge = now()->subDays(1);

                    if ($user->password_updated_at && $minPasswordAge <= $user->password_updated_at) {
                        return response()->json([
                            'error'   => true,
                            'message' => 'You can\'t update your password before 1 day',
                        ], 400);
                    }

                    // Create a SHA-256 hash of the password
                    $passwordHash = hash('sha256', $request->password);

                    // Check if this password hash already exists within the last 6 passwords
                    $existingPasswords = DB::table('user_password')
                        ->where('user_id', $user->id)
                        ->orderBy('created_at', 'desc')
                        ->limit(6)
                        ->pluck('password');

                    if ($existingPasswords->contains($passwordHash)) {
                        return response()->json([
                            'error'   => true,
                            'message' => 'You can\'t use your old password',
                        ], 400);
                    }

                    $password = new Password;
                    $password->user_id = $user->id;
                    $password->password = $passwordHash; // Store the SHA-256 hash
                    $password->save();

                    $user->password = bcrypt($request->password);
                    $user->password_updated_at = now();
                    $user->type = $request->get('role', []) == 5 ? 'rcic' : 'client';
                    $user->team_id = $request->input('team_id');
                    $user->status = $request->get('status', 1);
                    $user->force_password_change = 1;
                }

                if ($request->filled('question') && $request->filled('answer')) {
                    $user->question = $request->question;
                    $user->answer = $request->answer;
                }

                $user->save();

                if ($request->get('role')) {
                    $user->roles()->sync($request->get('role', []));
                }

                if ($request->get('role', []) != 5) {
                    // Handle abilities/permissions from the form
                    if ($request->has('permissions')) {
                        $bouncer = app(Bouncer::class);
                        $bouncer->sync($user)->abilities([]);

                        foreach ($request->input('permissions') as $model => $actions) {
                            $modelClass = 'App\\Models\\' . $model;
                            foreach ($actions as $action => $value) {
                                if ($value) {
                                    $bouncer->allow($user)->to($action, $modelClass);
                                }
                            }
                        }
                    }
                }

                return response()->json([
                    'user'          => $user,
                    'success'       => 1,
                    'message'       => 'You have Updated user successfully',
                    'short_message' => 'User Updated'
                ], 200);

            } catch (\Throwable $e) {
                // Log the error for debugging
                Log::error('User update error: ' . $e->getMessage(), [
                    'exception' => $e,
                    'user_id'   => $id,
                    'request'   => $request->all(),
                ]);
                return response()->json([
                    'error'   => true,
                    'message' => $e->getMessage() ?: 'Server Error',
                ], 500);
            }
        } else {
            return response()->json([
                'error'   => true,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }


    public function unlockUser(Request $request, $id)
    {

        if (!auth()->user()->isA('super_admin')) {
            abort(403, 'Unauthorized action.');
        }

        $user = User::find($id);
        $user->login_attempts = 0;
        $user->lockout_time = null;
        $user->save();

        return response()->json([
            'success'       => true,
            'message'       => 'User Unlocked',
        ]);
    }

    protected function getThrottleKeyForEmail($email)
    {
        return 'login:' . strtolower($email);
    }
    public function profile($id)
    {
        if ($id != Auth::user()->id) {
            abort(403);
        }
        $user = User::find($id);
        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        $data['pages'] = $this->getOptions();
        $data['user_accesses']  = $user->getAbilities();
        $data['userInfo']       = User::with('roles')->find($id);
        $data['roles']          = Role::pluck('title', 'id');
        // dd($data);
        return view('admin.user.profile', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {

        if (userHasAbility('delete', 'App\Models\User') || userid() == 1) {

            $tid = $request->user_id;

            // Validate the target user ID
            if (!$tid || !User::find($tid)) {
                return response()->json(['status' => 'error', 'message' => 'Invalid target user ID']);
            }

            try {
                try {
                    Post::where('user_id', $id)->update(['user_id' => $tid]);
                } catch (\Exception $e) {
                    // Log or handle the error
                }

                try {
                    Page::where('user_id', $id)->update(['user_id' => $tid]);
                } catch (\Exception $e) {
                    // Log or handle the error
                }
            } catch (\Exception $e) {
                return response()->json(['status' => 'error', 'message' => 'Error updating user ID: ' . $e->getMessage()]);
            }

            try {
                $user = User::find($id);
                if (!$user) {
                    return response()->json(['status' => 'error', 'message' => 'User not found']);
                }

                $user->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'User deleted successfully',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error deleting user: ' . $e->getMessage(),
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }
}
