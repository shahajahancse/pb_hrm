<?php
// dd($all_clients)
?>
<style>
.switch {
    position: relative;
    display: inline-block;
    width: 68px;
    height: 19px;
    margin: 7px;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #3C3C3C;
    -webkit-transition: .4s;
    transition: .4s;
    border-radius: 34px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 13px;
    width: 13px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
    border-radius: 50%;
}

input:checked+.slider {
    background-color: #0E6EB8;
}

input:focus+.slider {
    box-shadow: 0 0 1px #2196F3;
}

input:checked+.slider:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(47px);
}

/*------ ADDED CSS ---------*/
.slider:after {
    content: 'No';
    color: white;
    display: block;
    position: absolute;
    transform: translate(-50%, -50%);
    top: 50%;
    left: 50%;
    font-size: 10px;
    font-family: Verdana, sans-serif;
}

input:checked+.slider:after {
    content: 'Yes';
}

/*--------- END --------*/
</style>
<input type="hidden" name="projecttype" value=2>
<div style="display: flex;flex-direction: column;gap: 21px;">
<div class="row">
        <h5>Software Section</h5>
        <div class="col-md-2">
            <div class="inputBox">
                <input required type="number" name="software_Budget" id="software_Budget" value=0 onkeyup="setinstallmentdate()">
                <strong>Software Budget<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="inputBox">
                <select required name="duration_type" id="duration_type" class="col-md-12" style="width:100%; box-sizing:border-box;" onchange="updateDurationLabel(); calculateEndDate(); setinstallmentdate();">
                    <option value="">Select Duration</option>
                    <option value="1" selected>Monthly</option>
                    <option value="2">Yearly</option>
                </select>
                <strong>Duration type<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="inputBox">
                <input required type="number" name="duration_period" id="duration_period" value="0" min="0" placeholder="Enter period" oninput="calculateEndDate(); setinstallmentdate()" onchange="calculateEndDate(); setinstallmentdate()">
                <strong id="duration_period_label">Duration Period<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="inputBox">
                <input required type="number" name="instalment" id="instalment" value=1 onkeyup="setinstallmentdate()">
                <strong>Instalment<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="inputBox">
                <input required type="date" value="<?= date('Y-m-d') ?>" name="start_date" id="start_date">
                <strong>Start Date<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-2">
            <div class="inputBox">
                <input required="required" type="date" value="<?= date('Y-m-d') ?>" name="end_date" id="end_date"
                    onchange="getinstallmentfrom()">
                <strong>End Date<span style="color: red;">*</span></strong>
            </div>
        </div>
    </div>
    <div class="row">
        <h5>Installment Section</h5>
        <div id="installmentform" style="padding: 1px 22px;">
            <!-- <div class="col-md-6">
                <div class="inputBox">
                    <input required type="number" name="software_Budget">
                    <strong>Software Budget<span style="color: red;">*</span></strong>
                </div>
            </div> -->
        </div>
    </div>
    
    <div class="row">
        <h5>Hardware Section</h5>
        <div class="col-md-3">
            <div class="inputBox">
                <input required type="number" name="hardware_Budget" >
                <strong>Hardware Budget<span style="color: red;">*</span></strong>
            </div>
        </div>
        <div class="col-md-9">
            <div class="inputBox">
                <input required type="text" name="hardware_Summary">
                <strong>Hardware Summary<span style="color: red;">*</span></strong>
            </div>
        </div>
    </div>
    <div class="row">
        <h5 style="float: left;margin-right: 10px;">Free Service</h5>
        <label class="switch">
            <input type="checkbox" onchange="free_serviceEn(this)" name="free_serviceEnabled">
            <span class="slider"></span>
        </label>
        <div class="col-md-12" >
            <div class="row" id="free_service_section" style="padding: 6px;display: none;">
                <div class="col-md-4">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="date" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-01') ?>" name="free_service_start_date"
                                id="free_service_start_date">
                            <strong>Free Service Start Date<span style="color: red;">*</span></strong>
                        </div> 
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="date" value="<?= date('Y-m-d') ?>" name="free_service_end_date"
                                id="free_service_end_date">
                            <strong>Free Service End Date<span style="color: red;">*</span></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <h5 style="float: left;margin-right: 10px;">Service</h5>
        <label class="switch">
            <input type="checkbox" onchange="serviceEn(this)" name="serviceEnabled">
            <span class="slider"></span>
        </label>
        <div class="col-md-12" >
            <div class="row" id="service_section" style="padding: 6px;display: none;">
                <div class="col-md-2">
                    <div class="inputBox">
                        <select name="Service_type" id="Service_type" class="col-md-12">
                            <option>Select Service type</option>
                            <option value="1">Weekly</option>
                            <option value="2">Monthly</option>
                            <option value="3">Yarely</option>
                        </select>
                        <strong>Service type<b style="color: red;">*</b></strong>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="number" name="Service_duration" id="Service_duration">
                            <strong>Service  Duration<span style="color: red;">*</span></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="number" name="Service_amount" id="Service_amount">
                            <strong>Service Amount<span style="color: red;">*</span></strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="date" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-01') ?>" name="Service_start_Date"
                                id="Service_Increment_Date">
                            <strong>Service Start Date<span style="color: red;">*</span></strong>
                        </div> 
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inputBox">
                        <div class="inputBox">
                            <input type="date" value="<?= date('Y-m-d') ?>" name="Service_Increment_Date"
                                id="Service_Increment_Date">
                            <strong> End Date/ Next Increment Date<span style="color: red;">*</span></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="row">
        <h5>Security money </h5>
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-3">
                    <div class="inputBox">
                        <input type="number" name="security_money_amount">
                        <strong>Security Amount<span style="color: red;">*</span></strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inputBox">
                        <input type="number" name="security_bank_amount">
                        <strong>Bank Amount<span style="color: red;">*</span></strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inputBox">
                        <input type="date" name="security_money_expiry_date">
                        <strong>Expiry Date<span style="color: red;">*</span></strong>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="inputBox">
                        <input type="text" name="security_money_assigned_person">
                        <strong>Assigned Person<span style="color: red;">*</span></strong>
                    </div>
                </div>
                
              
            </div>
        </div>
    </div>
    <div class="row">
        <h5>Agreement File </h5>
        <div class="col-md-12">
            <div class="inputBox">
                <input type="file" style="height: 37px;" name="agreement_file">
            </div>
        </div>
    </div>
     <div class="row">
        <h5>Joint venture (JV)</h5>
        <div class="col-md-12">
            <div class="inputBox">
                <input required type="text" style="height: 85px;" name="jv_description">
                <strong>jv</strong>
            </div>
        </div>
    </div>
    <div class="row">
        <h5>Description</h5>
        <div class="col-md-12">
            <div class="inputBox">
                <input required type="text" style="height: 85px;" name="description">
                <strong>Project Description<span style="color: red;">*</span></strong>
            </div>
        </div>
    </div>
</div>
<div class="col-md-12" style="margin-top: 16px;" style="padding: 0;">
    <button type="submit" class="btn btn-primary" style="float: right;"> <i class="fa fa-check-square-o"></i>
        <?php echo $this->lang->line('xin_save');?> </button>
</div>
<div id="loading" style="visibility: hidden; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; justify-content: center; align-items: center;">
    <div style="color: white; font-size: 20px;">Loading...</div>
</div>
<script>
    setinstallmentdate()
</script>
<script>
// Update duration period label based on duration type
(function() {
    const durationTypeEl = document.getElementById('duration_type');
    const startDateEl = document.getElementById('start_date');
    const durationPeriodEl = document.getElementById('duration_period');

    if (!durationTypeEl || !startDateEl || !durationPeriodEl) {
        return;
    }

    durationTypeEl.addEventListener('change', function() {
        updateDurationLabel();
        setinstallmentdate();
    });

    startDateEl.addEventListener('change', setinstallmentdate);
    startDateEl.addEventListener('input', setinstallmentdate);
    durationPeriodEl.addEventListener('change', setinstallmentdate);
    durationPeriodEl.addEventListener('input', setinstallmentdate);
    const instalmentEl = document.getElementById('instalment');
    if (instalmentEl) {
        instalmentEl.addEventListener('change', setinstallmentdate);
        instalmentEl.addEventListener('input', setinstallmentdate);
    }

    updateDurationLabel();
})();

function updateDurationLabel() {
    const durationType = document.getElementById('duration_type').value;
    const label = document.getElementById('duration_period_label');
    
    if (durationType === '1') {
        label.innerHTML = 'Duration Period (Months)<span style="color: red;">*</span>';
    } else if (durationType === '2') {
        label.innerHTML = 'Duration Period (Years)<span style="color: red;">*</span>';
    } else {
        label.innerHTML = 'Duration Period<span style="color: red;">*</span>';
    }
}

function setinstallmentdate() {
    calculateEndDate();
    updateInstallmentSection();
}

function calculateEndDate() {
    const startDateInput = document.getElementById('start_date').value;
    const durationType = document.getElementById('duration_type').value;
    const durationPeriod = parseInt(document.getElementById('duration_period').value) || 0;
    const endDateInput = document.getElementById('end_date');
    
    if (!startDateInput || !durationType || durationPeriod === 0) {
        return;
    }
    
    const startDate = new Date(startDateInput + 'T00:00:00');
    let endDate = new Date(startDate);
    
    if (durationType === '1') {
        endDate = addMonths(endDate, durationPeriod);
    } else if (durationType === '2') {
        endDate = addYears(endDate, durationPeriod);
    }
    
    const year = endDate.getFullYear();
    const month = String(endDate.getMonth() + 1).padStart(2, '0');
    const day = String(endDate.getDate()).padStart(2, '0');
    
    endDateInput.value = `${year}-${month}-${day}`;
}

function updateInstallmentSection() {
    const instalment = parseInt(document.getElementById('instalment').value, 10) || 0;
    const startDateInput = document.getElementById('start_date').value;
    const durationType = document.getElementById('duration_type').value;
    const durationPeriod = parseInt(document.getElementById('duration_period').value, 10) || 0;
    const startDate = startDateInput ? new Date(startDateInput + 'T00:00:00') : null;
    const installmentForm = document.getElementById('installmentform');

    if (!installmentForm) {
        return;
    }

    installmentForm.innerHTML = '';

    if (!startDate || instalment <= 0) {
        return;
    }

    let endDate = new Date(startDate);
    if (durationType === '1') {
        endDate = addMonths(endDate, durationPeriod);
    } else if (durationType === '2') {
        endDate = addYears(endDate, durationPeriod);
    }

    const softwareBudget = parseFloat(document.getElementById('software_Budget').value) || 0;
    const totalDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
    const daysPerInstallment = instalment > 0 ? Math.ceil(totalDays / instalment) : 0;
    const percentPerInstallment = instalment > 0 ? (100 / instalment).toFixed(2) : 0;
    const feePerInstallment = instalment > 0 ? Math.ceil(softwareBudget / instalment) : 0;

    for (let i = 0; i < instalment; i++) {
        const installmentDate = new Date(startDate);
        installmentDate.setDate(installmentDate.getDate() + (i * daysPerInstallment));
        const value = formatDate(installmentDate);
        const installmentRow = document.createElement('div');
        installmentRow.className = 'row';
        installmentRow.style = 'box-shadow: 0px 0px 2px 3px #b0b0b0; padding: 11px; margin: 7px;';
        installmentRow.innerHTML =
            '<h5>' + numberToWords(i + 1) + ' Installment</h5>' +
            '<div class="col-md-3"><div class="inputBox"><input required type="date" class="installment_date" name="installment_dates[]" value="' + value + '"><strong>Installment Date<span style="color: red;">*</span></strong></div></div>' +
            '<div class="col-md-3"><div class="inputBox"><input required type="number" class="installment_percent" name="installment_percent[]" max="100" value="' + percentPerInstallment + '"><strong>Installment Percent % <span style="color: red;">*</span></strong></div></div>' +
            '<div class="col-md-3"><div class="inputBox"><input required type="number" class="installment_fee" name="installment_fee[]" value="' + feePerInstallment + '"><strong>Installment Fee<span style="color: red;">*</span></strong></div><input type="hidden" name="installment_status[]" value="0"></div>' +
            '<div class="col-md-3"><div class="inputBox"><textarea class="installment_description" name="installment_description[]" style="width: 248px; height: 33px;" placeholder="Enter Description"></textarea></div></div>';
        installmentForm.appendChild(installmentRow);
    }
}

function numberToWords(number) {
    const units = ['Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const teens = ['Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['Ten', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    function convertBelowHundred(num) {
        if (num < 10) {
            return units[num];
        } else if (num < 20) {
            return teens[num - 11];
        }
        const tenDigit = Math.floor(num / 10);
        const unitDigit = num % 10;
        return tens[tenDigit - 1] + (unitDigit !== 0 ? '-' + units[unitDigit] : '');
    }

    if (number < 10) {
        return units[number];
    } else if (number < 100) {
        return convertBelowHundred(number);
    } else if (number < 1000) {
        const hundredDigit = Math.floor(number / 100);
        const remainingDigits = number % 100;
        return units[hundredDigit] + ' Hundred' + (remainingDigits !== 0 ? ' and ' + convertBelowHundred(remainingDigits) : '');
    }
    return String(number);
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return year + '-' + month + '-' + day;
}

function addDays(date, days) {
    const result = new Date(date.getTime());
    result.setDate(result.getDate() + days);
    return result;
}

function addMonths(date, months) {
    const result = new Date(date.getTime());
    const day = result.getDate();
    result.setDate(1);
    result.setMonth(result.getMonth() + months);
    const daysInTargetMonth = new Date(result.getFullYear(), result.getMonth() + 1, 0).getDate();
    result.setDate(Math.min(day, daysInTargetMonth));
    return result;
}

function addYears(date, years) {
    const result = new Date(date.getTime());
    const month = result.getMonth();
    const day = result.getDate();
    result.setFullYear(result.getFullYear() + years, month, 1);
    const daysInTargetMonth = new Date(result.getFullYear(), result.getMonth() + 1, 0).getDate();
    result.setDate(Math.min(day, daysInTargetMonth));
    return result;
}
</script>
<script>
function free_serviceEn(element) {
    if (element.checked) {
        console.log("Checkbox is checked");
        $('#free_service_section').animate({
            opacity: 1,
            height: 'show'
        }, function() {
            $('#free_service_section').css('display', 'block');
        });
        $('#free_service_start_date').attr('required', true);
        $('#free_service_end_date').attr('required', true);
    } else {
        $('#free_service_section').animate({
            opacity: 0,
            height: 'hide'
        }, function() {
            $('#free_service_section').css('display', 'none');
        });
        $('#free_service_start_date').removeAttr('required');
        $('#free_service_end_date').removeAttr('required');
    }
}
</script>
<script>
function serviceEn(element) {
    if (element.checked) {
        console.log("Checkbox is checked");
        $('#service_section').animate({
            opacity: 1,
            height: 'show'
        }, function() {
            $('#service_section').css('display', 'block');
        });
        $('#Service_type').attr('required', true);
        $('#Service_amount').attr('required', true);
        $('#Service_Increment_Date').attr('required', true);
    } else {
        $('#service_section').animate({
            opacity: 0,
            height: 'hide'
        }, function() {
            $('#service_section').css('display', 'none');
        });
        $('#Service_type').removeAttr('required');
        $('#Service_amount').removeAttr('required');
        $('#Service_Increment_Date').removeAttr('required');
    }
}
</script>