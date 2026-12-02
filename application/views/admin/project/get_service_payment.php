<style>
    :root {
        --primary-color: #3b82f6;
        --primary-hover: #2563eb;
        --danger-color: #ef4444;
        --danger-light: #fee2e2;
        --success-color: #10b981;
        --bg-light: #f9fafb;
        --border-color: #e5e7eb;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        box-sizing: border-box;
    }

    .container-payment {
        background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
        padding: 0px 0;
        min-height: 100vh;
    }

    .section-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .section-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .section-header p {
        color: var(--text-secondary);
        font-size: 14px;
        margin: 0;
    }

    .listprimari {
        border: 1px solid var(--primary-color);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
        width: 100%;
        display: inline-block;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        transition: var(--transition);
    }

    .listprimari:hover {
        border-color: var(--primary-hover);
        box-shadow: var(--shadow-md);
    }

    .column {
        border-radius: 0px;
        background-color: #ffffff;
        padding: 0;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        transition: var(--transition);
        height: fit-content;
    }

    .column:hover {
        box-shadow: var(--shadow-lg);
        border-color: var(--primary-color);
    }

    .column-header {
        width: 100%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        display: block;
        text-align: center;
        font-size: 16px;
        padding: 16px;
        color: white;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .list-container {
        list-style: none;
        padding: 16px;
        overflow: auto;
        max-height: 500px;
        background: #ffffff;
    }

    .list-container::-webkit-scrollbar {
        width: 6px;
    }

    .list-container::-webkit-scrollbar-track {
        background: var(--bg-light);
    }

    .list-container::-webkit-scrollbar-thumb {
        background: var(--border-color);
        border-radius: 3px;
    }

    .list-container::-webkit-scrollbar-thumb:hover {
        background: var(--text-secondary);
    }

    .listdanger {
        border: 1px solid var(--danger-color);
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 12px;
        color: var(--text-primary);
        width: 100%;
        display: block;
        cursor: pointer;
        background: var(--danger-light);
        transition: var(--transition);
        font-size: 13px;
    }

    .listdanger:hover {
        background: #fecaca;
        border-color: #dc2626;
        transform: translateX(4px);
        box-shadow: var(--shadow-md);
    }

    .listdanger.active {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        box-shadow: var(--shadow-md);
    }

    .listdanger span {
        display: block;
        margin-bottom: 6px;
    }

    .listdanger span:last-child {
        margin-bottom: 0;
    }

    .listdanger b {
        color: var(--danger-color);
        font-weight: 600;
    }

    .ulclasss {
        padding: 0;
        overflow: auto;
    }

    .inputBox {
        position: relative;
        width: 100%;
        margin-bottom: 0;
    }

    .inputBox input,
    .inputBox select {
        padding: 10px 14px;
        outline: none;
        background: #ffffff;
        border-radius: 8px;
        color: var(--text-primary);
        border: 1.5px solid var(--border-color);
        font-size: 13px;
        width: 100%;
        transition: var(--transition);
        font-family: inherit;
    }

    .inputBox input:focus,
    .inputBox select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .inputBox input:hover:not(:focus),
    .inputBox select:hover:not(:focus) {
        border-color: #bfdbfe;
    }

    .inputBox input[readonly] {
        background-color: #f3f4f6;
        cursor: not-allowed;
        color: var(--text-secondary);
    }

    .inputBox strong {
        font-size: 12px;
        padding: 2px 6px;
        margin: -9px 0 0 12px;
        border-radius: 4px;
        background: #ffffff;
        letter-spacing: 0.3px;
        position: absolute;
        top: 0;
        font-weight: 600;
        color: var(--text-primary);
    }

    .inputBox strong b {
        color: var(--danger-color);
    }

    .payment-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 28px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .alert-warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
        display: none;
        animation: slideIn 0.3s ease-out;
    }

    .alert-warning h5 {
        margin: 0 0 8px 0;
        color: #92400e;
        font-size: 14px;
        font-weight: 600;
    }

    .alert-warning p {
        margin: 0;
        color: #b45309;
        font-size: 13px;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 8px;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .checkbox-wrapper label {
        margin: 0;
        cursor: pointer;
        color: var(--text-secondary);
        font-size: 13px;
    }

    .button-group {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 16px;
        border-top: 1px solid var(--border-color);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .empty-state {
        text-align: center;
        padding: 32px 16px;
        color: var(--text-secondary);
        font-size: 14px;
    }

    .installment-section {
        display: none;
        padding: 0px 0px;
        background: #ffffff;
        border-radius: 0px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-lg);
        animation: fadeIn 0.3s ease-out;
        height: fit-content;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        width: 4px;
        height: 20px;
        background: var(--primary-color);
        border-radius: 2px;
    }

    .due-section {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border-left: 4px solid var(--danger-color);
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: none;
    }

    .due-section h5 {
        margin: 0 0 12px 0;
        color: #991b1b;
        font-weight: 600;
        font-size: 14px;
    }

    .due-section p {
        margin: 0;
        color: #7c2d12;
        font-size: 13px;
    }

    .payment-placeholder {
        width: 100%;
        background: #ffffff;
        border: 1px dashed #93c5fd;
        border-radius: 8px;
        padding: 28px;
        text-align: center;
        color: var(--text-secondary);
        box-shadow: var(--shadow-sm);
    }

    .payment-placeholder h4 {
        margin: 0 0 8px 0;
        color: var(--text-primary);
        font-size: 18px;
        font-weight: 700;
    }

    .payment-placeholder p {
        margin: 0;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .column {
            height: auto;
        }

        .main-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container-payment">
    <div class="container">
        <div class="section-header">
            <h2>Service Payment Management</h2>
            <p> Manage your service installment efficiently and ensure accurate billing. </p>
        </div>

        <div class="main-grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 10px;">
            <!-- Service Selection Card -->
            <div class="column" style="width: 400px;">
                <span class="column-header">📋 Unpaid Service </span>
                <ul class="list-container">
                    <?php if (count($soft_payment_data) > 0) {
                        foreach ($soft_payment_data as $key => $value) { ?>
                    <?php
                        $project_id = '';
                        if (isset($value->project_id) && $value->project_id) {
                            $project_id = (int)$value->project_id;
                        } elseif (isset($value->project_ids) && $value->project_ids) {
                            $project_id = (int)$value->project_ids;
                        }
                        $client_id = '';
                        if (isset($value->clint_id) && $value->clint_id) {
                            $client_id = (int)$value->clint_id;
                        } elseif (isset($value->client_id) && $value->client_id) {
                            $client_id = (int)$value->client_id;
                        }
                    ?>
                    <li class="listdanger" onclick="get_instdata('<?= $project_id ?>', '<?= $client_id ?>', this)">
                        <span><b>Client Name:</b> <?= isset($value->client_name) ? $value->client_name : 'N/A' ?></span>
                        <span><b>Project Name:</b> <?= isset($value->title) ? $value->title : 'N/A' ?></span>
                        <span><b>Payment Month:</b>
                        <?php
                            echo $value->pay_month ? $value->pay_month : 'No Date Set';
                        ?>
                        </span>
                        <span><b>Amount:</b> <?= isset($value->amount) ? $value->amount : '0.00' ?></span>
                    </li>
                    <?php  }
                    } else { ?>
                    <div class="empty-state">
                        <p>✨ No unpaid services at the moment</p>
                    </div>
                    <?php } ?>
                </ul>
            </div>

            <!-- Installment Section -->
            <div class="payment-placeholder" id="payment_placeholder" style="width: 640px;">
                <h4>Select an Unpaid Service</h4>
                <p>Click a service from the left list to load client-wise payment details.</p>
            </div>
            <div class="installment-section" id="installment_section" style="width: 640px;">
                <h3 class="section-title">Payment Details</h3>

                <div class="due-section" id="deusectionenable">
                    <h5>⚠️ Final Payment Notice</h5>
                    <p>This is the last installment. Please ensure you receive the complete payment.</p>
                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="ifpaymentin" checked>
                        <label for="ifpaymentin">I confirm this payment will complete the service contract</label>
                    </div>
                </div>

                <form id="payment_in_form" class="payment-form">
                    <input type="hidden" name="project_id" id="project_id">
                    <input type="hidden" name="client_id" id="client_id">
                    <input type="hidden" name="number" id="number">
                    <input type="hidden" name="record_source" id="record_source" value="project_account">
                    <input type="hidden" name="service_charge_id" id="service_charge_id">
                    <input type="hidden" name="service_start_date" id="service_start_date">
                    <input type="hidden" name="service_next_pay_date" id="service_next_pay_date">
                    <input type="hidden" name="received_date" value="<?= date('Y-m-d') ?>">

                    <div class="form-row">
                        <div class="inputBox" id="field_client_name">
                            <strong>Client Name <b>*</b></strong>
                            <input type="text" id="client_name" readonly>
                        </div>
                        <div class="inputBox" id="field_project_name">
                            <strong>Project Name <b>*</b></strong>
                            <input type="text" name="project_name" id="title" readonly>
                        </div>
                        <div class="inputBox" id="field_installment_date">
                            <strong>Installment Date <b>*</b></strong>
                            <input type="date" id="installment_date" value="<?= date('Y-m-d')?>" name="installment_date">
                        </div>
                        <div class="inputBox" id="field_total_budget">
                            <strong>Total Budget <b>*</b></strong>
                            <input type="number" id="total_budget" name="total_budget" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="inputBox" id="field_payment_received">
                            <strong>Payment Received <b>*</b></strong>
                            <input type="number" name="payment_received" id="payment_received" readonly>
                        </div>
                        <div class="inputBox" id="field_remaining_payment">
                            <strong>Remaining Payment <b>*</b></strong>
                            <input type="number" name="remaining_payment" id="remaining_payment" readonly>
                        </div>
                        <div class="inputBox" id="field_today_paymentt">
                            <strong id="today_payment_labell">Charge Amount <b>*</b></strong>
                            <input type="number" name="today_due_amount" id="today_due_amount" readonly value="0.00">
                        </div>
                        <div class="inputBox" id="field_today_payment">
                            <strong id="today_payment_label">Today Payment <b>*</b></strong>
                            <input type="number" name="today_payment" onkeyup="showPaymentValue()" id="today_payment" required>
                        </div>

                        <div class="inputBox" id="field_service_type">
                            <strong>Service Type <b>*</b></strong>
                            <select name="service_type" id="service_type">
                                <option value="">Select Service Type</option>
                                <!-- <option value="1">Weekly</option> -->
                                <option value="2">Monthly</option>
                                <option value="3">Yearly</option>
                            </select>
                        </div>
                        <div class="inputBox" id="field_latest_remaining_payment">
                            <strong>Latest Remaining Payment <b>*</b></strong>
                            <input type="number" name="latest_remaining_payment" id="latest_remaining_payment" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="inputBox" id="field_payment_way">
                            <strong>Payment Way <b>*</b></strong>
                            <input type="text" id="payment_way" name="payment_way" required placeholder="e.g., Bank Transfer, Cash">
                        </div>
                        <div class="inputBox" id="field_invoice_no">
                            <strong>Invoice Number <b>*</b></strong>
                            <input type="text" name="invoice_no" id="invoice_no" required placeholder="Enter Client Invoice Number">
                        </div>
                        <div class="inputBox" id="field_installment_no">
                            <strong>Installment No. <b>*</b></strong>
                            <input type="number" name="installment_no" id="installment_no" readonly>
                        </div>
                        <div class="inputBox" id="field_next_installment_date">
                            <strong>Next Payment Date <b>*</b></strong>
                            <input type="date" name="next_installment_date" id="next_installment_date" required>
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="submit" class="btn-primary">💾 Process Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function toggleServiceChargeFields(isServiceCharge) {
    const serviceOnlyHiddenFields = [
        '#field_installment_date',
        '#field_total_budget',
        '#field_payment_received',
        '#field_remaining_payment',
        '#field_latest_remaining_payment',
        '#field_payment_way',
        '#field_installment_no'
    ];

    serviceOnlyHiddenFields.forEach(function(selector) {
        $(selector).toggle(!isServiceCharge);
    });

    $('#field_service_type').toggle(isServiceCharge);
    $('#service_type').prop('required', isServiceCharge);
    $('#payment_way').prop('required', !isServiceCharge);
    $('#today_payment_label').html((isServiceCharge ? 'Amount' : 'Today Payment') + ' <b>*</b>');
    // $('#today_payment_label').html((isServiceCharge ? 'Charge Amount' : 'Today Payment') + ' <b>*</b>');
}

function handleProjectNameEditMode(recordSource, titleValue) {
    const isServiceCharge = recordSource === 'client_service_charge';
    const hasProjectName = String(titleValue || '').trim() !== '';

    if (isServiceCharge && !hasProjectName) {
        $('#title').val('');
        $('#title').prop('readonly', false);
        $('#title').prop('required', true);
        $('#title').attr('placeholder', 'Enter project name');
    } else {
        $('#title').prop('readonly', true);
        $('#title').prop('required', false);
        $('#title').attr('placeholder', '');
    }
}

function parseYmdToDate(ymd) {
    if (!ymd || typeof ymd !== 'string' || ymd.indexOf('-') === -1) {
        return null;
    }
    const parts = ymd.split('-').map(Number);
    if (parts.length !== 3 || !parts[0] || !parts[1] || !parts[2]) {
        return null;
    }
    return new Date(parts[0], parts[1] - 1, parts[2]);
}

function formatDateYmd(dateObj) {
    if (!(dateObj instanceof Date) || isNaN(dateObj)) {
        return '';
    }
    const y = dateObj.getFullYear();
    const m = String(dateObj.getMonth() + 1).padStart(2, '0');
    const d = String(dateObj.getDate()).padStart(2, '0');
    return y + '-' + m + '-' + d;
}

function updateNextInstallmentByServiceType() {
    const recordSource = $('#record_source').val() || 'project_account';
    if (recordSource !== 'client_service_charge') {
        return;
    }

    const installmentDate = $('#installment_date').val();
    const serviceType = $('#service_type').val();
    const baseDate = parseYmdToDate(installmentDate);

    if (!baseDate) {
        return;
    }

    let nextDate = new Date(baseDate.getTime());
    if (serviceType === '1') {
        nextDate.setDate(nextDate.getDate() + 7);
    } else if (serviceType === '2') {
        nextDate.setMonth(nextDate.getMonth() + 1);
    } else if (serviceType === '3') {
        nextDate.setFullYear(nextDate.getFullYear() + 1);
    } else {
        return;
    }

    const nextYmd = formatDateYmd(nextDate);
    $('#next_installment_date').val(nextYmd);
    $('#service_start_date').val(installmentDate);
    $('#service_next_pay_date').val(nextYmd);
}

function get_instdata(project_id, client_id, element) {
    if (!project_id && !client_id) {
        alert('Project and client information are missing for this row.');
        return;
    }

    $('.listdanger').removeClass('active');
    if (element) {
        $(element).addClass('active');
    }

    $.ajax({
        url: '<?php echo base_url('admin/project/get_instalment_data/');?>',
        type: 'POST',
        data: {
            project_id: project_id,
            client_id: client_id
        },
        success: function(data) {
            let parsedData;
            try {
                parsedData = JSON.parse(data);
            } catch (err) {
                console.error('Failed to parse response:', err, data);
                alert('Unable to load payment details. Invalid server response.');
                return;
            }

            if (!parsedData || parsedData.status === false) {
                alert((parsedData && parsedData.message) ? parsedData.message : 'Payment details were not found for this project/client.');
                return;
            }

            const pay_data = parsedData.service_charge_data;
            if (!pay_data) {
                alert('Payment details are unavailable for this selection.');
                return;
            }

            const recordSource = parsedData.source || 'project_account';
            const formattedDate = pay_data.next_installment_date ? String(pay_data.next_installment_date).substring(0, 10) : '';
            const clientNum = parsedData.client_id || pay_data.clint_id || client_id || '';
            const remainingPayment = parseFloat(pay_data.Remaining_Payment) || 0;
            const paymentReceived = parseFloat(pay_data.Payment_Received) || 0;

            $('#project_id').val(parsedData.project_id || '');
            $('#number').val(parsedData.number || 0);
            $('#client_name').val(pay_data.client_name || '');
            $('#title').val(pay_data.title || '');
            handleProjectNameEditMode(recordSource, pay_data.title || '');
            $('#installment_date').val(formattedDate);
            $('#client_id').val(clientNum);
            $('#total_budget').val(pay_data.software_budget || 0);
            $('#payment_received').val(paymentReceived);
            $('#remaining_payment').val(remainingPayment);
            $('#today_due_amount').val(remainingPayment);
            $('#today_payment').val(0);
            $('#today_payment').attr('max', remainingPayment);
            $('#latest_remaining_payment').val(remainingPayment);

            // Populate next installment date from backend response
            $('#next_installment_date').val(pay_data.next_pay_date);

            $('#record_source').val(recordSource);
            $('#service_charge_id').val(parsedData.service_charge_id || '');
            $('#service_type').val(pay_data.service_type || '');
            $('#service_start_date').val(pay_data.start_date || '');
            $('#service_next_pay_date').val(pay_data.next_pay_date || '');
            toggleServiceChargeFields(recordSource === 'client_service_charge');

            let intValue = parseInt(parsedData.number, 10);
            if (isNaN(intValue)) {
                intValue = 0;
            }
            $('#installment_no').val(intValue + 1);

            if (recordSource === 'project_account' && pay_data.soft_total_installment && (parseInt(pay_data.soft_total_installment, 10) <= intValue + 1)) {
                $('#deusectionenable').css('display', 'block');
                $('#ifpaymentin').prop('checked', false);
            } else {
                $('#deusectionenable').css('display', 'none');
            }

            if (recordSource === 'client_service_charge') {
                $('#installment_no').val(1);
                $('#today_payment').removeAttr('max');
                $('#service_start_date').val(formattedDate);
                // updateNextInstallmentByServiceType();
            }

            $('#payment_placeholder').hide();
            $('#installment_section').show();
        },
        error: function(xhr, status, error) {
            console.error('Error loading installment data:', error);
            alert('Error loading payment details. Please try again.');
        }
    });
}

function showPaymentValue() {
    const paymentAmount = parseFloat(document.getElementById("today_payment").value) || 0;
    const remainingPayment = parseFloat($('#remaining_payment').val()) || 0;
    const deu = remainingPayment - paymentAmount;
    $('#latest_remaining_payment').val(Math.max(0, deu));
}

$(document).ready(function() {
    $('#installment_section').hide();
    $('#payment_placeholder').show();
    $('#record_source').val('project_account');
    toggleServiceChargeFields(false);

    $('#service_type').on('change', function() {
        updateNextInstallmentByServiceType();
    });
    $('#installment_date').on('change', function() {
        updateNextInstallmentByServiceType();
    });

    $('#payment_in_form').submit(function(event) {
        event.preventDefault();

        const recordSource = $('#record_source').val() || 'project_account';
        if (recordSource === 'client_service_charge') {
            updateNextInstallmentByServiceType();
            $('#service_start_date').val($('#installment_date').val());
            $('#service_next_pay_date').val($('#next_installment_date').val());

            const amount = parseFloat($('#today_payment').val()) || 0;
            const serviceType = $('#service_type').val();
            if (!$('#client_id').val()) {
                alert('Client is required.');
                return false;
            }
            if (!$('#title').val().trim()) {
                alert('Project name is required.');
                return false;
            }
            if (!['1', '2', '3'].includes(serviceType)) {
                alert('Service type is required.');
                return false;
            }
            if (amount <= 0) {
                alert('Amount must be greater than 0.');
                return false;
            }
            if (!$('#next_installment_date').val()) {
                alert('Next installment date is required.');
                return false;
            }
            if (!$('#invoice_no').val().trim()) {
                alert('Invoice number is required.');
                return false;
            }
        } else {
            if (!$('#project_id').val() || !$('#client_id').val()) {
                alert('Please select an unpaid project first.');
                return false;
            }

            const remainingPayment = parseFloat($('#latest_remaining_payment').val()) || 0;
            const isChecked = $('#ifpaymentin').is(':checked');

            // Validation for last payment
            if (!isChecked && remainingPayment !== 0) {
                alert('⚠️ Please confirm that this payment completes the project contract, or this will be settled as due.');
                return false;
            }
            if (!$('#invoice_no').val().trim()) {
                alert('Invoice number is required.');
                return false;
            }
        }

        const formData = $(this).serialize();

        $.ajax({
            url: '<?php echo base_url('admin/project/payment_in_form/');?>',
            type: 'POST',
            data: formData,
            success: function(response) {
                const url = '<?php echo base_url('admin/project/get_payment_page');?>';
                showSuccessAlert(response, url);
            },
            error: function(xhr, status, error) {
                console.error('Error processing payment:', error);
                alert('Error processing payment. Please try again.');
            }
        });
    });
});
</script>
