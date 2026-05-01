$("#ModalSubmit").on("submit", function (e) {
    e.preventDefault();
    const form = $(this);
    var arr = form.serializeArray();

    var shortcode = $("#ModalSubmit").attr("data-shortcode");
    var edit = $("#ModalSubmit").attr("edit-mode");

    let content = {}, complex_fields = [];

    if (global_components[shortcode] == undefined) {
        return;
    }

    global_components[shortcode].forEach(field => {

        if (field.type !== 'complex') {

            content[field.name] = arr.filter(function (e) {
                return e.name === field.name;
            })[0].value

            content[field.name] = content[field.name] == undefined ? '' : content[field.name].replace(/'/g, "&#39;")
        } else {
            complex_fields.push(field)
            ComplexItems(arr, content, shortcode, field.name, edit);
        }
    });

    if (complex_fields.length == 0) {
        sample(arr, shortcode, edit);
    }

    $(".mymodal").modal("hide");

});

/**
 * Form serialize array group by name and value
 *
 * @param {*} objectArray
 * @param {*} content
 * @param {*} slice
 * @returns
 */
function groupBy(
    objectArray,
    content = {},
    slice,
    items = "items",
    split = "-"
) {
    var obj = {
        content: content,
    };

    obj[items] = [];

    const slicearr = objectArray.slice(slice);
    slicearr.reduce(
        function (previousValue, currentValue) {
            var index = parseInt(currentValue.name.split(split)[0] - 1);

            if (typeof obj[items][index] !== "object") {
                obj[items][index] = {};
            }

            obj[items][index][currentValue.name.split(split)[1]] =
                currentValue.value.replace(/'/g, "&#39;");
        },
        [slicearr]
    );

    delete obj[items][NaN];
    // console.log(content)
    return obj;
}

/**
 * nasted shortcode value return [a]
 *
 * @param {*} arr
 * @param {*} shortcode
 */
function sample(arr, shortcode, edit = "") {
    var html = "[" + shortcode;
    const data = {};

    $.each(arr, function (indexInArray, valueOfElement) {
        var keys = valueOfElement.name;
        var values = valueOfElement.value.replace(/'/g, "&#39;");
        data[keys] = values;
        html += " " + keys + "=" + '"' + values + '"';
    });

    html += "]";

    const myjson = JSON.stringify(data);

    if (edit === "true") {
        var current = $("#ModalSubmit").data("id");
        var index = parseInt(current);

        console.log(index)
        // console.log(myjson)
        // console.log($(`.shortcode`).eq(index))
        $(`.shortcode`).eq(index).attr("data-json", myjson).html(html);

        const data = $("#summernote").summernote('code');
        $("#summernote").val(data);
        // $(".mymodal").modal("hide");
        addEventListeners();
        return;
    }

    $(".note-editable").append(
        `<div data-shortcode="${shortcode}" data-json='${myjson}' class="shortcode draggable" draggable="true">${html}</div>`
    );

    $("#summernote").val($("#summernote").summernote('code'));
    addEventListeners();
    editModal();
    // $("#summernote").summernote(
    //     "editor.pasteHTML",
    //     `<div data-shortcode="${shortcode}" data-json='${myjson}' class="shortcode draggable" draggable="true">${html}</div>`
    // );
}

/**
 * nasted shortcode value [a][b][/a]
 *
 * @param {*} arr
 * @param {*} shortcode
 * @param {*} shortcode2
 */

function nasted(arr, shortcode, shortcode2, edit = "") {
    // console.log(arr.content);
    const data = {};
    var html = "[" + shortcode;
    $.each(arr.content, function (indexInArray, valueOfElement) {
        var keys = indexInArray;
        var values = valueOfElement;
        data[keys] = values;
        html += " " + keys + "=" + '"' + values + '"';
    });

    data[shortcode2] = arr[shortcode2];

    html += "]" + children(arr[shortcode2], shortcode2, shortcode) + "[/" + shortcode + "]";

    // console.log(arr);
    // console.log(data)

    const myjson = JSON.stringify(data);


    if (edit === "true") {
        var current = $("#ModalSubmit").data("id");
        var index = parseInt(current);

        $(`.shortcode`).eq(index).attr("data-json", myjson).html(html);

        const data = $("#summernote").summernote('code');
        $("#summernote").val(data);
        return;
    }

    $(".note-editable").append(
        `<div data-shortcode="${shortcode}" data-json='${myjson}' class="shortcode draggable" draggable="true">${html}</div>`
    );

    $("#summernote").val($("#summernote").summernote('code'));
    editModal();
}

function nasted2(
    obj,
    arr,
    arr2,
    parentShortcode,
    childrenShortcode,
    childrenShortcode2,
    edit = "",
    prefix1,
    prefix2
) {
    var cloneArr = {
        ...arr,
        ...arr2,
    };
    const data = {};
    var html = "[" + parentShortcode;
    $.each(arr.content, function (indexInArray, valueOfElement) {
        var keys = indexInArray;
        var values = valueOfElement;
        data[keys] = values;
        data[prefix1] = cloneArr[prefix1];
        data[prefix2] = cloneArr[prefix2];
        html += " " + keys + "=" + '"' + values + '"';
    });

    html +=
        "][" +
        prefix1 +
        "]" +
        children(cloneArr[prefix1], childrenShortcode) +
        "[/" +
        prefix1 +
        "][" +
        prefix2 +
        "]" +
        children(cloneArr[prefix2], childrenShortcode2) +
        "[/" +
        prefix2 +
        "][/" +
        parentShortcode +
        "]";
    const myjson = JSON.stringify(data);

    // console.log(data);

    if (edit === "true") {
        var current = $("#ModalSubmit").attr("data-id");
        var index = parseInt(current);
        $(`.shortcode`).eq(index).attr("data-json", myjson).html(html);

        const data = $("#summernote").summernote('code');
        $("#summernote").val(data);
        return;
    }

    $(".note-editable").append(
        `<div data-shortcode="${parentShortcode}" data-json='${myjson}' class="shortcode draggable" draggable="true">${html}</div>`
    );

    $("#summernote").val($("#summernote").summernote('code'));
    editModal();
}

/**
 * Children value shortcode
 *
 * @param {*} arr
 * @param {*} shortcode
 * @returns
 */
function children(arr, shortcode, parentShortCode) {
    var html = "";
    $.each(arr, function (key, itemobj) {
        html += "[" + parentShortCode + '_' + shortcode;
        $.each(itemobj, function (key, value) {
            var title = key;
            var content = value;

            // content appostrophe all
            var fullText = content.replaceAll(/'/g, "&#39;");

            html += " " + title + "=" + '"' + fullText + '"';
        });

        html += " " + 'parent' + "=" + '"' + parentShortCode + '"'
        html += "]";
    });
    return html;
}
function editModal() {
    $(".shortcode").on("click", function (e) {
        const shortcode = $(this).attr("data-shortcode");
        const arr = JSON.parse($(this).attr("data-json"));
        const itemIndex = $(this).index();

        $(".compontent-body .compontent").each(function (index) {
            var all_shortcode = $(".compontent-body .compontent")
                .eq(index)
                .find("button")
                .attr("id");
            if (all_shortcode === shortcode) {
                // var editFunc = $(this).find("button").attr("data-edit-modal");
                // window[editFunc](arr, itemIndex);
                // modalOpen();
            }
        });
    });
}

function modalOpen() {
    $(".mymodal").modal("show", {
        backdrop: "static",
        keyboard: false,
    });
}

function addslashes(string) {
    return string.replace("'", "");
}
/**
 * Complex Items
 *
 * @param {*} arr
 * @param {*} obj
 * @param {*} parentShortcode
 * @param {*} childrenShortcode
 * @param {*} mode
 */
function ComplexItems(
    arr = [],
    obj = {},
    parentShortcode,
    childrenShortcode,
    mode
) {
    const items = groupBy(arr, obj, Object.keys(obj).length, childrenShortcode);
    nasted(items, parentShortcode, childrenShortcode, mode);
    // $(".mymodal").modal("hide");
    addEventListeners();
}

function NastedComplexItems(
    arr = [],
    obj = {},
    parentShortcode,
    childrenShortcode,
    childrenShortcode2,
    mode,
    split = "",
    split2 = ""
) {
    // console.log(split);
    var prefix1 = split.replaceAll("-", "");
    var prefix2 = split2.replaceAll("-", "");

    const items = groupBy(arr, obj, Object.keys(obj).length, prefix1, split);

    const items_2 = groupBy(arr, obj, Object.keys(obj).length, prefix2, split2);
    nasted2(
        obj,
        items,
        items_2,
        parentShortcode,
        childrenShortcode,
        childrenShortcode2,
        mode,
        prefix1,
        prefix2
    );

    $(".mymodal").modal("hide");
    addEventListeners();
}
