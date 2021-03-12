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
    var menusTable;
    var menusDataArray = [];
    // datatable initialization
    if ($("#menus-list-datatable").length > 0) {
        menusTable = $("#menus-list-datatable").DataTable({
            responsive: true,
            'columnDefs': [
                {
                    "orderable": false,
                    "targets": [2]
                }]
        });
    };
    // on click selected roles data from table(page named page-roles-list)
    // to store into local storage to get rendered on second page named page-roles-view
    $(document).on("click", "#menus-list-datatable tr", function () {
        $(this).find("td").each(function () {
            menusDataArray.push($(this).text().trim())
        })
        /*localStorage.setItem("rolesId", menusDataArray[0]);*/
        localStorage.setItem("menusTitle", menusDataArray[0]);
        localStorage.setItem("menusStatus", menusDataArray[1]);
    })
    // render stored local storage data on page named page-roles-view
    if (localStorage.rolesId !== undefined) {
        /*$(".roles-view-id").html(localStorage.getItem("rolesId"));*/
        $(".menus-view-title").html(localStorage.getItem("menusTitle"));
        $(".menus-view-status").html(localStorage.getItem("menusStatus"));
    }

});
