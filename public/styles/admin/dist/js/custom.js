$(function () {
    $(".signout").on("click", function (e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
        const route = $(this).attr("data-post");
        $.ajax({
            /* the route pointing to the post function */
            url: route,
            type: "POST",
            /* send the csrf-token and the input to the controller */
            data: {
                test: "tanjil",
            },
            /* remind that 'data' is the response of the AjaxController */
            success: function (response) {
                window.location.href = "{{route('login')}}";
            },
        });
    });
    
});
