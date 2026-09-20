@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Danh sách đơn nghỉ phép</h2>

    {{-- Nút Tạo đơn nghỉ phép --}}
    <div class="mb-6 text-right">
        <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow inline-block" data-bs-toggle="modal" data-bs-target="#createLeaveRequestModal">
            + Tạo đơn
        </button>
    </div>

    {{-- Search and Filter --}}
    <div class="mb-6">
        <div class="flex flex-wrap items-center gap-3">

            <!-- Tìm kiếm -->
            <input
                type="text"
                id="searchInput"
                value="{{ request('keyword') }}"
                placeholder="Tìm kiếm..."
                class="px-4 py-2 border border-gray-300 rounded-lg w-64"
            >

            <!-- Trạng thái -->
            <select
                id="statusSelect"
                class="px-4 py-2 border border-gray-300 rounded-lg"
            >
                <option value="">Tất cả trạng thái</option>
                <option value="pending">Chờ duyệt</option>
                <option value="processing">Đang xử lý</option>
                <option value="approved">Được phê duyệt</option>
                <option value="rejected">Bị từ chối</option>
            </select>

            <!-- Loại nghỉ phép -->
            <select
                id="leaveTypeSelect"
                class="px-4 py-2 border border-gray-300 rounded-lg"
            >
                <option value="">Tất cả loại nghỉ</option>
            </select>

            <!-- Từ ngày -->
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
                >
            </div>

            <!-- Đến ngày -->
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
                >
            </div>

            <!-- Reset -->
            <button
                type="button"
                id="resetFilter"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
            >
                Xóa bộ lọc
            </button>

        </div>
    </div>

    {{-- Modal Tạo đơn nghỉ phép --}}
    <div class="modal fade" id="createLeaveRequestModal" tabindex="-1" aria-labelledby="createLeaveRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document"> <!-- rộng hơn -->
            <div class="modal-content rounded-xl shadow-lg">
                <div class="modal-header bg-blue-600 text-white rounded-t-xl">
                    <h5 class="modal-title" id="createLeaveRequestModalLabel">📋 Tạo đơn</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="createLeaveRequestForm">
                    @csrf
                    <div class="modal-body p-6 space-y-4">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Ngày bắt đầu -->
                            <div>
                                <label for="start_date" class="block font-semibold text-sm text-gray-700">Ngày bắt đầu <span class="text-red-500">*</span></label>
                                <input type="date" name="start_date" id="start_date" data-error="error-start_date"
                                       class="w-full mt-1 px-4 py-2 border rounded-lg" required>
                                <p id="error-start_date" class="text-red-600 text-sm hidden"></p>
                            </div>

                            <!-- Buổi bắt đầu -->
                            <div>
                                <label for="start_period" class="block font-semibold text-sm text-gray-700">Buổi bắt đầu <span class="text-red-500">*</span></label>
                                <select name="start_period" id="start_period" 
                                        class="w-full mt-1 px-4 py-2 border rounded-lg" required>
                                    <option value="AM">Sáng</option>
                                    <option value="PM">Chiều</option>
                                </select>
                            </div>

                            <!-- Ngày kết thúc -->
                            <div>
                                <label for="end_date" class="block font-semibold text-sm text-gray-700">Ngày kết thúc <span class="text-red-500">*</span></label>
                                <input type="date" name="end_date" id="end_date" data-error="error-end_date"
                                       class="w-full mt-1 px-4 py-2 border rounded-lg" required>
                                <p id="error-end_date" class="text-red-600 text-sm hidden"></p>       
                            </div>

                            <!-- Buổi kết thúc -->
                            <div>
                                <label for="end_period" class="block font-semibold text-sm text-gray-700">Buổi kết thúc <span class="text-red-500">*</span></label>
                                <select name="end_period" id="end_period"
                                        class="w-full mt-1 px-4 py-2 border rounded-lg" required>
                                    <option value="AM">Sáng</option>
                                    <option value="PM">Chiều</option>
                                </select>
                            </div>
                        </div>

                        <!-- Loại nghỉ -->
                        <div>
                            <label for="type" class="block font-semibold text-sm text-gray-700">Loại nghỉ <span class="text-red-500">*</span></label>
                            <select name="type" id="type" data-error="error-type"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg" required>
                                <option value="">-- Chọn loại nghỉ phép --</option>
                            </select>
                            <p id="error-type" class="text-red-600 text-sm hidden"></p>
                        </div>

                        <!-- Lý do -->
                        <div>
                            <label for="reason" class="block font-semibold text-sm text-gray-700">Lý do nghỉ <span class="text-red-500">*</span></label>
                            <textarea name="reason" id="reason" rows="3" data-error="error-reason"
                                      class="w-full mt-1 px-4 py-2 border rounded-lg resize-none" required></textarea>
                            <p id="error-reason" class="text-red-600 text-sm hidden"></p>
                        </div>
                    </div>

                    <div class="modal-footer px-6 pb-5 pt-3">
                        <button type="button"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg"
                                data-bs-dismiss="modal">Hủy</button>
                        <button type="button" id="createLeaveRequestButton"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
                            ✅ Gửi đơn
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal xem chi tiết -->
    <div class="modal fade" id="leaveDetailModal" tabindex="-1" aria-labelledby="leaveDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document"> <!-- modal rộng hơn -->
            <div class="modal-content rounded-xl shadow-lg">
                <div class="modal-header bg-blue-600 text-white rounded-t-xl">
                    <h5 class="modal-title" id="leaveDetailModalLabel">🔍 Chi tiết đơn nghỉ phép</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Ngày bắt đầu -->
                        <div>
                            <label class="block font-semibold text-sm text-gray-700">Ngày bắt đầu</label>
                            <input type="text" id="modalStartDate" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                        </div>

                        <!-- Buổi bắt đầu -->
                        <div>
                            <label class="block font-semibold text-sm text-gray-700">Buổi bắt đầu</label>
                            <input type="text" id="modalStartPeriod" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                        </div>

                        <!-- Ngày kết thúc -->
                        <div>
                            <label class="block font-semibold text-sm text-gray-700">Ngày kết thúc</label>
                            <input type="text" id="modalEndDate" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                        </div>

                        <!-- Buổi kết thúc -->
                        <div>
                            <label class="block font-semibold text-sm text-gray-700">Buổi kết thúc</label>
                            <input type="text" id="modalEndPeriod" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                        </div>
                    </div>

                    <!-- Loại nghỉ -->
                    <div>
                        <label class="block font-semibold text-sm text-gray-700">Loại nghỉ</label>
                        <input type="text" id="modalType" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                    </div>

                    <!-- Người phê duyệt -->
                    <div>
                        <label class="block font-semibold text-sm text-gray-700">
                            Người phê duyệt
                        </label>

                        <div
                            id="modalApprover"
                            class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100 min-h-[42px]"
                        >
                            -
                        </div>
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label class="block font-semibold text-sm text-gray-700">Trạng thái</label>
                        <input type="text" id="modalStatus" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100" readonly>
                    </div>

                    <!-- Lý do -->
                    <div>
                        <label class="block font-semibold text-sm text-gray-700">Lý do</label>
                        <textarea id="modalReason" rows="3" class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100 resize-none" readonly></textarea>
                    </div>
                </div>

                <div class="modal-footer px-6 pb-5 pt-3">
                    <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Bảng danh sách đơn nghỉ phép --}}
    <div class="mx-auto mt-8 bg-white shadow rounded-xl">
        <table class="min-w-full bg-white border border-gray-300 rounded-lg">
            <thead>
            <tr class="bg-gray-200">
            <th class="px-6 py-3 text-left">STT</th>
            <th class="px-6 py-3 text-left">Thời gian nghỉ</th>
            <th class="px-6 py-3 text-left">Số ngày</th>
            <th class="px-6 py-3 text-left">Loại nghỉ phép</th>
            <th class="px-6 py-3 text-left">Người phê duyệt</th>
            <th class="px-6 py-3 text-center">Trạng thái</th>
            <th class="px-6 py-3 text-center">Hành động</th>
        </tr>
            </thead>
            <tbody id="leaveTableBody"></tbody>
        </table>

        {{-- Phân trang --}}
        <div class="flex justify-center mt-6">
            <div id="pagination" class="flex items-center gap-1 bg-gray-100 px-4 py-2 rounded-lg shadow-sm"></div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const token = localStorage.getItem("token");
        let currentKeyword = '';
        let currentStatus = '';
        let currentLeaveTypeId = '';
        let currentFromDate = '';
        let currentToDate = '';

        async function loadLeaveRequests(
            page = 1,
            keyword = currentKeyword,
            status = currentStatus,
            leaveTypeId = currentLeaveTypeId,
            fromDate = currentFromDate,
            toDate = currentToDate
        ) {
            try {
                const params = new URLSearchParams({
                    keyword: keyword || '',
                    status: status || '',
                    leave_type_id: leaveTypeId || '',
                    from_date: fromDate || '',
                    to_date: toDate || '',
                    page: page
                });
                const res = await fetch(`/api/leaves?${params.toString()}`, {
                    headers: {
                        "Authorization": "Bearer " + token
                    }
                });
                
                if (res.status === 401) {
                    window.location.href = "/login";
                    return;
                }

                const data = await res.json();
                const leaves = data.data || data;
                renderPagination(data);
                const tbody = document.getElementById("leaveTableBody");
                tbody.innerHTML = "";

                leaves.forEach((leave, index) => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="px-6 py-4">${index + 1}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium">
                                    ${leave.start_date}
                                    <span class="text-gray-500 text-sm">
                                        (${leave.start_period === 'AM' ? 'Sáng' : 'Chiều'})
                                    </span>
                                </div>

                                <div class="text-gray-400 text-center text-sm">↓</div>

                                <div class="font-medium">
                                    ${leave.end_date}
                                    <span class="text-gray-500 text-sm">
                                        (${leave.end_period === 'AM' ? 'Sáng' : 'Chiều'})
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                ${leave.total_days} ngày
                            </td>
                            
                            <td class="px-6 py-4">${leave.leave_type.name}</td>
                            <td class="px-6 py-4"> ${ leave.approvals?.length ? leave.approvals.map(approval => ` <div class="flex items-center justify-between gap-4 py-2"> <!-- Người phê duyệt --> <div class="flex items-center gap-3 min-w-0"> <!-- Avatar --> <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-700 flex-shrink-0"> ${ approval.approval?.name ? approval.approval.name.charAt(0).toUpperCase() : '?' } </div> <!-- Thông tin --> <div class="min-w-0"> <div class="font-semibold text-gray-900 truncate"> ${approval.approval?.name ?? '-'} </div> <div class="mt-1"> <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-medium"> ${approval.approval?.position?.name ?? 'Chưa có chức vụ'} </span> </div> </div> </div> <!-- Trạng thái --> <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ${ approval.status === 'approved' ? 'bg-green-100 text-green-700' : approval.status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }"> <span class="w-1.5 h-1.5 rounded-full mr-1.5 ${ approval.status === 'approved' ? 'bg-green-500' : approval.status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500' }"> </span> ${ approval.status === 'approved' ? 'Được phê duyệt' : approval.status === 'rejected' ? 'Từ chối' : 'Đang chờ' } </span> </div> `).join('') : '<span class="text-gray-400">-</span>' } </td>
                            <td class="px-6 py-4 text-center">${renderStatus(leave.status)}</td>
                            <td class="px-6 py-4 text-center">
                                <button class="bg-blue-500 text-white px-3 py-1 rounded"
                                    onclick='openDetail(${JSON.stringify(leave)})'>
                                    Chi tiết
                                </button>

                                ${leave.status === 'pending' ? `
                                    <button class="bg-red-600 text-white px-3 py-1 rounded ml-2"
                                        onclick="deleteLeave(${leave.id})">
                                        Xóa
                                    </button>
                                ` : ''}
                            </td>
                        </tr>
                    `;
                });

            } catch (e) {
                console.error(e);
            }
        }

        function convertStatus(status) {
                switch (status) {
                    case 'approved': return 'Được phê duyệt';
                    case 'pending': return 'Chờ duyệt';
                    case 'rejected': return 'Bị từ chối';
                    case 'processing': return 'Đang xử lý';
                    default: return status;
                }
            }

        
            function renderStatus(status) {
            switch (status) {
                case 'approved': return '<span class="bg-green-500 text-white px-2 py-1 rounded">Được phê duyệt</span>';
                case 'pending': return '<span class="bg-yellow-500 text-white px-2 py-1 rounded">Chờ xử lý</span>';
                case 'processing': return '<span class="bg-yellow-500 text-white px-2 py-1 rounded">Đang xử lý</span>';
                default: return '<span class="bg-red-500 text-white px-2 py-1 rounded">Từ chối</span>';
            }
        }

        function openDetail(leave) {
            document.getElementById('modalStartDate').value = leave.start_date;
            document.getElementById('modalStartPeriod').value = leave.start_period === 'AM' ? 'Sáng' : 'Chiều';
            document.getElementById('modalEndDate').value = leave.end_date;
            document.getElementById('modalEndPeriod').value = leave.end_period === 'AM' ? 'Sáng' : 'Chiều';
            document.getElementById('modalType').value = leave.leave_type.name;
            document.getElementById('modalStatus').value = convertStatus(leave.status);
            document.getElementById('modalReason').value = leave.reason;
            
            const approverElement = document.getElementById('modalApprover');

            if (leave.approvals?.length) {
                approverElement.innerHTML = leave.approvals.map((approval, index) => `
                    <div class="grid grid-cols-[1fr_180px_110px] items-center gap-4 py-2 border-b last:border-b-0">

                        <!-- Người phê duyệt -->
                        <div class="min-w-0">
                            <div class="font-medium text-gray-700 truncate">
                                ${approval.approval?.name ?? '-'}
                            </div>
                        </div>

                        <!-- Chức vụ -->
                        <div class="min-w-0">
                            <span class="text-sm font-medium text-blue-700 truncate block">
                                ${approval.approval?.position?.name ?? 'Chưa có chức vụ'}
                            </span>
                        </div>

                        <!-- Trạng thái -->
                        <div class="flex justify-end">
                            <span class="text-xs px-2 py-1 rounded-full min-w-[90px] text-center
                                ${
                                    approval.status === 'approved'
                                        ? 'bg-green-100 text-green-700'
                                        : approval.status === 'rejected'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-yellow-100 text-yellow-700'
                                }">
                                ${
                                    approval.status === 'approved'
                                        ? 'Đã duyệt'
                                        : approval.status === 'rejected'
                                            ? 'Từ chối'
                                            : 'Đang chờ'
                                }
                            </span>
                        </div>

                    </div>
                `).join('');
            } else {
                approverElement.innerHTML = '-';
            }
            new bootstrap.Modal(document.getElementById('leaveDetailModal')).show();
        }

        async function loadLeaveTypes() {
            const res = await fetch("/api/leave-types?is_active=true", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const managers = data.data || data;

            const select = document.getElementById("type");
            select.innerHTML = '<option value="">-- Chọn loại nghỉ phép --</option>';
            
            const selectFilter = document.getElementById('leaveTypeSelect');

            managers.forEach(m => {
                select.innerHTML += `
                    <option value="${m.id}">
                        ${m.name}
                    </option>
                `;
                selectFilter.innerHTML += `
                        <option value="${m.id}">
                            ${m.name}
                        </option>
                    `;
            });
        }

        function validateForm(formElement) {
            let isValid = true;

            // Lấy tất cả input/select/textarea có required
            const fields = formElement.querySelectorAll('[required]');

            fields.forEach(field => {
                const errorId = field.getAttribute('data-error');
                const errorBox = errorId ? document.getElementById(errorId) : null;

                if (errorBox) {
                    errorBox.classList.add('hidden');
                    errorBox.innerText = "";
                }

                if (field.value.trim() === "") {
                    if (errorBox) {
                        if (field.tagName.toLowerCase() === "select") {
                            errorBox.innerText = "Vui lòng chọn trường này.";
                        } else {
                            errorBox.innerText = "Vui lòng nhập trường này.";
                        }
                        errorBox.classList.remove('hidden');
                    }
                    isValid = false;
                }
            });

            return isValid;
        }

        const statusLabels = {
            approved: 'Được phê duyệt',
            pending: 'Chờ duyệt',
            rejected: 'Bị từ chối'
        };

        const periodLabels = {
            AM: 'Sáng',
            PM: 'Chiều'
        };

        async function deleteLeave(id) {
            Swal.fire({
                    title: 'Bạn có chắc chắn muốn xóa đơn nghỉ phép này?',
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Có",
                    cancelButtonText: "Hủy"
                }).then(async (result) => { // ✅ thêm async ở đây
                if (result.isConfirmed) {
                    try {
                        const res = await fetch(`/api/leaves/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'Authorization': `Bearer ${token}`
                            }
                        });

                        // ❗ 204 thì KHÔNG có body
                        if (res.status === 204) {
                            Swal.fire({
                                title: "Xóa thành công!",
                                icon: "success"
                            });

                            loadLeaveRequests();
                            return;
                        }

                        const data = await res.json();

                        if (!res.ok) {
                            throw new Error(data.message || 'Lỗi server');
                        }

                    } catch (err) {
                        console.error(err);
                        Swal.fire({
                            title: err.message || "Đã có lỗi xảy ra!",
                            icon: "error"
                        });
                    }
                }
            });

        }

        function renderPagination(meta) {
            const container = document.getElementById('pagination');

            container.innerHTML = '';

            const currentPage = meta.current_page;
            const lastPage = meta.last_page;

            // Prev
            if (currentPage > 1) {
                container.innerHTML += `
                    <button
                        onclick="loadLeaveRequests(
                            ${currentPage - 1},
                            currentKeyword,
                            currentStatus,
                            currentLeaveTypeId,
                            currentFromDate,
                            currentToDate
                        )"
                        class="px-3 py-1 bg-gray-300 rounded"
                    >
                        Prev
                    </button>
                `;
            }

            // Pages
            for (let i = 1; i <= lastPage; i++) {
                container.innerHTML += `
                    <button
                        onclick="loadLeaveRequests(
                            ${i},
                            currentKeyword,
                            currentStatus,
                            currentLeaveTypeId,
                            currentFromDate,
                            currentToDate
                        )"
                        class="px-3 py-1 rounded ${
                            i === currentPage
                                ? 'bg-blue-500 text-white'
                                : 'bg-gray-200'
                        }"
                    >
                        ${i}
                    </button>
                `;
            }

            // Next
            if (currentPage < lastPage) {
                container.innerHTML += `
                    <button
                        onclick="loadLeaveRequests(
                            ${currentPage + 1},
                            currentKeyword,
                            currentStatus,
                            currentLeaveTypeId,
                            currentFromDate,
                            currentToDate
                        )"
                        class="px-3 py-1 bg-gray-300 rounded"
                    >
                        Next
                    </button>
                `;
            }
        }

        document.addEventListener('DOMContentLoaded', async function () {
            loadLeaveRequests();
            loadLeaveTypes();

            document.getElementById('createLeaveRequestButton').addEventListener('click', async function () {
                const form = document.getElementById('createLeaveRequestForm');
                if (!validateForm(form)) {
                    return; // Không gửi nếu lỗi
                }
                
                const button = this;
                button.disabled = true;
                button.innerText = 'Đang gửi...';

                const start_date = document.getElementById('start_date').value;
                const start_period = document.getElementById('start_period').value;
                const end_date = document.getElementById('end_date').value;
                const end_period = document.getElementById('end_period').value;
                const leave_type_id = document.getElementById('type').value;
                const reason = document.getElementById('reason').value;

                try {
                    const res = await fetch(`/api/leaves`, {
                        method: 'POST', // ✅ đúng REST
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`
                        },
                        body: JSON.stringify({
                            start_date: start_date,
                            start_period: start_period,
                            end_date: end_date,
                            end_period: end_period,
                            leave_type_id: leave_type_id,
                            reason: reason
                        })
                    });

                    const data = await res.json();

                    if (res.ok && res.status == 201) {
                        Swal.fire({
                            title: "Đơn nghỉ phép đã được gửi thành công!",
                            icon: "success"
                        });

                        loadLeaveRequests();
                        
                        const modalEl = document.getElementById('createLeaveRequestModal');
                        const modal = bootstrap.Modal.getInstance(modalEl);

                        if (modal) {
                            modal.hide();
                        }
                        document.getElementById('createLeaveRequestForm').reset();    
                        button.disabled = false;
                        button.innerText = '✅ Gửi đơn';
                    } else {
                        throw new Error(data.message || 'Lỗi server');
                    }

                } catch (err) {
                    console.error(err);

                    Swal.fire({
                        title: err.message || "Đã có lỗi xảy ra!",
                        icon: "error"
                    });

                    button.disabled = false;
                    button.innerText = 'Gửi yêu cầu';
                }
            });

            const detailButtons = document.querySelectorAll('.btn-detail');

            detailButtons.forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('modalStartDate').value = button.getAttribute('data-start-date');
                    document.getElementById('modalStartPeriod').value = button.getAttribute('data-start-period') === 'AM' ? 'Sáng' : 'Chiều';
                    document.getElementById('modalEndDate').value = button.getAttribute('data-end-date');
                    document.getElementById('modalEndPeriod').value = button.getAttribute('data-end-period') === 'AM' ? 'Sáng' : 'Chiều';
                    document.getElementById('modalType').value = button.getAttribute('data-type');
                    document.getElementById('modalApprover').value = button.getAttribute('data-approver');
                    document.getElementById('modalStatus').value = convertStatus(button.getAttribute('data-status'));
                    document.getElementById('modalReason').value = button.getAttribute('data-reason');
                });
            });

            const searchInput = document.getElementById('searchInput');
            const statusSelect = document.getElementById('statusSelect');
            const leaveTypeSelect = document.getElementById('leaveTypeSelect');
            const fromDate = document.getElementById('fromDate');
            const toDate = document.getElementById('toDate');
            const resetFilter = document.getElementById('resetFilter');
            let debounceTimeout;


            // Lắng nghe sự kiện nhập liệu vào ô tìm kiếm
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {

                        currentKeyword = searchInput.value.trim();

                        loadLeaveRequests(
                            1,
                            currentKeyword,
                            currentStatus,
                            currentLeaveTypeId,
                            currentFromDate,
                            currentToDate
                        );

                    }, 300);
                });
            }

            // Lắng nghe sự kiện thay đổi trạng thái
            if (statusSelect) {
                statusSelect.addEventListener('change', function () {
                    currentStatus = statusSelect.value;
                    loadLeaveRequests(1, currentKeyword, status); // Gọi API tìm kiếm đơn nghỉ phép
                });
            }
            if (statusSelect) {
                statusSelect.addEventListener('change', function () {

                    currentStatus = statusSelect.value;

                    loadLeaveRequests(
                        1,
                        currentKeyword,
                        currentStatus,
                        currentLeaveTypeId,
                        currentFromDate,
                        currentToDate
                    );
                });
            }

            // =========================
            // LEAVE TYPE
            // =========================
            if (leaveTypeSelect) {
                leaveTypeSelect.addEventListener('change', function () {

                    currentLeaveTypeId = leaveTypeSelect.value;

                    loadLeaveRequests(
                        1,
                        currentKeyword,
                        currentStatus,
                        currentLeaveTypeId,
                        currentFromDate,
                        currentToDate
                    );
                });
            }

            // =========================
            // FROM DATE
            // =========================
            if (fromDate) {
                fromDate.addEventListener('change', function () {

                    currentFromDate = fromDate.value;

                    loadLeaveRequests(
                        1,
                        currentKeyword,
                        currentStatus,
                        currentLeaveTypeId,
                        currentFromDate,
                        currentToDate
                    );
                });
            }

            // =========================
            // TO DATE
            // =========================
            if (toDate) {
                toDate.addEventListener('change', function () {

                    currentToDate = toDate.value;

                    loadLeaveRequests(
                        1,
                        currentKeyword,
                        currentStatus,
                        currentLeaveTypeId,
                        currentFromDate,
                        currentToDate
                    );
                });
            }

            // =========================
            // RESET
            // =========================
            if (resetFilter) {
                resetFilter.addEventListener('click', function () {

                    currentKeyword = '';
                    currentStatus = '';
                    currentLeaveTypeId = '';
                    currentFromDate = '';
                    currentToDate = '';

                    if (searchInput) {
                        searchInput.value = '';
                    }

                    if (statusSelect) {
                        statusSelect.value = '';
                    }

                    if (leaveTypeSelect) {
                        leaveTypeSelect.value = '';
                    }

                    if (fromDate) {
                        fromDate.value = '';
                    }

                    if (toDate) {
                        toDate.value = '';
                    }

                    loadLeaveRequests(
                        1,
                        '',
                        '',
                        '',
                        '',
                        ''
                    );
                });
            }

        });
    </script>
@endsection
