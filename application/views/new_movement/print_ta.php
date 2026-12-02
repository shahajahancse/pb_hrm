<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>TA Report</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <style type="text/css">
            body { background: #fff; padding: 20px; }
            table thead tr th {
                font-size:13px;
                padding: 5px !important;
                background-color: #f4f6f9;
                border-bottom: 2px solid #ddd;
            }
            table tbody tr td {
                font-size: 13px;
                padding: 5px !important;
                vertical-align: middle !important;
            }
            table tfoot tr td {
                font-size: 13px;
                padding: 5px !important;
                vertical-align: middle !important;
            }

            @media print {
                body { padding: 10mm; }
                @page { size: A4 landscape; margin: 5mm;}
            }
        </style>
    </head>
    <body>
        <div style="float: right;">
            <div style="position:absolute;display: flex; right:20px;">
                <form action="<?php echo base_url('new_movement/print_ta_excel');?>" method="post">
                    <input type="hidden" name="movement_id" value="<?php echo $movement->id; ?>"></input>
                    <input type="hidden" name="excel" value="1"></input>
                    <button type="submit" class="btn btn-primary" style="border: 0; cursor:pointer;"
                        alt="XLS Export">XLS</button>
                </form>
            </div>
        </div>

        <div class="box-datatable">
            <div style="text-align: center; margin-bottom: 20px;">
                <?php $this->load->view('admin/head_bangla'); ?>
                <div style="font-size:12px; line-height:15px; font-weight:bold; text-align:center;"> Movement TA Report of <?php echo date('d M Y'); ?> </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered table-sm">
                    <thead>
                        <tr>
                            <th colspan="2">Name:</th>
                            <th colspan="2"> <?php echo $movement->first_name.' '.$movement->last_name; ?> ( <?php echo $movement->desig; ?> ) </th>
                            <th colspan="1">Purpose:</th>
                            <th colspan="3"> <?php echo $movement->purpose; ?> </th>
                        </tr>
                        <tr>
                            <th width="">SL</th>
                            <th width="">Date</th>
                            <th width="">From</th>
                            <th width="">To</th>
                            <th width="">Transport</th>
                            <th width="">Note</th>
                            <th width="">Amount</th>
                            <th width="">Modify</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $grand_total = 0;
                        $modify_total = 0;
                        if(!empty($count_travels)):
                            foreach($count_travels as $tsl => $travel):
                                $expenses = $this->New_movement_model->get_expenses_by_travel($movement->id, $travel->travel_id);
                                $true = true;
                                foreach ($expenses as $exp):
                                    $exp->approve_amount = $exp->approve_amount == 0 ? $exp->amount : $exp->approve_amount;
                                    $grand_total += $exp->amount;
                                    $modify_total += $exp->approve_amount;
                        ?>
                        <tr>
                            <?php if($true): ?>
                            <td rowspan="<?php echo $travel->total; ?>" class="align-middle"> <?php echo $tsl + 1; ?> </td>
                            <td rowspan="<?php echo $travel->total; ?>" class="align-middle"> <?php echo date('d-m-Y', strtotime($exp->created_at)); ?> </td>
                            <td rowspan="<?php echo $travel->total; ?>" class="align-middle">
                                <small class="travel-title">
                                    <?php if($exp->start_lat && $exp->start_lng): ?>
                                    <span class="location-text" data-lat="<?php echo $exp->start_lat; ?>" data-lng="<?php echo $exp->start_lng; ?>"> <i class="fa fa-spinner fa-spin"></i> Loading...
                                    </span>
                                    <?php else: ?>
                                        <span class="text-warning">Unknown Location</span>
                                    <?php endif; ?>
                                </small>
                            </td>

                            <td rowspan="<?php echo $travel->total; ?>" class="align-middle">
                                <small class="travel-title">
                                    <?php if($exp->end_lat && $exp->end_lng): ?>
                                        <span class="location-text" data-lat="<?php echo $exp->end_lat; ?>" data-lng="<?php echo $exp->end_lng; ?>"> <i class="fa fa-spinner fa-spin"></i> Loading...
                                        </span>
                                    <?php else: ?>
                                        <span class="text-warning">Unknown Location</span>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <?php endif; ?>

                            <td> <?php echo $exp->transport_type; ?> </td>
                            <td> <?php echo $exp->note; ?> </td>
                            <td> <?php echo $exp->amount; ?> </td>
                            <td> <?php echo $exp->approve_amount; ?> </td>
                        </tr>
                        <?php $true = false; endforeach; endforeach; else: ?>
                            <tr><td colspan="4" class="text-center text-danger">No expenses found to edit.</td></tr>
                        <?php endif; ?>
                    </tbody>

                    <tfoot>
                        <tr style="font-weight: bold; background-color: #eee;">
                            <td colspan="6" class="text-right">Grand Total:</td>
                            <td class=""><?php echo number_format($grand_total, 2); ?></td>
                            <td class=""><?php echo number_format($modify_total, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </body>
</html>

<script>
    async function fetchAddresses() {
        const elements = document.querySelectorAll('.location-text');
        for (let el of elements) {
            const lat = el.getAttribute('data-lat');
            const lng = el.getAttribute('data-lng');

            if (lat && lng && lat != 0 && lng != 0) {
                try {
                    // Small delay to prevent rate limits or visual clash
                    await new Promise(r => setTimeout(r, 500));
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
                    const data = await res.json();
                    if (data && data.display_name) {
                        const parts = data.display_name.split(',');
                        el.innerHTML = `<i class="fa fa-map-marker text-danger"></i> ` + parts.slice(0, 3).join(',');
                    }
                } catch (e) { console.log("Geocode error"); }
            } else {
                 el.innerHTML = "Unknown Location";
            }
        }
    }
    fetchAddresses();
</script>
