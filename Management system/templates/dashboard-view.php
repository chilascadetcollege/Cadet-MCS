<div class="cd-wrap">
    <div class="cd-sidebar-overlay"></div>
    <!-- Sidebar -->
    <div class="cd-sidebar">
        <div class="cd-logo-area">
            <img src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" alt="College Monogram" class="w-24 h-auto mx-auto drop-shadow-md">
            <h2 class="text-white text-xl font-bold mt-4">Cadet College Okara</h2>
            <p class="text-xs text-cd-secondary mt-1 uppercase tracking-widest">Management System</p>
        </div>
        <ul class="cd-nav">
            <li><a href="#dashboard" class="active" data-tab="dashboard"><span class="dashicons dashicons-dashboard"></span> Dashboard</a></li>
            <li><a href="#cadets" data-tab="cadets"><span class="dashicons dashicons-groups"></span> Cadets</a></li>
            <li><a href="#vouchers" data-tab="vouchers"><span class="dashicons dashicons-media-document"></span> Fee Vouchers</a></li>
            <?php if ( current_user_can('administrator') ) : ?>
            <?php $has_pending_staff = get_option('cd_has_pending_staff') === 'yes'; ?>
            <li><a href="#staff" data-tab="staff" class="relative"><span class="dashicons dashicons-admin-users"></span> Staff Users <?php if ( $has_pending_staff ) echo '<span class="absolute top-1/2 -translate-y-1/2 right-3 w-2.5 h-2.5 bg-red-500 rounded-full shadow-[0_0_5px_red] animate-pulse"></span>'; ?></a></li>
            <?php endif; ?>
            <li><a href="#import" data-tab="import"><span class="dashicons dashicons-upload"></span> Bulk Import</a></li>
            <li><a href="#settings" data-tab="settings"><span class="dashicons dashicons-admin-settings"></span> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content Area -->
    <div class="cd-main">
        <div class="cd-header">
            <div class="flex items-center gap-4">
                <button id="cd-sidebar-toggle" class="lg:hidden text-white bg-white/10 p-2 rounded-lg border border-white/20">
                    <span class="dashicons dashicons-menu"></span>
                </button>
                <h1 class="text-2xl md:text-3xl font-bold text-cd-secondary drop-shadow-md" id="cd-page-title">Dashboard Overview</h1>
            </div>
            <div class="cd-user-info flex items-center gap-6">
                <div class="relative hidden md:block">
                    <span class="dashicons dashicons-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></span>
                    <input type="text" placeholder="Search" class="glass-input py-2 text-sm w-64 rounded-full" style="padding-left: 2.5rem;">
                </div>
                <?php
                    $cd_notifications = array();
                    if ( current_user_can('administrator') ) {
                        $pending_staff_users = get_users(array(
                            'meta_key' => 'cd_approval_status',
                            'meta_value' => 'pending'
                        ));
                        foreach( $pending_staff_users as $p_user ) {
                            $time_diff = human_time_diff( strtotime($p_user->user_registered), current_time('timestamp') ) . ' ago';
                            $cd_notifications[] = array(
                                'id'    => 'staff_' . $p_user->ID,
                                'title' => 'New Staff Signup',
                                'desc'  => esc_html($p_user->display_name) . ' is waiting for approval.',
                                'time'  => $time_diff,
                                'icon'  => 'dashicons-admin-users text-blue-400 bg-blue-400/10'
                            );
                        }
                    }
                ?>
                <div class="relative hidden sm:block cd-noti-btn">
                    <span class="dashicons dashicons-bell text-gray-300 cursor-pointer hover:text-white transition" id="cd-noti-bell"></span>
                    <?php if ( ! empty($cd_notifications) ) : ?>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3 pointer-events-none">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 shadow-[0_0_5px_red]"></span>
                    </span>
                    <?php endif; ?>
                    
                    <div id="cd-noti-dropdown" class="hidden absolute top-full right-0 mt-4 w-80 bg-[#1e2333] border border-white/10 rounded-xl shadow-2xl z-[100] transform origin-top-right transition-all backdrop-blur-md">
                        <div class="bg-black/40 px-4 py-3 border-b border-white/10 flex justify-between items-center rounded-t-xl">
                            <h4 class="text-white font-medium text-sm">Notifications</h4>
                            <?php if ( ! empty($cd_notifications) ) : ?>
                                <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold"><?php echo count($cd_notifications); ?> New</span>
                            <?php endif; ?>
                        </div>
                        <div class="max-h-80 overflow-y-auto w-full custom-scrollbar block">
                            <?php if ( ! empty($cd_notifications) ) : ?>
                                <?php foreach ( $cd_notifications as $noti ) : ?>
                                <div class="px-4 py-3 border-b border-white/5 hover:bg-white/10 transition flex gap-3 cursor-pointer group" onclick="document.querySelector('a[data-tab=\'staff\']').click(); document.getElementById('cd-noti-dropdown').classList.add('hidden');">
                                    <div class="mt-1 w-8 h-8 rounded-full flex items-center justify-center shrink-0 <?php echo isset($noti['icon']) ? substr($noti['icon'], strpos($noti['icon'], 'bg-')) : 'bg-gray-500/20'; ?> group-hover:scale-110 transition-transform">
                                        <span class="dashicons <?php echo isset($noti['icon']) ? substr($noti['icon'], 0, strpos($noti['icon'], ' text-')) : 'dashicons-bell text-gray-400'; ?> text-sm mt-1"></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-gray-200 truncate"><?php echo $noti['title']; ?></div>
                                        <div class="text-xs text-gray-400 mt-0.5 leading-snug"><?php echo $noti['desc']; ?></div>
                                        <div class="text-[10px] text-gray-500 mt-1"><?php echo $noti['time']; ?></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="px-4 py-8 text-center text-sm text-gray-500 flex flex-col items-center">
                                    <span class="dashicons dashicons-bell text-4xl mb-2 opacity-20 block"></span>
                                    No new notifications
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                    $current_user = wp_get_current_user();
                    $designation = get_user_meta( $current_user->ID, 'cd_designation', true );
                    $profile_pic = get_user_meta( $current_user->ID, 'cd_profile_pic', true );
                    if ( empty($designation) ) {
                        $designation = in_array('administrator', (array) $current_user->roles) ? 'Admin' : 'Staff';
                    }
                ?>
                <div class="flex items-center gap-3 border-l border-white/20 pl-6 border-transparent">
                    <?php if ( $profile_pic ) : ?>
                        <img src="<?php echo esc_url( $profile_pic ); ?>" alt="Profile" class="w-10 h-10 rounded-full object-cover border border-white/30 shadow-sm">
                    <?php else : ?>
                        <div class="w-10 h-10 rounded-full bg-cd-primary flex items-center justify-center text-white font-bold text-sm shadow-sm border border-white/30">
                            <?php echo esc_html( strtoupper( substr( $current_user->display_name, 0, 1 ) ) ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="text-left hidden md:block cursor-pointer group">
                        <div class="text-sm font-semibold text-white group-hover:text-gray-200 transition leading-tight"><?php echo esc_html( $current_user->display_name ); ?> <span class="dashicons dashicons-arrow-down-alt2 text-xs text-gray-400 align-middle"></span></div>
                        <div class="text-xs text-gray-400"><?php echo esc_html( $designation ); ?></div>
                    </div>
                </div>
                
                <?php if ( ! in_array( 'administrator', (array) $current_user->roles ) ) : ?>
                <a href="<?php echo wp_logout_url(); ?>" class="ml-2 text-gray-400 hover:text-red-500 transition-colors" title="Log Out">
                    <span class="dashicons dashicons-external"></span>
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="cd-content">
            <!-- Dashboard Tab -->
            <div id="tab-dashboard" class="cd-tab-content active space-y-6">
                <!-- Top Row -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Active Cadets by Class (Dynamic) -->
                    <div class="glass-card p-6 lg:col-span-5 relative">
                        <h3 class="text-lg font-semibold mb-5 flex justify-between items-center text-white drop-shadow">Active Cadets by Class <span class="dashicons dashicons-ellipsis text-gray-400 cursor-pointer hover:text-white transition"></span></h3>
                        <div class="space-y-4" id="cd-class-chart">
                            <p class="text-gray-400 text-sm">Loading...</p>
                        </div>
                        <div class="flex justify-between pl-14 pr-2 text-[11px] text-gray-400 mt-4 pt-2 border-t border-white/5" id="cd-class-chart-xaxis"></div>
                    </div>

                    <!-- Cadets Summary (Dynamic) -->
                    <div class="glass-card p-6 lg:col-span-3 flex flex-col items-center justify-center relative">
                        <h3 class="text-lg font-semibold mb-4 w-full text-left text-white drop-shadow">Cadet Summary</h3>
                        <!-- Dynamic Count -->
                        <div class="relative w-40 h-40 flex items-center justify-center rounded-full" id="cd-attendance-ring" style="background: conic-gradient(var(--cd-primary) 0deg, var(--cd-secondary) 0deg, rgba(255,255,255,0.05) 0deg); box-shadow: 0 0 30px rgba(13, 130, 54, 0.3);">
                            <div class="absolute inset-3 bg-[#111] rounded-full flex flex-col items-center justify-center border border-white/5" style="box-shadow: inset 0 0 20px rgba(0,0,0,0.8);">
                                <span class="text-4xl font-bold text-white drop-shadow-lg" id="cd-total-cadets-ring">—</span>
                                <span class="text-xs text-gray-400 mt-1">Cadets</span>
                            </div>
                        </div>
                        <div class="mt-5 w-full space-y-2" id="cd-class-summary"></div>
                    </div>

                    <!-- Academic Performance -->
                    <div class="glass-card p-6 lg:col-span-4 relative">
                        <h3 class="text-lg font-semibold mb-1 flex justify-between items-center text-white drop-shadow">Academic Performance <span class="dashicons dashicons-ellipsis text-gray-400 cursor-pointer hover:text-white transition"></span></h3>
                        <p class="text-xs text-gray-400 mb-6">Average Grades Trend</p>
                        <div class="relative h-40 w-full">
                            <canvas id="academic-chart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Bottom Row -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Recent Discipline Warnings -->
                    <div class="glass-card p-6 lg:col-span-7 relative flex flex-col pt-5">
                        <h3 class="text-lg font-semibold mb-4 flex justify-between items-center text-white drop-shadow">Recent <span class="text-cd-secondary ml-2 mr-auto">Discipline Warnings</span> <span class="dashicons dashicons-ellipsis text-gray-400 cursor-pointer hover:text-white transition"></span></h3>
                        <div class="overflow-x-auto w-full">
                            <table class="glass-table w-full whitespace-nowrap">
                                <thead>
                                    <tr class="bg-gradient-to-r from-cd-secondary to-yellow-500 rounded-lg">
                                        <th class="text-black font-semibold rounded-tl-md py-3 px-4 border-b-0 shadow-[0_2px_10px_rgba(253,216,0,0.3)] w-2/5 text-left">Cadet Name</th>
                                        <th class="text-black font-semibold py-3 px-4 border-b-0 w-1/5 text-left">Cadet ID</th>
                                        <th class="text-black font-semibold rounded-tr-md py-3 px-4 border-b-0 w-2/5 text-center">Total Warnings</th>
                                    </tr>
                                </thead>
                                <tbody id="cd-recent-warned-tbody">
                                    <tr>
                                        <td colspan="3" class="py-10 text-center text-gray-500">
                                            <span class="dashicons dashicons-update animate-spin mr-2"></span> Loading data...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Discipline Incident Trends -->
                    <div class="glass-card p-6 lg:col-span-5 relative pt-5">
                        <h3 class="text-lg font-semibold mb-6 flex justify-between items-center text-white drop-shadow">Discipline Incident Trends <span class="dashicons dashicons-ellipsis text-gray-400 cursor-pointer hover:text-white transition"></span></h3>
                        <div class="relative h-48 w-full">
                            <canvas id="discipline-chart"></canvas>
                        </div>
                    </div>


                </div>
            </div>

            <!-- Cadets Tab -->
            <div id="tab-cadets" class="cd-tab-content hidden space-y-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex flex-wrap gap-4 items-center w-full md:w-auto">
                        <div class="relative w-full md:w-72">
                            <input type="text" id="cd-search" placeholder="Search cadet by name or roll no..." class="glass-input w-full pr-4 py-2" style="padding-left: 2.5rem;">
                            <span class="dashicons dashicons-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></span>
                        </div>
                        <select id="cd-class-filter" class="glass-input min-w-[150px]">
                            <option value="">All Classes</option>
                            <option value="Pre 9th">Pre 9th</option>
                            <option value="9th">9th</option>
                            <option value="10th">10th</option>
                            <option value="11th">11th</option>
                            <option value="12th">12th</option>
                        </select>
                        <select id="cd-house-filter" class="glass-input min-w-[150px]">
                            <option value="">All Houses</option>
                            <option value="Jinnah">Jinnah House</option>
                            <option value="Iqbal">Iqbal House</option>
                            <option value="Jauhar">Jauhar House</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-3">
                        <?php if ( current_user_can('administrator') || current_user_can('cd_house_master') ) : ?>
                        <button id="btn-bulk-delete-cadets" class="hidden bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-all shadow-[0_0_15px_rgba(220,38,38,0.3)] border border-white/10 flex items-center gap-2">
                            <span class="dashicons dashicons-trash"></span> Delete <span id="bulk-delete-count" class="bg-black/20 px-1.5 rounded text-xs">0</span>
                        </button>
                        <?php endif; ?>
                        
                        <?php if ( current_user_can('administrator') || in_array('cd_house_master', (array)wp_get_current_user()->roles) ) : ?>
                        <button id="btn-add-cadet" class="bg-cd-primary hover:opacity-90 text-white px-4 py-2 rounded-lg font-medium transition-colors shrink-0 shadow-[0_0_15px_rgba(0,103,56,0.4)] border border-white/20">
                            + Add Cadet
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="glass-card overflow-x-auto custom-scrollbar">
                    <table class="glass-table w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th class="w-12 text-center">
                                    <input type="checkbox" id="cd-cadets-select-all" class="w-4 h-4 rounded border-white/20 bg-white/5 cursor-pointer">
                                </th>
                                <th class="w-12">Sr #</th>
                                <th>Cadet No</th>
                                <th>Name</th>
                                <th>Father's Name</th>
                                <th>Class</th>
                                <th>House</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cd-cadets-tbody">
                            <!-- Populated via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Warned Cadets Tab -->
            <div id="tab-warned" class="cd-tab-content hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-white drop-shadow"><span class="dashicons dashicons-warning text-red-500 mr-2 align-middle"></span> Cadets on Warning List</h2>
                    <p class="text-gray-400 text-sm mt-1">Showing all cadets who have received at least one formal Warning Letter.</p>
                </div>
                
                <div class="glass-card overflow-x-auto custom-scrollbar">
                    <table class="glass-table w-full">
                        <thead>
                            <tr class="bg-red-900/20 border-b border-red-500/30">
                                <th class="text-red-300">Cadet No</th>
                                <th class="text-red-300">Name</th>
                                <th class="text-red-300">Father's Name</th>
                                <th class="text-red-300">Total Warnings</th>
                                <th class="text-red-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cd-warned-tbody">
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Vouchers Tab -->
            <div id="tab-vouchers" class="cd-tab-content hidden space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-white drop-shadow"><span class="dashicons dashicons-media-document text-blue-400 mr-2 align-middle"></span> Fee Vouchers</h2>
                    <p class="text-gray-400 text-sm mt-1">Generate and print fee vouchers for cadets.</p>
                </div>
                
                <div class="glass-card overflow-x-auto custom-scrollbar">
                    <div class="flex justify-between items-center p-4 bg-white/5 border-b border-white/10">
                        <div class="relative w-72">
                            <input type="text" id="cd-voucher-search" placeholder="Search cadet by name or roll no..." class="glass-input w-full pr-4 py-2" style="padding-left: 35px !important;">
                            <span class="dashicons dashicons-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></span>
                        </div>
                    </div>
                    <table class="glass-table w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th>Cadet No</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Monthly Fee</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cd-vouchers-tbody">
                            <!-- Populated via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Staff Users Tab -->
            <div id="tab-staff" class="cd-tab-content hidden space-y-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-white drop-shadow"><span class="dashicons dashicons-admin-users text-cd-primary mr-2 align-middle"></span> Manage Staff Users</h2>
                        <p class="text-gray-400 text-sm mt-1">Add or remove staff accounts capable of logging into this dashboard.</p>
                    </div>
                    <div class="flex gap-3">
                        <?php if ( current_user_can('administrator') ) : ?>
                        <button id="btn-add-staff" class="bg-cd-primary hover:opacity-90 text-white px-4 py-2 rounded-lg font-medium transition-colors shadow-[0_0_15px_rgba(0,103,56,0.4)] border border-white/20">
                            + Add Staff Account
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ( current_user_can('administrator') ) : ?>
                <div class="glass-card overflow-x-auto custom-scrollbar">
                    <table class="glass-table w-full">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th>User Details</th>
                                <th>Designation</th>
                                <th>Phone No</th>
                                <th>Email</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cd-staff-tbody">
                            <!-- Populated via AJAX -->
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <p class="text-red-400 font-medium">You do not have permission to view staff users.</p>
                <?php endif; ?>
            </div>

            <!-- Import Tab -->
            <div id="tab-import" class="cd-tab-content hidden space-y-6">
                <?php if ( current_user_can('administrator') || current_user_can('manage_cadets') ) : ?>
                <div class="max-w-2xl glass-card p-8">
                    <h3 class="text-xl font-semibold mb-4 text-white drop-shadow">Upload CSV File</h3>
                    <p class="text-gray-300 mb-2">Upload a CSV file to bulk import or update cadets. The first row must be the <strong>header row</strong>.</p>
                    <div class="bg-black/30 border border-white/10 rounded-lg p-3 mb-5 text-xs text-gray-300 font-mono">
                        <p class="text-cd-secondary font-bold mb-1">Supported Columns (any order):</p>
                        <p>Cadet No &nbsp;|&nbsp; Name &nbsp;|&nbsp; Father Name &nbsp;|&nbsp; Class &nbsp;|&nbsp; House &nbsp;|&nbsp; Monthly Fee &nbsp;|&nbsp; Phone &nbsp;|&nbsp; Address &nbsp;|&nbsp; DOB &nbsp;|&nbsp; Blood Group</p>
                        <p class="text-gray-500 mt-1">* <em>Cadet No</em> and <em>Name</em> are required. Existing cadets (same Cadet No) will be updated automatically.</p>
                    </div>
                    <form id="cd-import-form" class="space-y-4">
                        <div class="border-2 border-dashed border-white/20 rounded-xl p-10 text-center hover:bg-white/5 transition-colors bg-black/20">
                            <input type="file" id="cd-csv-file" accept=".csv" class="hidden">
                            <label for="cd-csv-file" class="cursor-pointer block w-full h-full">
                                <span class="dashicons dashicons-upload text-cd-secondary text-4xl mb-3 drop-shadow"></span>
                                <p class="text-gray-200 font-medium">Click to browse or drag and drop your CSV file here.</p>
                                <p class="text-sm text-gray-400 mt-2" id="cd-file-name-display">No file selected.</p>
                            </label>
                        </div>
                        <button type="submit" class="bg-cd-secondary hover:opacity-90 text-black px-6 py-3 rounded-lg font-bold transition-colors w-full shadow-[0_0_15px_rgba(255,193,7,0.3)] mt-4">
                            Import Cadets
                        </button>
                    </form>
                    <div id="import-responses" class="mt-4 hidden p-4 rounded-lg bg-black/40 border border-white/10 text-white"></div>
                </div>
                <?php else: ?>
                    <p class="text-red-400 font-medium text-center">You do not have permission to use the import tool.</p>
                <?php endif; ?>
            </div>

            <!-- Staff Login Tab -->
            <div id="tab-staff-login" class="cd-tab-content hidden space-y-6">
                <div class="glass-card p-6 max-w-2xl">
                    <h3 class="text-xl font-semibold mb-4 text-white drop-shadow">Staff Login Setup</h3>
                    <p class="text-gray-300 mb-6">Use the following shortcode to display the staff login form on any page of your website:</p>
                    
                    <div class="bg-black/30 border border-white/10 rounded-lg p-4 mb-8 flex items-center justify-between">
                        <code class="text-cd-secondary font-mono text-lg">[cadet_staff_login]</code>
                        <span class="text-xs text-gray-500 uppercase tracking-widest">Shortcode</span>
                    </div>

                    <h4 class="text-lg font-medium text-white mb-4">Login Form Preview</h4>
                    <div class="border border-white/10 rounded-xl p-8 bg-black/20">
                        <div class="space-y-4 max-w-sm mx-auto">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Username</label>
                                <input type="text" class="glass-input w-full opacity-60 pointer-events-none" placeholder="Enter username">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                                <input type="password" class="glass-input w-full opacity-60 pointer-events-none" placeholder="••••••••">
                            </div>
                            <div class="pt-2">
                                <button class="bg-cd-secondary text-black font-bold py-3 px-6 rounded-lg w-full opacity-80 pointer-events-none shadow-lg">
                                    Sign In
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Tab -->
            <?php if ( current_user_can('administrator') ) : ?>
            <div id="tab-settings" class="cd-tab-content hidden space-y-6">
                <div class="glass-card p-6 max-w-2xl">
                    <h3 class="text-xl font-semibold mb-4 text-white drop-shadow">Advanced Settings</h3>
                    
                    <div class="border border-white/10 rounded-lg p-5 bg-black/20 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <h4 class="font-medium text-white mb-1">Generate Dummy Data</h4>
                            <p class="text-sm text-gray-400 max-w-sm border-l-2 border-cd-secondary pl-2 mt-2">Automatically generate 5 fake cadets and sample warning letters for testing purposes. Ensure you don't overwrite production data.</p>
                        </div>
                        <button id="btn-dummy-data" class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors text-sm shrink-0 border border-white/10 shadow-sm whitespace-nowrap">
                            <span class="dashicons dashicons-database-add align-middle mr-1 pt-[2px]"></span> Generate
                        </button>
                    </div>
                </div>

                <div class="glass-card p-6 max-w-2xl text-left">
                    <h3 class="text-xl font-semibold mb-4 text-white drop-shadow"><span class="dashicons dashicons-superhero text-blue-400 mr-2 align-middle"></span> AI Integration (Gemini AI)</h3>
                    <p class="text-sm text-gray-400 mb-6">Integrate Google's Gemini AI to automatically generate highly accurate performance analysis letters based on a cadet's history and records.</p>
                    
                    <form id="cd-form-ai-settings" class="space-y-4">
                        <?php 
                            $has_key = get_option('cd_gemini_api_key', ''); 
                            $placeholder = empty($has_key) ? 'AIzaSyA...' : 'Key is already saved. Enter new to update.';
                        ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-200 mb-2">Gemini API Key</label>
                            <input type="password" id="cd-gemini-key" name="cd_gemini_key" class="glass-input w-full" placeholder="<?php echo esc_attr($placeholder); ?>">
                            <p class="text-xs text-gray-400 mt-2">Get your free API key from <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-blue-400 hover:underline">Google AI Studio</a>.</p>
                        </div>
                        <div class="flex items-center mt-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition-colors shadow-[0_0_15px_rgba(37,99,235,0.4)] border border-blue-500/50">
                                Save API Key
                            </button>
                            <span id="ai-save-msg" class="text-sm font-medium text-cd-primary ml-4 hidden bg-green-900/40 border border-green-500/30 px-3 py-1 rounded">Saved Successfully!</span>
                        </div>
                    </form>

                    <form id="cd-form-subjects" class="space-y-4 mt-8 border-t border-white/10 pt-6">
                        <h4 class="text-lg font-medium text-white mb-2">Subject Configuration</h4>
                        <p class="text-xs text-gray-400 mb-4">Edit the subjects and their default total marks for generating Result Cards. Put one subject per line in the format: <code>Subject Name|Total Marks</code> (e.g., Urdu|75)</p>
                        <textarea id="cd-subjects-list" name="cd_subjects_list" rows="8" class="glass-input w-full font-mono text-sm" placeholder="Urdu|75&#10;English|75"><?php 
                            $default_subs = "Urdu|75\nEnglish|75\nMathematics|75\nPhysics|75\nChemistry|75\nBiology / Computer|75\nIslamiat|50\nTarjuma-tul-Quran|50";
                            echo esc_textarea( get_option('cd_subjects', $default_subs) );
                        ?></textarea>
                        <div class="flex items-center mt-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition-colors shadow-[0_0_15px_rgba(37,99,235,0.4)] border border-blue-500/50">
                                Save Subjects
                            </button>
                            <span id="sub-save-msg" class="text-sm font-medium text-cd-primary ml-4 hidden bg-green-900/40 border border-green-500/30 px-3 py-1 rounded">Saved Successfully!</span>
                        </div>
                    </form>
                </div>
            </div>
            <?php else : ?>
            <div id="tab-settings" class="cd-tab-content hidden space-y-6">
                <div class="glass-card p-6 max-w-2xl text-left">
                    <p class="text-red-400 font-medium text-center">You do not have permission to view advanced settings.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Generate Result Card Modal -->
<div id="modal-generate-result" class="fixed inset-0 z-[60] hidden flex items-center justify-center bg-black/70 backdrop-blur-sm transition-opacity">
    <!-- Hidden monogram for PDF -->
    <img id="pdf-monogram" src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" style="display:none;" crossorigin="anonymous">
    
    <div class="glass-card w-full max-w-2xl max-h-[90vh] overflow-y-auto transform scale-95 transition-transform flex flex-col p-6 m-4 relative">
        <button class="cd-close-modal absolute top-5 right-5 text-gray-400 hover:text-white transition">
            <span class="dashicons dashicons-no-alt text-2xl"></span>
        </button>
        <h2 class="text-2xl font-bold text-white mb-2 pb-3 border-b border-white/10 flex items-center">
            <span class="dashicons dashicons-welcome-learn-more text-cd-primary text-3xl mr-2"></span> Generate Result Card
        </h2>
        
        <form id="form-generate-result" class="space-y-4 mt-2">
            <input type="hidden" id="res-cadet-id" value="">
            
            <div class="mb-5">
                <label class="block text-xs font-semibold text-gray-300 mb-1 pl-1">Examination Term (Authority Heading)</label>
                <input type="text" id="res-term" class="glass-input w-full text-lg" value="First Term Examination 2026" required placeholder="e.g. Annual Examination 2026">
                <p class="text-[11px] text-gray-400 mt-1 ml-1">This will be printed under the college name on the PDF.</p>
            </div>

            <div class="grid grid-cols-2 gap-x-6 gap-y-4" id="dynamic-subjects-container">
                <?php 
                $default_subs = "Urdu|75\nEnglish|75\nMathematics|75\nPhysics|75\nChemistry|75\nBiology / Computer|75\nIslamiat|50\nTarjuma-tul-Quran|50";
                $subs = get_option('cd_subjects', $default_subs);
                $lines = explode("\n", str_replace("\r", "", $subs));
                foreach($lines as $line) {
                    $parts = explode("|", $line);
                    if (count($parts) >= 2) {
                        $name = trim($parts[0]);
                        $tot = intval(trim($parts[1]));
                        if ($tot <= 0) $tot = 75;
                        if (!empty($name)) {
                ?>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1 pl-1"><?php echo esc_html($name); ?></label>
                    <div class="flex gap-2 items-center">
                        <input type="number" name="dyn_mrk[]" class="glass-input w-3/5" min="0" required placeholder="Obtained" data-subject="<?php echo esc_attr($name); ?>">
                        <span class="text-gray-500">/</span>
                        <input type="number" name="dyn_tot[]" class="glass-input w-2/5 text-gray-400" min="1" value="<?php echo esc_attr($tot); ?>" required title="Total Marks">
                    </div>
                </div>
                <?php 
                        }
                    }
                }
                ?>
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-white/10 pt-4">
                <button type="button" class="cd-close-modal px-4 py-2 text-sm text-gray-300 hover:text-white transition">Cancel</button>
                <button type="submit" id="btn-save-result" class="px-6 py-2 bg-cd-primary text-white font-bold rounded shadow-lg hover:shadow-cd-primary/20 hover:bg-green-600 transition disabled:opacity-50">Generate & Save PDF</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Cadet Modal -->
<div id="cd-modal-add" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden">
        <div class="bg-cd-primary p-4 flex justify-between items-center text-white">
            <h3 class="text-lg font-semibold">Add New Cadet</h3>
            <button class="cd-close-modal text-white hover:text-gray-200"><span class="dashicons dashicons-no"></span></button>
        </div>
        <div class="p-6">
            <form id="cd-form-add" enctype="multipart/form-data">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cadet No *</label>
                        <input type="text" name="cadet_no" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Class *</label>
                        <select name="class" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700">
                            <option value="">Select Class</option>
                            <option value="Pre 9th">Pre 9th</option>
                            <option value="9th">9th</option>
                            <option value="10th">10th</option>
                            <option value="11th">11th</option>
                            <option value="12th">12th</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">House</label>
                        <select name="house" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700">
                            <option value="">Select House</option>
                            <option value="Jinnah">Jinnah House</option>
                            <option value="Iqbal">Iqbal House</option>
                            <option value="Jauhar">Jauhar House</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Fee (Rs)</label>
                        <input type="number" name="monthly_fee" value="0" min="0" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name *</label>
                    <input type="text" name="father_name" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="phone" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Profile Picture</label>
                        <input type="file" name="profile_pic" accept="image/*" class="w-full px-3 py-1.5 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary text-sm bg-white">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 border-t pt-4">
                    <button type="button" class="cd-close-modal px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">Cancel</button>
                    <button type="submit" class="bg-cd-primary px-6 py-2 rounded-md text-white hover:bg-green-700 font-medium whitespace-nowrap">Save Cadet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Staff Modal -->
<div id="cd-modal-add-staff" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
        <div class="bg-cd-primary p-4 flex justify-between items-center text-white shrink-0">
            <h3 class="text-lg font-semibold">Add New Staff Account</h3>
            <button class="cd-close-modal text-white hover:text-gray-200"><span class="dashicons dashicons-no"></span></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
            <form id="cd-form-add-staff" enctype="multipart/form-data">
                
                <h4 class="font-bold text-gray-800 mb-4 border-b pb-2">Login Credentials</h4>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username *</label>
                        <input type="text" name="username" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-gray-50 border-gray-200" placeholder="e.g. jsmith">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <div class="relative">
                            <input type="password" id="staff-pwd-input" name="password" required minlength="6" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-gray-50 border-gray-200 pr-10" placeholder="••••••">
                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600" onclick="var p = document.getElementById('staff-pwd-input'); if(p.type==='password'){p.type='text'; this.innerHTML='<span class=\'dashicons dashicons-hidden\'></span>';}else{p.type='password'; this.innerHTML='<span class=\'dashicons dashicons-visibility\'></span>';}">
                                <span class="dashicons dashicons-visibility"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <h4 class="font-bold text-gray-800 mb-4 border-b pb-2">Profile Details</h4>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="full_name" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Designation *</label>
                        <input type="text" name="designation" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary" placeholder="e.g. Principal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                        <select name="role" id="staff-role-select" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700">
                            <option value="cd_staff">General Staff</option>
                            <option value="cd_house_master">House Master</option>
                            <option value="cd_accountant">Accountant</option>
                            <option value="cd_controller_exam">Controller of Examination</option>
                        </select>
                    </div>
                </div>

                <div id="staff-house-select-wrap" class="mb-4 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Assigned House *</label>
                    <select name="assigned_house" id="staff-assigned-house" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700">
                        <option value="">Select House</option>
                        <option value="Jinnah">Jinnah House</option>
                        <option value="Iqbal">Iqbal House</option>
                        <option value="Jauhar">Jauhar House</option>
                    </select>
                </div>
                
                <div class="grid grid-cols-1 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mobile Number</label>
                        <input type="text" name="mobile" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profile Picture (Optional)</label>
                    <input type="file" name="staff_pic" accept="image/*" class="w-full px-3 py-1.5 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary text-sm bg-white">
                </div>
                
                <div class="flex justify-end space-x-3 border-t pt-4">
                    <button type="button" class="cd-close-modal px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium">Cancel</button>
                    <button type="submit" class="bg-cd-primary px-6 py-2 rounded-md text-white hover:bg-green-700 font-medium whitespace-nowrap">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cadet Profile Modal -->
<div id="cd-modal-profile" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="bg-gray-800 p-4 flex justify-between items-center text-white shrink-0">
            <h3 class="text-lg font-semibold text-white">Cadet Profile</h3>
            <button class="cd-close-modal text-white hover:text-gray-300"><span class="dashicons dashicons-no"></span></button>
        </div>
        <div class="p-6 overflow-y-auto flex-1 bg-white flex gap-6">
            <!-- Profile Info -->
            <div class="w-1/3 bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center">
                <div class="text-center mb-6 w-full relative group">
                    <div id="prof-img-wrap" class="w-32 h-32 bg-gray-100 rounded-full mx-auto mb-4 flex items-center justify-center text-gray-600 text-4xl font-bold uppercase overflow-hidden border-4 border-gray-200 shadow-md">
                        <span id="prof-initial"></span>
                        <img id="prof-image" src="" alt="Profile" class="w-full h-full object-cover hidden">
                    </div>
                    <h2 class="text-2xl font-black text-gray-900" id="prof-name"></h2>
                    <p class="text-sm font-bold text-cd-primary bg-red-100 px-3 py-1 rounded-full inline-block mt-2" id="prof-cadetno"></p>
                </div>
                <div class="space-y-4 w-full border-t border-gray-100 pt-6">
                    <div class="flex justify-between border-b border-gray-100 pb-2"><span class="text-sm font-medium text-gray-600">Father's Name</span><span class="font-bold text-gray-900 text-right" id="prof-fname"></span></div>
                    <div class="flex justify-between border-b border-gray-100 pb-2"><span class="text-sm font-medium text-gray-600">Class</span><span class="font-bold text-gray-900 text-right" id="prof-class"></span></div>
                    <div class="flex justify-between border-b border-gray-100 pb-2"><span class="text-sm font-medium text-gray-600">House</span><span class="font-bold text-gray-900 text-right" id="prof-house"></span></div>
                    <div class="flex justify-between border-b border-gray-100 pb-2"><span class="text-sm font-medium text-gray-600">Monthly Fee</span><span class="font-bold text-gray-900 text-right" id="prof-fee"></span></div>
                    <div class="flex justify-between"><span class="text-sm font-medium text-gray-600">Phone</span><span class="font-bold text-gray-900 text-right" id="prof-phone"></span></div>
                </div>
                
                <?php if ( current_user_can('administrator') || current_user_can('manage_cadets') ) : ?>
                <button id="btn-edit-cadet-open" class="w-full mt-4 flex items-center justify-center gap-2 text-cd-primary border border-red-200 hover:bg-red-50 py-2 rounded-lg text-sm font-medium transition duration-150 mb-3">
                    <span class="dashicons dashicons-edit"></span> Edit Profile / Promote
                </button>
                <button id="btn-perf-report" class="w-full flex items-center justify-center gap-2 text-cd-primary border border-green-200 hover:bg-green-50 py-2 rounded-lg text-sm font-medium transition duration-150 mb-3">
                    <span class="dashicons dashicons-welcome-learn-more"></span> Performance Report
                </button>
                <?php endif; ?>

                <?php if ( current_user_can('administrator') || current_user_can('manage_fees') ) : ?>
                <button id="btn-generate-voucher-prof" class="w-full flex items-center justify-center gap-2 text-blue-600 border border-blue-200 hover:bg-blue-50 py-2 rounded-lg text-sm font-medium transition duration-150 mb-3">
                    <span class="dashicons dashicons-media-document"></span> Generate Fee Voucher
                </button>
                <?php endif; ?>
                
                <?php if ( current_user_can('administrator') ) : ?>
                <button id="btn-delete-cadet" class="w-full flex items-center justify-center gap-2 text-red-600 border border-red-200 hover:bg-red-50 py-2 rounded-lg text-sm font-medium transition duration-150">
                    <span class="dashicons dashicons-trash"></span> Remove Cadet Record
                </button>
                <?php endif; ?>
            </div>
            
            <!-- Documents -->
            <div class="w-2/3 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold mb-4 border-b pb-2">Documents (Results, Warning Letters)</h3>
                <form id="cd-form-doc" class="mb-6 flex flex-wrap gap-3 items-end bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <input type="hidden" id="doc-cadet-id" name="cadet_id">
                    
                    <?php if ( current_user_can('administrator') || current_user_can('manage_result_cards') ) : ?>
                    <div class="w-full flex gap-3 mb-2 pb-3 border-b border-gray-200">
                        <button type="button" id="btn-open-result-modal" class="bg-blue-600 hover:bg-blue-500 text-white font-bold h-10 px-4 rounded text-sm w-full sm:w-auto shadow whitespace-nowrap transition">
                            <span class="dashicons dashicons-welcome-learn-more mr-1 pt-1"></span> Generate Result Card
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php 
                    $can_upload_doc = current_user_can('administrator') || current_user_can('manage_result_cards') || current_user_can('manage_cadets') || current_user_can('manage_fees');
                    if ( $can_upload_doc ) : 
                    ?>
                    <div class="flex-1 min-w-[150px]">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Document Type</label>
                        <select id="doc-type-select" name="doc_type" class="w-full px-3 py-2 border rounded-md" required>
                            <?php if ( current_user_can('administrator') || current_user_can('manage_result_cards') ) : ?>
                            <option value="Result Card">Result Card</option>
                            <?php endif; ?>
                            <?php if ( current_user_can('administrator') || current_user_can('manage_cadets') ) : ?>
                            <option value="Warning Letter">Warning Letter</option>
                            <option value="Performance Letter">Performance Letter</option>
                            <option value="Other">Other Letter</option>
                            <?php endif; ?>
                            <?php if ( current_user_can('administrator') || current_user_can('manage_fees') ) : ?>
                            <option value="Fee Voucher">Fee Voucher</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="flex-1 min-w-[150px] hidden" id="doc-type-other-wrap">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Specify Name</label>
                        <input type="text" id="doc-type-other" name="doc_type_other" class="w-full px-3 py-2 border rounded-md" placeholder="e.g. Leave Request">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-medium text-gray-700 mb-1">File</label>
                        <input type="file" id="doc-file" name="file" class="w-full text-sm" required>
                    </div>
                    <div>
                        <button type="submit" class="bg-cd-secondary text-cd-primary font-bold px-4 py-2 rounded-md hover:bg-yellow-500">Upload</button>
                    </div>
                    <?php endif; ?>
                </form>

                <div class="overflow-hidden border border-gray-200 rounded-lg bg-white">
                    <table class="w-full text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-2 px-4 text-sm font-bold text-gray-800">Document Type</th>
                                <th class="py-2 px-4 text-sm font-bold text-gray-800">Date Added</th>
                                <th class="py-2 px-4 text-sm font-bold text-gray-800">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cd-docs-tbody">
                            <!-- Populated via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Warning Letter Print Canvas -->
<div id="warning-letter-canvas" class="hidden font-serif bg-white text-black p-10 max-w-[800px] mx-auto absolute top-0 left-[-9999px]">
    <div style="text-align: center; border-bottom: 2px solid #6c1b2c; padding-bottom: 20px; margin-bottom: 30px;">
        <!-- Inject exact monogram from User -->
        <img src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" alt="Cadet College Okara" style="width: 120px; height: auto; margin: 0 auto 10px;">
        <h1 style="color: #6c1b2c; font-size: 28px; margin: 0; font-family: 'Times New Roman', serif; text-transform: uppercase;">Cadet College Okara</h1>
        <p style="color: #0d8236; font-size: 14px; margin: 5px 0 0; font-weight: bold; letter-spacing: 2px;">OFFICE OF THE PRINCIPAL</p>
    </div>
    
    <div style="display: flex; justify-content: space-between; margin-bottom: 40px; font-size: 14px;">
        <div><strong>Ref:</strong> CCD/WARN/<span id="wl-ref-no"></span></div>
        <div><strong>Date:</strong> <span id="wl-date"></span></div>
    </div>

    <h2 style="text-align: center; text-decoration: underline; margin-bottom: 30px; font-size: 18px;">FINAL WARNING LETTER & NOTICE OF EXPULSION</h2>

    <div style="font-size: 15px; line-height: 1.6;">
        <p style="margin-bottom: 15px;">To,</p>
        <p style="margin-bottom: 15px; padding-left: 30px;">
            <strong>Mr. <span id="wl-father-name"></span></strong><br>
            Parent/Guardian of Cadet: <strong><span id="wl-cadet-name"></span></strong><br>
            Cadet Number: <strong><span id="wl-cadet-no"></span></strong><br>
            Class: <span id="wl-class"></span>
        </p>

        <p style="margin-bottom: 20px;">Dear Sir,</p>
        
        <p style="margin-bottom: 20px;">It is with deep regretting that we write this formal correspondence from Cadet College Okara. This serves as the <strong>Third and Final Warning</strong> for your ward, Cadet <strong id="wl-inline-name"></strong>.</p>
        
        <p style="margin-bottom: 20px;">As per our disciplinary records and strict code of conduct, your child has repeatedly breached the college regulations despite two preceding warnings. Achieving three warning notices is grounds for immediate expulsion as it undermines the institutional discipline and prestige of Okaradians.</p>

        <p style="margin-bottom: 40px;">You are hereby directed to present yourself at the Principal's Office within standard working hours during the next 3 working days, failing which the administration will proceed with the immediate striking off of his name from the college roll.</p>

        <div style="margin-top: 50px;">
            <p style="margin: 0;">Yours faithfully,</p>
            <br><br><br>
            <p style="margin: 0; border-top: 1px solid black; display: inline-block; padding-top: 5px;"><strong>Principal</strong></p>
            <p style="margin: 0;">Cadet College Okara</p>
        </div>
    </div>
</div>

<!-- Performance Report Modal — Editable Professional Letter -->
<div id="cd-modal-report" class="fixed inset-0 bg-black bg-opacity-70 z-[60] hidden flex flex-col items-center justify-center p-4" style="backdrop-filter:blur(4px);">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl flex flex-col overflow-hidden" style="max-height:92vh;">

        <!-- Top Bar -->
        <div style="background:linear-gradient(135deg,#6c1b2c 0%,#8b2035 100%);padding:14px 24px;display:flex;justify-content:space-between;align-items:center;flex-shrink:0;">
            <div style="display:flex;align-items:center;gap:12px;">
                <span class="dashicons dashicons-media-document" style="color:#fdd800;font-size:22px;width:22px;height:22px;"></span>
                <h3 style="color:white;font-size:16px;font-weight:600;margin:0;">Performance Report — <span id="pr-modal-name" style="color:#fdd800;"></span></h3>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <button id="btn-ai-generate" style="background:rgba(255,255,255,0.15);color:white;border:1px solid rgba(255,255,255,0.3);padding:6px 14px;border-radius:8px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <span class="dashicons dashicons-superhero" style="font-size:16px;width:16px;height:16px;"></span> AI Analysis
                </button>
                <button id="btn-print-report" style="background:#fdd800;color:#1a1a1a;border:none;padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <span class="dashicons dashicons-printer" style="font-size:16px;width:16px;height:16px;"></span> Print
                </button>
                <button id="btn-wa-report" style="background:#25d366;color:white;border:none;padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <span class="dashicons dashicons-whatsapp" style="font-size:16px;width:16px;height:16px;"></span> WhatsApp
                </button>
                <button class="cd-close-report" style="background:rgba(255,255,255,0.1);border:none;color:white;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:20px;line-height:1;display:flex;align-items:center;justify-content:center;">&times;</button>
            </div>
        </div>

        <p style="background:#fffbeb;border-bottom:1px solid #fde68a;color:#92400e;font-size:12px;font-weight:500;padding:7px 24px;flex-shrink:0;margin:0;">
            <span class="dashicons dashicons-edit" style="font-size:13px;width:13px;height:13px;vertical-align:middle;"></span>
            &nbsp;تمام خانوں پر کلک کر کے ٹیکسٹ ایڈٹ کریں۔ ایڈٹ کے بعد Print بٹن دبائیں۔
        </p>

        <!-- Scrollable Letter -->
        <div id="report-modal-content" style="overflow-y:auto;padding:32px 40px;flex:1;background:#f3f4f6;">

            <div id="pr-letter-body" style="background:white;max-width:740px;margin:0 auto;padding:44px 52px;border:1px solid #e5e7eb;border-radius:4px;box-shadow:0 2px 12px rgba(0,0,0,0.07);font-family:'Times New Roman',Times,serif;color:#1a1a1a;">

                <!-- Letterhead -->
                <div style="display:flex;align-items:center;justify-content:center;gap:20px;border-bottom:3px solid #6c1b2c;padding-bottom:18px;margin-bottom:24px;">
                    <img src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" alt="CCD" style="width:72px;height:auto;flex-shrink:0;">
                    <div style="text-align:center;">
                        <div style="color:#6c1b2c;font-size:24px;font-weight:700;font-family:'Times New Roman',serif;text-transform:uppercase;letter-spacing:1px;">Cadet College Okara</div>
                        <div style="color:#0d8236;font-size:10px;font-weight:700;letter-spacing:3px;text-transform:uppercase;margin-top:3px;">District Okara, Punjab</div>
                        <div style="color:#6c1b2c;font-size:12px;font-weight:700;letter-spacing:2px;background:#fdd800;padding:3px 14px;display:inline-block;border-radius:2px;margin-top:6px;">CADET PERFORMANCE REPORT</div>
                    </div>
                    <div style="width:72px;flex-shrink:0;"></div>
                </div>

                <!-- Ref & Date -->
                <div style="display:flex;justify-content:space-between;margin-bottom:20px;font-size:13px;font-family:Arial,sans-serif;">
                    <div>Ref No:&nbsp;<span id="pr-ref-no" contenteditable="true" style="border-bottom:1px dashed #aaa;min-width:120px;display:inline-block;outline:none;padding:0 4px;color:#555;">CCD/PR/<?php echo date('Y'); ?>/___</span></div>
                    <div>Date:&nbsp;<strong><span id="pr-date" contenteditable="true" style="border-bottom:1px dashed #aaa;display:inline-block;outline:none;padding:0 4px;"></span></strong></div>
                </div>

                <!-- Info Table -->
                <table style="width:100%;border-collapse:collapse;margin-bottom:24px;font-size:13px;font-family:Arial,sans-serif;">
                    <tr style="background:#f9f9f9;">
                        <td style="padding:8px 11px;border:1px solid #d1d5db;width:26%;font-weight:600;color:#374151;">Cadet Name</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" id="pr-cadet-name" contenteditable="true"></td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;width:18%;font-weight:600;color:#374151;">Cadet No.</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" id="pr-cadet-no" contenteditable="true"></td>
                    </tr>
                    <tr>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;font-weight:600;color:#374151;">Father's Name</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" id="pr-father-name" contenteditable="true"></td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;font-weight:600;color:#374151;">Class</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" id="pr-class" contenteditable="true"></td>
                    </tr>
                    <tr style="background:#f9f9f9;">
                        <td style="padding:8px 11px;border:1px solid #d1d5db;font-weight:600;color:#374151;">Academic Year</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" contenteditable="true"><?php echo date('Y') . '-' . (date('Y')+1); ?></td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;font-weight:600;color:#374151;">House</td>
                        <td style="padding:8px 11px;border:1px solid #d1d5db;" id="pr-house" contenteditable="true"></td>
                    </tr>
                </table>

                <!-- History Section -->
                <div style="margin-bottom:24px;">
                    <h3 style="font-size:14px;font-weight:700;color:#6c1b2c;border-left:4px solid #6c1b2c;padding:5px 12px;background:#fdf2f4;margin:0 0 12px;font-family:Arial,sans-serif;text-transform:uppercase;letter-spacing:0.5px;">Documented History &amp; Records</h3>
                    <table style="width:100%;border-collapse:collapse;font-size:13px;font-family:Arial,sans-serif;">
                        <thead>
                            <tr style="background:#6c1b2c;color:white;">
                                <th style="padding:8px 10px;text-align:left;width:95px;border:1px solid #6c1b2c;">Date</th>
                                <th style="padding:8px 10px;text-align:left;border:1px solid #6c1b2c;">Document / Record Type</th>
                                <th style="padding:8px 10px;text-align:left;width:110px;border:1px solid #6c1b2c;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="pr-history-tbody">
                            <tr style="color:#9ca3af;font-style:italic;">
                                <td colspan="3" style="padding:10px;border:1px solid #e5e7eb;text-align:center;">Loading history...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- General Remarks -->
                <div style="margin-bottom:24px;">
                    <h3 style="font-size:14px;font-weight:700;color:#6c1b2c;border-left:4px solid #fdd800;padding:5px 12px;background:#fffef0;margin:0 0 10px;font-family:Arial,sans-serif;text-transform:uppercase;letter-spacing:0.5px;">General Remarks</h3>
                    <div id="pr-general-remarks" contenteditable="true" style="border:1px dashed #d1d5db;border-radius:3px;padding:10px 14px;min-height:70px;font-size:14px;line-height:1.8;color:#374151;outline:none;font-family:'Times New Roman',serif;">The above-mentioned cadet has demonstrated consistent performance and conduct throughout the academic period. This report has been prepared based on official records and observations of the concerned teaching and administrative staff.</div>
                </div>

                <!-- AI Section -->
                <div id="pr-ai-analysis-wrap" style="display:none;margin-bottom:24px;">
                    <h3 style="font-size:14px;font-weight:700;color:#1d4ed8;border-left:4px solid #3b82f6;padding:5px 12px;background:#eff6ff;margin:0 0 10px;font-family:Arial,sans-serif;text-transform:uppercase;letter-spacing:0.5px;">AI Performance Analysis</h3>
                    <div id="pr-ai-analysis-content" contenteditable="true" style="border:1px dashed #bfdbfe;border-radius:3px;padding:10px 14px;font-size:14px;line-height:1.8;outline:none;font-family:'Times New Roman',serif;color:#1e3a8a;"></div>
                </div>

                <!-- Signatures -->
                <div style="margin-top:55px;display:flex;justify-content:space-between;font-family:Arial,sans-serif;font-size:13px;">
                    <div style="text-align:center;width:160px;">
                        <div style="border-top:1.5px solid #374151;padding-top:7px;"><strong>House Master</strong><br><span contenteditable="true" style="color:#9ca3af;font-size:11px;outline:none;">Name / Stamp</span></div>
                    </div>
                    <div style="text-align:center;width:160px;">
                        <div style="border-top:1.5px solid #374151;padding-top:7px;"><strong>Vice Principal</strong><br><span contenteditable="true" style="color:#9ca3af;font-size:11px;outline:none;">Name / Stamp</span></div>
                    </div>
                    <div style="text-align:center;width:160px;">
                        <div style="border-top:2px solid #6c1b2c;padding-top:7px;"><strong style="color:#6c1b2c;">Principal</strong><br><span contenteditable="true" style="color:#9ca3af;font-size:11px;outline:none;">Name / Stamp</span></div>
                    </div>
                </div>

                <!-- Footer -->
                <div style="margin-top:36px;padding-top:10px;border-top:2px solid #6c1b2c;text-align:center;font-family:Arial,sans-serif;font-size:10px;color:#9ca3af;">
                    Cadet College Okara &bull; District Okara, Punjab &bull; Official when bearing authorized signatures.
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Hidden canvas kept for JS compatibility -->
<div id="performance-report-canvas" class="hidden"></div>
<span id="pr-history-list" class="hidden"></span>

<!-- Fee Voucher Print Canvas -->
<div id="fee-voucher-canvas" class="hidden font-serif bg-white text-black p-10 max-w-[800px] mx-auto absolute top-0 left-[-9999px]">
    <div style="border: 2px solid #ccc; padding: 20px; border-radius: 8px;">
        <div style="text-align: center; border-bottom: 2px solid #6c1b2c; padding-bottom: 15px; margin-bottom: 20px;">
            <img src="<?php echo esc_url( CD_PLUGIN_URL . 'assets/okara.jpg' ); ?>" alt="Cadet College Okara" style="width: 100px; height: auto; margin: 0 auto 10px;">
            <h1 style="color: #6c1b2c; font-size: 24px; margin: 0; font-family: 'Times New Roman', serif; text-transform: uppercase;">Cadet College Okara</h1>
            <p style="color: #0d8236; font-size: 14px; margin: 5px 0 0; font-weight: bold; letter-spacing: 2px;">FEE VOUCHER</p>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 30px; font-size: 14px;">
            <div><strong>Voucher ID:</strong> <span id="fv-id"></span></div>
            <div><strong>Date:</strong> <span id="fv-date"></span></div>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 15px;">
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f9f9f9; width: 30%;"><strong>Cadet No:</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><span id="fv-cadet-no"></span></td>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f9f9f9; width: 20%;"><strong>Class:</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><span id="fv-class"></span></td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f9f9f9;"><strong>Cadet Name:</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;" colspan="3"><span id="fv-cadet-name"></span></td>
            </tr>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; background-color: #f9f9f9;"><strong>Father's Name:</strong></td>
                <td style="padding: 8px; border: 1px solid #ddd;" colspan="3"><span id="fv-father-name"></span></td>
            </tr>
        </table>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px; font-size: 15px;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Description</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: right; width: 30%;">Amount (Rs)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">Monthly Tuition Fee</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;"><span id="fv-monthly-fee"></span></td>
                </tr>
                <tr style="font-weight: bold; background-color: #f9f9f9;">
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">Total Amount Payable:</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;"><span id="fv-total-fee"></span></td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 60px; display: flex; justify-content: flex-end;">
            <div style="text-align: center;">
                <p style="border-top: 1px solid black; padding-top: 5px; width: 200px; margin: 0 auto;"><strong>Accountant</strong></p>
                <p style="font-size: 12px; color: #555; margin-top: 3px;">Cadet College Okara</p>
            </div>
        </div>
    </div>
</div>
<!-- Edit Cadet Modal -->
<div id="cd-modal-edit" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
        <div class="bg-cd-primary p-4 flex justify-between items-center text-white shrink-0">
            <h3 class="text-lg font-semibold">Edit Cadet Profile / Promotion</h3>
            <button class="cd-close-modal text-white hover:text-gray-200"><span class="dashicons dashicons-no"></span></button>
        </div>
        <div class="p-6 overflow-y-auto bg-white">
            <form id="cd-form-edit" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit-cadet-id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cadet No *</label>
                        <input type="text" name="cadet_no" id="edit-cadet-no" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-900 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Class (Promotion) *</label>
                        <select name="class" id="edit-cadet-class" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700 border-gray-300">
                            <option value="Pre 9th">Pre 9th</option>
                            <option value="9th">9th</option>
                            <option value="10th">10th</option>
                            <option value="11th">11th</option>
                            <option value="12th">12th</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">House</label>
                        <select name="house" id="edit-cadet-house" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-700 border-gray-300">
                            <option value="Jinnah">Jinnah House</option>
                            <option value="Iqbal">Iqbal House</option>
                            <option value="Jauhar">Jauhar House</option>
                        </select>
                    </div>
                    <?php if ( current_user_can('administrator') || current_user_can('cd_accountant') ) : ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Fee (Rs)</label>
                        <input type="number" name="monthly_fee" id="edit-cadet-fee" min="0" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-900 border-gray-300">
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="monthly_fee" id="edit-cadet-fee">
                    <?php endif; ?>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                    <input type="text" name="name" id="edit-cadet-name" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-900 border-gray-300">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name *</label>
                    <input type="text" name="father_name" id="edit-cadet-fname" required class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-900 border-gray-300">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="phone" id="edit-cadet-phone" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary bg-white text-gray-900 border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Update Profile Picture</label>
                        <input type="file" name="profile_pic" accept="image/*" class="w-full px-3 py-1.5 border rounded-md focus:outline-none focus:ring-1 focus:ring-cd-primary text-sm bg-white text-gray-900 border-gray-300">
                    </div>
                </div>
                <div class="flex justify-end space-x-3 border-t pt-4 shrink-0">
                    <button type="button" class="cd-close-modal px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 font-medium bg-white">Cancel</button>
                    <button type="submit" class="bg-cd-primary px-6 py-2 rounded-md text-white hover:bg-green-700 font-medium whitespace-nowrap">Update Cadet</button>
                </div>
            </form>
        </div>
    </div>
</div>
