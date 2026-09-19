@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Phê duyệt nghỉ phép</h2>

    {{-- Tìm kiếm đơn nghỉ phép --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <input type="text" id="searchInput" value="{{ request('keyword') }}" placeholder="Tìm kiếm..." class="px-4 py-2 border border-gray-300 rounded-lg w-2/3" />
            <select id="statusSelect" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="" {{ request('status') == '' ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Được phê duyệt</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Bị từ chối</option>
            </select>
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
                        <div class="col-span-2">
                            <label class="block font-semibold text-xl text-gray-700">
                                Nhân viên
                            </label>

                            <input
                                type="text"
                                id="modalUser"
                                class="w-full mt-1 px-4 py-2 border rounded-lg bg-gray-100 text-base"
                                readonly
                            >
                        </div>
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
                    <th class="px-6 py-3 text-left">Nhân viên</th>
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

        const periodLabels = {
            AM: 'Sáng',
            PM: 'Chiều'
        };

        async function loadLeaveRequests(page = 1, keyword = "", status = "") {
            const res = await fetch(`/api/leaves/approval?keyword=${keyword}&status=${status}&page=${page}`, {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            if (res.status === 401) {
                localStorage.removeItem("token");
                window.location.href = "/login";
                return;
            }

            const data = await res.json();
            renderPagination(data);
            const leaves = data.data || data;

            const tbody = document.getElementById("leaveTableBody");
            tbody.innerHTML = "";

            leaves.forEach((leave, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-6 py-4">${index + 1}</td>
                        <td class="px-6 py-4">${leave.user?.name ?? ''}</td>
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
                        <td class="px-6 py-4"> ${ leave.approvals?.length ? leave.approvals.map(
                            approval => ` 
                            <div class="flex items-center justify-between gap-4 py-2"> <!-- Người phê duyệt --> <div class="flex items-center gap-3 min-w-0"> <!-- Avatar --> <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-sm font-semibold text-gray-700 flex-shrink-0"> ${ approval.approval?.name ? approval.approval.name.charAt(0).toUpperCase() : '?' } </div> <!-- Thông tin --> <div class="min-w-0"> <div class="font-semibold text-gray-900 truncate"> ${approval.approval?.name ?? '-'} </div> <div class="mt-1"> <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-xs font-medium"> ${approval.approval?.position?.name ?? 'Chưa có chức vụ'} </span> </div> </div> </div> <!-- Trạng thái --> <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold whitespace-nowrap ${ approval.status === 'approved' ? 'bg-green-100 text-green-700' : approval.status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }"> <span class="w-1.5 h-1.5 rounded-full mr-1.5 ${ approval.status === 'approved' ? 'bg-green-500' : approval.status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500' }"> </span> ${ approval.status === 'approved' ? 'Đã duyệt' : approval.status === 'rejected' ? 'Từ chối' : 'Đang chờ' } </span> </div> `).join('') : '<span class="text-gray-400">-</span>' } </td>
                        <td class="px-6 py-4 text-center">${renderStatus(leave.status)}</td>
                        <td class="px-6 py-4 text-center">
                            <button class="bg-blue-500 text-white px-3 py-1 rounded"
                                onclick='openDetail(${JSON.stringify(leave)})'>
                                Chi tiết
                            </button>

                            ${leave.is_approval === true ? `
                                <button class="bg-green-500 text-white px-3 py-1 rounded ml-2"
                                    onclick="updateStatus(${leave.id}, 'approved')">
                                    Phê duyệt
                                </button>
                                <button class="bg-red-500 text-white px-3 py-1 rounded ml-2"
                                    onclick="updateStatus(${leave.id}, 'rejected')">
                                    Từ chối
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
        }

        function renderPagination(meta) {
            const container = document.getElementById('pagination');
            container.innerHTML = '';

            // Prev
            if (meta.current_page > 1) {
                container.innerHTML += `
                    <button onclick="loadLeaveRequests(${meta.current_page - 1}, currentKeyword, currentStatus)"
                        class="px-3 py-1 bg-gray-300 rounded">
                        Prev
                    </button>
                `;
            }

            // Pages
            for (let i = 1; i <= meta.last_page; i++) {
                container.innerHTML += `
                    <button onclick="loadLeaveRequests(${i}, currentKeyword, currentStatus)"
                        class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                        ${i}
                    </button>
                `;
            }

            // Next
            if (meta.current_page < meta.last_page) {
                container.innerHTML += `
                    <button onclick="loadLeaveRequests(${meta.current_page + 1}, currentKeyword, currentStatus)"
                        class="px-3 py-1 bg-gray-300 rounded">
                        Next
                    </button>
                `;
            }
        }
        async function updateStatus(id, status) {
            const action = status === 'approved' ? 'phê duyệt' : 'từ chối';
            Swal.fire({
                title: `Bạn có chắc chắn muốn ${action} đơn nghỉ phép này?`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Có",
                cancelButtonText: "Hủy"
            }).then(async (result) => { // ✅ thêm async ở đây
                if (result.isConfirmed) {   
                    try {
                        const res = await fetch(`/api/leaves/${id}/status`, {
                            method: "PUT",
                            headers: {
                                "Authorization": "Bearer " + token,
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({ status })
                        });

                        const data = await res.json();

                        if (res.ok && res.status === 200) {
                            let title = 'Đơn nghỉ phép đã được từ chối!';
                            if (status === 'approved') {
                                title = 'Đơn nghỉ phép đã được phê duyệt!';
                            }
                            Swal.fire({
                                title: title,
                                icon: "success"
                            });
                            loadLeaveRequests();
                        } else {
                            Swal.fire({
                                title: data.message || "Đã có lỗi xảy ra!",
                                icon: "error"
                            });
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
        
        function openDetail(leave) {
            document.getElementById('modalUser').value = leave.user?.name ?? '-';
            document.getElementById('modalStartDate').value = leave.start_date;
            document.getElementById('modalStartPeriod').value = periodLabels[leave.start_period];
            document.getElementById('modalEndDate').value = leave.end_date;
            document.getElementById('modalEndPeriod').value = periodLabels[leave.end_period];
            document.getElementById('modalType').value = leave.leave_type.name;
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
            document.getElementById('modalStatus').value = convertStatus(leave.status);
            document.getElementById('modalReason').value = leave.reason;

            new bootstrap.Modal(document.getElementById('leaveDetailModal')).show();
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
                case 'approved': return '<span class="bg-green-500 text-white px-2 py-1 rounded">Được duyệt</span>';
                case 'pending': return '<span class="bg-yellow-500 text-white px-2 py-1 rounded">Chờ duyệt</span>';
                case 'processing': return '<span class="bg-yellow-500 text-white px-2 py-1 rounded">Đang xử lý</span>';
                default: return '<span class="bg-red-500 text-white px-2 py-1 rounded">Từ chối</span>';
            }
        }

        document.addEventListener('DOMContentLoaded', async function () {
            loadLeaveRequests();

            const searchInput = document.getElementById('searchInput');
            const statusSelect = document.getElementById('statusSelect');
            let debounceTimeout;

            // Lắng nghe sự kiện nhập liệu vào ô tìm kiếm
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        currentKeyword = searchInput.value.trim();
                        loadLeaveRequests(1, currentKeyword, currentStatus); // Gọi API tìm kiếm đơn nghỉ phép
                    }, 300); // Delay 300ms để debounce
                });
            }

            // Lắng nghe sự kiện thay đổi trạng thái
            if (statusSelect) {
                statusSelect.addEventListener('change', function () {
                    const keyword = searchInput.value.trim();
                    currentStatus = statusSelect.value;
                    loadLeaveRequests(1, keyword, currentStatus); // Gọi API tìm kiếm đơn nghỉ phép
                });
            }
            

        });
    </script>
@endsection
