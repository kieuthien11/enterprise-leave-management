@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">Danh sách người dùng</h2>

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
                            <label for="name" class="block text-sm font-semibold text-gray-700">Tên người dùng <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" data-error="error-name"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <p id="error-name" class="text-red-600 text-sm hidden"></p>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-semibold text-gray-700">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" data-error="error-email"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <p id="error-email" class="text-red-600 text-sm hidden"></p>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Mật khẩu <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" data-error="error-password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
                            <p id="error-password" class="text-red-600 text-sm hidden"></p>
                        </div>
                        <div class="mb-4">
                            <label for="role" class="block text-sm font-semibold text-gray-700">Vai trò <span class="text-red-500">*</span></label>
                            <select name="role" id="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg" data-error="error-role"
                                    required>
                                <option value="admin">Quản trị viên</option>
                                <option value="manager">Quản lý</option>
                                <option value="staff">Nhân viên</option>
                            </select>
                            <p id="error-role" class="text-red-600 text-sm hidden"></p>
                        </div>

                        {{-- Các trường thêm cho manager và employee --}}
                        <div id="extraFields" style="display: none;">
                            <div class="mb-4">
                                <label for="phone" class="block text-sm font-semibold text-gray-700">Số điện thoại <span class="text-red-500">*</span></label>
                                <input type="text" name="phone" id="phone" data-error="error-phone"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p id="error-phone" class="text-red-600 text-sm hidden"></p>
                            </div>
                            <div class="mb-4">
                                <label for="role" class="block text-sm font-semibold text-gray-700">Phòng ban <span class="text-red-500">*</span></label>
                                <select name="department_id" id="department_id" data-error="error-department_id"
                                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                                    <option value="">-- Chọn phòng ban --</option>
                                </select>
                                <p id="error-department_id" class="text-red-600 text-sm hidden"></p>
                            </div>
                            <div class="mb-4">
                                <label for="position" class="block text-sm font-semibold text-gray-700">Chức vụ <span class="text-red-500">*</span></label>
                                <select name="position_id" id="position_id" data-error="error-position_id"
                                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                                    <option value="">-- Chọn chức vụ --</option>
                                </select>       
                            </div>
                            <div class="mb-4">
                                <label for="hire_date" class="block text-sm font-semibold text-gray-700">Ngày vào làm <span class="text-red-500">*</span></label>
                                <input type="date" name="hire_date" id="hire_date" data-error="error-hire_date"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p id="error-hire_date" class="text-red-600 text-sm hidden"></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg shadow"
                                data-bs-dismiss="modal">
                            Hủy
                        </button>
                        <button type="button" id="createUserButton"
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
                    <input type="hidden" name="user_id" id="editUserId">
                    <div class="modal-body">
                        <div class="mb-4">
                            <label for="editName">Tên người dùng <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="editName" data-error="error-edit-name" class="form-control" required>
                            <p id="error-edit-name" class="text-red-600 text-sm hidden"></p>
                        </div>
                        <div class="mb-4">
                            <label for="editEmail">Email</label>
                            <input type="email" name="email" id="editEmail" class="form-control" disabled>
                        </div>
                        <div class="mb-4">
                            <label for="editPassword">Mật khẩu (để trống nếu không đổi)</label>
                            <input type="password" name="password" id="editPassword" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="editRole">Vai trò <span class="text-red-500">*</span></label>
                            <select name="role" id="editRole" class="form-control" required>
                                <option value="admin">Quản trị viên</option>
                                <option value="manager">Quản lý</option>
                                <option value="staff">Nhân viên</option>
                            </select>
                        </div>
                        <div id="employeeFields" style="display: none;">
                            <div class="mb-4">
                                <label for="editPhone">Số điện thoại <span class="text-red-500">*</span></label>
                                <input type="text" name="phone" id="editPhone" class="form-control" data-error="error-editPhone">
                                <p id="error-editPhone" class="text-red-600 text-sm hidden"></p>
                            </div>
                            <label for="role" class="block text-sm font-semibold text-gray-700">Phòng ban <span class="text-red-500">*</span></label>
                            <select name="department_id" id="editDepartment" data-error="error-editDepartment"
                                    class="w-full mt-1 px-4 py-2 border rounded-lg">
                                <option value="">-- Chọn phòng ban --</option>
                                <p id="error-editDepartment" class="text-red-600 text-sm hidden"></p>
                            </select>
                            <div class="mb-4">
                                <label for="position" class="block text-sm font-semibold text-gray-700">Chức vụ <span class="text-red-500">*</span></label>
                                <select name="editPositionId" id="editPositionId" data-error="error-editPositionId"
                                        class="w-full mt-1 px-4 py-2 border rounded-lg">
                                    <option value="">-- Chọn chức vụ --</option>
                                </select>       
                            </div>
                            <div class="mb-4">
                                <label for="hire_date" class="block text-sm font-semibold text-gray-700">Ngày vào làm <span class="text-red-500">*</span></label>
                                <input type="date" name="hire_date" id="edit_hire_date" data-error="error-edit_hire_date"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <p id="error-edit_hire_date" class="text-red-600 text-sm hidden"></p>
                            </div>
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
                <th class="px-6 py-3 text-left">Tên người dùng</th>
                <th class="px-6 py-3 text-left">Email</th>
                <th class="px-6 py-3 text-left">Vai trò</th>
                <th class="px-6 py-3 text-left">Phòng ban</th>
                <th class="px-6 py-3 text-left">Chức vụ</th>
                <th class="px-6 py-3 text-left">Số điện thoại</th>
                <th class="px-6 py-3 text-center">Hành động</th>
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

    async function loadPositions(selectedId = null) {

        try {
            const res = await fetch("/api/positions", {
                headers: {
                    "Authorization": "Bearer " + token
                }
            });

            const data = await res.json();
            const departments = data.data || data;

            const selectAdd = document.getElementById('position_id');
            
            const selectEdit = document.getElementById("editPositionId");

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
            console.error("Load departments error:", err);
        }
    }

    async function loadUsers(page = 1, keyword = "") {

        try {
            const res = await fetch(`/api/users?keyword=${encodeURIComponent(keyword)}&page=${page}`, {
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
                        <td class="px-6 py-4">${user.department?.name ?? '-'}</td>
                        <td class="px-6 py-4">${user.position?.name ?? '-'}</td>
                        <td class="px-6 py-4">${user.phone ?? '-'}</td>
                        <td class="px-6 py-4 text-center">
                            <button class="btn-edit-user bg-blue-500 text-white px-4 py-2 rounded"
                                onclick='openEditModal(${JSON.stringify(user)})'>
                                Sửa
                            </button>
                            <button class="bg-red-600 text-white px-4 py-2 rounded ml-2"
                                onclick="deleteUser(${user.id}, '${user.name}')">
                                Xóa
                            </button>
                        </td>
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

    function openEditModal(user) {
        document.getElementById('editUserId').value = user.id;
        document.getElementById('editName').value = user.name;
        document.getElementById('editEmail').value = user.email;
        document.getElementById('editRole').value = user.role;
        document.getElementById('editPositionId').value = user.position;
        document.getElementById('edit_hire_date').value = user.hire_date;
        if (user.role !== 'admin') {
            document.getElementById('employeeFields').style.display = 'block';

            document.getElementById('editPhone').value = user.phone ?? '';

            // 👉 load department + set selected
            loadDepartments(user.department_id);
            loadPositions(user.position_id);
        } else {
            document.getElementById('employeeFields').style.display = 'none';
        }

        new bootstrap.Modal(document.getElementById('editUserModal')).show();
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
                    errorBox.classList.remove('hidden');
                }
                isValid = false;
            }
        });

        return isValid;
    }

    function deleteUser(id, name) {
        Swal.fire({
            title: `Bạn có chắc muốn xóa người dùng "${name}" không?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Có",
            cancelButtonText: "Hủy"
        }).then(async (result) => {
            if (!result.isConfirmed) return;
            try {
                const res = await fetch(`/api/users/${id}`, {
                    method: "DELETE",
                    headers: {
                        "Authorization": "Bearer " + token
                    }
                });
                
                if (res.status === 204) {
                    Swal.fire({
                        title: "Xóa thành công!",
                        icon: "success"
                    });

                    loadUsers(1, currentKeyword);
                    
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
        });
    }

    document.addEventListener('DOMContentLoaded', async () => {
        loadUsers(1, currentKeyword);
        loadDepartments();
        loadPositions();
        const roleSelect = document.getElementById('role');
        const extraFields = document.getElementById('extraFields');

        roleSelect.addEventListener('change', function () {
            const selectedRole = this.value;
            if (selectedRole === 'manager' || selectedRole === 'staff') {
                extraFields.style.display = 'block';
                document.getElementById('phone').setAttribute('required', true);
                document.getElementById('department_id').setAttribute('required', true);
                document.getElementById('hire_date').setAttribute('required', true);
            } else {
                extraFields.style.display = 'none';
                document.getElementById('phone').removeAttribute('required');
                document.getElementById('department_id').removeAttribute('required');
                document.getElementById('hire_date').removeAttribute('required');
            }
        });

        // Submit Ajax
        document.getElementById('createUserButton').addEventListener('click', async () => {
            const form = document.getElementById('createUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }
           
            const button = this;
            button.disabled = true; // Disable nút khi click
            button.innerText = 'Đang lưu...';

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('role').value;
            const phone = document.getElementById('phone').value;
            const department_id = document.getElementById('department_id').value;
            const position_id = document.getElementById('position_id').value;
            const hire_date = document.getElementById('hire_date').value;

            try {
                const res = await fetch(`/api/users`, {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        password: password,
                        role: role,
                        phone: phone,
                        department_id: department_id,
                        position_id: position_id,
                        hire_date: hire_date,
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 201) {
                    Swal.fire({
                        title: "Tạo thành công!",
                        icon: "success"
                    });

                    loadUsers(1, currentKeyword);
                    
                    const modalEl = document.getElementById('createUserModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);

                    if (modal) {
                        modal.hide();
                    }
                    document.getElementById('createUserForm').reset();    
                    button.disabled = false;
                    button.innerText = 'Tạo người dùng';
                    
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
                button.innerText = 'Tạo người dùng';
            }
        });

        // Gửi request cập nhật khi submit
        document.getElementById('submitEditBtn').addEventListener('click', async function () {
            const form = document.getElementById('editUserForm');
            if (!validateForm(form)) {
                return; // Không gửi nếu lỗi
            }
            
            const submitBtn = document.getElementById('submitEditBtn');
            submitBtn.disabled = true;
            submitBtn.innerText = 'Đang lưu...';
            const userId = document.getElementById('editUserId').value;
            const formData = new FormData(form);
            
            const name = document.getElementById('editName').value;
            const email = document.getElementById('editEmail').value;
            const password = document.getElementById('editPassword').value;
            const role = document.getElementById('editRole').value;
            const phone = document.getElementById('editPhone').value;
            const department_id = document.getElementById('editDepartment').value;
            const position_id = document.getElementById('editPositionId').value;
            const hire_date = document.getElementById('edit_hire_date').value;
            
            try {
                const res = await fetch(`/api/users/${userId}`, {
                    method: 'PUT', 
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        password: password,
                        role: role,
                        phone: phone,
                        department_id: department_id,
                        position_id: position_id,
                        hire_date: hire_date,
                    })
                });

                const data = await res.json();

                if (res.ok && res.status == 200) {
                    Swal.fire({
                        title: "Cập nhật thành công!",
                        icon: "success"
                    });

                    loadUsers(1, currentKeyword);
                    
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
