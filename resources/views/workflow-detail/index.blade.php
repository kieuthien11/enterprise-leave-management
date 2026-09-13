@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">
        Chi tiết quy trình:
        <span id="workflowName" class="text-blue-600"></span>
    </h2>

    {{-- Nút Tạo người dùng mới --}}
    <div class="mb-6 text-right">
        <button type="button"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow inline-block"
                data-bs-toggle="modal" data-bs-target="#createUserModal">
            + Tạo mới
        </button>
    </div>


    {{-- Modal Tạo người dùng --}}
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Tạo mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createUserForm">
                    @csrf
                    <div class="modal-body">

                        <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Chức vụ</label>
                            <select name="department_id" id="department_id" data-error="error-department_id"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg">
                                <option value="">-- Chọn chức vụ --</option>
                            </select>
                            <p id="error-department_id" class="text-red-600 text-sm hidden"></p>
                        </div>

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-semibold text-gray-700">Cấp độ <span class="text-red-500">*</span></label>
                            <input type="number" min="0" name="orderBy" id="orderBy" data-error="error-name"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <p id="error-orderBy" class="text-red-600 text-sm hidden"></p>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg shadow"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>
                        <button type="button" id="createButton"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow">
                            Tạo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editUserForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="department_id" id="editUserId">
                    <div class="modal-body">
                        <div class="mb-4">
                        <label for="role" class="block text-sm font-semibold text-gray-700">Chức vụ</label>
                    <select name="department_id" id="editDepartment" data-error="error-editDepartment"
                            class="w-full mt-1 px-4 py-2 border rounded-lg">
                        <option value="">-- Chọn chức vụ --</option>
                        <p id="error-editDepartment" class="text-red-600 text-sm hidden"></p>
                    </select>

                </div>
                <div class="mb-4">
                            <label for="editName">Cấp độ <span class="text-red-500">*</span></label>
                            <input type="text" name="editOrderBy" id="editOrderBy" data-error="error-edit-order-by" class="form-control" required>
                            <p id="error-edit-order-by" class="text-red-600 text-sm hidden"></p>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg shadow"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>
                        <button type="button" id="submitEditBtn"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow">
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Bảng danh sách người dùng --}}
    <div class="mx-auto mt-8 bg-white shadow rounded-xl">
        <table class="min-w-full bg-white border border-gray-300 rounded-lg">
            <thead>
            <tr class="bg-gray-200">
                <th class="px-6 py-3 text-left">STT</th> <!-- Thêm dòng này -->
                <th class="px-6 py-3 text-left">Chức vụ </th>
                <th class="px-6 py-3 text-left">Cấp độ</th>
                <th class="px-6 py-3 text-center">Hành động</th>
            </tr>
            </thead>
            
            <tbody id="departmentTable"></tbody>
        </table>

        {{-- Phân trang --}}
        <div class="flex justify-center mt-6">
            <div id="pagination" class="flex items-center gap-1 bg-gray-100 px-4 py-2 rounded-lg shadow-sm"></div>
        </div>
    </div>
@endsection
@section('script')
<script>
    const token = localStorage.getItem('token');

    let currentKeyword = '';
    let debounceTimeout;

    async function loadWorkflow() {
        try {
            // Lấy ID từ URL: /workflow/5/detail
            const parts = window.location.pathname.split('/');
            const workflowId = parts[2];

            if (!workflowId) {
                console.error('Không tìm thấy workflow ID');
                return;
            }

            const res = await fetch(`/api/workflows/${workflowId}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });

            if (res.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (!res.ok) {
                throw new Error('Không thể lấy thông tin workflow');
            }

            const data = await res.json();

            // Nếu API trả trực tiếp workflow
            const workflow = data.data ?? data;

            document.getElementById('workflowName').innerText =
                workflow.name ?? '-';

        } catch (error) {
            console.error(error);

            document.getElementById('workflowName').innerText = '-';
        }
    }

    async function loadDepartments(selectedId = null) {

        try {
            const res = await fetch("/api/positions", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('department_id');
            
            const selectEdit = document.getElementById("editDepartment");

            // reset
            selectAdd.innerHTML = `<option value="">-- Chọn chức vụ --</option>`;
            selectEdit.innerHTML = `<option value="">-- Chọn chức vụ --</option>`;

            departments.forEach(dep => {
                const optionAdd = document.createElement("option");
                optionAdd.value = dep.id;
                optionAdd.textContent = dep.name;
                
                const optionEdit = document.createElement("option");
                optionEdit.value = dep.id;
                optionEdit.textContent = dep.name;
                
                if (selectedId && selectedId == dep.id) {
                    optionEdit.selected = true;
                }
                selectAdd.appendChild(optionAdd);
                selectEdit.appendChild(optionEdit);
            });
            
        } catch (err) {
            console.error("Load positions error:", err);
        }
    }

    async function fetchWorkflowDetails(page = 1, keyword = '') {
        try {
            const workflowId = window.location.pathname.split('/')[2];
            const res = await fetch(`/api/workflows/${workflowId}/details?&page=${page}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            
            if (res.status === 401) {
                window.location.href = "/login";
                return;
            }
            
            const data = await res.json();

            renderWorkflowDetails(data.data);
            
            renderPagination(data);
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
                <button onclick="fetchWorkflowDetails(${meta.current_page - 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button onclick="fetchWorkflowDetails(${i}, currentKeyword)"
                    class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button onclick="fetchWorkflowDetails(${meta.current_page + 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Next
                </button>
            `;
        }
    }

    function renderWorkflowDetails(departments) {
        const table = document.getElementById('departmentTable');

        table.innerHTML = '';

        departments.forEach((department, index) => {
            table.innerHTML += `
                <tr>
                    <td class="px-6 py-4">${index + 1}</td>
                    <td class="px-6 py-4">${department.position.name}</td>
                    <td class="px-6 py-4">${department.order_by}</td>
                    <td class="px-6 py-4 text-center">
                        <button class="btn-edit bg-blue-500 text-white px-4 py-2 rounded-lg"
                            data-user='${JSON.stringify(department)}'>
                            Sửa
                        </button>
                        <button class="btn-delete bg-red-600 text-white px-4 py-2 rounded-lg ml-2"
                            data-id="${department.id}"
                            data-name="${department.position.name}">
                            Xóa
                        </button>
                    </td>
                </tr>
            `;
        });

        attachEvents(); // gắn lại event
    }

    function attachEvents() {
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                const department = JSON.parse(this.dataset.user);

                document.getElementById('editUserId').value = department.id;
                document.getElementById('editOrderBy').value = department.order_by;
                loadDepartments(department.position_id);
                new bootstrap.Modal(document.getElementById('editUserModal')).show();
            });
        });

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', async function () {
                const departmentId = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                Swal.fire({
                    title: `Bạn có chắc muốn xóa quy trình "${name}" không?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Có",
                    cancelButtonText: "Hủy"
                }).then(async (result) => { // ✅ thêm async ở đây
                    if (result.isConfirmed) {
                        try {
                            const res = await fetch(`/api/workflows/1/details/${departmentId}`, {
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

                                fetchWorkflowDetails(1, currentKeyword);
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
            });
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
                    errorBox.innerText = "Vui lòng nhập trường này.";
                    errorBox.classList.remove('hidden');
                }
                isValid = false;
            }
        });

        return isValid;
    }

    document.addEventListener('DOMContentLoaded', async () => {
        fetchWorkflowDetails();
        loadDepartments();
        loadWorkflow();
        // Submit Ajax
        document.getElementById('createButton').addEventListener('click', async function () {
            const form = document.getElementById('createUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }

            const button = this;
            button.disabled = true; // Disable nút khi click
            button.innerText = 'Đang lưu...';

            const order_by = document.getElementById('orderBy').value;
            const position_id = document.getElementById('department_id').value;
            try {
                const workflowId = window.location.pathname.split('/')[2];
                const res = await fetch(`/api/workflows/${workflowId}/details`, {
                    method: 'POST', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        position_id: position_id,
                        order_by: order_by
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 201) {
                    Swal.fire({
                        title: "Tạo thành công!",
                        icon: "success"
                    });

                    fetchWorkflowDetails(1, currentKeyword);
                    
                    const modalEl = document.getElementById('createUserModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) {
                        modal.hide();
                    }
                    document.getElementById('createUserForm').reset();    
                    button.disabled = false;
                    button.innerText = 'Tạo';
                    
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
                button.innerText = 'Tạo';
            }

        });

        // Gửi request cập nhật khi submit
        document.getElementById('submitEditBtn').addEventListener('click', async function () {
            const form = document.getElementById('editUserForm');

            if (!validateForm(form)) return;

            const submitBtn = this;
            submitBtn.disabled = true;
            submitBtn.innerText = 'Đang lưu...';

            const departmentId = document.getElementById('editUserId').value;

            // 🔥 Lấy data từ form
            const order_by = document.getElementById('editOrderBy').value;
            const position_id = document.getElementById('editDepartment').value;
            try {
                const workflowId = window.location.pathname.split('/')[2];
                const res = await fetch(`/api/workflows/${workflowId}/details/${departmentId}`, {
                    method: 'PUT', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        position_id: position_id,
                        order_by: order_by
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 200) {
                    Swal.fire({
                        title: "Cập nhật thành công!",
                        icon: "success"
                    });

                    fetchWorkflowDetails(1, currentKeyword);
                    
                    const modalEl = document.getElementById('editUserModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) {
                        modal.hide();
                    }
                    document.getElementById('editUserForm').reset();    
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Lưu thay đổi';
                    
                } else {
                    throw new Error(data.message || 'Lỗi server');
                }

            } catch (err) {
                console.error(err);

                Swal.fire({
                    title: err.message || "Đã có lỗi xảy ra!",
                    icon: "error"
                });

                submitBtn.disabled = false;
                submitBtn.innerText = 'Lưu thay đổi';
            }
        });


        // Search input + debounce
        const searchInput = document.getElementById('searchInput');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimeout);

                debounceTimeout = setTimeout(() => {
                    currentKeyword = this.value;

                    // luôn quay về page 1 khi search
                    fetchWorkflowDetails(1, currentKeyword);

                }, 300);
            });
        }

       
    });
</script>
@endsection
