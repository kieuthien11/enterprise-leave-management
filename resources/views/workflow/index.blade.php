@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Danh sách quy trình</h2>

    {{-- Nút Tạo người dùng mới --}}
    <div class="mb-6 text-right">
        <button type="button"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow inline-block"
                data-bs-toggle="modal" data-bs-target="#createUserModal">
            + Tạo mới
        </button>
    </div>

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
                            <label for="name" class="block text-sm font-semibold text-gray-700">Tên quy trình<span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" data-error="error-name"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <p id="error-name" class="text-red-600 text-sm hidden"></p>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-semibold text-gray-700">
                                Mô tả
                            </label>

                            <textarea name="description"
                                    id="description"
                                    data-error="error-description"
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                    placeholder="Nhập mô tả..."></textarea>

                            <p id="error-description" class="text-red-600 text-sm hidden"></p>
                        </div>

                        <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Phòng ban</label>
                            <select name="department_id" id="department_id" data-error="error-department_id"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg">
                                <option value="">-- Chọn phòng ban --</option>
                            </select>
                            <p id="error-department_id" class="text-red-600 text-sm hidden"></p>
                        </div>

                        <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox"
                                    name="is_active"
                                    id="isDefault"
                                    value="1"
                                    class="w-4 h-4">

                                <label for="editIsActive"
                                    class="ml-2 text-gray-700">
                                    Mặc định
                                </label>
                            </div>

                            <p id="error-edit-is-active"
                            class="text-red-600 text-sm hidden"></p>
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
                            <label for="editName">Tên quy trình <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="editName" data-error="error-edit-name" class="form-control" required>
                            <p id="error-edit-name" class="text-red-600 text-sm hidden"></p>
                        </div>
                        <div class="mb-4">
                            <label for="editDescription" class="block text-sm font-semibold text-gray-700">
                                Mô tả
                            </label>

                            <textarea name="description"
                                    id="editDescription"
                                    data-error="error-edit-description"
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                                    placeholder="Nhập mô tả..."></textarea>

                            <p id="error-edit-description"
                            class="text-red-600 text-sm hidden"></p>
                        </div>

                        <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Phòng ban</label>
                                <select name="department_id" id="editDepartment" data-error="error-editDepartment"
                                class="w-full mt-1 px-4 py-2 border rounded-lg">
                            <option value="">-- Chọn phòng ban --</option>
                            <p id="error-editDepartment" class="text-red-600 text-sm hidden"></p>
                        </select>
                        </div>

                    
                    <div class="mb-4">
                            <div class="flex items-center">
                                <input type="checkbox"
                                    name="is_active"
                                    id="editIsDefault"
                                    value="1"
                                    class="w-4 h-4">

                                <label for="editIsActive"
                                    class="ml-2 text-gray-700">
                                    Mặc định
                                </label>
                            </div>

                            <p id="error-editIsDefault"
                            class="text-red-600 text-sm hidden"></p>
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
                <th class="px-6 py-3 text-left">Tên quy trình </th>
                <th class="px-6 py-3 text-left">Mô tả</th>
                <th class="px-6 py-3 text-left">Phòng ban</th>
                <th class="px-6 py-3 text-left">Mặc định</th>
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

    async function loadDepartments(selectedId = null) {

        try {
            const res = await fetch("/api/departments", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('department_id');
            
            const selectEdit = document.getElementById("editDepartment");

            // reset
            selectAdd.innerHTML = `<option value="">-- Chọn phòng ban --</option>`;
            selectEdit.innerHTML = `<option value="">-- Chọn phòng ban --</option>`;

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
            console.error("Load departments error:", err);
        }
    }

    async function fetchWorkflows(page = 1, keyword = '') {
        try {
            const res = await fetch(`/api/workflows?keyword=${keyword}&page=${page}`, {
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

            renderWorkflows(data.data);
            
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
                <button onclick="fetchWorkflows(${meta.current_page - 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Prev
                </button>
            `;
        }

        // Pages
        for (let i = 1; i <= meta.last_page; i++) {
            container.innerHTML += `
                <button onclick="fetchWorkflows(${i}, currentKeyword)"
                    class="px-3 py-1 rounded ${i === meta.current_page ? 'bg-blue-500 text-white' : 'bg-gray-200'}">
                    ${i}
                </button>
            `;
        }

        // Next
        if (meta.current_page < meta.last_page) {
            container.innerHTML += `
                <button onclick="fetchWorkflows(${meta.current_page + 1}, currentKeyword)"
                    class="px-3 py-1 bg-gray-300 rounded">
                    Next
                </button>
            `;
        }
    }

    function renderWorkflows(workflows) {
        const table = document.getElementById('departmentTable');

        table.innerHTML = '';

        workflows.forEach((workflow, index) => {
            table.innerHTML += `
                <tr>
                    <td class="px-6 py-4">${index + 1}</td>
                    <td class="px-6 py-4">
                        <a
                            href="/workflow/${workflow.id}/detail"
                            class="text-blue-600 font-medium hover:text-blue-800 hover:underline cursor-pointer"
                        >
                            ${workflow.name}
                        </a>
                    </td>
                    <td class="px-6 py-4">${workflow.description ?? '-'}</td>
                    <td class="px-6 py-4">${workflow.department?.name ?? '-'}</td>
                    <td class="px-6 py-4">
                        ${
                            workflow.is_default
                                ? `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    ✓ Mặc định
                                </span>`
                                : `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    Không
                                </span>`
                        }
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button class="btn-edit bg-blue-500 text-white px-4 py-2 rounded-lg"
                            data-user='${JSON.stringify(workflow)}'>
                            Sửa
                        </button>
                        <button class="btn-delete bg-red-600 text-white px-4 py-2 rounded-lg ml-2"
                            data-id="${workflow.id}"
                            data-name="${workflow.name}">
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
                document.getElementById('editName').value = department.name;
                document.getElementById('editDescription').value = department.description;
                document.getElementById('editIsDefault').checked = department.is_default;
                loadDepartments(department.department_id);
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
                            const res = await fetch(`/api/workflows/${departmentId}`, {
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

                                fetchWorkflows(1, currentKeyword);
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
        fetchWorkflows();
        loadDepartments();
        
        // Submit Ajax
        document.getElementById('createButton').addEventListener('click', async function () {
            const form = document.getElementById('createUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }

            const button = this;
            button.disabled = true; // Disable nút khi click
            button.innerText = 'Đang lưu...';

            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value.trim();
            const department_id = document.getElementById('department_id').value;
            const is_default = document.getElementById('isDefault').checked;
            try {
                const res = await fetch(`/api/workflows`, {
                    method: 'POST', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        name: name,
                        description: description,
                        department_id: department_id,
                        is_default: is_default
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 201) {
                    Swal.fire({
                        title: "Tạo thành công!",
                        icon: "success"
                    });

                    fetchWorkflows(1, currentKeyword);
                    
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
            const name = document.getElementById('editName').value;
            const description = document.getElementById('editDescription').value.trim();
            const department_id = document.getElementById('editDepartment').value;
            const is_default = document.getElementById('editIsDefault').checked;
            try {
                const res = await fetch(`/api/workflows/${departmentId}`, {
                    method: 'PUT', // ✅ đúng REST
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        name: name,
                        description: description || null,
                        department_id: department_id,
                        is_default: is_default
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 200) {
                    Swal.fire({
                        title: "Cập nhật thành công!",
                        icon: "success"
                    });

                    fetchWorkflows(1, currentKeyword);
                    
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
                    fetchWorkflows(1, currentKeyword);

                }, 300);
            });
        }

       
    });
</script>
@endsection
