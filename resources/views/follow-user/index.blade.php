@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Theo dõi nhân viên</h2>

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
                <th class="px-6 py-3 text-left">STT</th> <!-- Thêm dòng này -->
                <th class="px-6 py-3 text-left">Tên người dùng</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Vai trò</th>
                <th class="px-6 py-3 text-left">Chức vụ</th>
                <th class="px-6 py-3 text-left">Số điện thoại</th>
                <th class="px-6 py-3 text-left">Số phép đã nghỉ</th>
                <th class="px-6 py-3 text-left">Số phép còn lại</th>
                <th class="px-6 py-3 text-left">Số phép chờ duyệt</th>
                <th class="px-6 py-3 text-left">Số phép từ chối</th>
            </tr>
            </thead>
            <tbody id="userTableBody"></tbody>
        </table>

        {{-- Phân trang --}}
        <div class="flex justify-center mt-6">
            <div id="pagination" class="flex items-center gap-1 bg-gray-100 px-4 py-2 rounded-lg shadow-sm"></div>
        </div>
    </div>
@endsection
@section('script')
<script>
    let currentKeyword = '';

    const token = localStorage.getItem("token");

    async function loadUsers(page = 1, keyword = "") {

        try {
            const res = await fetch(`/api/follow-users?keyword=${encodeURIComponent(keyword)}&page=${page}`, {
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
            const users = data.data || data;

            const tbody = document.getElementById("userTableBody");
            tbody.innerHTML = "";

            users.forEach((user, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-6 py-4">${index + 1}</td>
                        <td class="px-6 py-4">${user.name}</td>
                        <td class="px-6 py-4">${user.email}</td>
                        <td class="px-6 py-4">${renderRole(user.role)}</td>
                        <td class="px-6 py-4">${user.position?.name ?? '-'}</td>
                        <td class="px-6 py-4">${user.phone ?? '-'}</td>
                        <td class="px-6 py-4">${user.used_leave ?? '-'}</td>
                        <td class="px-6 py-4">${user.remaining_leave ?? '-'}</td>
                        <td class="px-6 py-4">${user.pending_requests ?? '-'}</td>
                        <td class="px-6 py-4">${user.rejected_requests ?? '-'}</td>
                    </tr>
                `;
            });

        } catch (err) {
            console.error(err);
        }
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
