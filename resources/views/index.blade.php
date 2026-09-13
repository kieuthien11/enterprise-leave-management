@extends('layouts.app')

@section('content')
<div class="bg-white shadow rounded-xl p-6">
    <h1 id="welcome" class="text-2xl font-semibold mb-4 text-gray-800"></h1>

    {{-- Thông tin cá nhân --}}
    <div class="mb-6">
        <h2 class="text-lg font-medium text-gray-700 mb-2">Thông tin cá nhân</h2>
        <ul class="space-y-1 text-gray-600">
            <li><strong>Họ Tên:</strong> <span id="fullname"></span></li>
            <li><strong>Email:</strong> <span id="email"></span></li>
            <li><strong>Vai trò:</strong> <span id="role"></span></li>
            <li><strong>Phòng ban:</strong> <span id="department"></span></li>
            <li><strong>Chức vụ:</strong> <span id="position"></span></li>
            <li><strong>Ngày tạo:</strong> <span id="created_at"></span></li>
        </ul>
    </div>

    {{-- Leave --}}
    <div id="leave-section" class="mb-6 hidden">
        <h2 class="text-lg font-medium text-gray-700 mb-2">Thông tin nghỉ phép</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-gray-700">
            <div class="bg-blue-100 p-4 rounded-lg shadow-sm">
                <h3>Đã nghỉ</h3>
                <p id="usedLeave"></p>
            </div>
            <div class="bg-green-100 p-4 rounded-lg shadow-sm">
                <h3>Còn lại</h3>
                <p id="remainingLeave"></p>
            </div>
            <div class="bg-yellow-100 p-4 rounded-lg shadow-sm">
                <h3>Chờ duyệt</h3>
                <p id="pendingRequests"></p>
            </div>
            <div class="bg-red-100 p-4 rounded-lg shadow-sm">
                <h3>Từ chối</h3>
                <p id="rejectedRequests"></p>
            </div>
        </div>
    </div>

</div>
@endsection
@section('script')
<script>

    function renderRole(role) {
        switch (role) {
            case 'admin': return 'Quản trị viên';
            case 'manager': return 'Quản lý';
            default: return 'Nhân viên';
        }
    }

    document.addEventListener("DOMContentLoaded", async () => {
        const user = JSON.parse(localStorage.getItem("user"));
        
        document.getElementById("fullname").innerText = user.name;
        document.getElementById("email").innerText = user.email;
        document.getElementById("role").innerText = renderRole(user.role);
        document.getElementById("position").innerText = user.position?.name ?? "-";
        document.getElementById("department").innerText = user.department?.name ?? "-";
        document.getElementById("created_at").innerText =
            new Date(user.created_at).toLocaleString();
        
        if (["manager", "staff"].includes(user.role)) {
            // 👉 HIỆN SECTION
            document.getElementById("leave-section").classList.remove("hidden");

            // 👉 CALL API
            try {
                const token = localStorage.getItem("token");
                const res = await fetch("/api/dashboard", {
                    headers: {
                        Authorization: "Bearer " + token
                    }
                });

                if (res.status === 401) {
                    localStorage.clear();
                    window.location.href = "/login";
                    return;
                }

                const data = await res.json();
                // 👉 ĐỔ DATA
                document.getElementById("usedLeave").innerText = data.data.used_leave ?? 0;
                document.getElementById("remainingLeave").innerText = data.data.remaining_leave ?? 0;
                document.getElementById("pendingRequests").innerText = data.data.pending_requests ?? 0;
                document.getElementById("rejectedRequests").innerText = data.data.rejected_requests ?? 0;

            } catch (err) {
                console.error("Error load leave summary:", err);
            }
        }
    });
</script>
@endsection