<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require API_PATH; // API data
require VALIDATOR_PATH;
require ISLOGIN;

$system_auth_login = $session_class->getValue(SYSTEM_ACCESS['E-GURO++']['auth']);
if (!($system_auth_login == PUBLIC_KEY)) {
    header("location: " . SYSTEM_ACCESS['E-GURO++']['link']['main']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <?php
    include_once DOMAIN_PATH . '/global/meta_data.php'; //meta
    include_once DOMAIN_PATH . '/global/include_top.php'; //links
    ?>
</head>

<body class="d-flex flex-column h-100vh">
    <?php
    include_once DOMAIN_PATH . "/global/header.php"; ## header 
    include_once DOMAIN_PATH . '/global/sidebar.php'; //sidebar
    ?>

    <main id="main" class="main">
        <section class="section">
            <div class="card">
                <div class="card-header color-accent-blue-bg text-white fw-semibold d-flex align-items-center justify-content-between flex-wrap" style="font-size: large;">
                    <div>
                        <i class="bi bi-person-circle"></i>&ensp;API Log
                    </div>
                </div>
                <div class="card-body mt-3 bg-white">

                    <div id="data-log-table" class="table table-bordered"></div>

                </div>
            </div>
        </section>
    </main>

    <?php
    include_once DOMAIN_PATH . '/global/footer.php'; ## footer
    include_once DOMAIN_PATH . '/global/include_bottom.php'; ## scripts
    ?>

</body>
<script>
    (function() {
        /** user table **/
        const log_table = new Tabulator("#data-log-table", {
            ajaxSorting: false,
            ajaxFiltering: false,
            // height: "700px",
            printAsHtml: true,
            headerFilterPlaceholder: "Search",
            layout: "fitDataStretch",
            placeholder: "No Data Found",
            movableColumns: true,
            selectable: true,
            // groupBy: function(data) {
            //     return " [" + data.general_id + "] " + data.name; //groups by general id and name
            // },
            // groupHeader: btnInfo,
            // groupUpdateOnCellEdit: true,
            pagination: "remote",
            ajaxURL: "<?php echo BASE_URL; ?>admin/log_process.php",
            ajaxParams: {
                table: 'data_log'
            },
            paginationSize: <?php echo QUERY_LIMIT; ?>,
            printConfig: {
                columnGroups: false,
                rowGroups: false,
            },
            ajaxLoader: true,
            ajaxLoaderLoading: 'Fetching data from Database..',
            selectableRollingSelection: false,
            headerHozAlign: 'center',

            columns: [{
                    title: "Date & Time",
                    field: "date_log",
                    headerFilter: "input",
                    headerFilterFunc: "like",
                    headerFilterParams: {
                        allowEmpty: true
                    },
                    headerFilterLiveFilter: false,
                    formatter: 'textarea',
                    vertAlign: 'middle',
                    minWidth: 170
                },
                {
                    title: "System Access",
                    field: "system_access",
                    headerFilter: "input",
                    headerFilterFunc: "like",
                    headerFilterParams: {
                        allowEmpty: true
                    },
                    headerFilterLiveFilter: false,
                    formatter: 'textarea',
                    vertAlign: 'middle',
                    minWidth: 170
                },
                {
                    title: "Data",
                    field: "data_log",
                    headerFilter: "input",
                    headerFilterFunc: "like",
                    headerFilterParams: {
                        allowEmpty: true
                    },
                    headerFilterLiveFilter: false,
                    formatter: 'textarea',
                    vertAlign: 'middle',
                    minWidth: 150,
                    maxWidth: 900
                },
                {
                    title: "Action",
                    field: "log_id",
                    formatter: btnAction,
                    headerSort: false,
                    headerFilter: false,
                    download: false,
                    print: false,
                    vertAlign: 'middle',
                    hozAlign: 'center',
                    minWidth: 150,
                    cellClick: function(e, cell) {
                        cell.getRow().toggleSelect();
                    }
                },
            ],
            ajaxResponse: function(url, params, response) {
                //url - the URL of the request
                //params - the parameters passed with the request
                //response - the JSON object returned in the body of the response.
                return response; //return the tableData property of a response json object
            },
        });


        function btnAction(cell, formatterParams, onRendered) { // for updating the 
            var cellEl = cell.getElement(); //get cell DOM element
            var span = document.createElement("span");
            var row = cell.getRow();
            var data = row.getData();
            var action_btn = document.createElement("button");

            action_btn.classList.add("btn", "btn-sm", "btn-outline-primary", "btn-rounded", "m-1");
            action_btn.style.fontSize = "small";
            action_btn.innerHTML = '<i class="bi bi-box-arrow-in-up"></i>&ensp;Trigger Update';
            action_btn.addEventListener("click", function() {
                swal.fire({
                    title: 'Are you sure you want to update this?',
                    showConfirmButton: true,
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    showCancelButton: true,
                    cancelButtonColor: '#bd362f',
                    allowOutsideClick: false,
                    customClass: {
                        container: 'popup-modal-container',
                        title: 'title-ff',
                        popup: 'popup-modal',
                        icon: 'popup-modal-icon',
                        actions: 'popup-modal-actions',
                        confirmButton: 'actions-confirm',
                        cancelButton: 'actions-cancel',
                        htmlContainer: 'popup-modal-description'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = new FormData();
                        var log_id = data.log_id;
                        formData.append("actionUpdate", 'submitUpdate');
                        formData.append("log_id", log_id);
                        $.ajax({
                            url: '<?php echo BASE_URL; ?>admin/log_process.php',
                            type: 'post',
                            data: formData,
                            dataType: "json",
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                if (response.msg_status === true) {
                                    log_table.setData();
                                    success_notif(response.msg_response);
                                } else if (data.msg_status === false) {
                                    error_notif(response.msg_response);
                                } 
                            },
                            async: false
                        });
                    }
                })
            });

            span.appendChild(action_btn);
            return cellEl.appendChild(span);
        };
    })();
</script>

</html>