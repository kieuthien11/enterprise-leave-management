<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">
            Đăng nhập vào hệ thống
        </h2>

        <!-- Error -->
        <div id="errorBox" class="mb-4 text-red-600 hidden"></div>

        <form id="loginForm" class="space-y-5">

            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">Mật khẩu</label>
                <input type="password" id="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                Đăng nhập
            </button>
        </form>
    </div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const errorBox = document.getElementById('errorBox');
    errorBox.classList.add('hidden');
    errorBox.innerHTML = '';

    try {
        const res = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });

        const data = await res.json();
        if (res.ok && res.status == 200) {
            // 🔥 lưu JWT
            localStorage.setItem('token', data.data.access_token);
            localStorage.setItem("user", JSON.stringify(data.data.user));
            // redirect
            window.location.href = '/';
        } else {
            errorBox.classList.remove('hidden');
            errorBox.innerHTML = data.message || 'Đăng nhập thất bại';
        }

    } catch (err) {
        errorBox.classList.remove('hidden');
        errorBox.innerHTML = 'Lỗi kết nối server';
    }
});
</script>

</body>
</html>