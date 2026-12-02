<table class="table" id="myTable" >
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Meal Qty</th>
            <th>Amount</th>
            <th>Remarks</th>
            <th style="text-align: right;">Action</th>

        </tr>
    </thead>
    <?php $session = $this->session->userdata('username'); ?>
    <tbody>
        <?php  foreach ($payment_data as $key=>$row): ?>
        <tr>
            <td><?php echo $key+1; ?></td>
            <td><?php echo $row->date; ?></td>
            <td style="color:blue; cursor: pointer" title="vendor one <?php echo $row->vendor_one_meal; ?> vendor two <?php echo $row->vendor_two_meal; ?>" ><?php echo $row->meal_qty; ?></td>
            <td style="color:blue; cursor: pointer" title="vendor one <?php echo $row->vendor_one_amt; ?> vendor two <?php echo $row->vendor_two_amt; ?>" ><?php echo $row->amount;?></td>

            <?php if($row->remarks){ ?>
            <td  title="<?php echo $row->remarks; ?>">
                <?php echo implode(' ', array_slice(explode(' ', $row->remarks ), 0, 4)); ?></td>
            <?php }else{ ?>
            <td >...</td>
            <?php } ?>
            <td>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="actionButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Action
                    </button>
                    <div class="dropdown-menu dropdown-menu-right list-group" aria-labelledby="actionButton">
                        <?php if ($session['role_id'] != 1 && $row->date >= date('Y-m-d', strtotime('-5 days'))) { ?>
                            <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="edit_vendor_data(<?php echo $row->id;?>)">Edit</a>
                            <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="delete_vendor_lunch(<?php echo $row->id;?>)">Delete</a>
                        <?php } elseif ($session['role_id'] == 1) { ?>
                            <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="edit_vendor_data(<?php echo $row->id;?>)">Edit</a>
                            <a href="javascript:void(0)" class="dropdown-item list-group-item" onclick="delete_vendor_lunch(<?php echo $row->id;?>)">Delete</a>
                        <?php } ?>

                        <?php if(!empty($row->file)) { ?>
                            <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file);?>" target="_blank">View File 1 </a>
                            <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file);?>" download>Download 1</a>
                        <?php } else { ?>
                            <span class="dropdown-item list-group-item text-muted" style="cursor: not-allowed; opacity: 0.5;" title="No file uploaded">No File 1</span>
                        <?php } ?>

                        <?php if(!empty($row->file2)) { ?>
                            <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file2);?>" target="_blank">View File 2 </a>
                            <a class="dropdown-item list-group-item" href="<?php echo base_url($row->file2);?>" download>Download 2</a>
                        <?php } else { ?>
                            <span class="dropdown-item list-group-item text-muted" style="cursor: not-allowed; opacity: 0.5;" title="No file uploaded">No File 2</span>
                        <?php } ?>
                    </div>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/alfrcr/paginathing/dist/paginathing.min.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function($) {
        const listElement = $('.list-group');
        $('#myTable tbody').paginathing({
            perPage: 31,
            insertAfter: '.table',
            pageNumbers: true,
            limitPagination: 4,
            ulClass: 'pagination flex-wrap justify-content-center'
        });
    });
</script>

<script type="text/javascript">
    function delete_vendor_lunch(id) {
        var csrf_test_name = $('input[name="csrf_test_name"]').val();
        if (confirm("Are you sure you want to delete?")) {
            $.ajax({
                url: "<?= base_url('admin/lunch/delete_vendor_lunch'); ?>",
                type: "POST",
                data: {
                    id: id,
                    csrf_test_name: csrf_test_name
                },
                dataType: "json",
                success: function(res) {
                    if (res.status) {
                        alert(res.message);
                        location.reload(); // page reload after delete
                    } else {
                        alert(res.message);
                    }
                },
                error: function() {
                    alert("Something went wrong!");
                }
            });
        }
    }
</script>
