/*=========================================================================================
    File Name: page-roles.js
    Description: roles page
    --------------------------------------------------------------------------------------
    Item Name: Bit Dream IT Admin Theme Template
    Version: 1.0.0
    Author: BITDREAMIT
    Author URL: https://www.bitdreamit.com
==========================================================================================*/
$(document).ready(function () {

    // variable declaration
    var rolesTable;
    var rolesDataArray = [];
    // datatable initialization
    if ($("#roles-list-datatable").length > 0) {
        rolesTable = $("#roles-list-datatable").DataTable({
            responsive: true,
            deferRender: true,
            "autoWidth": false,
            'fixedHeader':true,
            /*'select':true,*/

            'rowReorder': {
                selector: 'td:nth-child(2)'
            },
            'columnDefs': [
                {
                    "orderable": false,
                    "visible":true,
                    "targets": [3]
                }]
        });
    };
    // on click selected roles data from table(page named page-roles-list)
    // to store into local storage to get rendered on second page named page-roles-view
    $(document).on("click", "#roles-list-datatable tr", function () {
        $(this).find("td").each(function () {
            rolesDataArray.push($(this).text().trim())
        })
       /* localStorage.setItem("rolesId", rolesDataArray[0]);*/
        localStorage.setItem("rolesName", rolesDataArray[0]);
        localStorage.setItem("rolesPermissions", rolesDataArray[1]);
        localStorage.setItem("rolesActivity", rolesDataArray[2]);
    })
    // render stored local storage data on page named page-roles-view
    if (localStorage.rolesId !== undefined) {
       /* $(".roles-view-id").html(localStorage.getItem("rolesId"));*/
        $(".roles-view-name").html(localStorage.getItem("rolesName"));
        $(".roles-view-permissions").html(localStorage.getItem("rolesPermissions"));
        $(".roles-view-activity").html(localStorage.getItem("rolesActivity"));
    }
    // page roles list role filter
    $("#roles-list-role").on("change", function () {
        var rolesActivitySelect = $("#roles-list-role").val();
        // console.log(rolesActivitySelect);
        rolesTable.search(rolesActivitySelect).draw();
    });
    // page roles list status filter
    $("#roles-list-status").on("change", function () {
        var rolesStatusSelect = $("#roles-list-status").val();
        // console.log(rolesStatusSelect);
        rolesTable.search(rolesStatusSelect).draw();
    });
    // roles language select
    if ($("#roles-language-select2").length > 0) {
        $("#roles-language-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // page roles list clear filter
    $(".roles-list-clear").on("click", function(){
        rolesTable.search("").draw();
    })
    // roles music select
    if ($("#roles-music-select2").length > 0) {
        $("#roles-music-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // roles movies select
    if ($("#roles-movies-select2").length > 0) {
        $("#roles-movies-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // roles birthdate date
    if ($(".birthdate-picker").length > 0) {
        $('.birthdate-picker').pickadate({
            format: 'mmmm, d, yyyy'
        });
    }
    // Input, Select, Textarea validations except submit button validation initialization
    if ($(".roles-edit").length > 0) {
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation();
    }
});
