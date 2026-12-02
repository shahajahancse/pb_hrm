<?php

$count_old_service = $this->db->where('start_date <=', date('Y-m-d'))->where('pay_status', 0)->get('client_service_charge_details')->result();

?>

<style>
    .container {
        max-width: -webkit-fill-available;
    }

    .row1 {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .DivStatsInfo {
        flex-basis: calc(25% - 20px);
        height: 92px;
        position: relative;
        border-radius: 5px;
        border: 1px #E5E5E5 solid;
        margin-bottom: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 7px;
    }

    .Heading {
        text-align: center;
        color: #1F1F1F;
        font-size: 16px;
        font-weight: 400;
        margin-bottom: 10px;
    }

    .Amount {
        text-align: center;
        color: #1F1F1F;
        font-size: 17px;
        font-weight: 500;
    }

    .Frame32 {
        width: 100%;
        display: flex;
        align-items: center;
        margin-top: 20px;
        flex-direction: row;
    }

    .addbtn {
        color: black;
        font-size: 15px;
        font-weight: 400;
        line-height: 22.5px;
        margin-bottom: 10px;
    }

    .Link {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 4px;
        padding: 10px 20px;
        text-transform: uppercase;
    }

    .AddAmount {
        color: white;
        font-size: 15px;
        font-weight: 400;
        background: #599AE7;
        margin: 0;
        padding: 6px 13px;
        border-radius: 3px;
        cursor: pointer;
    }

    @media (max-width: 990px) {
        .row1 {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-direction: column;
            flex-wrap: wrap;
        }

        .Frame32 {
            width: 100%;
            display: flex;
            align-items: center;
            margin-top: 20px;
            flex-direction: column;
        }

    }

    @media (max-width: 768px) {
        .DivStatsInfo {
            flex-basis: calc(50% - 20px);
        }
    }

    .btn-primary .badge {
        color: #ffffff;
        background-color: #f00;
        border-radius: 40%;
        display: inline;
    }

    .listd {
        box-shadow: 0px 0px 0px 1px #c1c1c1;
        margin: 5px;
    }

    .listd:hover {
        box-shadow: 0px 0px 5px 2px #c1c1c1;
    }

    td,
    th {
        padding: 6px !important;
    }

    #invoicesTable,
    #paidServiceChargesTable {
        width: 100% !important;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    .invoice-btn {
        border: 1px solid #0d6efd;
        background: #eaf2ff;
        color: #0d6efd;
        border-radius: 6px;
        padding: 4px 9px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .invoice-btn:hover {
        background: #d7e8ff;
        text-decoration: none;
    }
</style>

<div class="container">
    <div class="row1">
        <div class="DivStatsInfo" style="background: #D1ECF1;">
            <div class="Heading">June Month Total Due</div>
            <div class="Amount">120,000</div>
        </div>
        <div class="DivStatsInfo" style="background: #F1CFEE;">
            <div class="Heading">June Month Total Payment</div>
            <div class="Amount">23,000</div>
        </div>
        <div class="DivStatsInfo" style="background: #FDDCDF;">
            <div class="Heading">2023 Year Total Due</div>
            <div class="Amount">4,000</div>
        </div>
        <div class="DivStatsInfo" style="background: #D2F9EE;">
            <div class="Heading">2023 Year Total Payment</div>
            <div class="Amount">5,000,000</div>
        </div>
    </div>
    <div class="Frame32">
        <div class="addbtn col-md-8">Want to add an amount? Please make sure to enter the amount and purpose.</div>
        <div class="Link col-md-4">
            <div class="dropdown">
                <a class="btn btn-primary dropdown-toggle" data-toggle="dropdown" href="#">
                    Add Amount
                    <span class="badge badge-danger"><?= count($soft_payment_data) + count($service_payment_data)+ count($count_old_service) ?></span>
                </a>
                <ul class="dropdown-menu" style="box-shadow: 0px 0px 6px 1px #959595;min-width: 136px !important;"">
                   <li class=" listd"><a href="<?= base_url('admin/project/get_service_payment') ?>">Service Payment <span class="badge badge-danger"><?=count($service_payment_data) + count($count_old_service) ?></span> </a></li>
                    <li class="listd"><a href="<?= base_url('admin/project/get_software_payment') ?>">Software Payment <span class="badge badge-danger"><?= count($soft_payment_data)?></span></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- List and Tabs Start -->
<div class="card" style="margin-top: 12px;">
    <div class="card-body">
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active">
                <a href="#paidClientListTab" aria-controls="paidClientListTab" role="tab" data-toggle="tab">Paid Client List</a>
            </li>
            <li role="presentation">
                <a href="#paidProjectListTab" aria-controls="paidProjectListTab" role="tab" data-toggle="tab">Paid Project List</a>
            </li>
        </ul>

        <div class="tab-content" style="margin-top: 14px;">
            <div role="tabpanel" class="tab-pane active" id="paidClientListTab">
                <table id="paidServiceChargesTable" class="col-md-12 table table-bordered" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Project Name</th>
                            <th>Service Type</th>
                            <th>Pay Type</th>
                            <th>Pay Month</th>
                            <th>Pay Date</th>
                            <th>Amount</th>
                            <th>Next Pay Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($paid_service_charge_data)) {
                            foreach ($paid_service_charge_data as $index => $service_row) { ?>
                        <tr>
                            <td><?= ($index + 1) ?></td>
                            <td><?= isset($service_row->client_name) ? $service_row->client_name : '' ?></td>
                            <td><?= isset($service_row->project_name) ? $service_row->project_name : '' ?></td>
                            <td>
                                <?php
                                    if ((int)$service_row->service_type === 1) {
                                        echo 'Weekly';
                                    } elseif ((int)$service_row->service_type === 2) {
                                        echo 'Monthly';
                                    } elseif ((int)$service_row->service_type === 3) {
                                        echo 'Yearly';
                                    } else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                            <td>
                                <?php if ((int)$service_row->method === 1) { echo 'prepaid'; }
                                else { echo 'postpaid'; } ?>
                            </td>
                            <td><?= isset($service_row->pay_month) ? $service_row->pay_month : '...' ?></td>
                            <td><?= isset($service_row->updated_at) ? date('d-m-Y', strtotime($service_row->updated_at)) : '...' ?></td>
                            <td><?= isset($service_row->amount) ? $service_row->amount : 0 ?></td>
                            <td><?= isset($service_row->next_pay_date) ? date('d-m-Y', strtotime($service_row->next_pay_date)) : '...' ?></td>
                            <td><?= ((int)$service_row->pay_status === 1) ? 'Paid' : 'Not Paid' ?></td>
                            <td>
                                <a class="invoice-btn" onclick="get_service_invoice_n(<?= (int)$service_row->id ?>)">
                                    <i class="fa fa-file-text" aria-hidden="true"></i> Invoice
                                </a>
                            </td>
                        </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
            </div>

            <div role="tabpanel" class="tab-pane" id="paidProjectListTab">
                <table id="invoicesTable" class="col-md-12 table table-bordered" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Client Name</th>
                            <th>Date</th>
                            <th>Payment For</th>
                            <th>Payment Type</th>
                            <th>Payment Way</th>
                            <th>Payment Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invoice_data as $key => $row) { ?>
                        <tr>
                            <td><?= ($key + 1) ?></td>
                            <td><?= $row->title ?></td>
                            <td><?= $row->client_name ?></td>
                            <td><?= date('d-m-Y', strtotime($row->date)) ?></td>
                            <td>
                                <?php
                                    if ($row->payment_for == 1) {
                                        echo "Software Payment";
                                    } elseif ($row->payment_for == 2) {
                                        echo "Service Payment";
                                    }
                                ?>
                            </td>
                            <td>
                                <?php
                                    // 'installment=1; weekly=2; monthly=3; yearly=4;
                                    if ($row->payment_type == 1) {
                                        echo "Installment Payment";
                                    } elseif ($row->payment_type == 2) {
                                        echo "Weekly Payment";
                                    } elseif ($row->payment_type == 3) {
                                        echo "Monthly Payment";
                                    } elseif ($row->payment_type == 4) {
                                        echo "Yearly payment";
                                    }
                                ?>
                            </td>
                            <td><?= $row->payment_way ?></td>
                            <td><?= $row->payment_amount ?></td>
                            <td>
                                <a class="invoice-btn" onclick="get_invoice_n(<?= $row->id ?>)">
                                    <i class="fa fa-file-text" aria-hidden="true"></i> Invoice
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        const invoicesDt = $('#invoicesTable').DataTable({
            autoWidth: false
        });
        const paidClientDt = $('#paidServiceChargesTable').DataTable({
            autoWidth: false
        });
        invoicesDt.columns.adjust();
        paidClientDt.columns.adjust();

        $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
            if ($.fn.dataTable && $.fn.dataTable.tables) {
                $.fn.dataTable.tables({
                    visible: true,
                    api: true
                }).columns.adjust();
            }
        });
    });
</script>
<script>
    function get_invoice_n(params) {
        $.ajax({
            url: "<?= base_url('admin/project/get_invoice_n/')?>",
            type: "POST",
            data: {
                id: params
            },
            success: function(data) {


                var a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1000,height=800');
                a.document.write(data);
            }

        });
    }

    function get_service_invoice_n(params) {
        $.ajax({
            url: "<?= base_url('admin/project/get_service_invoice_n/')?>",
            type: "POST",
            data: {
                id: params
            },
            success: function(data) {
                var a = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1000,height=800');
                a.document.write(data);
            }
        });
    }
</script>
