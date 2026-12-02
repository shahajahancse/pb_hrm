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
        align-items: flex-end;
    }

    .hist-filters select,
    .hist-filters input {
        padding: 8px 12px;
        border: 1px solid #dde1f0;
        border-radius: 8px;
        font-size: 13px;
        background: #fafbff;
        min-width: 190px;
        transition: border-color .2s, box-shadow .2s;
    }

    .hist-filters select:focus,
    .hist-filters input:focus {
        outline: none;
        border-color: #5c7cfa;
        box-shadow: 0 0 0 3px rgba(92, 124, 250, .15);
    }

    .hist-filters button {
        padding: 8px 20px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-primary {
        background: #5c7cfa;
        color: #fff;
    }

    .btn-reset {
        background: #f0f0f0;
        color: #555;
    }

    .badge-assigned {
        background: #d4edda;
        color: #155724;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-returned {
        background: #fff3cd;
        color: #856404;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .days-chip {
        background: #e8eaf6;
        color: #3949ab;
        padding: 2px 9px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .days-chip.active {
        background: #e8f5e9;
        color: #2e7d32;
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
        padding: 10px 14px;
        text-align: left;
        border-bottom: 2px solid #e8eaf0;
    }

    tbody td {
        padding: 10px 14px;
        font-size: 13px;
        color: #333;
        border-bottom: 1px solid #f4f4f4;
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
</style>

<div class="hist-card">
    <h4 style="margin:0 0 18px;font-size:16px;font-weight:700;color:#222;">&#128203; Device Usage History</h4>

    <div class="hist-filters">
        <div>
            <label style="font-size:12px;color:#777;display:block;margin-bottom:4px;">Category</label>
            <select id="h_cat_id">
                <option value="">All Categories</option>
                <?php
                $categories = $this->db->where('status', 1)->get('product_accessory_categories')->result();
                foreach ($categories as $c): ?>
                    <option value="<?= $c->id ?>">
                        <?= $c->cat_name ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="font-size:12px;color:#777;display:block;margin-bottom:4px;">Device</label>
            <select id="h_device_id" disabled>
                <option value="">All devices in category</option>
            </select>
        </div>
        <div>
            <label style="font-size:12px;color:#777;display:block;margin-bottom:4px;">From</label>
            <input type="date" id="h_date_from">
        </div>
        <div>
            <label style="font-size:12px;color:#777;display:block;margin-bottom:4px;">To</label>
            <input type="date" id="h_date_to">
        </div>
        <button class="btn-primary" onclick="loadHistory()">&#128269; Filter</button>
        <button class="btn-reset" onclick="resetFilters()">Reset</button>
    </div>

    <div id="hist-table-wrap">
        <div class="spinner-wrap">
            <div class="spinner2"></div><br>Loading&hellip;
        </div>
    </div>
</div>

<script>
    (function () {
        var catXhr = null, histXhr = null;

        document.getElementById('h_cat_id').addEventListener('change', function () {
            var catId = this.value;
            var devSel = document.getElementById('h_device_id');
            devSel.innerHTML = '<option value="">Loading&hellip;</option>';
            devSel.disabled = true;
            if (!catId) { devSel.innerHTML = '<option value="">All devices in category</option>'; return; }
            if (catXhr) catXhr.abort();
            catXhr = $.ajax({
                type: 'POST',
                url: '<?= site_url("admin/accessories/employee_device_list_by_cat") ?>',
                data: { cat_id: catId },
                success: function (raw) {
                    var data = JSON.parse(raw);
                    devSel.innerHTML = '<option value="">All devices in category</option>';
                    data.forEach(function (d) {
                        devSel.innerHTML += '<option value="' + d.product_id + '">' +
                            'MHL-' + d.cat_short_name + '-' + d.device_name_id + '</option>';
                    });
                    devSel.disabled = false;
                }
            });
        });

        window.loadHistory = function () {
            var wrap = document.getElementById('hist-table-wrap');
            wrap.innerHTML = '<div class="spinner-wrap"><div class="spinner2"></div><br>Loading&hellip;</div>';
            if (histXhr) histXhr.abort();
            histXhr = $.ajax({
                type: 'POST',
                url: '<?= site_url("admin/accessories/device_history_list") ?>',
                data: {
                    device_id: document.getElementById('h_device_id').value,
                    date_from: document.getElementById('h_date_from').value,
                    date_to: document.getElementById('h_date_to').value
                },
                success: function (raw) {
                    var rows = JSON.parse(raw);
                    if (!rows.length) {
                        wrap.innerHTML = '<table><thead>' + hdr() + '</thead><tbody><tr><td colspan="7" style="text-align:center;color:#bbb;padding:40px">No history found</td></tr></tbody></table>';
                        return;
                    }
                    var html = '<table><thead>' + hdr() + '</thead><tbody>';
                    rows.forEach(function (r) {
                        var label = 'MHL-' + r.cat_short_name + '-' + r.device_name_id;
                        var badge = r.action === 'assigned'
                            ? '<span class="badge-assigned">&#9989; Assigned</span>'
                            : '<span class="badge-returned">&#8617;&#65039; Returned</span>';
                        var still = !r.returned_at;
                        var chip = r.action === 'assigned'
                            ? '<span class="days-chip' + (still ? ' active' : '') + '">' +
                            (still ? 'Active &bull; ' : '') + r.days_held + ' day' + (r.days_held == 1 ? '' : 's') + '</span>'
                            : '&mdash;';
                        html += '<tr>' +
                            '<td><strong>' + label + '</strong><br><small style="color:#aaa">' + r.cat_name + '</small></td>' +
                            '<td>' + (r.employee_name || '&mdash;') + '</td>' +
                            '<td>' + badge + '</td>' +
                            '<td>' + fmt(r.action_at) + '</td>' +
                            '<td>' + (r.returned_at ? fmt(r.returned_at) : '<span style="color:#5c7cfa;font-size:11px">Still holding</span>') + '</td>' +
                            '<td>' + chip + '</td>' +
                            '<td style="color:#bbb;font-size:11px">' + (r.action_by_name || '&mdash;') + '</td>' +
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
            document.getElementById('h_device_id').innerHTML = '<option value="">All devices in category</option>';
            document.getElementById('h_device_id').disabled = true;
            document.getElementById('h_date_from').value = '';
            document.getElementById('h_date_to').value = '';
            loadHistory();
        };

        function hdr() {
            return '<tr><th>Device</th><th>Employee</th><th>Action</th><th>Assigned On</th><th>Returned On</th><th>Duration</th><th>Done By</th></tr>';
        }
        function fmt(s) {
            if (!s || s === '0000-00-00 00:00:00') return '&mdash;';
            var d = new Date(s);
            return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) +
                ' <small style="color:#aaa">' + d.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }) + '</small>';
        }

        $(document).ready(function () { loadHistory(); });
    })();
</script>