var LFMButton = function (context) {
    var ui = $.summernote.ui;
    var button = ui.button({
        contents: '<i class="note-icon-picture"></i> ',
        tooltip: "Insert image with filemanager",
        click: function () {
            lfm(
                {
                    type: "image",
                    prefix: "/laravel-filemanager",
                },
                function (lfmItems, path) {
                    lfmItems.forEach(function (lfmItem) {
                        context.invoke("insertImage", lfmItem.url);
                    });
                }
            );
        },
    });
    return button.render();
};

var LFMUrlButton = function (context) {
    var ui = $.summernote.ui;
    var button = ui.button({
        contents: '<i class="note-icon-link"></i> ',
        tooltip: "Insert  url with filemanager",
        click: function () {
            lfm(
                {
                    type: "image",
                    prefix: "/laravel-filemanager",
                },
                function (lfmItems, path) {
                    lfmItems.forEach(function (lfmItem) {
                        var url = lfmItem.url;

                        $("#summernote").summernote("editor.insertText", url);
                    });
                }
            );
        },
    });
    return button.render();
};

// init summernote editor
$("#summernote").summernote({
    disableDragAndDrop: true,
    height: 500,
    disableGrammar: false,
    spellCheck: false,
    callbacks: {
        onInit: function (contents, $editable) {
            addEventListeners();
            editModal();
            $(".note-editable").attr("contenteditable", "false");
            // $("#summernote").summernote("enable");
        },

        onChange: function (contents, $editable) {
            addEventListeners();
            editModal();
        },
        // onFocus: function() {
        //     $("#summernote").summernote("disable");
        // },
    },
    toolbar: [
        [
            "mybutton",
            [
                // "hero",
                // "about",
                // "overview",
                // "coverage",
                // "reason",
                // "calltoaction",
                // "clients",
            ],
        ],
        // ["style", ["bold", "italic", "underline", "clear"]],
        // ["font", ["strikethrough"]],
        // ["fontsize", ["fontsize"]],
        // ["para", ["ul", "ol", "paragraph"]],
        // ["height", ["height"]],
        // ['insert', ['hero', 'link', 'picture', 'video']],
        // ["popovers", ["lfm", "lfmurl"]],
        // ['insert', ['hello']]
    ],
    buttons: {
        // hero: Hero,
        // about: About,
        // overview: Overview,
        // coverage: Coverage,
        // reason: Reason,
        // calltoaction: CallToAction,
        // clients: Clients,
        lfm: LFMButton,
        lfmurl: LFMUrlButton,
    },
    focus: true,
});

$("#summernote2").summernote({
    disableDragAndDrop: true,
    height: 200,
    disableGrammar: false,
    spellCheck: false,
    callbacks: {
        onInit: function (contents, $editable) {},

        onChange: function (contents, $editable) {},
        // onFocus: function() {
        //     $("#summernote").summernote("disable");
        // },
    },
    toolbar: [
        ["style", ["bold", "italic", "underline", "clear"]],
        ["font", ["strikethrough"]],
        ["fontsize", ["fontsize"]],
        ["para", ["ul", "ol", "paragraph"]],
        ["height", ["height"]],
        ["insert", ["hero", "link", "picture", "video"]],
        ["popovers", ["lfm", "lfmurl"]],
        ["misc", ["codeview"]],
    ],
    buttons: {
        lfm: LFMButton,
        lfmurl: LFMUrlButton,
    },
    focus: true,

    callbacks: {
        onPaste: function (e) {
            var bufferText = (
                (e.originalEvent || e).clipboardData || window.clipboardData
            ).getData("Text");
            e.preventDefault();
            document.execCommand("insertText", false, bufferText);
        },
    },
});
$("#summernote3").summernote({
    disableDragAndDrop: false,
    height: 200,
    disableGrammar: false,
    spellCheck: false,
    callbacks: {
        onInit: function (contents, $editable) {},

        onChange: function (contents, $editable) {},
        // onFocus: function() {
        //     $("#summernote").summernote("disable");
        // },
    },
    toolbar: [
        ["style", ["bold", "italic", "underline", "clear"]],
        ["font", ["strikethrough"]],
        ["fontsize", ["fontsize"]],
        ["para", ["ul", "ol", "paragraph"]],
        ["height", ["height"]],
        ["insert", ["hero", "link", "picture", "video"]],
        ["popovers", ["lfm", "lfmurl"]],
        ["misc", ["codeview"]],
    ],
    buttons: {
        lfm: LFMButton,
        lfmurl: LFMUrlButton,
    },
    focus: true,

    callbacks: {
        onPaste: function (e) {
            var bufferText = (
                (e.originalEvent || e).clipboardData || window.clipboardData
            ).getData("Text");
            e.preventDefault();
            document.execCommand("insertText", false, bufferText);
        },
    },
});

// $(".compontent-body .compontent").each(function (index) {
//     var all_shortcode = $(".compontent-body .compontent")
//         .eq(index)
//         .find("button")
//         .attr("id");
        
//     $("#" + all_shortcode).on("click", function (e) {
//         var Modal = $(this).attr("data-modal");

//         window[Modal]();
//         $(".mymodal").modal("show", {
//             backdrop: "static",
//             keyboard: false,
//         });
//     });
// });
