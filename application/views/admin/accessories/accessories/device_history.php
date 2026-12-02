<style>
    .hist-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .08);
        padding: 24px;
    }

    .hist-filters {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .hist-filters select,
    .hist-filters input {
        padding: 8px 12px;
        border: 1px solid #dde1f0;
        border-radius: 8px;
        font-size: 13px;
        background: #fafbff;
        min-width: 200px;
        transition: border-color .2s, box-shadow .2s;
    }

    .hist-filters select:focus,
    .hist-filters input:focus {
        outline: none;
        border-color: #5c7cfa;
        box-shadow: 0 0 0 3px rgba(92, 124, 250, .15);
    }

    .badge-assigned {
        background: #d4edda;
        color: #155724;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-returned {
        background: #fff3cd;
        color: #856404;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .days-chip {
        background: #e8eaf6;
        color: #3949ab;
        padding: 2px 9px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead th {
        background: #f5f7ff;
        color: #555;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 10px 12px;
        text-align: left;
        border-bottom: 2px solid #e8eaf0;
    }

    tbody td {
        padding: 10px 12px;
        font-size: 13px;
        color: #333;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #fafbff;
    }

    .spinner-wrap {
        text-align: center;
        padding: 40px;
        color: #aaa;
    }

    .spinner2 {
        display: inline-block;
        width: 24px;
        height: 24px;
        border: 3px solid #e0e0e0;
        border-top-color: #5c7cfa;
        border-radius: 50%;
        animation: spin .6s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .empty-row td {
        text-align: center;
        color: #bbb;
        padding: 40px;
    }
</style>

<div class="hist-card">
    <h4 style="margin:0 0 16px;font-size:16px;font-weight:700;color:#222;">📋 Device Usage History</h4>

    <div class="hist-filters">
        <select id="h_cat_id">
            <option value="">All Categories</option>
            <?php
            $categories = $this->db->where('status', 1)->get('product_accessory_categories')->result();
            foreach ($categories as $c) { ?>
                <option value="<?= $c->id ?>">
                    <?= $c->cat_name ?>
                </option>
            <?php } ?>
        </select>

        <select id="h_device_id" disabled>
            <option value="">— Select a device —</option>
        </select>

        <input type="date" id="h_date_from" placeholder="From date">
        <input type="date" id="h_date_to" placeholder="To date">

        <button onclick="loadHistory()"
            style="padding:8px 20px;background:#5c7cfa;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">🔍
            Filter</button>
        <button onclick="resetFilters()"
            style="padding:8px 16px;background:#f0f0f0;color:#555;border:none;border-radius:8px;font-size:13px;cursor:pointer;">Reset</button>
    </div>

    <div id="hist-table-wrap">
        <div class="spinner-wrap">
            <div class="spinner2"></div><br>Loading…
        </div>
    </div>
</div>

<script>
    (function () {

        var catXhr = null, histXhr = null;

        // Load devices by category
        document.getElementById('h_cat_id').addEventListener('change', function () {
            var catId = this.value;
            var devSel = document.getElementById('h_device_id');
            devSel.innerHTML = '<option value="">— Loading… —</option>';
            devSel.disabled = true;

            if (!catId) {
                devSel.innerHTML = '<option value="">— Select a device —</option>';
                return;
            }

            if (catXhr) catXhr.abort();
            catXhr = $.ajax({
                type: 'POST',
                url: '<?= site_url("admin/accessories/employee_device_list_by_cat") ?>',
                data: { cat_id: catId },
                success: function (raw) {
                    var data = JSON.parse(raw);
                    devSel.innerHTML = '<option value="">— All devices in category —</option>';
                    data.forEach(function (d) {
                        devSel.innerHTML += '<option value="' + d.product_id + '">' +
                            'MHL-' + d.cat_short_name + '-' + d.device_name_id + '</option>';
                    });
                    devSel.disabled = false;
                }
            });
        });

        window.loadHistory = function () {
            var deviceId = document.getElementById('h_device_id').value;
            var dateFrom = document.getElementById('h_date_from').value;
            var dateTo = document.getElementById('h_date_to').value;
            var wrap = document.getElementById('hist-table-wrap');

            wrap.innerHTML = '<div class="spinner-wrap"><div class="spinner2"></div><br>Loading…</div>';

            if (histXhr) histXhr.abort();
            histXhr = $.ajax({
                type: 'POST',
                url: '<?= site_url("admin/accessories/device_history_list") ?>',
                data: { device_id: deviceId, date_from: dateFrom, date_to: dateTo },
                success: function (raw) {
                    var rows = JSON.parse(raw);
                    if (!rows.length) {
                        wrap.innerHTML = '<table><thead>' + headerRow() + '</thead><tbody><tr class="empty-row"><td colspan="7">No history found</td></tr></tbody></table>';
                        return;
                    }
                    var html = '<table><thead>' + headerRow() + '</thead><tbody>';
                    rows.forEach(function (r) {
                        var deviceLabel = 'MHL-' + r.cat_short_name + '-' + r.device_name_id;
                        var badge = r.action === 'assigned'
                            ? '<span class="badge-assigned">✅ Assigned</span>'
                            : '<span class="badge-returned">↩️ Returned</span>';
                        var duration = (r.action === 'assigned')
                            ? (r.returned_at ? daysChip(r.days_held + ' days') : daysChip('Active · ' + r.days_held + ' days so far'))
                            : '—';
                        html += '<tr>' +
                            '<td><strong>' + deviceLabel + '</strong><br><small style="color:#aaa">' + r.cat_name + '</small></td>' +
                            '<td>' + (r.employee_name || '—') + '</td>' +
                            '<td>' + badge + '</td>' +
                            '<td>' + fmtDate(r.action_at) + '</td>' +
                            '<td>' + (r.returned_at ? fmtDate(r.returned_at) : '<span style="color:#5c7cfa;font-size:11px;">Still holding</span>') + '</td>' +
                            '<td>' + duration + '</td>' +
                            '<td style="color:#bbb;font-size:11px;">' + (r.action_by_name || '—') + '</td>' +
                            '</tr>';
                    });
                    html += '</tbody></table>';
                    wrap.innerHTML = html;
                },
                error: function (x) {
                    if (x.statusText !== 'abort') wrap.innerHTML = '<p style="color:red;padding:20px">Failed to load history.</p>';
                }
            });
        };

        window.resetFilters = function () {
            document.getElementById('h_cat_id').value = '';
            document.getElementById('h_device_id').innerHTML = '<option value="">— Select a device —</option>';
            document.getElementById('h_device_id').disabled = true;
            document.getElementById('h_date_from').value = '';
            document.getElementById('h_date_to').value = '';
            loadHistory();
        };

        function headerRow() {
            return '<tr><th>Device</th><th>Employee</th><th>Action</th><th>Assigned On</th><th>Returned On</th><th>Duration</th><th>Done By</th></tr>';
        }
        function fmtDate(s) {
            if (!s) return '—';
            var d = new Date(s);
            return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) +
                ' <small style="color:#aaa">' + d.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }) + '</small>';
        }
        function daysChip(t) { return '<span class="days-chip">' + t + '</span>'; }

        // Load all on page ready
        $(document).ready(function () { loadHistory(); });

    })();
</script>