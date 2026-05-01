$(".remove-shortcode").on("click", function (e) {
    e.preventDefault();
    var id = $(".remove-shortcode button").attr("data-index");
    $(".shortcode").eq(parseInt(id)).remove();
    const data = $("#summernote").summernote('code');
    $("#summernote").val(data);
});


// Use event delegation for dynamically added elements
// Add a clipboard variable to store the copied shortcode
let clipboardShortcode = null;

// Modify the duplicate button to also copy to clipboard
$(document).on("click", ".duplicate-shortcode button", function (e) {
    e.preventDefault();
    var id = $(this).attr("data-index");
    var shortcodeElement = $(".shortcode").eq(parseInt(id));
    var clonedShortcode = shortcodeElement.clone(true);
    shortcodeElement.after(clonedShortcode);
    const data = $("#summernote").summernote('code');
    $("#summernote").val(data);
});

// Improved copy-to-clipboard button handler
$(document).on("click", ".copy-to-clipboard button", function (e) {
    e.preventDefault();
    var id = $(this).attr("data-index");
    var shortcodeElement = $(".shortcode").eq(parseInt(id));

    // Store the HTML content as a string in localStorage for cross-page usage
    var shortcodeHTML = shortcodeElement.prop('outerHTML');
    localStorage.setItem('visaVerseShortcodeClipboard', shortcodeHTML);
    clipboardShortcode = shortcodeHTML;

    console.log("Copied to clipboard:", shortcodeHTML);

    // Show a temporary message to indicate successful copy
    var $btn = $(this);
    var originalText = $btn.text();
    $btn.text("Copied!");
    setTimeout(function() {
        $btn.text(originalText);
    }, 1500);
});

// Add a manual paste button that works across pages
$(document).on("click", ".paste-shortcode button", function(e) {
    e.preventDefault();

    // Get shortcode from localStorage (works across pages)
    var savedShortcode = localStorage.getItem('visaVerseShortcodeClipboard');

    if (savedShortcode) {
        // Append the shortcode to the editor
        var $editor = $('.note-editable');
        $editor.append(savedShortcode);

        // Update the editor content
        const data = $editor.html();
        $("#summernote").val(data);

        console.log("Manually pasted shortcode from storage");
    } else {
        console.log("Nothing in clipboard to paste");
    }
});

function modalHeader(header, shortcode, mode) {
    $(".modal-title").html(header);
    $("#ModalSubmit").attr("data-shortcode", shortcode);
    $(".modal-footer .remove-shortcode button").remove();
    $(".modal-footer .duplicate-shortcode button").remove();
    $(".modal-footer .copy-to-clipboard button").remove();
    $(".modal-footer .paste-shortcode button").remove();

    // Make sure we're using the correct index from the active shortcode
    var activeIndex = $(`.shortcode[data-shortcode="${shortcode}"]`).index();
    console.log(shortcode, activeIndex);

    // Check if we have a saved shortcode in localStorage
    var hasSavedShortcode = localStorage.getItem('visaVerseShortcodeClipboard') !== null;
    clipboardShortcode = hasSavedShortcode ? localStorage.getItem('visaVerseShortcodeClipboard') : null;

    if (mode === "true") {
        // Add copy-to-clipboard button
        $(".modal-footer").append(`<div class="copy-to-clipboard"><button class="btn btn-success" data-index="${activeIndex}">Copy to Clipboard</button></div>`);

        // Add duplicate button
        $(".modal-footer").append(`<div class="duplicate-shortcode"><button class="btn btn-info" data-index="${activeIndex}">Duplicate</button></div>`);
    }

    // Always add paste button (outside the editor)
    $(".modal-footer").append(`<div class="paste-shortcode"><button class="btn btn-primary" ${hasSavedShortcode ? '' : 'disabled'}>Paste Shortcode</button></div>`);

    $("#ModalSubmit").attr("edit-mode", mode);
}
function DeleteItem(isNasted = false) {
    $(`.delete-item`).off();
    $(".delete-item").on("click", function (e) {
        let index = $(this).parent().index();
        $(this).parent().parent().children().eq(index).remove();
    });
}

function Input(name, value = "", label = "", type = 'text') {
    var slug = name.replace(" ", "_").toLocaleLowerCase();

    return `<div class="form-group">
            <label>${label != 0 ? label : name}</label>
            <input type="${type}" value="${value}" class="form-control" id="${slug}" name="${slug}" placeholder="${label != 0 ? label : name
        }">
        </div>`;
}

function Dropdown(label, options, name, value = "") {
    var slug = name.replace(" ", "_").toLocaleLowerCase();
    var output = `<div class="form-group">
        <label>${label}</label>
        <select class="form-control" id="${slug}" name="${slug}">`;

    for (let i = 0; i < options.length; i++) {
        output += `<option value="${options[i]}" ${value == options[i] ? 'selected' : ''}>${options[i]}</option>`;
    }
    output += `</select></div>`;

    return output;
}

function Textarea(name, value = "", label = "") {
    var slug = name.replace(" ", "_").toLocaleLowerCase();

    return `<div class="form-group">
            <label>${label != 0 ? label : name}</label>
            <textarea class="form-control" id="${slug}" name="${slug}"  placeholder="${label != 0 ? label : name
        }">${value}</textarea>
        </div>`;
}

function Image(name, value = "", label = "", field_type = 'image', placeholder = '') {
    var slug = name.replace(" ", "_").toLocaleLowerCase();

    return `
            <label>${label}</label>
            ${field_type == 'image' ? `<span class="mb-3 d-inline-block thumbnail">(${placeholder})</span>` : ''}
            <div class="row mb-3">
                <div class="col-md-2">
                        <span class="input-group-btn">
                            <a  data-input="${name}" data-preview="holder" data-type="${field_type}" class="lfm btn btn-primary">
                                <i class="fa fa-picture-o"></i> Image
                            </a>
                        </span>
                </div>
            <div class="col-md-10">
                <input id="${name}" class="form-control" type="text" value="${value}" name="${slug}">
            </div>
         ${value !== ''
            ? `<div class="thumb"><img src="${value}" /></div>`
            : ''
        }</div>`;
}

function ComplexButton(parent_id, id, $button = "nasted-row", label = "Add Items") {
    return `<div class="form-group">
                <div class="${$button}"></div>
                <button data-id="${parent_id}-${id}" type="button" id="${id}" class="nasted-items btn btn-secondary">${label}</button>
            </div>`;
}

function editComplexButton(parent_id, id, rows, $button = "nasted-row", label = "Add Items") {
    return `<div class="form-group">
                <div class="${$button}">${rows}</div>
                <button data-id="${parent_id}-${id}" type="button" id="${id}" class="nasted-items btn btn-secondary">${label}</button>
            </div>`;
}
