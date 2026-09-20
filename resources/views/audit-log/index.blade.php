@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Lịch sử hoạt động</h2>

    {{-- Search and Filter --}}
    <div class="mb-6">
    <div class="flex flex-wrap items-center gap-3">

        {{-- Search --}}
        <input
            type="text"
            placeholder="Tìm kiếm..."
            class="px-4 py-2 border border-gray-300 rounded-lg w-64"
            id="searchInput"
            value="{{ request('keyword') }}"
        />

        {{-- Vai trò --}}
        <select
            id="roleSelect"
            class="px-4 py-2 border border-gray-300 rounded-lg hidden"
        >
            <option value="">Tất cả vai trò</option>
        </select>

        {{-- Hành động --}}
        <select
            id="actionSelect"
            class="px-4 py-2 border border-gray-300 rounded-lg"
        >
            <option value="">Tất cả hành động</option>

            <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>
                Tạo mới
            </option>

            <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>
                Cập nhật
            </option>

            <option value="approved" {{ request('action') == 'approved' ? 'selected' : '' }}>
                Phê duyệt
            </option>

            <option value="rejected" {{ request('action') == 'rejected' ? 'selected' : '' }}>
                Từ chối
            </option>


            <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>
                Xóa
            </option>

        </select>

        {{-- Đối tượng --}}
        <select
            id="targetTypeSelect"
            class="px-4 py-2 border border-gray-300 rounded-lg hidden"
        >
            <option value="">Tất cả đối tượng</option>

            <option value="LeaveRequest">Đơn nghỉ phép</option>
            <option value="User">Người dùng</option>
            <option value="Department">Phòng ban</option>
            <option value="LeaveType">Loại nghỉ phép</option>
            <option value="Position">Chức vụ</option>
            <option value="Workflow">Quy trình</option>
            <option value="WorkflowDetail">Chi tiết quy trình</option>
        </select>

        {{-- Từ ngày --}}
        <div class="flex items-center gap-2">
            <label
                for="fromDate"
                class="text-sm font-medium text-gray-700 whitespace-nowrap"
            >
                Từ ngày
            </label>

            <input
                type="date"
                id="fromDate"
                value="{{ request('from_date') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg"
            />
        </div>

        {{-- Đến ngày --}}
        <div class="flex items-center gap-2">
            <label
                for="toDate"
                class="text-sm font-medium text-gray-700 whitespace-nowrap"
            >
                Đến ngày
            </label>

            <input
                type="date"
                id="toDate"
                value="{{ request('to_date') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg"
            />
        </div>

        {{-- Reset --}}
        <button
            type="button"
            id="resetFilter"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
        >
            Xóa bộ lọc
        </button>

    </div>
</div>

    {{-- Bảng danh sách người dùng --}}
    <div class="mx-auto mt-8 bg-white shadow rounded-xl">
        <table class="min-w-full bg-white border border-gray-300 rounded-lg">
            <thead>
            <tr class="bg-gray-200">
                <th class="px-6 py-3 text-left">STT</th>
                <th class="px-6 py-3 text-left">Người thực hiện</th>
                <th class="px-6 py-3 text-left">Vai trò</th>
                <th class="px-6 py-3 text-left">Hành động</th>
                <th class="px-6 py-3 text-left">Đối tượng</th>
                <th class="px-6 py-3 text-left">Mô tả</th>
                <th class="px-6 py-3 text-left">Thời gian</th>
                <th class="px-6 py-3 text-center">Chi tiết</th>
            </tr>
            </thead>
            <tbody id="userTableBody"></tbody>
        </table>

        {{-- Phân trang --}}
        <div class="flex justify-center mt-6">
            <div id="pagination" class="flex items-center gap-1 bg-gray-100 px-4 py-2 rounded-lg shadow-sm"></div>
        </div>
    </div>

    <div id="auditDetailModal"
     class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl">

            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">
                    Chi tiết hoạt động
                </h3>

                <button
                    onclick="closeAuditDetail()"
                    class="text-gray-500 hover:text-gray-700 text-xl"
                >
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-4">

                <div>
                    <label class="font-semibold text-sm">
                        Người thực hiện
                    </label>

                    <p id="auditUser" class="mt-1 text-gray-700"></p>
                </div>

                <div>
                    <label class="font-semibold text-sm">
                        Hành động
                    </label>

                    <p id="auditAction" class="mt-1"></p>
                </div>

                <div>
                    <label class="font-semibold text-sm">
                        Đối tượng
                    </label>

                    <p id="auditTarget" class="mt-1 text-gray-700"></p>
                </div>

                <div>
                    <label class="font-semibold text-sm">
                        Mô tả
                    </label>

                    <p id="auditDescription" class="mt-1 text-gray-700"></p>
                </div>

                <div>
                    <label class="font-semibold text-sm">
                        Dữ liệu trước
                    </label>

                    <pre
                        id="auditOldValues"
                        class="mt-1 bg-gray-100 p-3 rounded-lg text-sm overflow-auto"
                    ></pre>
                </div>

                <div>
                    <label class="font-semibold text-sm">
                        Dữ liệu sau
                    </label>

                    <pre
                        id="auditNewValues"
                        class="mt-1 bg-gray-100 p-3 rounded-lg text-sm overflow-auto"
                    ></pre>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('script')
<script>
    const token = localStorage.getItem("token");

    let currentKeyword = '';
    let currentRole = '';
    let currentAction = '';
    let currentTargetType = '';
    let currentFromDate = '';
    let currentToDate = '';

    
    const targetName = {
        'LeaveRequest': 'Đơn nghỉ phép',
        'User': 'Người dùng',
        'Workflow': 'Quy trình',
        'WorkflowDetail': 'Chi tiết quy trình',
        'LeaveType': 'Loại nghỉ phép',
        'LeaveBalance': 'Số ngày phép',
        'Position': 'Chức vụ',
        'Department': 'Phòng ban',
    };

    async function loadUsers(
        page = 1,
        keyword = currentKeyword,
        role = currentRole,
        action = currentAction,
        targetType = currentTargetType,
        fromDate = currentFromDate,
        toDate = currentToDate
    ) {
        try {

            // Lưu lại filter hiện tại
            currentKeyword = keyword;
            currentRole = role;
            currentAction = action;
            currentTargetType = targetType;
            currentFromDate = fromDate;
            currentToDate = toDate;

            const params = new URLSearchParams({
                keyword: keyword || '',
                role: role || '',
                action: action || '',
                target_type: targetType || '',
                from_date: fromDate || '',
                to_date: toDate || '',
                page: page
            });

            const res = await fetch(`/api/audit-log?${params.toString()}`, {
                headers: {
                    "Authorization": "Bearer " + token,
                    "Accept": "application/json"
                }
            });

            if (res.status === 401) {
                localStorage.removeItem("token");
                window.location.href = "/login";
                return;
            }

            if (!res.ok) {
                throw new Error(`HTTP error: ${res.status}`);
            }

            const data = await res.json();

            renderPagination(data);

            const auditLogs = data.data || data;

            const tbody = document.getElementById("userTableBody");

            tbody.innerHTML = "";

            auditLogs.forEach((log, index) => {

                const target =
                    targetName[log.target_type] ??
                    log.target_type ??
                    '-';

                const createdAt = log.created_at
                    ? new Date(log.created_at).toLocaleString('vi-VN')
                    : '-';

                tbody.innerHTML += `
                    <tr class="border-b hover:bg-gray-50">

                        <!-- STT -->
                        <td class="px-6 py-4">
                            ${((data.current_page - 1) * data.per_page) + index + 1}
                        </td>

                        <!-- Người thực hiện -->
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">
                                ${log.user?.name ?? '-'}
                            </div>

                            <div class="text-sm text-gray-500">
                                ${log.user?.email ?? '-'}
                            </div>
                        </td>

                        <!-- Vai trò -->
                        <td class="px-6 py-4">
                            ${renderRole(log.user?.role)}
                        </td>

                        <!-- Hành động -->
                        <td class="px-6 py-4">
                            ${renderAction(log.action)}
                        </td>

                        <!-- Đối tượng -->
                        <td class="px-6 py-4">
                            <span class="font-medium">
                                ${target}
                            </span>

                            ${
                                log.target_id
                                    ? `
                                        <div class="text-xs text-gray-500">
                                            #${log.target_id}
                                        </div>
                                    `
                                    : ''
                            }
                        </td>

                        <!-- Mô tả -->
                        <td class="px-6 py-4">
                            ${log.description ?? '-'}
                        </td>

                        <!-- Thời gian -->
                        <td class="px-6 py-4 text-sm">
                            ${createdAt}
                        </td>

                        <!-- Chi tiết -->
                        <td class="px-6 py-4 text-center">

                            <button
                                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
                                onclick='openAuditDetail(${JSON.stringify(log)})'
                            >
                                Chi tiết
                            </button>

                        </td>

                    </tr>
                `;
            });


        } catch (err) {
            console.error('Load audit logs error:', err);
        }
    }

    function renderTargetTypeFilter() {
        const user = JSON.parse(localStorage.getItem("user"));
        const userRole = user?.role;
        const select = document.getElementById('targetTypeSelect');

        if (!select) return;

        if (userRole === 'admin') {
            select.classList.remove('hidden');
        } else {
            select.classList.add('hidden');

            // Reset filter nếu không phải admin
            select.value = '';
            currentTargetType = '';
        }
    }

    function renderRoleFilter() {
        const user = JSON.parse(localStorage.getItem("user"));
        const userRole = user?.role;

        const select = document.getElementById('roleSelect');

        if (!select) return;

        // Staff không cần filter role
        if (userRole === 'staff') {
            select.classList.add('hidden');
            currentRole = '';
            return;
        }

        // Admin / Manager hiển thị filter
        select.classList.remove('hidden');

        const roleOptions = {
            admin: [
                { value: 'admin', text: 'Quản trị viên' },
                { value: 'manager', text: 'Quản lý' },
                { value: 'staff', text: 'Nhân viên' }
            ],
            manager: [
                { value: 'manager', text: 'Quản lý' },
                { value: 'staff', text: 'Nhân viên' }
            ]
        };

        select.innerHTML = `
            <option value="">Tất cả vai trò</option>
        `;

        const options = roleOptions[userRole] || [];

        options.forEach(role => {
            select.innerHTML += `
                <option value="${role.value}">
                    ${role.text}
                </option>
            `;
        });
    }
    /*
    |--------------------------------------------------------------------------
    | Render Action
    |--------------------------------------------------------------------------
    */

    function renderAction(action) {

        const actions = {
            created: {
                text: 'Tạo mới',
                class: 'bg-blue-100 text-blue-700'
            },

            updated: {
                text: 'Cập nhật',
                class: 'bg-yellow-100 text-yellow-700'
            },

            approved: {
                text: 'Phê duyệt',
                class: 'bg-green-100 text-green-700'
            },

            rejected: {
                text: 'Từ chối',
                class: 'bg-red-100 text-red-700'
            },

            cancelled: {
                text: 'Hủy',
                class: 'bg-gray-100 text-gray-700'
            },

            deleted: {
                text: 'Xóa',
                class: 'bg-red-100 text-red-700'
            },
        };

        const item = actions[action] ?? {
            text: action ?? '-',
            class: 'bg-gray-100 text-gray-700'
        };

        return `
            <span class="px-2 py-1 rounded-full text-xs font-medium ${item.class}">
                ${item.text}
            </span>
        `;
    }


    /*
    |--------------------------------------------------------------------------
    | Render Role
    |--------------------------------------------------------------------------
    */

    function renderRole(role) {

        switch (role) {

            case 'admin':
                return `
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700">
                        Quản trị viên
                    </span>
                `;

            case 'manager':
                return `
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                        Quản lý
                    </span>
                `;

            case 'staff':
                return `
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                        Nhân viên
                    </span>
                `;

            default:
                return `
                    <span class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                        ${role ?? '-'}
                    </span>
                `;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Audit Detail
    |--------------------------------------------------------------------------
    */

    function openAuditDetail(log) {
        
        const target =
        targetName[log.target_type] ??
        log.target_type ??
        '-';

        document.getElementById('auditUser').innerText =
            `${log.user?.name ?? '-'} (${log.user?.email ?? '-'})`;

        document.getElementById('auditAction').innerHTML =
            renderAction(log.action);

        document.getElementById('auditTarget').innerText =
        `${target} #${log.target_id ?? '-'}`;

        document.getElementById('auditDescription').innerText =
            log.description ?? '-';

        document.getElementById('auditOldValues').textContent =
            JSON.stringify(log.old_values ?? {}, null, 2);

        document.getElementById('auditNewValues').textContent =
            JSON.stringify(log.new_values ?? {}, null, 2);

        document.getElementById('auditDetailModal')
            .classList.remove('hidden');
    }


    function closeAuditDetail() {

        document.getElementById('auditDetailModal')
            .classList.add('hidden');
    }


    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    function renderPagination(meta) {
        const container = document.getElementById('pagination');

        if (!container) {
            console.error('Pagination element not found');
            return;
        }

        container.innerHTML = '';

        // Prev
        if (meta.current_page > 1) {
            container.innerHTML += `
                <button
                    onclick="loadUsers(
                        ${meta.current_page - 1},
                        currentKeyword,
                        currentRole,
                        currentAction,
                        currentTargetType,
                        currentFromDate,
                        currentToDate
                    )"
                    class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button
                    onclick="loadUsers(
                        ${i},
                        currentKeyword,
                        currentRole,
                        currentAction,
                        currentTargetType,
                        currentFromDate,
                        currentToDate
                    )"
                    class="px-3 py-1 rounded ${
                        i === meta.current_page
                            ? 'bg-blue-500 text-white'
                            : 'bg-gray-200 hover:bg-gray-300'
                    }">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button
                    onclick="loadUsers(
                        ${meta.current_page + 1},
                        currentKeyword,
                        currentRole,
                        currentAction,
                        currentTargetType,
                        currentFromDate,
                        currentToDate
                    )"
                    class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">
                    Next
                </button>
            `;
        }
    }
    


    /*
    |--------------------------------------------------------------------------
    | DOM Loaded
    |--------------------------------------------------------------------------
    */

    document.addEventListener('DOMContentLoaded', () => {

        loadUsers();
        renderRoleFilter();
        renderTargetTypeFilter();
        
        const searchInput =
            document.getElementById('searchInput');

        const roleSelect =
            document.getElementById('roleSelect');

        const actionSelect =
            document.getElementById('actionSelect');

        const targetTypeSelect =
            document.getElementById('targetTypeSelect');

        const fromDate =
            document.getElementById('fromDate');

        const toDate =
            document.getElementById('toDate');

        const resetFilter =
            document.getElementById('resetFilter');


        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        let debounceTimeout;

        if (searchInput) {

            searchInput.addEventListener('input', function () {

                clearTimeout(debounceTimeout);

                debounceTimeout = setTimeout(() => {

                    currentKeyword =
                        searchInput.value.trim();

                    loadUsers(1);

                }, 300);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Role
        |--------------------------------------------------------------------------
        */

        if (roleSelect) {

            roleSelect.addEventListener('change', function () {

                currentRole =
                    roleSelect.value;

                loadUsers(1);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Action
        |--------------------------------------------------------------------------
        */

        if (actionSelect) {

            actionSelect.addEventListener('change', function () {

                currentAction =
                    actionSelect.value;

                loadUsers(1);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Target Type
        |--------------------------------------------------------------------------
        */

        if (targetTypeSelect) {

            targetTypeSelect.addEventListener('change', function () {

                currentTargetType =
                    targetTypeSelect.value;

                loadUsers(1);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | From Date
        |--------------------------------------------------------------------------
        */

        if (fromDate) {

            fromDate.addEventListener('change', function () {

                currentFromDate =
                    fromDate.value;

                loadUsers(1);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | To Date
        |--------------------------------------------------------------------------
        */

        if (toDate) {

            toDate.addEventListener('change', function () {

                currentToDate =
                    toDate.value;

                loadUsers(1);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Reset
        |--------------------------------------------------------------------------
        */

        if (resetFilter) {

            resetFilter.addEventListener('click', function () {

                currentKeyword = '';
                currentRole = '';
                currentAction = '';
                currentTargetType = '';
                currentFromDate = '';
                currentToDate = '';

                if (searchInput) {
                    searchInput.value = '';
                }

                if (roleSelect) {
                    roleSelect.value = '';
                }

                if (actionSelect) {
                    actionSelect.value = '';
                }

                if (targetTypeSelect) {
                    targetTypeSelect.value = '';
                }

                if (fromDate) {
                    fromDate.value = '';
                }

                if (toDate) {
                    toDate.value = '';
                }

                loadUsers(1);
            });
        }

    });
</script>
@endsection
