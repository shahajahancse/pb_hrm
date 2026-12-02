/**
 * Snack Report Javascript Helpers
 * Handles report generation requests, validation, and popups
 */

function get_checked_emp_ids() {
    var checkboxes = document.getElementsByName('select_emp_id[]');
    var vals = [];
    if (checkboxes && checkboxes.length > 0) {
        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                vals.push(checkboxes[i].value);
            }
        }
    }
    return vals.join(',');
}

function is_all_employees_checked() {
    var checkboxes = document.getElementsByName('select_emp_id[]');
    if (!checkboxes || checkboxes.length === 0) return 1;
    var selectAll = document.getElementById('select_all');
    if (selectAll && selectAll.checked) return 1;
    for (var i = 0; i < checkboxes.length; i++) {
        if (!checkboxes[i].checked) {
            return 0;
        }
    }
    return 1;
}

function show_snack_loader() {
    var loader = document.getElementById("loading");
    if (loader) {
        loader.style.visibility = "visible";
    }
}

function hide_snack_loader() {
    var loader = document.getElementById("loading");
    if (loader) {
        loader.style.visibility = "hidden";
    }
}

function open_report_window(resp) {
    hide_snack_loader();
    var win = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
    if (win) {
        win.document.open();
        win.document.write(resp);
        win.document.close();
    } else {
        alert("Popup blocked! Please allow popups for this site to view the report.");
    }
}

/**
 * 1. Daily Reports & Continue Date-wise Report
 * status: 1 = Active Snack, 5 = Inactive Snack, 3 = Continue Report
 */
function snack_perday(status) {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }

    if (status == 1 || status == 5) {
        second_date = first_date;
        var sql = get_checked_emp_ids();
        if (!sql) {
            alert('Please select at least one employee from the list');
            return;
        }
    } else if (status == 3) {
        if (!second_date) {
            alert('Please select Second Date for Continue Report');
            return;
        }
        var sql = get_checked_emp_ids();
    }

    var is_all = is_all_employees_checked();

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date) + 
                 "&second_date=" + encodeURIComponent(second_date) + 
                 "&sql=" + encodeURIComponent(sql || '') + 
                 "&is_all=" + encodeURIComponent(is_all) + 
                 "&status=" + encodeURIComponent(status);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_reports";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 2. Daily Snack Summary
 */
function snack_daily_summary() {
    var first_date_el = document.getElementById('process_date');
    var first_date = first_date_el ? first_date_el.value : '';

    if (!first_date) {
        alert('Please select Date');
        return;
    }

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date);
    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_daily_summary";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 3. Employee Snack Card (Jobcard)
 */
function snack_jobcard() {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }
    if (!second_date) {
        alert('Please select Second Date');
        return;
    }

    var sql = get_checked_emp_ids();
    if (!sql) {
        alert('Please select at least one employee from the list to generate Snack Card');
        return;
    }

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date) + 
                 "&second_date=" + encodeURIComponent(second_date) + 
                 "&sql=" + encodeURIComponent(sql);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_jobcard";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 4. Employee Snack Summary (r=1) & Guest Snack Report (r=2)
 */
function snack_conemp(r) {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }
    if (!second_date) {
        alert('Please select Second Date');
        return;
    }

    var sql = '';
    if (r == 1) {
        sql = get_checked_emp_ids();
        if (!sql) {
            alert('Please select at least one employee from the list');
            return;
        }
    }

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date) + 
                 "&second_date=" + encodeURIComponent(second_date) + 
                 "&sql=" + encodeURIComponent(sql) + 
                 "&status=" + encodeURIComponent(r);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_conemp";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 5. Vendor Snack Meal Report
 */
function snack_vendor_meal_report() {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }
    if (!second_date) {
        alert('Please select Second Date');
        return;
    }

    show_snack_loader();

    var params = "from_date=" + encodeURIComponent(first_date) + 
                 "&to_date=" + encodeURIComponent(second_date);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/print_vendor_snack_data";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 6. Vendor Payment & Due Report
 */
function snack_vendor_payment_report() {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }
    if (!second_date) {
        alert('Please select Second Date');
        return;
    }

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date) + 
                 "&second_date=" + encodeURIComponent(second_date);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_vendor_payment_report";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}

/**
 * 7. Snack Consumption & Extra Meal Analysis Report
 */
function snack_extra_analysis() {
    var first_date_el = document.getElementById('process_date');
    var second_date_el = document.getElementById('second_date');

    var first_date = first_date_el ? first_date_el.value : '';
    var second_date = second_date_el ? second_date_el.value : '';

    if (!first_date) {
        alert('Please select First Date');
        return;
    }
    if (!second_date) {
        second_date = first_date;
    }

    show_snack_loader();

    var params = "first_date=" + encodeURIComponent(first_date) + 
                 "&second_date=" + encodeURIComponent(second_date);

    var targetUrl = (typeof baseUrl !== 'undefined' ? baseUrl : (typeof base_url !== 'undefined' ? base_url : '/')) + "admin/snack_curd/snack_extra_analysis";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", targetUrl, true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded;charset=utf-8");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4) {
            open_report_window(xhr.responseText);
        }
    };
    xhr.send(params);
}
