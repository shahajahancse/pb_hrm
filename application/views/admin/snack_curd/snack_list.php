<style>
    .dropdown-menu {
        min-width: 135px !important;
        border-radius: 6px !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15) !important;
        border: 1px solid #dce2e6 !important;
        padding: 5px 0 !important;
        margin-top: 3px !important;
    }

    .dropdown-menu > li > a,
    .dropdown-menu .dropdown-item {
        display: flex !important;
        align-items: center !important;
        padding: 8px 16px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #2c3e50 !important;
        text-align: left !important;
        text-decoration: none !important;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        width: 100% !important;
        height: auto !important;
        line-height: normal !important;
        margin: 0 !important;
        transition: background 0.15s ease, color 0.15s ease !important;
    }

    .dropdown-menu > li > a i,
    .dropdown-menu .dropdown-item i {
        width: 18px !important;
        margin-right: 8px !important;
        text-align: center !important;
        font-size: 13px !important;
    }

    .dropdown-menu > li > a:hover,
    .dropdown-menu > li > a:focus,
    .dropdown-menu .dropdown-item:hover,
    .dropdown-menu .dropdown-item:focus {
        background-color: #0177bc !important;
        color: #ffffff !important;
        text-decoration: none !important;
    }

    .dropdown-menu > li > a:hover i,
    .dropdown-menu > li > a:focus i,
    .dropdown-menu .dropdown-item:hover i,
    .dropdown-menu .dropdown-item:focus i {
        color: #ffffff !important;
    }

    .dropdown-menu > li > a.item-delete,
    .dropdown-menu .dropdown-item.item-delete {
        color: #e74c3c !important;
    }

    .dropdown-menu > li > a.item-delete:hover,
    .dropdown-menu > li > a.item-delete:focus,
    .dropdown-menu .dropdown-item.item-delete:hover,
    .dropdown-menu .dropdown-item.item-delete:focus {
        background-color: #e74c3c !important;
        color: #ffffff !important;
    }

    .dropdown-menu > li > a.item-delete:hover i,
    .dropdown-menu > li > a.item-delete:focus i,
    .dropdown-menu .dropdown-item.item-delete:hover i,
    .dropdown-menu .dropdown-item.item-delete:focus i {
        color: #ffffff !important;
    }

    tr {
        border: 1px solid #e0e0e0;
    }

    .serchbox {
        padding: 18px;
        display: flex;
        background: white;
        flex-direction: row;
        margin-bottom: 13px;
        gap: 50px;
        border-radius: 6px;
        box-shadow: 0px 0px 13px 0px #dddddd;
    }

    .inputb {
        height: 34px;
        padding: 8px;
        width: 100%;
        border-radius: 6px;
        border: 0;
        box-shadow: inset 4px 2px 20px 3px #dcdcdc;
    }
</style>

<div class="container-fluid" style="display: flex; flex-direction: column;">
    <?php if ($this->session->flashdata('message')): ?>
        <div class="alert alert-success" id="success-alert">
            <?php echo $this->session->flashdata('message'); ?>
        </div>
        <script>
            setTimeout(function() {
                $("#success-alert").fadeOut('slow');
            }, 4000);
        </script>
    <?php endif; ?>

    <div>
        <div class="col-md-6 card" style="background:#fff; border-radius:6px; box-shadow:0px 0px 13px 0px #dddddd; margin-bottom:15px; padding:10px;">
            <h4 class="card-title" style="text-align: center; margin: 7px 0px 0px 0px; font-weight:bold;">
                Summary Of <span style="color: blue;" id="f_date"></span> to <span style="color: blue;" id="l_date"></span>
            </h4>
            <div class="card-body" style="margin: 0; padding: 10px 0px;">
                <table class="col-md-6">
                    <tr>
                        <th style="padding: 3px;">Total Snack</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px; font-weight:bold;" id="t_m"></td>
                    </tr>
                    <tr>
                        <th style="padding: 3px;">Employee Snack</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px;" id="e_m"></td>
                    </tr>
                    <tr>
                        <th style="padding: 3px;">Guest Snack</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px;" id="g_m"></td>
                    </tr>
                </table>

                <table class="col-md-6">
                    <tr>
                        <th style="padding: 3px;">Total Amount</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px; font-weight:bold;" id="t_a"></td>
                    </tr>
                    <tr>
                        <th style="padding: 3px;">Employee Amount</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px;" id="e_a"></td>
                    </tr>
                    <tr>
                        <th style="padding: 3px;">Guest Amount</th>
                        <td style="padding: 3px;">:</td>
                        <td style="padding: 3px;" id="g_a"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <div class="col-md-12 serchbox">
            <div>
                <label for="from_date">First Date</label>
                <input class="inputb" onchange="calmeal()" type="date" name="" id="from_date"
                    max="<?php echo date('Y-m-d'); ?>" value="<?= isset($first_date) ? $first_date : date('Y-m-01'); ?>">
            </div>
            <div>
                <label for="to_date">Last Date</label>
                <input class="inputb" type="date" onchange="calmeal()" name="" id="to_date"
                    max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div>
                <label for="total_meals">Total Snack</label>
                <input class="inputb" type="text" name="" id="total_meals" disabled>
            </div>
            <div>
                <label for="total_emp_m">Employee Snack</label>
                <input class="inputb" type="text" name="" id="total_emp_m" disabled>
            </div>
            <div>
                <label for="total_ge_m">Guest Snack</label>
                <input class="inputb" type="text" name="" id="total_ge_m" disabled>
            </div>
            <div>
                <label for="total_amounts">Total Amount</label>
                <input class="inputb" type="text" name="" id="total_amounts" disabled>
            </div>
        </div>

        <div class="card" id="add_table" style="padding: 14px; background:#fff; border-radius:6px; box-shadow:0px 0px 13px 0px #dddddd;">
            <!-- Table loaded via AJAX -->
        </div>
    </div>
</div>

<script>
function hrp(id, status) {
    $.ajax({
        url: '<?= base_url('admin/snack_curd/set_snack_edit_perm') ?>',
        method: 'POST',
        data: {
            id: id,
            status: status
        },
        success: function(response) {
            if (typeof showSuccessAlert === 'function') {
                showSuccessAlert('Status updated');
            } else if (typeof toastr !== 'undefined') {
                toastr.success('Edit permission updated');
            }
        },
        error: function(xhr, status, error) {
            console.log(error);
        }
    });
}

function deleteSnack(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this snack record!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('admin/snack_curd/delete_snack/') ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        Swal.fire('Deleted!', res.message, 'success');
                        calmeal();
                    } else {
                        Swal.fire('Error!', res.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Failed to delete record', 'error');
                }
            });
        }
    });
}

function calmeal() {
    var first_date = $('#from_date').val();
    var second_date = $('#to_date').val();
    var url = '<?= base_url('/admin/snack_curd/get_snack_data_list/')?>';

    var data = {
        first_date: first_date,
        second_date: second_date
    };

    $.ajax({
        url: url,
        method: 'POST',
        dataType: 'json',
        data: data,
        success: function(response) {
            var total = response.total;
            $('#total_meals').val(total.total_m);
            $('#total_emp_m').val(total.total_emp_m);
            $('#total_ge_m').val(total.total_ge_m);
            $('#total_amounts').val(parseFloat(total.total_cost).toFixed(2));
            $('#f_date').html(total.first_date);
            $('#l_date').html(total.second_date);
            $('#e_m').html(total.total_emp_m);
            $('#t_m').html(total.total_m);
            $('#g_m').html(total.total_ge_m);
            $('#t_a').html(parseFloat(total.total_cost).toFixed(2));
            $('#e_a').html(parseFloat(total.total_emp_cost).toFixed(2));
            $('#g_a').html(parseFloat(total.total_ge_cost).toFixed(2));
            $('#add_table').html(response.snack_list_table);
        },
        error: function(xhr, status, error) {
            console.log(xhr.responseText);
        }
    });
}

$(document).ready(function() {
    calmeal();
});
</script>
