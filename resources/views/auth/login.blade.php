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

            <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>

            <div class="relative flex justify-center text-sm">
                <span class="px-3 bg-white text-gray-500">
                    Hoặc
                </span>
            </div>
        </div>

        <a href="/auth/google"
        class="w-full flex items-center justify-center gap-3
                border border-gray-300
                bg-white hover:bg-gray-50
                text-gray-700 font-semibold
                py-2 px-4 rounded-lg
                transition duration-200">

            <!-- Google icon -->
            <svg class="w-5 h-5"
                viewBox="0 0 24 24">
                <path fill="#4285F4"
                    d="M21.35 12.23c0-.79-.07-1.55-.23-2.23H12v4.22h5.23a4.47 4.47 0 0 1-1.94 2.93v2.45h3.14c1.84-1.69 2.92-4.18 2.92-7.37z"/>
                <path fill="#34A853"
                    d="M12 21.5c2.63 0 4.84-.87 6.45-2.35l-3.14-2.45c-.87.58-1.98.93-3.31.93-2.55 0-4.71-1.72-5.49-4.04H3.27v2.53A9.74 9.74 0 0 0 12 21.5z"/>
                <path fill="#FBBC05"
                    d="M6.51 13.59A5.86 5.86 0 0 1 6.2 12c0-.55.1-1.09.31-1.59V7.88H3.27A9.74 9.74 0 0 0 2.25 12c0 1.57.38 3.05 1.02 4.12l3.24-2.53z"/>
                <path fill="#EA4335"
                    d="M12 6.37c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.83 3.42 14.63 2.5 12 2.5a9.74 9.74 0 0 0-8.73 5.38l3.24 2.53C7.29 8.09 9.45 6.37 12 6.37z"/>
            </svg>

            Đăng nhập bằng Google
        </a>
        </form>
    </div>

<script>
const errorBox = document.getElementById('errorBox');

// ================================
// GOOGLE LOGIN ERROR
// ================================

const urlParams = new URLSearchParams(window.location.search);
const googleError = urlParams.get('error');

if (googleError) {
    errorBox.classList.remove('hidden');
    errorBox.innerHTML = googleError;

    // Xóa error khỏi URL
    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );
}


// ================================
// NORMAL LOGIN
// ================================

document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();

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

        if (res.ok && res.status === 200) {

            localStorage.setItem(
                'token',
                data.data.access_token
            );

            localStorage.setItem(
                'user',
                JSON.stringify(data.data.user)
            );

            window.location.href = '/';

        } else {

            errorBox.classList.remove('hidden');

            errorBox.innerHTML =
                data.message || 'Đăng nhập thất bại';
        }

    } catch (err) {

        errorBox.classList.remove('hidden');

        errorBox.innerHTML =
            'Lỗi kết nối server';
    }
});
</script>

</body>
</html>