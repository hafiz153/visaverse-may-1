const global_components = {};
class CMS_BLOCK {
    constructor(name = "", fields = [], data = {}) {
        // block props
        this.data = data;
        this.id = this.convertName(name);
        this.title = this.convertTitle(name);
        this.blocks_list = $(`.blocks-list .row`);
        this.complex_fields = [];

        // fields props
        this.fields = fields;
        this.prepareFields();
        this.field_placeholder = {
            name: "field",
            type: "text",
            placeholder: "",
            label: "",
            value: "",
        };
        this.fields_html = "";
        this.edit_mode = false;

        this.register();

        global_components[this.id] = this.fields;
    }
    createField(field) {
        field = { ...this.field_placeholder, ...field };

        switch (field.type) {
            case "text":
            case "number":
            case "date":
            case "email":
            case "password":
            case "time":
                return Input(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name),
                    field.type,
                    "time"
                );
                break;
            case "color":
                return Input(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name),
                    field.type
                );
                break;
            case "textarea":
                return Textarea(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name)
                );
                break;
            case "richtext":
                return RichTextarea(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name)
                );
                break;
            case "image":
                return Image(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name),
                    field.type,
                    field.placeholder
                );
                break;
            case "video":
                return Image(
                    this.convertName(field.name),
                    field.value,
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name),
                    field.type
                );
                break;
            case "select":
                const options = field.options || [];
                const optionsHTML = options
                    .map((option) => {
                        const selected =
                            option.value === field.value ? "selected" : "";
                        return `
                        <option value="${option.value}" ${selected}>${option.label}</option>
                    `;
                    })
                    .join("");

                return `
                    <div class="form-group">
                        <label class="form-label" for="${this.convertName(
                            field.name
                        )}">${
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name)
                }</label>
                        <select id="${this.convertName(
                            field.name
                        )}" class="form-control" name="${this.convertName(
                    field.name
                )}">
${optionsHTML}</select>
                    </div>
                `;
                break;
            case "checkbox":
                const checked =
                    field.value !== undefined && field.value === 1
                        ? "checked"
                        : ""; // Check if the value is present and equals 1 (to allow for 0 values)
                return `
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="${this.convertName(
                            field.name
                        )}" name="${this.convertName(
                    field.name
                )}" value="1" ${checked}>
                        <label class="form-check-label" for="${this.convertName(
                            field.name
                        )}">${
                    field.label.length > 0
                        ? field.label
                        : this.convertTitle(field.name)
                }</label>
                    </div>
                `;
                break;
            // case 'repeater':
            // case 'nested':
            // case 'loop':
            case "complex":
                this.complex_fields.push(field);

                if (this.edit_mode) {
                    console.log(field.value);
                    return this.handleEditComplex(field, field.value);
                }

                return this.handleComplex(field);
                break;
            default:
                break;
        }
    }
    addFields(fields) {
        let me = this;
        this.fields_html = "";

        me.fields.forEach((field) => {
            me.fields_html += me.createField(field);
        });

        $(`#fields`).html(this.fields_html);
        this.triggerComplexButtons();
        me.activateFilemanager();
    }
    triggerComplexButtons() {
        let me = this;

        me.complex_fields.forEach((field) => {
            $(`[data-id="${me.id}-${field.name}"]`).off();
            $(`[data-id="${me.id}-${field.name}"]`).on(`click`, function (e) {
                let field_html = "",
                    fields_list_wrapper = $(this)
                        .parents(`.form-group`)
                        .find(`.nasted-row`),
                    uuid = fields_list_wrapper.find(`.render-row`).length;

                uuid++;
                field.fields.forEach((field) => {
                    let tmp_field = { ...field };
                    tmp_field.label = me.convertTitle(tmp_field.name);
                    tmp_field.name = `${uuid}-${tmp_field.name}`;
                    field_html += me.createField(tmp_field);
                });

                fields_list_wrapper.append(
                    `<div class="render-row">
                   <a class="delete-item"><i class="fas fa-trash"></i></a>
                   ${field_html}
                    </div>`
                );

                DeleteItem();
                me.activateFilemanager();
            });
        });
    }
    handleComplex(field) {
        let me = this;
        let field_html = ComplexButton(this.id, field.name);

        return field_html;
    }
    handleEditComplex(field, data) {
        if (data == undefined) {
            return;
        }

        let me = this;
        let fields_html = "";
        let main_html = "";
        let uuid = 0;

        data.forEach((field_data) => {
            uuid++;
            fields_html = "";

            field.fields.forEach((child_field) => {
                let tmp_field = { ...child_field };
                tmp_field.label = me.convertTitle(tmp_field.name);
                tmp_field.value = field_data[me.convertName(tmp_field.name)];
                // console.log(tmp_field.name);
                tmp_field.name = `${uuid}-${tmp_field.name}`;

                // console.log(tmp_field.label)
                fields_html += me.createField(tmp_field);
            });

            fields_html = `<div class="render-row">
            <a class="delete-item"><i class="fas fa-trash"></i></a>
            ${fields_html}
             </div>`;

            main_html += fields_html;
        });

        return editComplexButton(me.id, field.name, main_html);
    }
    showModal(edit = "false") {
        modalHeader(this.title, this.id, edit);
        this.addFields(this.fields);

        $(".mymodal").modal("show", {
            backdrop: "static",
            keyboard: false,
        });
    }
    editModal() {
        let me = this;
        this.edit_mode = true;

        $(`.shortcode[data-shortcode="${me.id}"]`).off();
        $(`.shortcode[data-shortcode="${me.id}"]`).on("click", function (e) {
            const data = JSON.parse($(this).attr("data-json"));

            me.fields.forEach((field) => {
                field.value = data[field.name];
            });

            me.showModal("true");

            $(`#ModalSubmit`).data("id", $(this).index());

            DeleteItem();
            me.triggerComplexButtons();

            $(".modal-footer .remove-shortcode").html(
                `<button type="button" data-index="${$(
                    this
                ).index()}" class="btn btn-danger" data-dismiss="modal">Remove</button>`
            );
        });
    }

    convertName(title) {
        return title.toLowerCase().replace(/ /g, "_");
    }
    convertTitle(name) {
        name = name.replace("_", " ");
        return name.charAt(0).toUpperCase() + name.slice(1);
    }

    register() {
        let me = this;
        this.blocks_list.append(`
            <div class="compontent col-lg-4">
                <button type="button" class="blocks" id="${this.id}" data-modal="AboutModal"
                    data-edit-modal="EditAbout">${this.title}</button>
            </div>`);

        $(`#${this.id}`).on(`click`, function (e) {
            me.edit_mode = false;
            me.fields.forEach((field) => {
                field.value = "";
            });

            me.showModal("false");
        });

        this.editModal();

        $(`#ModalSubmit`).on(`submit`, function (e) {
            me.editModal();
        });
    }

    activateFilemanager() {
        $(`.lfm[data-type="image"]`).filemanager("image");
        $(`.lfm[data-type="video"]`).filemanager("video");
    }

    prepareFields() {
        let me = this;

        me.fields.forEach((field) => {
            field.name = me.convertName(field.name);

            if (field.label == undefined) {
                field.label = me.convertTitle(field.name);
            }

            if (field.placeholder == undefined) {
                field.placeholder = me.convertTitle(field.name);
            }
        });
    }
}
$(document).ready(function () {});

function Loop(data, func, funcName) {
    var items = "";
    var uuid = 0;

    // Check if data is not undefined or null
    if (!data) {
        console.error("Data is undefined or null");
        return "";
    }

    const filterData = data.filter((item) => item != null);

    $.each(filterData, function (indexInArray, valueOfElement) {
        uuid++;
        items += `<div class="render-row">
            <a class="delete-item"><i class="fas fa-trash"></i></a>
            ${window[func](funcName, uuid, "Edit", valueOfElement)}
        </div>`;
    });

    return items;
}

function handlerRanderItems(
    id,
    length = 0,
    view = "",
    data = {},
    func,
    appendClass = "nasted-row"
) {
    if (view.length == "") {
        let clicks = length;
        $(`#${id}`).on("click", function (e) {
            e.preventDefault();
            clicks += 1;
            const uuid = clicks;

            var item = `<div class="render-row">
            <a class="delete-item"><i class="fas fa-trash"></i></a>
            ${window[func](uuid)}

        </div>`;
            console.log(appendClass);

            $(`.${appendClass}`).append(item);
            DeleteItem();

            $(".lfm").filemanager("image");
        });
    } else {
        return `
            ${window[func](length, data)}
        `;
    }
}

function RemoveModal(index) {
    $("#ModalSubmit").attr("data-id", index);
    $(".modal-footer .remove-shortcode").html(
        `<button type="button" data-index="${index}" class="btn btn-danger" data-dismiss="modal">Remove</button>`
    );
}

function RichTextarea(name, value = "", label = "") {
    const editorId = `editor_${name}`;
    const fieldValue = value || "";

    setTimeout(() => {
        if (document.getElementById(editorId)) {
            if (window.jQuery && window.jQuery.fn.summernote) {
                $(`#${editorId}`).summernote({
                    height: 200,
                    toolbar: [
                        ["style", ["style"]],
                        ["font", ["bold", "italic", "underline", "clear"]],
                        ["color", ["forecolor", "backcolor"]],
                        ["para", ["ul", "ol", "paragraph"]],
                        ["view", ["fullscreen", "codeview", "help"]],
                    ],
                    styleTags: ["p", "h1", "h2", "h3", "h4", "h5", "h6"],
                    callbacks: {
                        onChange: function (contents, $editable) {
                            let processedContent = contents;

                            // 1️⃣ Remove unwanted inline styles but KEEP color
                            processedContent = processedContent.replace(
                                /style="([^"]*)"/gi,
                                (match, styleContent) => {
                                    const allowedStyles = styleContent
                                        .split(";")
                                        .map(s => s.trim())
                                        .filter(
                                            s =>
                                                s &&
                                                !s.match(
                                                    /^(line-height|margin|padding|font-family|font-size|font-variant|background-color|font-weight|font-style|vertical-align|white-space)/i
                                                )
                                        )
                                        .join("; ");
                                    return allowedStyles ? `style="${allowedStyles}"` : "";
                                }
                            );

                            // 2️⃣ Remove empty spans/divs
                            processedContent = processedContent
                                .replace(/<span>\s*<\/span>/gi, "")
                                .replace(/<div>\s*<\/div>/gi, "");

                            // 3️⃣ Flatten <div> but keep inner content
                            processedContent = processedContent.replace(/<div>(.*?)<\/div>/gi, "$1");

                            // 4️⃣ Fix Google Docs issue: unwrap <b>/<strong> that wrap full <p> blocks
                            processedContent = processedContent
                                .replace(/<b>(\s*<p[\s\S]*?<\/p>\s*)<\/b>/gi, "$1")
                                .replace(/<strong>(\s*<p[\s\S]*?<\/p>\s*)<\/strong>/gi, "$1");

                            // 5️⃣ Convert inline formatting (only inline text)
                            processedContent = processedContent
                                .replace(/<b>(.*?)<\/b>/gi, '<span style="font-weight:bold;">$1</span>')
                                .replace(/<strong>(.*?)<\/strong>/gi, '<span style="font-weight:bold;">$1</span>')
                                .replace(/<i>(.*?)<\/i>/gi, '<span style="font-style:italic;">$1</span>')
                                .replace(/<em>(.*?)<\/em>/gi, '<span style="font-style:italic;">$1</span>')
                                .replace(/<u>(.*?)<\/u>/gi, '<span style="text-decoration:underline;">$1</span>');

                            // 6️⃣ Normalize <a> links (keep color, underline, open in new tab)
                            processedContent = processedContent.replace(
                                /<a\s+(?:href="([^"]*)"[^>]*)?>(.*?)<\/a>/gi,
                                (match, href, text) => {
                                    if (!href) return text;
                                    return `<a href="${href}" style="color:#1a0dab;text-decoration:underline;" target="_blank" rel="noopener noreferrer">${text}</a>`;
                                }
                            );

                            // 7️⃣ Remove redundant empty style attributes and cleanup
                            processedContent = processedContent
                                .replace(/\sstyle="\s*"/gi, "")
                                .replace(/\s{2,}/g, " ");

                            // 8️⃣ Merge nested bold spans (cleanup from Google Docs)
                            processedContent = processedContent.replace(
                                /<span style="font-weight:bold;">\s*<span style="font-weight:bold;">(.*?)<\/span>\s*<\/span>/gi,
                                '<span style="font-weight:bold;">$1</span>'
                            );

                            // Update hidden field
                            $(`#${name}`).val(processedContent);
                        },
                    },
                });
            } else {
                console.warn("Summernote not loaded. Please include jQuery & Summernote scripts.");
            }
        }
    }, 100);

    return `
        <div class="form-group">
            <label class="form-label" for="${name}">${label}</label>
            <textarea id="${editorId}" class="form-control richtext-editor">${fieldValue}</textarea>
            <input type="hidden" id="${name}" name="${name}" value="${fieldValue.replace(/"/g, "&quot;")}">
        </div>
    `;
}



