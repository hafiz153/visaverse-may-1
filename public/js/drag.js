var dragStartIndex;
// Store listitems
const listItems = [];

function addEventListeners() {
    const draggables = document.querySelectorAll(".draggable");

    draggables.forEach((draggable) => {
        draggable.addEventListener("dragstart", dragStart);
        draggable.addEventListener("dragover", dragOver);
        draggable.addEventListener("drop", dragDrop);
        draggable.addEventListener("dragenter", dragEnter);
        draggable.addEventListener("dragleave", dragLeave);
    });
}

function dragStart() {
    dragStartIndex = $(this).index();
    $(".note-editable").attr("contenteditable", "true");
    console.log("drag start");
}

function dragEnter() {
    this.classList.add("over");
    $(".note-editable").attr("contenteditable", "false");
    console.log("drag enter");
}

function dragLeave() {
    this.classList.remove("over");
    console.log("drag Leave");
}

function dragOver(e) {
    e.preventDefault();
    console.log("drag over");
}

function dragDrop() {
    const dragEndIndex = $(this).index();
    swapItems(dragStartIndex, dragEndIndex);

    this.classList.remove("over");
}

// Swap list items that are drag and drop
function swapItems(fromIndex, toIndex) {
    const itemOne = $(`.draggable`).eq(fromIndex).html();
    const itemTwo = $(`.draggable`).eq(toIndex).html();

    // From
    var FromjsonAttribute = $(`.draggable`).eq(fromIndex).attr("data-json");
    var FromShortcode = $(`.draggable`).eq(fromIndex).attr("data-shortcode");

    // To
    var TojsonAttribute = $(`.draggable`).eq(toIndex).attr("data-json");
    var ToShortcode = $(`.draggable`).eq(toIndex).attr("data-shortcode");

    $(`.draggable`)
        .eq(fromIndex)
        .attr("data-json", TojsonAttribute)
        .attr("data-shortcode", ToShortcode)
        .html(itemTwo);

    $(`.draggable`)
        .eq(toIndex)
        .attr("data-json", FromjsonAttribute)
        .attr("data-shortcode", FromShortcode)
        .html(itemOne);

    const data = $("#summernote").summernote('code');

    $("#summernote").html("");
    $("#summernote").val(data);
}
