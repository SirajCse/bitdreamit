/*=========================================================================================
    File Name: page-categories.js
    Description: categories page
    --------------------------------------------------------------------------------------
    Item Name: Bit Dream IT Admin Theme Template
    Version: 1.0.0
    Author: BITDREAMIT
    Author URL: https://www.bitdreamit.com
==========================================================================================*/
$(document).ready(function () {

    // variable declaration
    var categoriesTable;
    var categoriesDataArray = [];
    // datatable initialization
    if ($("#categories-list-datatable").length > 0) {
        categoriesTable = $("#categories-list-datatable").DataTable({

            responsive: true,
            /*'scrollX':true,*/
            "autoWidth": false,
            'fixedHeader':true,
            /*'select':true,*/
            'columnDefs': [
                {
                    "orderable": false,
                    "targets": [5]
                }],
            'rowReorder': {
                selector: 'td:nth-child(2)'
            },
        });
    };


   // $('#container').css( 'display', 'block' );
    categoriesTable.columns.adjust();
    // on click selected categories data from table(page named page-categories-list)
    // to store into local storage to get rendered on second page named page-categories-view
    $(document).on("click", "#categories-list-datatable tr", function () {
        $(this).find("td").each(function () {
            categoriesDataArray.push($(this).text().trim())
        })
        /*localStorage.setItem("categoriesId", categoriesDataArray[0]);*/
        localStorage.setItem("categoriesName", categoriesDataArray[0]);
        localStorage.setItem("categoriesImage", categoriesDataArray[1]);
        localStorage.setItem("categoriesStatus", categoriesDataArray[2]);
        localStorage.setItem("categoriesFeature", categoriesDataArray[3]);
        localStorage.setItem("categoriesDescription", categoriesDataArray[4]);
        localStorage.setItem("categoriesTime", categoriesDataArray[5]);
        localStorage.setItem("categoriesActivity", categoriesDataArray[6]);
    })
    // render stored local storage data on page named page-categories-view
    if (localStorage.categoriesId !== undefined) {
        /*$(".categories-view-id").html(localStorage.getItem("categoriesId"));*/
        $(".categories-view-name").html(localStorage.getItem("categoriesName"));
        $(".categories-view-image").html(localStorage.getItem("categoriesImage"));
        $(".categories-view-status").html(localStorage.getItem("categoriesStatus"));
        $(".categories-view-feature").html(localStorage.getItem("categoriesFeature"));
        $(".categories-view-description").html(localStorage.getItem("categoriesDescription"));
        $(".categories-view-time").html(localStorage.getItem("categoriesTime"));
        $(".categories-view-activity").html(localStorage.getItem("categoriesActivity"));
    }

    // categories music select
    if ($("#categories-music-select2").length > 0) {
        $("#categories-music-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // categories movies select
    if ($("#categories-movies-select2").length > 0) {
        $("#categories-movies-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // categories birthdate date
    if ($(".birthdate-picker").length > 0) {
        $('.birthdate-picker').pickadate({
            format: 'mmmm, d, yyyy'
        });
    }
    // Input, Select, Textarea validations except submit button validation initialization
    if ($(".categories-edit").length > 0) {
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation();
    }
});
