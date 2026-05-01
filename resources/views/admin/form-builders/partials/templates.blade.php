<!-- ================================================================== -->
<!--                  COMPLETE DYNAMIC HTML TEMPLATES                   -->
<!-- ================================================================== -->

<!-- Step Template -->
<div id="step-template" class="d-none">
    <div class="step-container card mb-4 border border-primary">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Step <span class="step-number"></span></h5>
                <button type="button" class="btn btn-sm btn-danger remove-step"><i class="mdi mdi-delete"></i> Delete Step</button>
            </div>
        </div>
        <div class="card-body">
            <div class="step-info mb-4">
                <div class="form-group">
                    <label>Step Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control step-name" required>
                </div>
                <div class="form-group">
                    <label>Step Description</label>
                    <textarea class="form-control step-description" rows="2"></textarea>
                </div>
            </div>
            <div class="sections-container">
                <h6 class="border-bottom pb-2 mb-3">Sections in this Step</h6>
            </div>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-outline-success add-section"><i class="mdi mdi-buffer mr-1"></i> Add Section</button>
            </div>
        </div>
    </div>
</div>

<!-- Section Template -->
<div id="section-template" class="d-none">
    <div class="section-container card mb-4 border-info">
        <div class="card-header bg-light py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-info">Section</h6>
                <button type="button" class="btn btn-sm btn-outline-danger remove-section"><i class="mdi mdi-delete"></i> Remove Section</button>
            </div>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Section Title</label>
                <input type="text" class="form-control section-title">
            </div>
            <div class="groups-container mt-3"></div>
            <div class="text-center mt-3">
                <button type="button" class="btn btn-outline-info add-group"><i class="mdi mdi-view-grid-plus mr-1"></i> Add Field Group to End</button>
            </div>
        </div>
    </div>
</div>

<!-- Group Template -->
<div id="group-template" class="d-none">
    <div class="group-container card mb-3 border">
        <div class="card-header bg-light py-2">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-muted">Field Group</h6>
                <button type="button" class="btn btn-sm btn-outline-danger remove-group"><i class="mdi mdi-delete"></i> Remove Group</button>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group"><label>Group Title</label><input type="text" class="form-control group-title"></div>
                    <div class="form-group"><label>Group Description</label><textarea class="form-control group-description" rows="2"></textarea></div>
                </div>
                <div class="col-md-4">
                    <div class="form-group"><label>Group Column Count</label><input type="number" class="form-control group-col-count" value="12" min="1" max="12"></div>
                </div>
            </div>
            <div class="fields-container mt-3">
                <h6 class="border-bottom pb-2 mb-3">Fields in this Group</h6>
                <div class="fields-list"></div>
                <div class="text-center mt-3"><button type="button" class="btn btn-sm btn-outline-primary add-field"><i class="mdi mdi-plus-circle"></i> Add Field to End</button></div>
            </div>
        </div>
        <div class="card-footer bg-light py-2 text-right">
            <button type="button" class="btn btn-sm btn-outline-info add-group-after"><i class="mdi mdi-view-grid-plus mr-1"></i> Add Group After</button>
        </div>
    </div>
</div>

<!-- Main Field Template -->
<div id="field-template" class="d-none">
    <div class="field-row card mb-3">
        <div class="card-body pb-2">
            <div class="d-flex justify-content-end mb-2"><button type="button" class="btn btn-sm btn-danger remove-field"><i class="mdi mdi-delete"></i></button></div>
            <div class="row">
                <div class="col-md-4"><div class="form-group"><label>Field Type <span class="text-danger">*</span></label><select class="form-control field-type" required><option value="text" selected>Text</option><option value="textarea">Textarea</option><option value="number">Number</option><option value="email">Email</option><option value="password">Password</option><option value="select">Select Dropdown</option><option value="country">Country or Territory</option><option value="province">Province/State</option><option value="checkbox">Checkbox</option><option value="radio">Radio Buttons</option><option value="date">Date</option><option value="file">File Upload</option><option value="group">Field Group</option></select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Label</label><input type="text" class="form-control field-label"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Name <span class="text-danger">*</span></label><input type="text" class="form-control field-name" required></div></div>
            </div>
            <div class="row">
                <div class="col-md-6"><div class="form-group"><label>Placeholder</label><input type="text" class="form-control field-placeholder"></div></div>
                <div class="col-md-6"><div class="form-group"><label>Tooltip Text</label><input type="text" class="form-control field-tooltip"><small class="text-muted">Optional help text.</small></div></div>
            </div>
            <div class="row">
                <div class="col-md-4"><div class="form-group"><label>Column Count</label><input type="number" class="form-control field-col-count" value="6" min="1" max="12"><small class="text-muted">(1-12)</small></div></div>
                <div class="col-md-4"><div class="form-group"><label>Aria Described By</label><input class="form-control field-aria_describedby" type="text"></div></div>
                <div class="col-md-4"><div class="form-group"><div class="custom-control custom-switch mt-4 pt-2"><input type="checkbox" class="custom-control-input field-required" id="required-new-__field_id__" value="1"><label class="custom-control-label" for="required-new-__field_id__">Required</label></div></div></div>
            </div>
            <div class="field-options d-none">
                <div class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0">Options</h6><button type="button" class="btn btn-sm btn-outline-primary add-option"><i class="mdi mdi-plus"></i> Add Option</button></div>
                <div class="options-container"></div>
            </div>
            <div class="child-fields-container-wrapper d-none">
                <h6 class="mt-3 border-top pt-2">Child Fields</h6>
                <div class="child-fields-list"></div>
                <div class="text-center mt-2"><button type="button" class="btn btn-sm btn-outline-info add-child-field"><i class="mdi mdi-plus-circle"></i> Add Child Field</button></div>
            </div>
            <div class="text-right mt-2 border-top pt-2">
                <button type="button" class="btn btn-sm btn-outline-primary add-field-after"><i class="mdi mdi-plus-circle"></i> Add Field After</button>
            </div>
        </div>
    </div>
</div>

<!-- Child Field Template -->
<div id="child-field-template" class="d-none">
    <div class="field-row child-field-row card mb-3 bg-light">
        <div class="card-body pb-2">
            <div class="d-flex justify-content-end mb-2"><button type="button" class="btn btn-sm btn-danger remove-field"><i class="mdi mdi-delete"></i></button></div>
            <div class="row">
                <div class="col-md-4"><div class="form-group"><label>Field Type <span class="text-danger">*</span></label><select class="form-control field-type child-field-type" required><option value="text" selected>Text</option><option value="textarea">Textarea</option><option value="number">Number</option><option value="email">Email</option><option value="password">Password</option><option value="select">Select Dropdown</option><option value="country">Country or Territory</option><option value="province">Province/State</option><option value="checkbox">Checkbox</option><option value="radio">Radio Buttons</option><option value="date">Date</option><option value="file">File Upload</option></select></div></div>
                <div class="col-md-4"><div class="form-group"><label>Label</label><input type="text" class="form-control child-field-label"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Name*</label><input type="text" class="form-control child-field-name" required></div></div>
            </div>
            <div class="row">
                <div class="col-md-2"><div class="form-group"><label>Column Count</label><input type="number" class="form-control child-field-col-count" value="6" min="1" max="12"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Aria Described By</label><input class="form-control child-field-aria_describedby" type="text"></div></div>
                <div class="col-md-4"><div class="form-group"><label>Placeholder</label><input type="text" class="form-control child-field-placeholder" placeholder="Enter placeholder text"></div></div>
                <div class="col-md-2"><div class="form-group"><div class="custom-control custom-switch mt-4 pt-2"><input type="checkbox" class="custom-control-input child-field-required" id="required-new-child-__child_id__" value="1"><label class="custom-control-label" for="required-new-child-__child_id__">Required</label></div></div></div>
            </div>
            <div class="field-options d-none">
                <div class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0">Options</h6><button type="button" class="btn btn-sm btn-outline-primary add-option"><i class="mdi mdi-plus"></i> Add Option</button></div>
                <div class="options-container"></div>
            </div>
            <div class="text-right mt-2 border-top pt-2">
                <button type="button" class="btn btn-sm btn-outline-primary add-field-after"><i class="mdi mdi-plus-circle"></i> Add Field After</button>
            </div>
        </div>
    </div>
</div>

<!-- Option Template -->
<div id="option-template" class="d-none">
    <div class="option-row input-group mb-2">
        <input type="text" class="form-control option-label" placeholder="Option Label" required>
        <input type="text" class="form-control option-value" placeholder="Option Value" required>
        <div class="input-group-append"><button type="button" class="btn btn-danger remove-option"><i class="mdi mdi-delete"></i></button></div>
    </div>
</div>