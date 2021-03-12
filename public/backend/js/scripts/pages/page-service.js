/*=========================================================================================
    File Name: page-services.js
    Description: services page
    --------------------------------------------------------------------------------------
    Item Name: Bit Dream IT Admin Theme Template
    Version: 1.0.0
    Author: BITDREAMIT
    Author URL: https://www.bitdreamit.com
==========================================================================================*/
$(document).ready(function () {

    // variable declaration
    var servicesTable;
    var servicesDataArray = [];
    // datatable initialization
    if ($("#services-list-datatable").length > 0) {
        servicesTable = $("#services-list-datatable").DataTable({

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
                    "targets": [ 8 ]
                    /* for hide specific column
                    "visible":false,
                    "targets": [ 5,6,7 ]
                    */
                }
                ],
            'lengthMenu': [
                [ 10, 25, 50,100,500, -1 ],
                [ '10 rows', '25 rows', '50 rows','100 rows','500 rows', 'Show all' ]
            ],
            dom: 'Bfrtip',
            buttons: [
                'pageLength',
                /*{
                    extend: 'copyHtml5',
                    exportOptions: {
                        columns: [ 0, ':visible' ]
                    }
                },*/
                {
                    extend: 'excelHtml5',
                    exportOptions: {
                        columns: ':visible',
                        stripHtml: false,
                    }
                },
                /*{
                    extend: 'csvHtml5',
                    exportOptions: {
                        columns: [ 0, ':visible' ]
                    }
                },*/
                {
                    extend: 'pdfHtml5',
                    exportOptions: {
                        columns: ':visible',
                        stripHtml: false,
                    }
                },
                /*{
                    text: 'JSON',
                    action: function ( e, dt, button, config ) {
                        var data = dt.buttons.exportData();

                        $.fn.dataTable.fileSave(
                            new Blob( [ JSON.stringify( data ) ] ),
                            'Export.json'
                        );
                    }
                },*/
                {
                    extend: 'print',
                    orientation: 'portrait',
                    exportOptions: {
                        columns: ':visible',
                        stripHtml: false,
                    }
                },
                'colvis'
            ]
        });
    };


   // $('#container').css( 'display', 'block' );
    servicesTable.columns.adjust();
    // on click selected services data from table(page named page-services-list)
    // to store into local storage to get rendered on second page named page-services-view
    $(document).on("click", "#services-list-datatable tr", function () {
        $(this).find("td").each(function () {
            servicesDataArray.push($(this).text().trim())
        })
        /*localStorage.setItem("servicesId", servicesDataArray[0]);*/
        localStorage.setItem("servicesTitle", servicesDataArray[0]);
        localStorage.setItem("servicesImage", servicesDataArray[1]);
        localStorage.setItem("servicesStatus", servicesDataArray[2]);
        localStorage.setItem("servicesFeature", servicesDataArray[3]);
        localStorage.setItem("servicesCategory", servicesDataArray[4]);
        localStorage.setItem("servicesFaq", servicesDataArray[5]);
        localStorage.setItem("servicesExcerpt", servicesDataArray[6]);
        localStorage.setItem("servicesDescription", servicesDataArray[7]);
        localStorage.setItem("servicesTime", servicesDataArray[8]);
        /*localStorage.setItem("servicesActivity", servicesDataArray[9]);*/
    })
    // render stored local storage data on page named page-services-view
    if (localStorage.servicesId !== undefined) {
        /*$(".services-view-id").html(localStorage.getItem("servicesId"));*/
        $(".services-view-title").html(localStorage.getItem("servicesTitle"));
        $(".services-view-image").html(localStorage.getItem("servicesImage"));
        $(".services-view-status").html(localStorage.getItem("servicesStatus"));
        $(".services-view-feature").html(localStorage.getItem("servicesFeature"));
        $(".services-view-category").html(localStorage.getItem("servicesCategory"));
        $(".services-view-faq").html(localStorage.getItem("servicesFaq"));
        $(".services-view-excerpt").html(localStorage.getItem("servicesExcerpt"));
        $(".services-view-description").html(localStorage.getItem("servicesDescription"));
        $(".services-view-time").html(localStorage.getItem("servicesTime"));
        /*$(".services-view-activity").html(localStorage.getItem("servicesActivity"));*/
    }

    // services music select
    if ($("#services-music-select2").length > 0) {
        $("#services-music-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // services movies select
    if ($("#services-movies-select2").length > 0) {
        $("#services-movies-select2").select2({
            dropdownAutoWidth: true,
            width: '100%'
        });
    }
    // services birthdate date
    if ($(".birthdate-picker").length > 0) {
        $('.birthdate-picker').pickadate({
            format: 'mmmm, d, yyyy'
        });
    }
    // Input, Select, Textarea validations except submit button validation initialization
    if ($(".services-edit").length > 0) {
        $("input,select,textarea").not("[type=submit]").jqBootstrapValidation();
    }
});
