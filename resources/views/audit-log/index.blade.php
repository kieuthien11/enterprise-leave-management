@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Lịch sử hoạt động</h2>

    {{-- Search and Filter --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-4 w-full">
            <input
                type="text"
                placeholder="Tìm kiếm..."
                class="px-4 py-2 border border-gray-300 rounded-lg w-1/3"
                id="searchInput"
                value="{{ request('keyword') }}"
            />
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
    let currentKeyword = '';

    const token = localStorage.getItem("token");

    async function loadUsers(page = 1, keyword = "") {

        try {
            const res = await fetch(`/api/audit-log?keyword=${encodeURIComponent(keyword)}&page=${page}`, {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            if (res.status === 401) {
                window.location.href = "/login";
                return;
            }

            const data = await res.json();
            renderPagination(data);
            const auditLogs = data.data || data;

            const tbody = document.getElementById("userTableBody");
            tbody.innerHTML = "";
            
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

            const actionName = {
                'created': 'Tạo mới',
                'updated': 'Cập nhật',
                'approved': 'Phê duyệt',
                'rejected': 'Từ chối',
                'cancelled': 'Hủy',
                'deleted': 'Xóa',
                'adjusted': 'Điều chỉnh'
            };
            auditLogs.forEach((log, index) => {

            const target = targetName[log.target_type] ?? log.target_type;
            const action = actionName[log.action] ?? log.action;

            const createdAt = new Date(log.created_at).toLocaleString('vi-VN');

            tbody.innerHTML += `
                <tr class="border-b hover:bg-gray-50">

                    <td class="px-6 py-4">
                        ${index + 1}
                    </td>

                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">
                            ${log.user?.name ?? '-'}
                        </div>
                        <div class="text-sm text-gray-500">
                            ${log.user?.email ?? '-'}
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        ${renderRole(log.user?.role)}
                    </td>

                    <td class="px-6 py-4">
                        ${renderAction(log.action)}
                    </td>

                    <td class="px-6 py-4">
                        <span class="font-medium">
                            ${target}
                        </span>

                        ${log.target_id ? `
                            <div class="text-xs text-gray-500">
                                #${log.target_id}
                            </div>
                        ` : ''}
                    </td>

                    <td class="px-6 py-4">
                        ${log.description ?? '-'}
                    </td>

                    <td class="px-6 py-4 text-sm">
                        ${createdAt}
                    </td>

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
            console.error(err);
        }
    }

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

        adjusted: {
            text: 'Điều chỉnh',
            class: 'bg-purple-100 text-purple-700'
        }
    };

    const item = actions[action] ?? {
        text: action,
        class: 'bg-gray-100 text-gray-700'
    };

    return `
        <span class="px-2 py-1 rounded-full text-xs font-medium ${item.class}">
            ${item.text}
        </span>
    `;
    }

    function openAuditDetail(log) {

        document.getElementById('auditUser').innerText =
            `${log.user?.name ?? '-'} (${log.user?.email ?? '-'})`;

        document.getElementById('auditAction').innerHTML =
            renderAction(log.action);

        document.getElementById('auditTarget').innerText =
            `${log.target_type ?? '-'} #${log.target_id ?? '-'}`;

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

    function renderPagination(meta) {
        const container = document.getElementById('pagination');
        container.innerHTML = '';

        // Prev
        if (meta.current_page > 1) {
            container.innerHTML += `
                <button onclick="loadUsers(${meta.current_page - 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button onclick="loadUsers(${i}, currentKeyword)"
                    class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button onclick="loadUsers(${meta.current_page + 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Next
                </button>
            `;
        }
    }

    function renderRole(role) {
        switch (role) {
            case 'admin': return 'Quản trị viên';
            case 'manager': return 'Quản lý';
            default: return 'Nhân viên';
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        loadUsers(1, currentKeyword);

        // Search input + debounce
        const searchInput = document.getElementById('searchInput');
        let debounceTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimeout);
                debounceTimeout = setTimeout(() => {
                    const keyword = searchInput.value.trim();
                    loadUsers(1, keyword);
                }, 300);
            });
        }

    });
</script>
@endsection
