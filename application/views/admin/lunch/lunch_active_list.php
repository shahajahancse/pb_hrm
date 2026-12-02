
<style>
    .table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #ddd;
    }

    .table th,
    .table td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        font-weight: bold;
        background-color: #f2f2f2;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .table input[type="checkbox"] {
        transform: scale(1.5);
        margin-left: 5px;
    }

    /* Add transition for animation */
    .table tbody tr {
        transition: all 0.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
</style>
<div class="box">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>Active Lunch</th>
            </tr>
        </thead>
        <tbody id="activeList">
            <tr><td colspan="3" class="text-center text-primary">Active</td></tr>
            <!-- Active users rows will be appended here -->
        </tbody>
        <tbody id="inactiveList">
            <tr><td colspan="3" class="text-center text-danger">In Active</td></tr>
            <!-- Inactive users rows will be appended here -->
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function confirmLunch(el) {
        if (el.dataset.status == 1) {
            var msg = 'Are you sure you want to Inactive lunch ?';
        } else {
            var msg = 'Are you sure you want to Active lunch ?';
        }
        if (confirm( msg )) {
            setlunch(el);
            return true;
        } else {
            // revert checkbox state
            el.checked = !el.checked;
            return false;
        }
    }
    function setlunch(e) {
        var status = e.dataset.status;
        var replace_status = (status == 1) ? 0 : 1;
        e.dataset.status = replace_status;

        var dataToSend = {
            replace_status: replace_status,
            id: e.id
        };
        var url = "<?= base_url('admin/lunch/change_lunch_status') ?>";

        // var row = $(e).closest('tr');
        // var isActive = replace_status == 1;

        // if (isActive) {
        //     var destinationList = '#activeList';
        //     var destinationOffset = parseInt($('#activeList').offset().top + $('#activeList').outerHeight());
        // } else {
        //     var destinationList = '#inactiveList';
        //     var destinationOffset = $(destinationList).offset().top;
        // }

        // // Animate the row flying to its new position
        // var originalOffset = row.offset().top;
        // var flyingRow = row.clone();
        // flyingRow.css({
        //     'position': 'absolute',
        //     'top': originalOffset,
        //     'left': 300,
        // });
        // $('body').append(flyingRow);

        // flyingRow.animate({
        //     'top': destinationOffset,
        //     'left': 300
        // }, 300, function() {
        //     flyingRow.remove();
        //     row.remove();

        //     // Make the AJAX request
        //     $.ajax({
        //         url: url,
        //         type: "POST",
        //         data: dataToSend,
        //         success: function(response) {
        //             // Append the row to the new list
        //             // $(destinationList).append(row);
        //             // row.hide().slideDown();
        //             emp_list()
        //         },
        //         error: function(jqXHR, textStatus, errorThrown) {
        //             console.error("Error:", textStatus, errorThrown);
        //         }
        //     });
        // });

        // Make the AJAX request
        $.ajax({
            url: url,
            type: "POST",
            data: dataToSend,
            success: function(response) {
                // Append the row to the new list
                emp_list()
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            }
        });
    }

    function emp_list() {
        // clear previous data (important)
        $('#activeList').html('');
        $('#inactiveList').html('');
        $.ajax({
            url: "<?= base_url('admin/lunch/get_lunch_status') ?>",
            type: "GET",
            dataType: "json",
            success: function(data) {
                var activeCounter = 0;
                var inactiveCounter = 0;
                data.forEach(function(user) {
                    var sl = '';
                    if (user.active_lunch == 1) {
                        activeCounter++;
                        sl = activeCounter;
                    } else {
                        inactiveCounter++;
                        sl = inactiveCounter;
                    }

                    var check_box = '...';
                    if (user.active_lunch == 1) {
                        check_box = '<input onclick="return confirmLunch(this)" id="' + user.user_id + '" data-status="' + (user.active_lunch==1 ? 1 : 0) + '" type="checkbox" checked>';
                    } else if(user.role_id == 1) {
                        check_box = '<input onclick="return confirmLunch(this)" id="' + user.user_id + '" data-status="' + (user.active_lunch==1 ? 1 : 0) + '" type="checkbox">';
                    } else {
                        check_box = '...';
                    }

                    var row = '<tr>' +
                        '<td>'+sl+'</td>' +
                        '<td>' + user.first_name + ' ' + user.last_name + '</td>' +
                        '<td>' + check_box + '</td>' +
                        '</tr>';

                    if (user.active_lunch==1) {
                        $('#activeList').append(row);
                    } else {
                        $('#inactiveList').append(row);
                    }
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error("Error:", textStatus, errorThrown);
            }
        });
    }
    // Fetch user data from the server
    $(document).ready(function() {
        emp_list();
    });
</script>
