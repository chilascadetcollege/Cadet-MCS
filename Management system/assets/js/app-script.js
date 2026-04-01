jQuery(document).ready(function ($) {
    function sanitizePhone(phone) {
        if (!phone) return "";
        var clean = phone.replace(/\D/g, "");
        if (clean.length === 10) clean = "92" + clean;
        if (clean.length === 11 && clean.startsWith("0")) clean = "92" + clean.substring(1);
        return clean;
    }

    // Mobile Sidebar Toggle
    $('#cd-sidebar-toggle').on('click', function() {
        $('.cd-sidebar').addClass('active');
        $('.cd-sidebar-overlay').addClass('active');
    });

    $('.cd-sidebar-overlay').on('click', function() {
        $('.cd-sidebar').removeClass('active');
        $(this).removeClass('active');
    });

    // Auto-close sidebar on mobile after clicking a link
    $('.cd-nav a').on('click', function() {
        if (window.innerWidth <= 1024) {
            $('.cd-sidebar').removeClass('active');
            $('.cd-sidebar-overlay').removeClass('active');
        }
    });

    // Tab Switching
    $('.cd-nav a').on('click', function (e) {
        e.preventDefault();

        $('.cd-nav a').removeClass('active');
        $(this).addClass('active');

        var targetTab = $(this).data('tab');
        $('.cd-tab-content').addClass('hidden').removeClass('active');
        $('#tab-' + targetTab).removeClass('hidden').addClass('active');

        var title = $(this).text().trim();
        $('#cd-page-title').text(title);

        if (targetTab === 'cadets' || targetTab === 'dashboard') {
            loadCadets();
        } else if (targetTab === 'staff') {
            loadStaff();
        } else if (targetTab === 'vouchers') {
            loadVouchers();
        }
    });

    // Modal Toggles
    $('#btn-add-cadet').on('click', function () {
        $('#cd-modal-add').removeClass('hidden').addClass('flex');
    });

    $('#btn-add-staff').on('click', function () {
        $('#cd-modal-add-staff').removeClass('hidden').addClass('flex');
    });

    $('.cd-close-modal').on('click', function (e) {
        e.preventDefault();
        $(this).closest('.fixed').addClass('hidden').removeClass('flex');
    });

    // Add Cadet Submit
    $('#cd-form-add').on('submit', function (e) {
        e.preventDefault();

        var pData = new FormData(this);
        pData.append('action', 'cd_add_cadet');
        pData.append('nonce', cdAjax.nonce);

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.text();
        $btn.text('Saving...').prop('disabled', true);

        $.ajax({
            url: cdAjax.ajaxurl,
            type: 'POST',
            data: pData,
            contentType: false,
            processData: false,
            success: function (response) {
                $btn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#cd-modal-add').addClass('hidden').removeClass('flex');
                    $('#cd-form-add')[0].reset();
                    loadCadets();
                    alert('Cadet added successfully!');
                } else {
                    alert('Error: ' + response.data);
                }
            }
        });
    });

    // Staff Role Selection Logic
    $('#staff-role-select').on('change', function() {
        if ($(this).val() === 'cd_house_master') {
            $('#staff-house-select-wrap').removeClass('hidden');
            $('#staff-assigned-house').prop('required', true);
        } else {
            $('#staff-house-select-wrap').addClass('hidden');
            $('#staff-assigned-house').prop('required', false).val('');
        }
    });

    // Add Staff Submit
    $('#cd-form-add-staff').on('submit', function (e) {
        e.preventDefault();

        var pData = new FormData(this);
        pData.append('action', 'cd_add_staff');
        pData.append('nonce', cdAjax.nonce);

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.text();
        $btn.text('Creating...').prop('disabled', true);

        $.ajax({
            url: cdAjax.ajaxurl,
            type: 'POST',
            data: pData,
            contentType: false,
            processData: false,
            success: function (response) {
                $btn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#cd-modal-add-staff').addClass('hidden').removeClass('flex');
                    $('#cd-form-add-staff')[0].reset();
                    loadStaff();
                    alert('Staff account created successfully!');
                } else {
                    alert('Error: ' + response.data);
                }
            }
        });
    });

    // Load Cadets Function
    function loadCadets() {
        var searchList = $('#cd-search').val() || '';
        var filterClass = $('#cd-class-filter').val() || '';
        var filterHouse = $('#cd-house-filter').val() || '';

        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_cadets',
            nonce: cdAjax.nonce,
            search: searchList,
            filter_class: filterClass,
            filter_house: filterHouse
        }, function (response) {
            if (response.success) {
                var html = '';
                var cadets = response.data.cadets;

                $('#stat-total-cadets').text(response.data.total);

                if (cadets.length === 0) {
                    html = '<tr><td colspan="7" class="py-4 px-6 text-center text-gray-500">No cadets found.</td></tr>';
                } else {
                    cadets.forEach(function (c, index) {
                        html += '<tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors cursor-pointer view-cadet" data-id="' + c.id + '" data-info=\'' + JSON.stringify(c).replace(/'/g, "&apos;") + '\'>';
                        html += '<td class="py-3 px-4 text-center" onclick="event.stopPropagation();"><input type="checkbox" class="cd-cadet-checkbox w-4 h-4 rounded border-gray-300 text-cd-primary cursor-pointer" data-id="' + c.id + '"></td>';
                        html += '<td class="py-3 px-4 text-gray-500 text-sm text-center">' + (index + 1) + '</td>';
                        html += '<td class="py-3 px-6 font-medium text-gray-800">' + c.cadet_no + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600 flex items-center gap-3">';
                        if (c.profile_pic) {
                            html += '<img src="' + c.profile_pic + '" class="w-8 h-8 rounded-full object-cover shadow-sm">';
                        } else {
                            html += '<div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-500">' + c.name.charAt(0) + '</div>';
                        }
                        html += c.name + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600">' + c.father_name + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600">' + c.class + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600">' + (c.house || 'N/A') + '</td>';
                        html += '<td class="py-3 px-6 text-cd-primary font-medium text-sm">View Profile <span class="dashicons dashicons-arrow-right-alt2 align-middle"></span></td>';
                        html += '</tr>';
                    });
                }
                $('#cd-cadets-tbody').html(html);
                $('#cd-cadets-select-all').prop('checked', false);
                updateBulkDeleteUI();
            }
        });
    }

    function loadWarnedCadets() {
        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_warned_cadets',
            nonce: cdAjax.nonce
        }, function (response) {
            if (response.success) {
                var html = '';
                var recentHtml = '';
                var cadets = response.data;

                $('#stat-warned-cadets').text(cadets.length);

                if (cadets.length === 0) {
                    html = '<tr><td colspan="5" class="py-10 text-center text-gray-500 italic">No warnings on record.</td></tr>';
                    recentHtml = '<tr><td colspan="3" class="py-10 text-center text-gray-500 italic">Great! No recent warnings.</td></tr>';
                } else {
                    cadets.forEach(function (c, index) {
                        // For the full warned tab list
                        html += '<tr class="border-b border-white/5 hover:bg-white/5 transition-colors cursor-pointer view-cadet" data-id="' + c.id + '" data-info=\'' + JSON.stringify(c).replace(/'/g, "&apos;") + '\'>';
                        html += '<td class="py-3 px-6 font-medium text-gray-100">' + c.cadet_no + '</td>';
                        html += '<td class="py-3 px-6 text-gray-300 flex items-center gap-3">';
                        if (c.profile_pic) {
                            html += '<img src="' + c.profile_pic + '" class="w-10 h-10 rounded-full object-cover shadow-sm border border-gray-600">';
                        } else {
                            html += '<div class="w-10 h-10 rounded-full bg-cd-primary flex items-center justify-center text-xs font-bold text-white shadow-md border border-white/10">' + (c.name ? c.name.charAt(0).toUpperCase() : '?') + '</div>';
                        }
                        html += '<span>' + c.name + '</span></td>';
                        html += '<td class="py-3 px-6 text-gray-300">' + c.father_name + '</td>';
                        html += '<td class="py-3 px-6 text-red-400 font-bold">' + c.warnings_count + ' <span class="text-[10px] uppercase ml-1 opacity-70">Letters</span></td>';
                        html += '<td class="py-3 px-6 text-cd-secondary font-medium text-sm text-right">View Profile <span class="dashicons dashicons-arrow-right-alt2 align-middle"></span></td>';
                        html += '</tr>';

                        // For the preview table on dashboard (limit to 5)
                        if (index < 5) {
                            var pPic = c.profile_pic ? '<img src="' + c.profile_pic + '" alt="Profile" class="w-9 h-9 rounded-full border border-white/20 shadow-sm">' : '<div class="w-9 h-9 rounded-full bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center text-xs font-bold text-gray-300 border border-white/10 shadow-inner">' + (c.name ? c.name.charAt(0).toUpperCase() : '?') + '</div>';
                            recentHtml += '<tr class="border-b border-white/5 hover:bg-white/5 transition cursor-pointer view-cadet" data-id="' + c.id + '" data-info=\'' + JSON.stringify(c).replace(/'/g, "&apos;") + '\'>';
                            recentHtml += '<td class="py-3 px-4"><div class="flex items-center gap-3">' + pPic + '<div><div class="font-medium text-white shadow-sm">' + c.name + '</div><div class="text-[11px] text-gray-400">Class ' + c.class + '</div></div></div></td>';
                            recentHtml += '<td class="text-gray-300 py-3 px-4 font-mono text-sm">' + c.cadet_no + '</td>';
                            recentHtml += '<td class="py-3 px-4 text-center"><span class="badge-warning inline-flex items-center justify-center gap-1.5 px-3 py-1 text-center min-w-[70px]"><span class="dashicons dashicons-warning font-bold text-sm"></span> ' + c.warnings_count + '</span></td>';
                            recentHtml += '</tr>';
                        }
                    });
                }
                $('#cd-warned-tbody').html(html);
                $('#cd-recent-warned-tbody').html(recentHtml);
            }
        });
    }

    // Load Staff Function
    function loadStaff() {
        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_staff',
            nonce: cdAjax.nonce
        }, function (response) {
            if (response.success) {
                var html = '';
                var staff = response.data;

                if (staff.length === 0) {
                    html = '<tr><td colspan="5" class="py-4 px-6 text-center text-gray-500">No staff users found.</td></tr>';
                } else {
                    staff.forEach(function (s) {
                        html += '<tr class="border-b border-white/5 hover:bg-white/5 transition-colors">';
                        html += '<td class="py-3 px-6"><div class="flex items-center gap-3">';
                        if (s.profile_pic) {
                            html += '<img src="' + s.profile_pic + '" class="w-10 h-10 rounded-full object-cover shadow-sm border border-gray-600">';
                        } else {
                            html += '<div class="w-10 h-10 rounded-full bg-cd-primary flex items-center justify-center text-sm font-bold text-white shadow-sm">' + s.display_name.charAt(0).toUpperCase() + '</div>';
                        }
                        html += '<span class="font-medium text-gray-100 drop-shadow-sm">' + s.display_name + '</span></div></td>';
                        
                        var roleBadge = (s.role_title || 'Staff');
                        if (s.approval_status === 'pending') {
                            roleBadge += ' <span class="bg-red-500/80 text-white ml-2 px-2 rounded-full text-[10px] uppercase align-middle">Pending</span>';
                        }
                        var desig = s.designation ? s.designation + '<br>' : '';
                        html += '<td class="py-3 px-6 text-gray-300"><div class="text-sm">' + desig + '<span class="inline-block mt-1 bg-indigo-900/50 text-indigo-200 border border-indigo-400/30 py-0.5 px-2 rounded text-[10px] tracking-wide">' + roleBadge + '</span></div></td>';
                        
                        html += '<td class="py-3 px-6 text-gray-300" dir="ltr">' + (s.mobile || 'N/A') + '</td>';
                        html += '<td class="py-3 px-6 text-gray-300">' + (s.user_email || 'N/A') + '</td>';
                        html += '<td class="py-3 px-6 text-right space-x-2 flex justify-end">';
                        if (s.approval_status === 'pending') {
                            html += '<button class="btn-approve-staff text-green-400 hover:text-green-300 bg-green-400/10 hover:bg-green-400/20 px-3 py-1 rounded transition-colors text-sm font-medium border border-green-400/20" data-uid="' + s.ID + '">Approve</button>';
                            html += '<button class="btn-del-staff text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 px-3 py-1 rounded transition-colors text-sm font-medium border border-red-400/20" data-uid="' + s.ID + '">Reject</button>';
                        } else {
                            html += '<button class="btn-del-staff text-red-400 hover:text-red-300 bg-red-400/10 hover:bg-red-400/20 px-3 py-1 rounded transition-colors text-sm font-medium border border-red-400/20" data-uid="' + s.ID + '">Remove</button>';
                        }
                        html += '</td></tr>';
                    });
                }
                $('#cd-staff-tbody').html(html);
            }
        });
    }

    // Delete Staff Handlers
    $(document).on('click', '.btn-del-staff', function (e) {
        e.preventDefault();
        var uid = $(this).data('uid');
        if (confirm('Are you absolutely sure?')) {
            $.post(cdAjax.ajaxurl, {
                action: 'cd_delete_staff',
                nonce: cdAjax.nonce,
                user_id: uid
            }, function (resp) {
                if (resp.success) {
                    loadStaff();
                } else {
                    alert('Error: ' + resp.data);
                }
            });
        }
    });

    $(document).on('click', '.btn-approve-staff', function (e) {
        e.preventDefault();
        var uid = $(this).data('uid');
        if (confirm('Approve this staff account?')) {
            $.post(cdAjax.ajaxurl, {
                action: 'cd_approve_staff',
                nonce: cdAjax.nonce,
                user_id: uid
            }, function (resp) {
                if (resp.success) {
                    loadStaff();
                } else {
                    alert('Error: ' + resp.data);
                }
            });
        }
    });

    // Vouchers Logic
    function loadVouchers() {
        var searchList = $('#cd-voucher-search').val() || '';

        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_cadets',
            nonce: cdAjax.nonce,
            search: searchList,
            filter_class: ''
        }, function (response) {
            if (response.success) {
                var html = '';
                var cadets = response.data.cadets;

                if (cadets.length === 0) {
                    html = '<tr><td colspan="5" class="py-4 px-6 text-center text-gray-500">No cadets found.</td></tr>';
                } else {
                    cadets.forEach(function (c) {
                        var fee = c.monthly_fee || 0;
                        html += '<tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors" data-cadet-id="' + c.id + '">';
                        html += '<td class="py-3 px-6 font-medium text-gray-800">' + c.cadet_no + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600">' + c.name + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600">' + c.class + '</td>';
                        html += '<td class="py-3 px-6 text-gray-600 font-bold fee-cell" data-cadet-id="' + c.id + '">Rs. ' + fee + '</td>';
                        html += '<td class="py-3 px-6 text-right space-x-2 flex justify-end items-center flex-wrap">';
                        html += '<button class="onclick-gen-voucher flex items-center gap-1 text-blue-600 hover:text-blue-800 hover:underline text-sm font-medium border border-blue-200 hover:bg-blue-50 px-2 py-1 rounded transition mb-1" data-info=\'' + JSON.stringify(c).replace(/'/g, "&apos;") + '\'><span class="dashicons dashicons-printer align-middle" style="font-size:14px"></span> Print Voucher</button>';
                        html += '<button class="onclick-wa-voucher flex items-center gap-1 text-green-600 hover:text-green-800 hover:underline text-sm font-medium border border-green-200 hover:bg-green-50 px-2 py-1 rounded transition mb-1" data-info=\'' + JSON.stringify(c).replace(/'/g, "&apos;") + '\'><span class="dashicons dashicons-whatsapp align-middle" style="font-size:14px"></span> WhatsApp</button>';
                        if (cdAjax.caps.manage_fees && !cdAjax.caps.administrator) {
                            html += '<button class="btn-edit-fee flex items-center gap-1 text-green-600 hover:text-green-800 hover:underline text-sm font-medium border border-green-200 hover:bg-green-50 px-2 py-1 rounded transition" data-cadet-id="' + c.id + '" data-fee="' + fee + '"><span class="dashicons dashicons-edit align-middle" style="font-size:14px"></span> Edit Fee</button>';
                        }
                        html += '</td>';
                        html += '</tr>';
                    });
                }
                $('#cd-vouchers-tbody').html(html);
            }
        });
    }

    // Edit Fee Handler
    $(document).on('click', '.btn-edit-fee', function(e) {
        e.preventDefault();
        var cadetId  = $(this).data('cadet-id');
        var currentFee = $(this).data('fee');
        var newFee = prompt('Enter new monthly fee (Rs.):', currentFee);
        if ( newFee === null ) return; // cancelled
        newFee = parseInt(newFee, 10);
        if ( isNaN(newFee) || newFee < 0 ) {
            alert('Please enter a valid fee amount.');
            return;
        }
        var $btn = $(this);
        $btn.text('Saving...').prop('disabled', true);
        $.post(cdAjax.ajaxurl, {
            action: 'cd_update_fee',
            nonce: cdAjax.nonce,
            cadet_id: cadetId,
            monthly_fee: newFee
        }, function(resp) {
            $btn.html('<span class="dashicons dashicons-edit align-middle" style="font-size:14px"></span> Edit Fee').prop('disabled', false);
            if (resp.success) {
                // Update displayed fee in table
                $btn.data('fee', newFee);
                $('td.fee-cell[data-cadet-id="' + cadetId + '"]').text('Rs. ' + newFee);
                alert('Fee updated successfully to Rs. ' + newFee);
            } else {
                alert('Error: ' + resp.data);
            }
        });
    });

    $('#cd-voucher-search').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadVouchers();
        }, 500);
    });

    // --- Result Card Generation Logic ---
    $('#btn-open-result-modal').on('click', function(e) {
        e.preventDefault();
        var cadetId = $('#doc-cadet-id').val();
        if(!cadetId) {
            alert('Please select a cadet first.');
            return;
        }
        $('#res-cadet-id').val(cadetId);
        $('#modal-generate-result').removeClass('hidden');
    });

    $('#form-generate-result').on('submit', async function(e) {
        e.preventDefault();
        var $btn = $('#btn-save-result');
        $btn.prop('disabled', true).text('Generating...');

        var cadetId = $('#res-cadet-id').val();
        var cName = $('#prof-name').text();
        var fName = $('#prof-fname').text();
        var cClass = $('#prof-class').text();
        var cNo = $('#prof-cadetno').text().replace(/Cadet No:\s*/i, '').trim();
        var termStr = $('#res-term').val() || "OFFICE OF THE PRINCIPAL";

        var marks = [];
        $('#dynamic-subjects-container > div').each(function() {
            var subName = $(this).find('input[name="dyn_mrk[]"]').data('subject');
            var markGot = $(this).find('input[name="dyn_mrk[]"]').val();
            var total = $(this).find('input[name="dyn_tot[]"]').val();
            if (subName) {
                marks.push({ sub: subName, mark: markGot, total: total });
            }
        });

        var totalObt = 0;
        var totalMax = 0;
        var tableData = [];
        
        marks.forEach(function(m) {
            var t = parseInt(m.total);
            var o = parseInt(m.mark);
            totalMax += t;
            totalObt += o;
            var pct = ((o / t) * 100).toFixed(1);
            var grade = 'F';
            if (pct >= 80) grade = 'A+';
            else if (pct >= 70) grade = 'A';
            else if (pct >= 60) grade = 'B';
            else if (pct >= 50) grade = 'C';
            else if (pct >= 40) grade = 'D';

            tableData.push([m.sub, t, o, pct + '%', grade]);
        });

        var overallPct = ((totalObt / totalMax) * 100).toFixed(1);
        var finalGrade = 'FAIL';
        if (overallPct >= 80) finalGrade = 'A+ (Outstanding)';
        else if (overallPct >= 70) finalGrade = 'A (Excellent)';
        else if (overallPct >= 60) finalGrade = 'B (Very Good)';
        else if (overallPct >= 50) finalGrade = 'C (Good)';
        else if (overallPct >= 40) finalGrade = 'D (Fair)';

        try {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Draw Monogram if loaded
            var logoImg = document.getElementById('pdf-monogram');
            if (logoImg && logoImg.complete && logoImg.naturalHeight !== 0) {
                // width: 22, height: 26 at center
                doc.addImage(logoImg, 'PNG', 94, 8, 22, 26);
            }

            // Header
            doc.setFontSize(22);
            doc.setTextColor(0, 103, 56); // Okara Green
            doc.text("CADET COLLEGE OKARA", 105, 42, null, null, "center");
            
            doc.setFontSize(14);
            doc.setTextColor(255, 193, 7); // Okara Gold
            doc.text(termStr.toUpperCase(), 105, 50, null, null, "center");
            
            doc.setFontSize(16);
            doc.setTextColor(0, 0, 0);
            doc.text("ACADEMIC RESULT CARD", 105, 62, null, null, "center");
            
            // Cadet Details
            doc.setFontSize(11);
            doc.text("Cadet No: " + cNo, 20, 75);
            doc.text("Name: " + cName, 20, 83);
            doc.text("Father's Name: " + fName, 120, 83);
            doc.text("Class: " + cClass, 20, 91);
            doc.text("Date: " + new Date().toLocaleDateString(), 120, 91);
            
            // Table
            doc.autoTable({
                startY: 100,
                head: [['Subject', 'Total Marks', 'Obtained', 'Percentage', 'Grade']],
                body: tableData,
                theme: 'grid',
                headStyles: { fillColor: [0, 103, 56], textColor: 255 },
                alternateRowStyles: { fillColor: [245, 245, 245] },
                margin: { top: 20 }
            });
            
            // Summary
            var finalY = doc.lastAutoTable.finalY || 190;
            doc.setFontSize(12);
            doc.text("Total Marks: " + totalObt + " / " + totalMax, 20, finalY + 15);
            doc.text("Overall Percentage: " + overallPct + "%", 20, finalY + 23);
            doc.text("Overall Grade: " + finalGrade, 20, finalY + 31);
            
            doc.setFontSize(10);
            doc.text("Controller of Examinations", 30, finalY + 60);
            doc.text("Principal", 150, finalY + 60);
            
            // Output to blob
            var pdfBlob = doc.output('blob');
            
            // Create FormData
            var formData = new FormData();
            formData.append('action', 'cd_upload_document');
            formData.append('nonce', cdAjax.nonce);
            formData.append('cadet_id', cadetId);
            formData.append('doc_type', 'Result Card');
            formData.append('file', pdfBlob, 'Result_Card_' + cNo.replace(/[^a-zA-Z0-9]/g, '_') + '.pdf');
            
            // Upload to server
            $.ajax({
                url: cdAjax.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(resp) {
                    $btn.prop('disabled', false).text('Generate & Save PDF');
                    if (resp.success) {
                        $('#modal-generate-result').addClass('hidden');
                        $('#form-generate-result')[0].reset();
                        loadCadetDocuments(cadetId);
                        alert('Result Card generated and uploaded successfully!');
                    } else {
                        alert('Failed to upload PDF: ' + resp.data);
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).text('Generate & Save PDF');
                    alert('Network error while saving result.');
                }
            });
            
        } catch(err) {
            console.error(err);
            $btn.prop('disabled', false).text('Generate & Save PDF');
            alert('Failed to generate PDF. Check console for JS errors.');
        }
    });

    // Abstract print voucher logic
    function printVoucher(info) {
        $('#fv-id').text('FV-' + Math.floor(Math.random() * 90000 + 10000));
        $('#fv-date').text(new Date().toLocaleDateString('en-GB'));
        $('#fv-cadet-no').text(info.cadet_no);
        $('#fv-class').text(info.class);
        $('#fv-cadet-name').text(info.name);
        $('#fv-father-name').text(info.father_name);
        $('#fv-monthly-fee').text(info.monthly_fee || 0);
        $('#fv-total-fee').text(info.monthly_fee || 0);

        var printableContent = document.getElementById('fee-voucher-canvas').innerHTML;
        var printWindow = window.open('', '_blank', 'height=900,width=900');
        printWindow.document.write('<html><head><title>Fee Voucher</title>');
        printWindow.document.write('<style>body{font-family:serif;padding:20px;} button.print-btn{display:block;margin:0 auto 20px;padding:10px 30px;background:#6c1b2c;color:#fff;border:none;border-radius:6px;font-size:16px;cursor:pointer;} @media print{button.print-btn{display:none;}}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<button class="print-btn" onclick="window.print()">&#128438; Print Voucher</button>');
        printWindow.document.write(printableContent);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
    }

    $(document).on('click', '.onclick-gen-voucher', function(e) {
        e.preventDefault();
        printVoucher($(this).data('info'));
    });

    $(document).on('click', '#btn-generate-voucher-prof', function(e) {
        e.preventDefault();
        var cid = $('#doc-cadet-id').val();
        var info = {
            cadet_no: $('#prof-cadetno').text().replace('Cadet No: ', ''),
            class: $('#prof-class').text(),
            name: $('#prof-name').text(),
            father_name: $('#prof-fname').text(),
            monthly_fee: $('#prof-fee').text().replace('Rs. ', '')
        };
        printVoucher(info);
    });

    $(document).on('click', '.onclick-wa-voucher', function(e) {
        e.preventDefault();
        var info = $(this).data('info');
        var phone = sanitizePhone(info.phone);
        if(!phone) {
            alert('No phone number found for this cadet.');
            return;
        }
        var msg = "Dear Parent,\nThis is a friendly reminder that the fee voucher for your child, " + info.name + " (" + info.cadet_no + ") studying in Class " + info.class + ", has been generated for the current month.\n\nTotal Fee: Rs. " + (info.monthly_fee || 0) + "\n\nPlease ensure payment before the due date.\n\nRegards,\nAccountant, Cadet College Okara";
        var url = "https://api.whatsapp.com/send?phone=" + phone + "&text=" + encodeURIComponent(msg);
        window.open(url, '_blank');
    });

    // ===== Dashboard Class Chart & Summary =====
    function loadDashboardStats() {
        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_dashboard_stats',
            nonce: cdAjax.nonce
        }, function (response) {
            if (!response.success) return;
            var data = response.data;
            var classColors = {
                'Pre 9th': 'from-purple-500 to-purple-400',
                '9th':     'from-yellow-500 to-cd-secondary',
                '10th':    'from-blue-500 to-blue-400',
                '11th':    'from-green-500 to-green-400',
                '12th':    'from-red-600 to-red-400'
            };
            var max = data.max_count || 1;
            var chartHtml = '';
            var xMax = Math.max(10, Math.ceil(max / 5) * 5);

            $.each(data.class_data, function(cls, count) {
                var pct = max > 0 ? Math.round((count / max) * 100) : 0;
                var color = classColors[cls] || 'from-gray-500 to-gray-400';
                chartHtml += '<div class="flex items-center text-sm gap-2">';
                chartHtml += '<div class="w-14 text-gray-300 text-xs shrink-0">' + cls + '</div>';
                chartHtml += '<div class="flex-1 bg-white/10 rounded-sm h-4 relative overflow-hidden">';
                chartHtml += '<div class="bg-gradient-to-r ' + color + ' h-4 absolute left-0 transition-all duration-700" style="width:' + pct + '%"></div>';
                chartHtml += '</div>';
                chartHtml += '<div class="text-gray-400 text-xs w-6 text-right">' + count + '</div>';
                chartHtml += '</div>';
            });

            $('#cd-class-chart').html(chartHtml || '<p class="text-gray-400 text-sm">No cadets yet.</p>');

            // X-axis
            var step = Math.ceil(xMax / 4);
            var xHtml = '';
            for (var i = 0; i <= xMax; i += step) { xHtml += '<span>' + i + '</span>'; }
            $('#cd-class-chart-xaxis').html(xHtml);

            // Total cadets ring
            var total = data.total || 0;
            $('#cd-total-cadets-ring').text(total);

            // Color the ring based on total (decorative — full green fill)
            var fillDeg = total > 0 ? 270 : 0;
            $('#cd-attendance-ring').css('background',
                'conic-gradient(var(--cd-primary) 0deg, var(--cd-secondary) ' + fillDeg + 'deg, rgba(255,255,255,0.05) ' + fillDeg + 'deg)'
            );

            // Class summary list
            var summaryHtml = '';
            $.each(data.class_data, function(cls, count) {
                summaryHtml += '<div class="flex justify-between text-xs text-gray-400"><span>' + cls + '</span><span class="font-bold text-white">' + count + '</span></div>';
            });
            $('#cd-class-summary').html(summaryHtml);
        });
    }

    // Initial Load
    loadCadets();
    loadWarnedCadets();
    loadDashboardStats();
    loadVouchers();

    // Search & Filter
    var searchTimer;
    $('#cd-search').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadCadets();
        }, 500);
    });

    $('#cd-class-filter').on('change', function () {
        loadCadets();
    });

    $('#cd-house-filter').on('change', function () {
        loadCadets();
    });

    // View Profile Modal
    $(document).on('click', '.view-cadet', function () {
        var info = $(this).data('info');

        if (info.profile_pic) {
            $('#prof-initial').hide();
            $('#prof-image').attr('src', info.profile_pic).removeClass('hidden');
        } else {
            $('#prof-image').hide();
            $('#prof-initial').text(info.name.charAt(0)).show();
        }

        $('#prof-name').text(info.name);
        $('#prof-cadetno').text('Cadet No: ' + info.cadet_no);
        $('#prof-fname').text(info.father_name);
        $('#prof-class').text(info.class);
        $('#prof-house').text(info.house || 'N/A');
        $('#prof-fee').text('Rs. ' + (info.monthly_fee || '0'));
        $('#prof-phone').text(info.phone || 'N/A');

        $('#doc-cadet-id').val(info.id);

        // Prepare warning letter info silently
        $('#wl-ref-no').text(Math.floor(Math.random() * 90000) + 10000);
        $('#wl-date').text(new Date().toLocaleDateString('en-GB'));
        $('#wl-father-name').text(info.father_name);
        $('#wl-cadet-name').text(info.name);
        $('#wl-inline-name').text(info.name);
        $('#wl-cadet-no').text(info.cadet_no);
        $('#wl-class').text(info.class);

        // Prepare performance report basics silently
        $('#pr-date').text(new Date().toLocaleDateString('en-GB'));
        $('#pr-father-name').text(info.father_name);
        $('#pr-cadet-name').text(info.name);
        $('#pr-cadet-no').text(info.cadet_no);
        $('#pr-class').text(info.class);

        loadDocuments(info.id);

        $('#cd-modal-profile').removeClass('hidden').addClass('flex');
    });

    // Load Documents
    function loadDocuments(cadet_id) {
        $('#cd-docs-tbody').html('<tr><td colspan="3" class="py-4 text-center text-gray-500">Loading...</td></tr>');
        $.post(cdAjax.ajaxurl, {
            action: 'cd_get_documents',
            nonce: cdAjax.nonce,
            cadet_id: cadet_id
        }, function (response) {
            if (response.success) {
                var html = '';
                var docs = response.data;
                if (docs.length === 0) {
                    html = '<tr><td colspan="3" class="py-4 text-center text-sm text-gray-500">No documents attached.</td></tr>';
                } else {
                    docs.forEach(function (d) {
                        html += '<tr class="border-b border-gray-50 hover:bg-gray-50">';
                        html += '<td class="py-3 px-4 text-sm font-medium text-gray-700">' + d.doc_type + '</td>';
                        html += '<td class="py-3 px-4 text-sm text-gray-500">' + d.uploaded_at.split(' ')[0] + '</td>';
                        html += '<td class="py-3 px-4 flex items-center flex-wrap gap-3">';
                        html += '<a href="' + d.file_url + '" target="_blank" class="text-cd-primary hover:underline font-medium text-sm inline-flex items-center"><span class="dashicons dashicons-visibility mr-1"></span> View</a>';
                        html += '<button type="button" class="onclick-wa-doc flex items-center gap-1 text-green-600 hover:text-green-800 hover:underline text-sm font-medium" data-url="' + d.file_url + '" data-type="' + d.doc_type + '"><span class="dashicons dashicons-whatsapp align-middle" style="font-size:14px"></span> WhatsApp</button>';
                        if (d.can_delete && (cdAjax.caps.administrator || cdAjax.caps.manage_cadets)) {
                            html += '<button type="button" class="btn-del-doc text-red-500 hover:text-red-700 inline-flex items-center text-sm ml-auto" data-docid="' + d.id + '"><span class="dashicons dashicons-trash"></span></button>';
                        }
                        html += '</td></tr>';
                    });
                }
                $('#cd-docs-tbody').html(html);
            }
        });
    }

    // Document Type Selection Toggle
    $('#doc-type-select').on('change', function () {
        if ($(this).val() === 'Other') {
            $('#doc-type-other-wrap').removeClass('hidden');
            $('#doc-type-other').prop('required', true);
        } else {
            $('#doc-type-other-wrap').addClass('hidden');
            $('#doc-type-other').prop('required', false).val('');
        }
    });

    // Upload Document
    $('#cd-form-doc').on('submit', function (e) {
        e.preventDefault();

        var pData = new FormData(this);
        pData.append('action', 'cd_upload_document');
        pData.append('nonce', cdAjax.nonce);

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.text();
        $btn.text('...').prop('disabled', true);

        $.ajax({
            url: cdAjax.ajaxurl,
            type: 'POST',
            data: pData,
            contentType: false,
            processData: false,
            success: function (response) {
                $btn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#cd-form-doc')[0].reset();
                    loadDocuments($('#doc-cadet-id').val());

                    if (response.data && response.data.warning_alert) {
                        alert('WARNING: This cadet has received 3 Warning Letters. A formal Expulsion Notice is being generated for printing.');

                        var printableContent = document.getElementById('warning-letter-canvas').innerHTML;
                        var printWindow = window.open('', '', 'height=800,width=800');
                        printWindow.document.write('<html><head><title>Warning Letter</title>');
                        printWindow.document.write('</head><body >');
                        printWindow.document.write(printableContent);
                        printWindow.document.write('</body></html>');
                        printWindow.document.close();
                        setTimeout(function () { printWindow.print(); }, 500);
                    }
                } else {
                    alert('Error: ' + response.data);
                }
            }
        });
    });

    // Open Edit Modal from Profile
    $('#btn-edit-cadet-open').on('click', function() {
        var cadetId = $('#doc-cadet-id').val();
        // Extract current info from profile view
        $('#edit-cadet-id').val(cadetId);
        $('#edit-cadet-no').val($('#prof-cadetno').text().replace('Cadet No: ', ''));
        $('#edit-cadet-name').val($('#prof-name').text());
        $('#edit-cadet-fname').val($('#prof-fname').text());
        $('#edit-cadet-class').val($('#prof-class').text());
        $('#edit-cadet-house').val($('#prof-house').text());
        $('#edit-cadet-fee').val($('#prof-fee').text().replace('Rs. ', ''));
        $('#edit-cadet-phone').val($('#prof-phone').text() === 'N/A' ? '' : $('#prof-phone').text());

        $('#cd-modal-edit').removeClass('hidden').addClass('flex');
    });

    // Handle Edit Submit
    $('#cd-form-edit').on('submit', function (e) {
        e.preventDefault();

        var pData = new FormData(this);
        pData.append('action', 'cd_edit_cadet');
        pData.append('nonce', cdAjax.nonce);

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.text();
        $btn.text('Updating...').prop('disabled', true);

        $.ajax({
            url: cdAjax.ajaxurl,
            type: 'POST',
            data: pData,
            contentType: false,
            processData: false,
            success: function (response) {
                $btn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#cd-modal-edit').addClass('hidden').removeClass('flex');
                    $('#cd-modal-profile').addClass('hidden').removeClass('flex');
                    loadCadets();
                    alert('Cadet updated successfully!');
                } else {
                    alert('Error: ' + response.data);
                }
            }
        });
    });

    // Delete Cadet
    $('#btn-delete-cadet').on('click', function (e) {
        e.preventDefault();
        var cid = $('#doc-cadet-id').val();
        if (confirm('Are you absolutely sure you want to delete this cadet and all associated documents? This cannot be undone.')) {
            $.post(cdAjax.ajaxurl, {
                action: 'cd_delete_cadet',
                nonce: cdAjax.nonce,
                cadet_id: cid
            }, function (resp) {
                if (resp.success) {
                    $('#cd-modal-profile').addClass('hidden').removeClass('flex');
                    loadCadets();
                } else {
                    alert(resp.data);
                }
            });
        }
    });

    // Generate Performance Report
    $('#btn-perf-report').on('click', function (e) {
        e.preventDefault();

        // Basic Info
        var name = $('#prof-name').text();
        var cadetNo = $('#prof-cadetno').text().replace('Cadet No: ', '');
        var fatherName = $('#prof-fname').text();
        var cadetClass = $('#prof-class').text();
        var house = $('#prof-house').text();

        // Update Modal Title & Info
        $('#pr-modal-name').text(name);
        $('#pr-cadet-name').text(name);
        $('#pr-cadet-no').text(cadetNo);
        $('#pr-father-name').text(fatherName);
        $('#pr-class').text(cadetClass);
        $('#pr-house').text(house);
        $('#pr-date').text(new Date().toLocaleDateString('en-GB'));
        
        // Populate History Table
        var docsHtml = '';
        $('#cd-docs-tbody tr').each(function () {
            var row = $(this);
            var docType = row.find('td:eq(0)').text();
            var docDate = row.find('td:eq(1)').text();
            
            if (docType !== 'Loading...' && docType.trim() !== 'No documents attached.') {
                docsHtml += '<tr>';
                docsHtml += '<td style="padding: 8px 10px; border: 1px solid #e5e7eb;">' + docDate + '</td>';
                docsHtml += '<td style="padding: 8px 10px; border: 1px solid #e5e7eb;">' + docType + '</td>';
                docsHtml += '<td style="padding: 8px 10px; border: 1px solid #e5e7eb;" contenteditable="true">Official Record</td>';
                docsHtml += '</tr>';
            }
        });

        if (docsHtml === '') {
            docsHtml = '<tr><td colspan="3" style="padding: 15px; border: 1px solid #e5e7eb; text-align: center; color: #9ca3af; font-style: italic;">No performance history records found for this cadet.</td></tr>';
        }

        $('#pr-history-tbody').html(docsHtml);

        // Reset AI Area & Remarks
        $('#pr-ai-analysis-wrap').hide();
        $('#pr-ai-analysis-content').html('');
        $('#pr-general-remarks').text('The above-mentioned cadet has demonstrated consistent performance and conduct throughout the academic period. This report has been prepared based on official records and observations of the concerned teaching and administrative staff.');
        
        // Show Modal
        $('#cd-modal-report').removeClass('hidden').addClass('flex');
    });

    $('.cd-close-report').on('click', function (e) {
        e.preventDefault();
        $('#cd-modal-report').addClass('hidden').removeClass('flex');
    });

    $(document).on('click', '#btn-ai-generate', function (e) {
        e.preventDefault();
        var cid = $('#doc-cadet-id').val();
        var $btn = $(this);
        var originalText = $btn.html();
        
        $btn.html('<span class="dashicons dashicons-update-alt animate-spin" style="font-size:16px;width:16px;height:16px;"></span> Analyzing...').prop('disabled', true);
        
        $.post(cdAjax.ajaxurl, {
            action: 'cd_generate_ai_report',
            nonce: cdAjax.nonce,
            cadet_id: cid
        }, function (resp) {
            $btn.html(originalText).prop('disabled', false);
            if (resp.success) {
                $('#pr-ai-analysis-wrap').show();
                $('#pr-ai-analysis-content').text(resp.data);
            } else {
                alert('AI Error: ' + resp.data);
            }
        });
    });

    $(document).on('click', '#btn-wa-report', function (e) {
        e.preventDefault();
        var phone = sanitizePhone($('#prof-phone').text());
        if(!phone) {
            alert('No mobile number is listed for this cadet. Please update the profile to include a mobile number first.');
            return;
        }
        
        var cName = $('#pr-cadet-name').text().trim();
        var cNo = $('#pr-cadet-no').text().trim();
        var remarks = $('#pr-general-remarks').text().trim();
        var aiReport = $('#pr-ai-analysis-wrap').is(':visible') ? $('#pr-ai-analysis-content').text().trim() : '';

        var msg = "Dear Parent,\nOfficial Performance Report for Cadet " + cName + " (" + cNo + "):\n\n" + remarks;
        if(aiReport) msg += "\n\nAI Analysis:\n" + aiReport;
        var url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(msg);
        window.open(url, '_blank');
    });

    $('#btn-print-report').on('click', function (e) {
        e.preventDefault();
        
        // Clone the letter body
        var printEl = document.getElementById('pr-letter-body').cloneNode(true);
        $(printEl).find('[contenteditable]').attr('contenteditable', 'false').css('border-bottom', 'none');
        
        var printWindow = window.open('', '', 'height=800,width=800');
        printWindow.document.write('<html><head><title>Performance Report - ' + $('#pr-cadet-name').text() + '</title>');
        printWindow.document.write('<style>body { margin: 0; padding: 20px; font-family: "Times New Roman", serif; background: white; color: black; }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write(printEl.outerHTML);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        setTimeout(function () { 
            printWindow.print();
            printWindow.close();
        }, 500);
    });

    // Delete Document
    $(document).on('click', '.btn-del-doc', function (e) {
        e.preventDefault();
        var did = $(this).data('docid');
        if (confirm('Are you sure you want to delete this document?')) {
            $.post(cdAjax.ajaxurl, {
                action: 'cd_delete_document',
                nonce: cdAjax.nonce,
                doc_id: did
            }, function (resp) {
                if (resp.success) {
                    loadDocuments($('#doc-cadet-id').val());
                } else {
                    alert(resp.data);
                }
            });
        }
    });

    $(document).on('click', '.onclick-wa-doc', function(e) {
        e.preventDefault();
        var cPhone = sanitizePhone($('#prof-phone').text());
        if(!cPhone) {
            alert('No mobile number is listed for this cadet. Please update the profile to include a mobile number first.');
            return;
        }
        var docUrl = $(this).data('url');
        var docType = $(this).data('type');
        var cName = $('#prof-name').text();
        var cNo = $('#prof-cadetno').text().replace(/Cadet No:\s*/i, '').trim();
        
        var msg = "Dear Parent,\nA new official document (" + docType + ") has been issued for Cadet " + cName + " (" + cNo + ").\n\nYou can view and download it from the following link:\n" + docUrl + "\n\nRegards,\nCadet College Okara";
        var url = "https://wa.me/" + cPhone + "?text=" + encodeURIComponent(msg);
        window.open(url, '_blank');
    });

    // Dummy Data
    $('#btn-dummy-data').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        if (confirm('This will inject 5 fake cadets. Continue?')) {
            $btn.prop('disabled', true).text('Generating...');
            $.post(cdAjax.ajaxurl, {
                action: 'cd_generate_dummy',
                nonce: cdAjax.nonce
            }, function (resp) {
                $btn.prop('disabled', false).html('<span class="dashicons dashicons-database-add align-middle mr-1"></span> Generate');
                if (resp.success) {
                    alert(resp.data);
                    loadCadets();
                } else {
                    alert('Error generating dummy data.');
                }
            });
        }
    });

    // File Input UI Update for Import
    $('#cd-csv-file').on('change', function () {
        var fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $('#cd-file-name-display').text('Selected: ' + fileName).addClass('text-cd-primary font-medium');
        } else {
            $('#cd-file-name-display').text('No file selected.').removeClass('text-cd-primary font-medium');
        }
    });

    // Import CSV
    $('#cd-import-form').on('submit', function (e) {
        e.preventDefault();

        var fileInput = $('#cd-csv-file')[0];
        if (fileInput.files.length === 0) {
            alert('Please select a CSV file to upload.');
            return;
        }

        var pData = new FormData();
        pData.append('action', 'cd_import_csv');
        pData.append('nonce', cdAjax.nonce);
        pData.append('csv_file', fileInput.files[0]);

        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.text();
        $btn.text('Importing... Please wait').prop('disabled', true);

        var $resp = $('#import-responses');
        $resp.removeClass('hidden bg-red-50 bg-green-50 text-red-700 text-green-700').html('Processing...');

        $.ajax({
            url: cdAjax.ajaxurl,
            type: 'POST',
            data: pData,
            contentType: false,
            processData: false,
            success: function (response) {
                $btn.text(originalText).prop('disabled', false);
                $resp.addClass('block');
                if (response.success) {
                    $resp.addClass('bg-green-50 text-green-700').html('<strong>Success!</strong> ' + response.data);
                    $('#cd-import-form')[0].reset();
                    $('#cd-file-name-display').text('No file selected.').removeClass('text-cd-primary font-medium');
                    loadCadets();
                } else {
                    $resp.addClass('bg-red-50 text-red-700').html('<strong>Error:</strong> ' + response.data);
                }
            },
            error: function () {
                $btn.text(originalText).prop('disabled', false);
                $resp.addClass('block bg-red-50 text-red-700').html('<strong>Error:</strong> A server error occurred during import.');
            }
        });
    });

    // Save AI Settings
    $('#cd-form-ai-settings').on('submit', function (e) {
        e.preventDefault();
        var key = $('#cd-gemini-key').val();
        var $btn = $(this).find('button');
        $btn.text('Saving...').prop('disabled', true);
        
        $.post(cdAjax.ajaxurl, {
            action: 'cd_save_ai_settings',
            nonce: cdAjax.nonce,
            api_key: key
        }, function (resp) {
            $btn.text('Save API Key').prop('disabled', false);
            if (resp.success) {
                $('#ai-save-msg').removeClass('hidden').fadeIn().delay(3000).fadeOut();
            } else {
                alert('Error saving key.');
            }
        });
    });

    // Save Subjects Settings
    $('#cd-form-subjects').on('submit', function (e) {
        e.preventDefault();
        var subs = $('#cd-subjects-list').val();
        var $btn = $(this).find('button');
        $btn.text('Saving...').prop('disabled', true);
        
        $.post(cdAjax.ajaxurl, {
            action: 'cd_save_subjects',
            nonce: cdAjax.nonce,
            subjects: subs
        }, function (resp) {
            $btn.text('Save Subjects').prop('disabled', false);
            if (resp.success) {
                $('#sub-save-msg').removeClass('hidden').fadeIn().delay(3000).fadeOut();
                alert('Subjects saved successfully! Please refresh the page to see changes in the Result Card generator.');
            } else {
                alert('Error saving subjects.');
            }
        });
    });

    // Generate AI Report
    $('#btn-ai-generate').on('click', function(e) {
        e.preventDefault();
        var cadetId = $('#doc-cadet-id').val();
        var $btn = $(this);
        var originalBtnHtml = $btn.html();
        
        $btn.html('<span class="dashicons dashicons-update animate-spin mr-1 pt-1"></span> Analyzing...').prop('disabled', true);
        
        // Show AI box with loading state
        $('#pr-ai-analysis-wrap').show();
        $('#pr-ai-analysis-content').html('<p style="color: #666; font-style: italic;">Gemini AI is analyzing cadet history and generating remarks...</p>');
        
        $.post(cdAjax.ajaxurl, {
            action: 'cd_generate_ai_report',
            nonce: cdAjax.nonce,
            cadet_id: cadetId
        }, function (resp) {
            $btn.html(originalBtnHtml).prop('disabled', false);
            
            if (resp.success) {
                // Convert markdown-like response to simple HTML if any (asterisks to bold)
                var formattedText = resp.data.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                formattedText = formattedText.replace(/\n/g, '<br>');
                
                $('#pr-ai-analysis-content').html('<p>' + formattedText + '</p>');
            } else {
                $('#pr-ai-analysis-wrap').hide();
                if (resp.data.includes('API key')) {
                    alert('Please configure your Gemini API Key in the Settings tab first.');
                } else {
                    alert('AI Generation Failed: ' + resp.data);
                }
            }
        });
    });

    // Initialize Dashboard Charts
    function initCharts() {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.color = 'rgba(255, 255, 255, 0.6)';
        Chart.defaults.font.family = "'Inter', sans-serif";

        var ctxAcademic = document.getElementById('academic-chart');
        if (ctxAcademic) {
            new Chart(ctxAcademic, {
                type: 'line',
                data: {
                    labels: ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb'],
                    datasets: [{
                        label: 'Average Score',
                        data: [65, 59, 80, 81, 76, 85],
                        borderColor: '#FFC107',
                        backgroundColor: 'rgba(255, 193, 7, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#1a1515',
                        pointBorderColor: '#FFC107',
                        pointHoverBackgroundColor: '#FFC107',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: false, min: 40, max: 100, grid: { color: 'rgba(255, 255, 255, 0.05)' }, border: { dash: [4, 4] } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        var ctxDiscipline = document.getElementById('discipline-chart');
        if (ctxDiscipline) {
            new Chart(ctxDiscipline, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
                    datasets: [{
                        label: 'Warnings Issued',
                        data: [12, 19, 8, 15, 5, 2, 8, 22, 10],
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.3)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#1a1515',
                        pointBorderColor: '#dc2626',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, border: { dash: [4, 4] } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    }

    setTimeout(initCharts, 800);

    // Notifications Dropdown Toggle
    var notiBell = document.getElementById('cd-noti-bell');
    var notiDropdown = document.getElementById('cd-noti-dropdown');
    if (notiBell && notiDropdown) {
        notiBell.addEventListener('click', function(e) {
            e.stopPropagation();
            notiDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', function(e) {
            if (!notiDropdown.contains(e.target)) {
                notiDropdown.classList.add('hidden');
            }
        });
    }

    // Bulk Delete Functionality
    function updateBulkDeleteUI() {
        var selectedCount = $('.cd-cadet-checkbox:checked').length;
        var $bulkBtn = $('#btn-bulk-delete-cadets');
        var $countSpan = $('#bulk-delete-count');

        if (selectedCount > 0) {
            $bulkBtn.removeClass('hidden').addClass('flex');
            $countSpan.text(selectedCount);
        } else {
            $bulkBtn.addClass('hidden').removeClass('flex');
        }
    }

    $(document).on('change', '#cd-cadets-select-all', function() {
        $('.cd-cadet-checkbox').prop('checked', $(this).is(':checked'));
        updateBulkDeleteUI();
    });

    $(document).on('change', '.cd-cadet-checkbox', function() {
        var allCount = $('.cd-cadet-checkbox').length;
        var checkedCount = $('.cd-cadet-checkbox:checked').length;
        $('#cd-cadets-select-all').prop('checked', allCount === checkedCount && allCount > 0);
        updateBulkDeleteUI();
    });

    $('#btn-bulk-delete-cadets').on('click', function() {
        var selectedIds = [];
        $('.cd-cadet-checkbox:checked').each(function() {
            selectedIds.push($(this).data('id'));
        });

        if (selectedIds.length === 0) return;

        if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected cadets? This action cannot be undone.' )) {
            var $btn = $(this);
            var originalHtml = $btn.html();
            $btn.html('<span class="dashicons dashicons-update animate-spin"></span> Deleting...').prop('disabled', true);

            $.post(cdAjax.ajaxurl, {
                action: 'cd_bulk_delete_cadets',
                nonce: cdAjax.nonce,
                cadet_ids: selectedIds
            }, function(response) {
                $btn.html(originalHtml).prop('disabled', false);
                if (response.success) {
                    alert(response.data);
                    loadCadets();
                } else {
                    alert('Error: ' + response.data);
                }
            });
        }
    });

});
