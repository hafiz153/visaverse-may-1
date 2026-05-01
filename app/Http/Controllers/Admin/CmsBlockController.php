<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsBlock;
use Illuminate\Http\Request;
use App\Http\Traits\QueryTraits;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CmsBlockController extends Controller
{
    use QueryTraits;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        $data['blocks'] = CmsBlock::all();
        return view('admin.cms_blocks.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (userHasAbility('create', 'App\Models\CmsBlock') || userid() == 1) {

            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();
            return view('admin.cms_blocks.create', $data);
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
        if (userHasAbility('create', 'App\Models\CmsBlock') || userid() == 1) {

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|unique:cms_blocks',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

            try {
                // Get all field data
                $fieldNames = $request->input('field_name', []);
                $fieldTypes = $request->input('field_type', []);
                $fieldPlaceholders = $request->input('field_placeholder', []);
                $optionValues = $request->input('option_value', []);
                $optionLabels = $request->input('option_label', []);

                // Process fields
                $fields = [];
                $complexFields = [];

                // First pass: identify all complex fields
                for ($i = 0; $i < count($fieldNames); $i++) {
                    if ($fieldTypes[$i] === 'complex') {
                        $complexFields[] = $i;
                    }
                }

                // Second pass: process all fields
                for ($i = 0; $i < count($fieldNames); $i++) {
                    // Create the field structure
                    $field = [
                        'name' => $fieldNames[$i],
                        'type' => $fieldTypes[$i],
                        'placeholder' => $fieldPlaceholders[$i] ?? null,
                        'options' => []
                    ];

                    // Add options if available
                    if (isset($optionValues[$i]) && isset($optionLabels[$i]) && !empty($optionValues[$i]) && !empty($optionLabels[$i])) {
                        $field['options'] = [
                            'value' => $optionValues[$i],
                            'label' => $optionLabels[$i]
                        ];
                    }

                    // Handle complex field types
                    if ($fieldTypes[$i] === 'complex') {
                        $field['fields'] = []; // Initialize empty fields array for complex type
                        $fields[] = $field;
                    } else {
                        // Check if this field belongs to a complex field
                        $belongsToComplex = false;

                        foreach ($complexFields as $complexIndex) {
                            // If this field comes after a complex field in the form
                            if ($i > $complexIndex) {
                                // And there's no other complex field between them
                                $hasComplexBetween = false;
                                for ($j = $complexIndex + 1; $j < $i; $j++) {
                                    if ($fieldTypes[$j] === 'complex') {
                                        $hasComplexBetween = true;
                                        break;
                                    }
                                }

                                if (!$hasComplexBetween) {
                                    // This field belongs to the complex field
                                    $complexPosition = array_search($complexIndex, array_keys($fields));
                                    $fields[$complexPosition]['fields'][] = $field;
                                    $belongsToComplex = true;
                                    break;
                                }
                            }
                        }

                        // If it doesn't belong to any complex field, add it as a regular field
                        if (!$belongsToComplex) {
                            $fields[] = $field;
                        }
                    }
                }

                $blockName = str_replace(' ', '_', strtolower($request->name));

                $block = CmsBlock::create([
                    'name' => $blockName,
                    'fields' => json_encode([
                        'fields' => $fields
                    ]),
                    'active' => true,
                    'type' => $request->type
                ]);

                // Update ShortcodesServiceProvider
                $this->updateShortcodesProvider($blockName, $complexFields, $request->type);

                return response()->json([
                    'status' => 'success',
                    'message' => 'CMS Block created successfully',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error creating CMS Block: ' . $e->getMessage()
                ], 500);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Update ShortcodesServiceProvider with new block
     *
     * @param string $blockName
     * @param array $complexFields
     * @param int $type
     * @return void
     */
    private function updateShortcodesProvider($blockName, $complexFields, $type)
    {
        // Path to the ShortcodesServiceProvider
        $providerPath = app_path('Providers/ShortcodesServiceProvider.php');

        // Read the current file content
        $content = file_get_contents($providerPath);



        // If there are complex fields, add to the blocks array
        if (!empty($complexFields)) {
            // Find the blocks array closing bracket
            $blocksEndPos = strpos($content, '];', strpos($content, 'public $blocks = ['));

            // Get complex field names from the request
            $fieldNames = request()->input('field_name', []);
            $complexFieldNames = [];

            foreach ($complexFields as $index) {
                if (isset($fieldNames[$index])) {
                    $complexFieldNames[] = $fieldNames[$index];
                }
            }

            // Prepare the new block entry
            $newBlockEntry = "    '{$blockName}' => [\n";
            $newBlockEntry .= "        'childs' => [\n";

            // Use complex field names instead of hardcoding 'items'
            if (!empty($complexFieldNames)) {
                foreach ($complexFieldNames as $fieldName) {
                    $newBlockEntry .= "            '{$fieldName}'\n";
                }
            } else {
                $newBlockEntry .= "            'items'\n";
            }

            $newBlockEntry .= "        ]\n";
            $newBlockEntry .= "    ],\n";

            // Insert the new block entry before the closing bracket
            $content = substr_replace($content, $newBlockEntry, $blocksEndPos, 0);
        }

        // Register the block based on type
        if ($type == 1) {
            // Model type - add to register_advanced method
            $registerAdvancedPos = strpos($content, 'public function register_advanced()');
            $registerAdvancedEndPos = strpos($content, '}', $registerAdvancedPos);

            // Create class name from block name
            $className = str_replace('_', '', ucwords($blockName, '_')) . 'Shortcode';

            // Prepare the new shortcode registration
            $newShortcodeReg = "        Shortcode::register('{$blockName}', {$className}::class);\n";

            // Insert the new shortcode registration before the closing bracket
            $content = substr_replace($content, $newShortcodeReg, $registerAdvancedEndPos, 0);

            // Add the use statement at the top of the file
            $useStatement = "use App\\Shortcodes\\{$className};\n";

            // Find the position after the last use statement
            $lastUsePos = strrpos($content, 'use ', 0);
            $lastUseEndPos = strpos($content, ';', $lastUsePos) + 1;

            // Insert the new use statement after the last existing use statement
            $content = substr_replace($content, "\n" . $useStatement, $lastUseEndPos, 0);

            // Create the shortcode class file
            $this->createShortcodeClass($blockName, $className);
        } else {
            // Check if block already exists
            if (strpos($content, "'{$blockName}' =>") !== false) {
                return; // Skip if block already exists
            }


            if (empty($complexFields)) {
                $blocksEndPos = strpos($content, '];', strpos($content, 'public $blocks = ['));

                // Prepare the new block entry without childs
                $newBlockEntry = "    '{$blockName}' => [],\n";

                // Insert the new block entry before the closing bracket
                $content = substr_replace($content, $newBlockEntry, $blocksEndPos, 0);
            }

            // Create view template for component type
            $this->createComponentTemplate($blockName);
        }

        // Write the updated content back to the file
        file_put_contents($providerPath, $content);
    }

    /**
     * Remove block from ShortcodesServiceProvider
     *
     * @param string $blockName
     * @return void
     */
    private function removeFromShortcodesProvider($blockName)
    {
        // Path to the ShortcodesServiceProvider
        $providerPath = app_path('Providers/ShortcodesServiceProvider.php');

        // Read the current file content
        $content = file_get_contents($providerPath);

        // Find and remove the block entry from the blocks array
        // Handle various formats with different indentation styles
        $pattern1 = "/(\s+)'$blockName'\s*=>\s*\[\s*'childs'\s*=>\s*\[\s*[^]]*\s*\]\s*\],?/s"; // For blocks with childs
        $pattern2 = "/(\s+)'$blockName'\s*=>\s*\[\],?/s"; // For simple blocks without childs
        $pattern3 = "/(\s+)'$blockName'\s*=>\s*\[\s*\],?/s"; // Another format for empty blocks

        $content = preg_replace($pattern1, '', $content);
        $content = preg_replace($pattern2, '', $content);
        $content = preg_replace($pattern3, '', $content);

        // Find and remove the shortcode registration from register_advanced
        $className = str_replace('_', '', ucwords($blockName, '_')) . 'Shortcode';
        $pattern = "/\s+Shortcode::register\('$blockName', $className::class\);/";
        $content = preg_replace($pattern, '', $content);

        // Remove the use statement for the shortcode class
        $usePattern = "/use App\\\\Shortcodes\\\\{$className};\n/";
        $content = preg_replace($usePattern, '', $content);

        // Clean up any consecutive commas that might be left after removal
        // $content = preg_replace('/,(\s*),/', '$1', $content);

        // Clean up the blocks array to ensure it's valid after removal
        // $content = preg_replace('/,(\s*)\];/', '$1];', $content);

        // Write the updated content back to the file
        file_put_contents($providerPath, $content);

        // Delete the shortcode class file if it exists
        $classPath = app_path("Shortcodes/{$className}.php");
        if (file_exists($classPath)) {
            unlink($classPath);
        }

        // Delete view directory and all its contents
        $viewDir = resource_path("views/blocks/{$blockName}");
        if (file_exists($viewDir)) {
            // Get all files in the directory
            $files = glob($viewDir . '/*');

            // Delete all files in the directory
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            // Remove directory after all files are deleted
            rmdir($viewDir);
        }
    }

    /**
     * Create view template for component type shortcode
     *
     * @param string $blockName
     * @return void
     */
    private function createComponentTemplate($blockName)
    {
        $viewDir = resource_path("views/blocks/{$blockName}");

        // Create directory if it doesn't exist
        if (!file_exists($viewDir)) {
            mkdir($viewDir, 0755, true);
        }

        // Create main template file
        $templatePath = "{$viewDir}/{$blockName}.blade.php";

        if (!file_exists($templatePath)) {
            $templateContent = "<section class=\"section {$blockName}-section\">\n";
            $templateContent .= "    <div class=\"container\">\n";
            $templateContent .= "        <!-- SECTION HEAD  -->\n";
            $templateContent .= "        <div class=\"section-head\">\n";
            $templateContent .= "            <div class=\"left\">\n";
            $templateContent .= "                <h2 class=\"title\">\n";
            $templateContent .= "                    {!! \$title !!}\n";
            $templateContent .= "                </h2>\n";
            $templateContent .= "            </div>\n";
            $templateContent .= "            <div class=\"right\">\n";
            $templateContent .= "                <p class=\"description\">\n";
            $templateContent .= "                    {!! \$description !!}\n";
            $templateContent .= "                </p>\n";
            $templateContent .= "            </div>\n";
            $templateContent .= "        </div>\n\n";
            $templateContent .= "        <!-- Content -->\n";
            $templateContent .= "        <div class=\"content-container\">\n";
            $templateContent .= "            {!! \$content !!}\n";
            $templateContent .= "        </div>\n";
            $templateContent .= "    </div>\n";
            $templateContent .= "</section>\n";

            file_put_contents($templatePath, $templateContent);
        }

        // Create items template if complex fields exist
        $fieldNames = request()->input('field_name', []);
        $fieldTypes = request()->input('field_type', []);

        // Find complex field names
        $complexFieldNames = [];
        for ($i = 0; $i < count($fieldNames); $i++) {
            if ($fieldTypes[$i] === 'complex') {
                $complexFieldNames[] = $fieldNames[$i];
            }
        }

        // Create template for each complex field
        foreach ($complexFieldNames as $fieldName) {
            $itemsTemplatePath = "{$viewDir}/{$fieldName}.blade.php";

            if (!file_exists($itemsTemplatePath)) {
                $itemsTemplateContent = "<div class=\"{$blockName}-{$fieldName}-item\">\n";
                $itemsTemplateContent .= "    <div class=\"item-inner\">\n";
                $itemsTemplateContent .= "        <!-- Item Title -->\n";
                $itemsTemplateContent .= "        <h3 class=\"item-title\">\n";
                $itemsTemplateContent .= "            {!! \$title !!}\n";
                $itemsTemplateContent .= "        </h3>\n\n";
                $itemsTemplateContent .= "        <!-- Item Content -->\n";
                $itemsTemplateContent .= "        <div class=\"item-content\">\n";
                $itemsTemplateContent .= "            {!! \$content !!}\n";
                $itemsTemplateContent .= "        </div>\n";
                $itemsTemplateContent .= "    </div>\n";
                $itemsTemplateContent .= "</div>\n";

                file_put_contents($itemsTemplatePath, $itemsTemplateContent);
            }
        }
    }

    /**
     * Create a new shortcode class file
     *
     * @param string $blockName
     * @param string $className
     * @return void
     */
    private function createShortcodeClass($blockName, $className)
    {
        // Create directory if it doesn't exist
        $shortcodesDir = app_path("Shortcodes");
        if (!file_exists($shortcodesDir)) {
            mkdir($shortcodesDir, 0755, true);
        }

        // Path to the new shortcode class file
        $classPath = app_path("Shortcodes/{$className}.php");

        // Check if the class file already exists, if so, skip insertion
        if (file_exists($classPath)) {
            return;
        }

        // Prepare the class content
        $classContent = "<?php\n\n";
        $classContent .= "namespace App\\Shortcodes;\n\n";
        $classContent .= "use Webwizo\\Shortcodes\\Facades\\Shortcode;\n";
        $classContent .= "use Illuminate\\Support\\Facades\\View;\n\n";
        $classContent .= "class {$className}\n";
        $classContent .= "{\n";
        $classContent .= "    /**\n";
        $classContent .= "     * {$className} Renderer\n";
        $classContent .= "     *\n";
        $classContent .= "     * @param array \$data\n";
        $classContent .= "     * @param string \$content\n";
        $classContent .= "     * @param string \$compiler\n";
        $classContent .= "     * @param string \$name\n";
        $classContent .= "     * @param array \$viewData\n";
        $classContent .= "     * @return string\n";
        $classContent .= "     */\n";
        $classContent .= "    public function register(\$data, \$content, \$compiler, \$name, \$viewData)\n";
        $classContent .= "    {\n";
        $classContent .= "        // Check if the view exists\n";
        $classContent .= "        \$viewPath = 'blocks.{$blockName}.{$blockName}';\n";
        $classContent .= "        if (View::exists(\$viewPath)) {\n";
        $classContent .= "            return view(\$viewPath, compact('data'));\n";
        $classContent .= "        }\n";
        $classContent .= "    }\n";
        $classContent .= "}\n";

        // Write the class content to the file
        file_put_contents($classPath, $classContent);

        // Create view directory and template file
        $this->createViewTemplate($blockName);
    }

    /**
     * Create view template for the shortcode
     *
     * @param string $blockName
     * @return void
     */
    private function createViewTemplate($blockName)
    {
        $viewDir = resource_path("views/blocks/{$blockName}");

        // Create directory if it doesn't exist
        if (!file_exists($viewDir)) {
            mkdir($viewDir, 0755, true);
        }

        // Create template file
        $templatePath = "{$viewDir}/{$blockName}.blade.php";

        if (!file_exists($templatePath)) {
            $templateContent = "<section class=\"section {$blockName}-section\">\n";
            $templateContent .= "    <div class=\"container\">\n";
            $templateContent .= "        <!-- SECTION HEAD  -->\n";
            $templateContent .= "        <div class=\"section-head\">\n";
            $templateContent .= "            <div class=\"left\">\n";
            $templateContent .= "                <h2 class=\"title\">\n";
            $templateContent .= "                    {!! \$data->title !!}\n";
            $templateContent .= "                </h2>\n";
            $templateContent .= "            </div>\n";
            $templateContent .= "            <div class=\"right\">\n";
            $templateContent .= "                <p class=\"description\">\n";
            $templateContent .= "                    {!! \$data->description !!}\n";
            $templateContent .= "                </p>\n";
            $templateContent .= "            </div>\n";
            $templateContent .= "        </div>\n\n";
            $templateContent .= "        <!-- Content -->\n";
            $templateContent .= "        <div class=\"content-container\">\n";
            $templateContent .= "            {!! \$data->content !!}\n";
            $templateContent .= "        </div>\n";
            $templateContent .= "    </div>\n";
            $templateContent .= "</section>\n";

            file_put_contents($templatePath, $templateContent);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CmsBlock  $cmsBlock
     * @return \Illuminate\Http\Response
     */
    public function edit(CmsBlock $cmsBlock, $id)
    {
        if (userHasAbility('edit', 'App\Models\CmsBlock') || userid() == 1) {

            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();
            $data['cmsBlock']       = CmsBlock::find($id);

            // dd($data,$cmsBlock,$id);
            return view('admin.cms_blocks.edit', $data);
        }
        abort(403, 'Unauthorized action.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CmsBlock  $cmsBlock
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (userHasAbility('edit', 'App\Models\CmsBlock') || userid() == 1) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|unique:cms_blocks,name,' . $id,
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors()
                ], 422);
            }

            try {
                $block = CmsBlock::find($id);
                $oldBlockName = $block->name;

                // Get all field data
                $fieldNames = $request->input('field_name', []);
                $fieldTypes = $request->input('field_type', []);
                $fieldPlaceholders = $request->input('field_placeholder', []);
                $optionValues = $request->input('option_value', []);
                $optionLabels = $request->input('option_label', []);

                // Process fields
                $fields = [];
                $complexFields = [];

                // First pass: identify all complex fields
                for ($i = 0; $i < count($fieldNames); $i++) {
                    if ($fieldTypes[$i] === 'complex') {
                        $complexFields[] = $i;
                    }
                }

                // Second pass: process all fields
                for ($i = 0; $i < count($fieldNames); $i++) {
                    // Create the field structure
                    $field = [
                        'name' => $fieldNames[$i],
                        'type' => $fieldTypes[$i],
                        'placeholder' => $fieldPlaceholders[$i] ?? null,
                        'options' => []
                    ];

                    // Add options if available
                    if (isset($optionValues[$i]) && isset($optionLabels[$i]) && !empty($optionValues[$i]) && !empty($optionLabels[$i])) {
                        $field['options'] = [
                            'value' => $optionValues[$i],
                            'label' => $optionLabels[$i]
                        ];
                    }

                    // Handle complex field types
                    if ($fieldTypes[$i] === 'complex') {
                        $field['fields'] = []; // Initialize empty fields array for complex type
                        $fields[] = $field;
                    } else {
                        // Check if this field belongs to a complex field
                        $belongsToComplex = false;

                        foreach ($complexFields as $complexIndex) {
                            // If this field comes after a complex field in the form
                            if ($i > $complexIndex) {
                                // And there's no other complex field between them
                                $hasComplexBetween = false;
                                for ($j = $complexIndex + 1; $j < $i; $j++) {
                                    if ($fieldTypes[$j] === 'complex') {
                                        $hasComplexBetween = true;
                                        break;
                                    }
                                }

                                if (!$hasComplexBetween) {
                                    // This field belongs to the complex field
                                    $complexPosition = array_search($complexIndex, array_keys($fields));
                                    $fields[$complexPosition]['fields'][] = $field;
                                    $belongsToComplex = true;
                                    break;
                                }
                            }
                        }

                        // If it doesn't belong to any complex field, add it as a regular field
                        if (!$belongsToComplex) {
                            $fields[] = $field;
                        }
                    }
                }

                $blockName = str_replace(' ', '_', strtolower($request->name));

                $block->update([
                    'name' => $blockName,
                    'fields' => json_encode([
                        'fields' => $fields
                    ]),
                    'type' => $request->type,
                ]);

                // Update ShortcodesServiceProvider after block update
                $this->updateShortcodesProvider($blockName, $complexFields, $request->type);

                return response()->json([
                    'status' => 'success',
                    'message' => 'CMS Block updated successfully'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error updating CMS Block: ' . $e->getMessage()
                ], 500);
            }
        }
        abort(403, 'Unauthorized action.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CmsBlock  $cmsBlock
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (userHasAbility('delete', 'App\Models\CmsBlock') || userid() == 1) {
            try {
                $cmsBlock = CmsBlock::findOrFail($id);
                $blockName = $cmsBlock->name;

                // Remove from ShortcodesServiceProvider before deleting
                $this->removeFromShortcodesProvider($blockName);

                $cmsBlock->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'CMS Block deleted successfully'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Error deleting CMS Block: ' . $e->getMessage()
                ], 500);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }

    public function getBlocks()
    {
        $blocks = CmsBlock::select(['id', 'name', 'active', 'created_at']);

        return DataTables::of($blocks)
            ->addColumn('action', function ($block) {
                $editBtn = '<a href="' . route('block.edit', $block->id) . '" class="btn btn-primary btn-sm">Edit</a>';
                $deleteBtn = '<a href="' . route('block.destroy', $block->id) . '" class="btn btn-danger btn-sm delete">Delete</a>';

                return $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Get formatted blocks for frontend components
     *
     * @return \Illuminate\Http\Response
     */
    public function getFormattedBlocks()
    {
        $blocks = CmsBlock::where('active', true)->get();
        $formattedBlocks = [];

        foreach ($blocks as $block) {
            $fields = json_decode($block->fields, true);
            $formattedBlocks[] = [
                'name' => str_replace('_', ' ', ucwords($block->name)),
                'fields' => $fields['fields'] ?? []
            ];
        }

        return response()->json($formattedBlocks);
    }
}
